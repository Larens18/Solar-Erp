<?php

namespace App\Http\Controllers;

use App\Helpers\GetItemName;
use App\Helpers\SalesOrderHelper;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CompanySetting;
use App\Models\Dealer;
use App\Models\RetailContact;
use App\Models\RetailEnquiry;
use App\Models\Godown;
use App\Models\ItemMaster;
use App\Models\KitMaster;
use App\Models\Packinglist;
use App\Models\RetailQuotation;
use App\Models\RetailSalesOrderAttachment;
use App\Models\RetailSalesOrder;
use App\Models\RetailSalesOrderItem;
use App\Models\State;
use App\Models\TermsOfDelivery;
use App\Models\TermsOfPayments;
use App\Models\Unit;
use App\Models\User;
use App\Services\TaxonomyGenerator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class RetailSalesOrderController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:Tab-Dealer');
        $this->middleware('permission:Retail-Sales-Order-Index', ['only' => ['index']]);
        $this->middleware('permission:Retail-Sales-Order-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Retail-Sales-Order-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Retail-Sales-Order-View', ['only' => ['show']]);
        $this->middleware('permission:Retail-Sales-Order-Delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $salesOrders = [];
        $contacts = [];

        try {
            if ($request->ajax()) {
                $query = RetailSalesOrder::with(['quotation.contact', 'items', 'contact']);

                $timeSpan = $request->get('time_span', 'today');
                if ($timeSpan == 'today') {
                    $query->whereDate('sales_order_date', now()->toDateString());
                } elseif ($timeSpan == 'yesterday') {
                    $query->whereDate('sales_order_date', now()->subDay()->toDateString());
                } elseif ($timeSpan == 'week') {
                    $query->whereBetween('sales_order_date', [now()->startOfWeek(), now()->endOfWeek()]);
                } elseif ($timeSpan == 'month') {
                    $query->whereBetween('sales_order_date', [now()->startOfMonth(), now()->endOfMonth()]);
                }

                if ($request->has('from_date') && $request->filled('from_date')) {
                    $query->whereDate('sales_order_date', '>=', $request->from_date);
                }
                if ($request->has('to_date') && $request->filled('to_date')) {
                    $query->whereDate('sales_order_date', '<=', $request->to_date);
                }

                if ($request->filled('quotation_no')) {
                    $query->whereHas('quotation', function ($q) use ($request) {
                        $q->where('quotation_no', $request->quotation_no);
                    });
                }
                if ($request->filled('sales_order_no')) {
                    $query->where('sales_order_number', $request->sales_order_no);
                }
                if ($request->filled('contact_id')) {
                    $query->where('contact_id', $request->contact_id);
                }
                if ($request->filled('status')) {
                    $query->where('status', $request->status);
                }

                $query->latest('id');

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->editColumn('sales_order_number', function ($row) {
                        return '<a href="'.route('retail.sales-order.show', $row->id).'"><strong>' . $row->sales_order_number . '</strong></a>';
                    })
                    ->editColumn('sales_order_date', function ($row) {
                        return $row->sales_order_date;
                    })
                    ->addColumn('quotation_no', function ($row) {
                        return $row->quotation->quotation_no ?? '-';
                    })
                    ->addColumn('contact_name', function ($row) {
                        return e($row->contact->full_name ?? $row->quotation->contact->full_name ?? '-');
                    })
                    ->editColumn('gst_tax_amount', function ($row) {
                        return number_format($row->gst_tax_amount, 2);
                    })
                    ->editColumn('grand_total_amount', function ($row) {
                        return number_format($row->grand_total_amount, 2);
                    })
                    ->addColumn('order_items', function ($row) {
                        $count = $row->items->count() ?? 0;
                        return '<div onclick="showsalesitem(' . $row->id . ')" style="border:1px solid #0d6efd; padding:6px 12px; border-radius:8px; display:inline-block; cursor:pointer; background:#f0f7ff;">
                                    <strong class="text-primary">' . $count . '</strong>
                                </div>';
                    })
                    ->addColumn('status', function ($row) {
                        $statusColor = [
                            'Pending' => 'warning',
                            'Approved' => 'success',
                            'Rejected' => 'danger',
                            'Converted' => 'primary',
                            'Ready For Dispatch' => 'info',
                            'Revised' => 'secondary',
                            'Completed' => 'success',
                        ];
                        $color = $statusColor[$row->status] ?? 'secondary';
                        return '<span class="badge rounded-pill bg-' . $color . '-light text-' . $color . ' border border-' . $color . '">' . $row->status . '</span>';
                    })
                    ->addColumn('action', function ($row) {
                        return view('retail.sales_order.actions', [
                            'sales' => $row
                        ])->render();
                    })
                    ->rawColumns(['sales_order_number', 'order_items', 'status', 'action'])
                    ->make(true);
            }

            $salesOrders = RetailSalesOrder::select('id', 'quotation_id', 'enquiry_id', 'contact_id', 'sales_order_number')->with(['quotation:id,quotation_no', 'enquiry:id,enq_no', 'contact'])->orderByDesc('id')->get();
            $contacts = RetailContact::orderBy('first_name')->get();
            return view('retail.sales_order.index', compact('salesOrders', 'contacts'));
        } catch (\Exception $e) {
            Log::error("RetailSalesOrder Index Error: " . $e->getMessage());
            if (empty($contacts)) {
                $contacts = RetailContact::orderBy('first_name')->get();
            }
            return view('retail.sales_order.index', compact('salesOrders', 'contacts'))->with('error', 'Could not load sales orders.');
        }
    }

    public function create($id)
    {
        $quotation = RetailQuotation::find($id);
        if ($quotation) {
            $existingSO = RetailSalesOrder::where('enquiry_id', $quotation->enquiry_id)->exists();
            if ($existingSO) {
                return redirect()->back()->with('msg', 'Sales Order already exists for this quotation.');
            }
        }
        $states = State::all();

        $categories = Category::orderBy('name')->get(['id', 'name']);
        $units = Unit::orderBy('name')->get(['id', 'name']);
        $sources = 'Quotation';
        $priorities = ['High', 'Medium', 'Low'];
        $statuses = ['New', 'Follow-up', 'Quoted', 'Won', 'Lost', 'Deferred'];
        $brands = Brand::orderBy('name')->get(['id', 'name']);

        $items = ItemMaster::with(['unit'])
            ->where('status', 'active')
            ->orderBy('name')
            ->get()
            ->map(function ($i) {

                $hsn = $i->getHsnGstDetails();

                return [
                    'id' => $i->id,
                    'name' => $i->name,
                    'category_id' => $i->category_id,
                    'brand_id' => $i->brand_id,
                    'unit_id' => $i->unit_id,
                    'unit' => $i->unit?->name ?? '',
                    'hsn_code' => $i->hsn_code ?? '',
                    'gst_percent' => $hsn['gst'] ?? '',
                    'effective_date' => $hsn['effective_date_formatted'] ?? '',
                ];
            });

        $kits = KitMaster::orderBy('kit_name')
            ->get()
            ->map(function ($i) {

                $hsn = $i->getHsnGstDetails();

                return [
                    'id' => $i->id,
                    'kit_name' => $i->kit_name,
                    'capacity' => $i->capacity,
                    'kit_price' => $i->kit_price,
                    'hsn_code' => $i->hsn_code,
                    'gst_percent' => $hsn['gst'] ?? '',
                    'effective_date' => $hsn['effective_date_formatted'] ?? '',
                ];
            });
        $godowns = Godown::all();
        $company_sitting = CompanySetting::first();

        $contact = $quotation->contact;

        $terms_of_payments = TermsOfPayments::all();
        $terms_of_delivery = TermsOfDelivery::all();

        return view('retail.sales_order.create', compact('id', 'quotation', 'states',
            'categories',
            'units',
            'sources',
            'priorities',
            'statuses',
            'brands',
            'items',
            'kits',
            'godowns',
            'company_sitting',
            'contact',
            'terms_of_payments',
            'terms_of_delivery'));
    }

    public function directCreate($quotation_id)
    {
        $quotation = RetailQuotation::find($quotation_id);
        if ($quotation) {
            $existingSO = RetailSalesOrder::where('enquiry_id', $quotation->enquiry_id)->exists();
            if ($existingSO) {
                return redirect()->back()->with('msg', 'Sales Order already exists for this quotation.');
            }
        }
        $states = State::all();

        $categories = Category::orderBy('name')->get(['id', 'name']);
        $units = Unit::orderBy('name')->get(['id', 'name']);
        $sources = 'Direct';
        $priorities = ['High', 'Medium', 'Low'];
        $statuses = ['New', 'Follow-up', 'Quoted', 'Won', 'Lost', 'Deferred'];
        $brands = Brand::orderBy('name')->get(['id', 'name']);

        $items = ItemMaster::with(['unit'])
            ->where('status', 'active')
            ->orderBy('name')
            ->get()
            ->map(function ($i) {

                $hsn = $i->getHsnGstDetails();

                return [
                    'id' => $i->id,
                    'name' => $i->name,
                    'category_id' => $i->category_id,
                    'brand_id' => $i->brand_id,
                    'unit_id' => $i->unit_id,
                    'unit' => $i->unit?->name ?? '',
                    'hsn_code' => $i->hsn_code ?? '',
                    'gst_percent' => $hsn['gst'] ?? '',
                    'item_price' => $i->selling_price ?? '',
                    'effective_date' => $hsn['effective_date_formatted'] ?? '',
                ];
            });

        $kits = KitMaster::orderBy('kit_name')
            ->get()
            ->map(function ($i) {

                $hsn = $i->getHsnGstDetails();

                return [
                    'id' => $i->id,
                    'kit_name' => $i->kit_name,
                    'capacity' => $i->capacity,
                    'kit_price' => $i->kit_price,
                    'hsn_code' => $i->hsn_code,
                    'gst_percent' => $hsn['gst'] ?? '',
                    'effective_date' => $hsn['effective_date_formatted'] ?? '',
                ];
            });
        $godowns = Godown::all();
        $company_sitting = CompanySetting::first();

        $contact = $quotation->contact;

        $terms_of_payments = TermsOfPayments::all();

        return view('retail.sales_order.create', compact('quotation_id', 'quotation', 'states',
            'categories',
            'units',
            'sources',
            'priorities',
            'statuses',
            'brands',
            'items',
            'kits',
            'godowns',
            'company_sitting',
            'contact',
            'terms_of_payments'));
    }

    public function store(Request $request)
    {
        $salesOrderNumber = TaxonomyGenerator::generate(RetailSalesOrder::class, 'sales_order_number', 'RTLSO');

        $salesOrder = RetailSalesOrder::create([
            'sales_order_number' => $salesOrderNumber,
            'quotation_id' => $request->quotation_id,
            'enquiry_id' => $request->enquiry_id,
            'contact_id' => $request->contact_id,
            'source' => $request->source,
            'sales_order_date' => $request->sales_order_date,
            'delivery_date' => $request->delivery_date,
            'total_sub' => $request['total_sub'] ?? 0,
            'taxable_amount' => $request['taxable_amount'] ?? 0,
            'total_gst_percent' => $request['total_gst_percent'] ?? 0,
            'gst_tax_amount' => $request['gst_tax_amount'] ?? 0,
            'grand_total_amount' => $request['grand_total_amount'] ?? 0,
            'total_items' => $request['total_items'] ?? 0,
            'total_kits' => $request['total_kits'] ?? 0,
            'cgst_amount' => $request['cgst_amount'] ?? 0,
            'sgst_amount' => $request['sgst_amount'] ?? 0,
            'igst_amount' => $request['igst_amount'] ?? 0,
            'cgst_cgst_percent' => $request['cgst_cgst_percent'] ?? 0,
            'sgst_sgst_percent' => $request['sgst_sgst_percent'] ?? 0,
            'igst_igst_percent' => $request['igst_igst_percent'] ?? 0,

            'consignee_name' => $request['consignee_name'] ?? null,
            'consignee_mobile' => $request['consignee_mobile'] ?? null,
            'consignee_gst' => $request['consignee_gst'] ?? null,
            'consignee_address' => $request['consignee_address'] ?? null,
            'consignee_pincode' => $request['consignee_pincode'] ?? null,
            'consignee_city' => $request['consignee_city'] ?? null,
            'consignee_state' => $request['consignee_state'] ?? null,
            'consignee_state_code' => $request['consignee_state_code'] ?? null,

            'buyer_name' => $request['buyer_name'] ?? null,
            'buyer_mobile' => $request['buyer_mobile'] ?? null,
            'buyer_gst' => $request['buyer_gst'] ?? null,
            'buyer_address' => $request['buyer_address'] ?? null,
            'buyer_pincode' => $request['buyer_pincode'] ?? null,
            'buyer_city' => $request['buyer_city'] ?? null,
            'buyer_state' => $request['buyer_state'] ?? null,
            'buyer_state_code' => $request['buyer_state_code'] ?? null,
            'place_of_supply' => $request['place_of_supply'] ?? null,
            'status' => 'Pending',
            'created_by' => auth()->id(),
        ]);

        foreach ($request['rows'] as $row) {
            RetailSalesOrderItem::create([
                'so_id' => $salesOrder->id,
                'quotation_item_id' => $row['quotation_item_id'] ?? null,
                'type' => $row['type'] ?? null,
                'ref_id' => $row['ref_id'] ?? null,
                'hsn_code' => $row['hsn_code'] ?? null,
                'price' => $row['price'] ?? 0,
                'qty' => $row['qty'] ?? 0,
                'unit' => $row['unit'] ?? null,
                'quote_price' => $row['quote_price'] ?? 0,
                'sub_total' => $row['sub_total'] ?? 0,
                'gst_percent' => $row['gst_percent'] ?? 0,
                'total_amount' => $row['total_amount'] ?? 0,
                'remarks_item' => $row['remarks_item'] ?? null,
                'category_capacity' => $row['category_capacity'] ?? null,
                'item_name' => GetItemName::getitemname($row['ref_id'], $row['type']),
            ]);
        }

        if ($request->payments) {
            foreach ($request->payments as $payment) {
                $salesOrder->payments()->create([
                    'so_id' => $salesOrder->id,
                    'payment_type' => $payment['type'],
                    'percentage' => $payment['percent'],
                    'remark' => $payment['remark'] ?? null,
                ]);
            }
        }

        foreach ($request->attachments as $key => $attachment) {
            if ($request->hasFile("attachments.$key.file")) {

                $file = $request->file("attachments.$key.file");

                $fileName = time().'_'.$file->getClientOriginalName();
                $filePath = 'uploads/documents/RetailSalesOrder/attachments/'.$fileName;

                $file->move(public_path('uploads/documents/RetailSalesOrder/attachments'), $fileName);

                $fileNameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                $salesOrder->attachments()->create([
                    'so_id' => $salesOrder->id,
                    'file_path' => $filePath,
                    'real_file_name' => $fileNameWithoutExt,
                    'remark' => $attachment['remark'] ?? null,
                ]);
            }
        }

        return redirect()->route('retail.sales-order.index')->with('success', 'Sales Order created successfully.');
    }

    public function show(RetailSalesOrder $salesOrder)
    {
        $salesOrder->load('creator');
        $contact = $salesOrder->contact ?? $salesOrder->quotation->contact;
        $quotation = $salesOrder->quotation;

        return view('retail.sales_order.show', compact('salesOrder', 'quotation', 'contact'));
    }

    public function edit(RetailSalesOrder $salesOrder)
    {
        $quotation = RetailQuotation::find($salesOrder->quotation_id);
        $states = State::all();

        $categories = Category::orderBy('name')->get(['id', 'name']);
        $units = Unit::orderBy('name')->get(['id', 'name']);
        $sources = 'Quotation';
        $priorities = ['High', 'Medium', 'Low'];
        $statuses = ['New', 'Follow-up', 'Quoted', 'Won', 'Lost', 'Deferred'];
        $brands = Brand::orderBy('name')->get(['id', 'name']);
        $items = ItemMaster::with(['unit'])
            ->where('status', 'active')
            ->orderBy('name')
            ->get()
            ->map(function ($i) {

                $hsn = $i->getHsnGstDetails();

                return [
                    'id' => $i->id,
                    'name' => $i->name,
                    'category_id' => $i->category_id,
                    'brand_id' => $i->brand_id,
                    'unit_id' => $i->unit_id,
                    'unit' => $i->unit?->name ?? '',
                    'hsn_code' => $i->hsn_code ?? '',
                    'gst_percent' => $hsn['gst'] ?? '',
                    'item_price' => $i->selling_price ?? '',
                    'effective_date' => $hsn['effective_date_formatted'] ?? '',
                ];
            });

        $kits = KitMaster::orderBy('kit_name')
            ->get()
            ->map(function ($i) {

                $hsn = $i->getHsnGstDetails();

                return [
                    'id' => $i->id,
                    'kit_name' => $i->kit_name,
                    'capacity' => $i->capacity,
                    'kit_price' => $i->kit_price,
                    'hsn_code' => $i->hsn_code,
                    'gst_percent' => $hsn['gst'] ?? '',
                    'effective_date' => $hsn['effective_date_formatted'] ?? '',
                ];
            });
        $godowns = Godown::all();
        $company_sitting = CompanySetting::first();

        $contact = $quotation->contact;
        $terms_of_payments = TermsOfPayments::all();

        return view('retail.sales_order.edit', compact('salesOrder', 'quotation', 'states',
            'categories',
            'units',
            'sources',
            'priorities',
            'statuses',
            'brands',
            'items',
            'kits',
            'godowns',
            'company_sitting',
            'contact', 'terms_of_payments'));
    }

    public function update(Request $request, RetailSalesOrder $salesOrder)
    {
        $contact = $salesOrder->quotation->contact;
        $salesOrder->update([
            'source' => $request->source,
            'sales_order_date' => $request->sales_order_date,
            'delivery_date' => $request->delivery_date,
            'total_sub' => $request['total_sub'] ?? 0,
            'taxable_amount' => $request['taxable_amount'] ?? 0,
            'total_gst_percent' => $request['total_gst_percent'] ?? 0,
            'gst_tax_amount' => $request['gst_tax_amount'] ?? 0,
            'grand_total_amount' => $request['grand_total_amount'] ?? 0,
            'total_items' => $request['total_items'] ?? 0,
            'total_kits' => $request['total_kits'] ?? 0,
            'cgst_amount' => $request['cgst_amount'] ?? 0,
            'sgst_amount' => $request['sgst_amount'] ?? 0,
            'igst_amount' => $request['igst_amount'] ?? 0,
            'cgst_cgst_percent' => $request['cgst_cgst_percent'] ?? 0,
            'sgst_sgst_percent' => $request['sgst_sgst_percent'] ?? 0,
            'igst_igst_percent' => $request['igst_igst_percent'] ?? 0,
            'consignee_name' => $request['consignee_name'] ?? null,
            'consignee_mobile' => $request['consignee_mobile'] ?? null,
            'consignee_gst' => $request['consignee_gst'] ?? null,
            'consignee_address' => $request['consignee_address'] ?? null,
            'consignee_pincode' => $request['consignee_pincode'] ?? null,
            'consignee_city' => $request['consignee_city'] ?? null,
            'consignee_state' => $request['consignee_state'] ?? null,
            'consignee_state_code' => $request['consignee_state_code'] ?? null,
            'buyer_name' => $request['buyer_name'] ?? null,
            'buyer_mobile' => $request['buyer_mobile'] ?? null,
            'buyer_gst' => $request['buyer_gst'] ?? null,
            'buyer_address' => $request['buyer_address'] ?? null,
            'buyer_pincode' => $request['buyer_pincode'] ?? null,
            'buyer_city' => $request['buyer_city'] ?? null,
            'buyer_state' => $request['buyer_state'] ?? null,
            'buyer_state_code' => $request['buyer_state_code'] ?? null,
            'place_of_supply' => $request['place_of_supply'] ?? null,
            'status' => 'Pending',
        ]);
        $salesOrder->items()->delete();
        foreach ($request['rows'] as $row) {
            RetailSalesOrderItem::create([
                'so_id' => $salesOrder->id,
                'quotation_item_id' => $row['quotation_item_id'] ?? null,
                'type' => $row['type'] ?? null,
                'ref_id' => $row['ref_id'] ?? null,
                'hsn_code' => $row['hsn_code'] ?? null,
                'price' => $row['price'] ?? 0,
                'qty' => $row['qty'] ?? 0,
                'unit' => $row['unit'] ?? null,
                'quote_price' => $row['quote_price'] ?? 0,
                'sub_total' => $row['sub_total'] ?? 0,
                'gst_percent' => $row['gst_percent'] ?? 0,
                'total_amount' => $row['total_amount'] ?? 0,
                'remarks_item' => $row['remarks_item'] ?? null,
                'category_capacity' => $row['category_capacity'] ?? null,
                'item_name' => GetItemName::getitemname($row['ref_id'], $row['type']),
            ]);
        }

        $salesOrder->payments()->delete();
        if ($request->payments) {
            foreach ($request->payments as $payment) {
                $salesOrder->payments()->create([
                    'so_id' => $salesOrder->id,
                    'payment_type' => $payment['type'],
                    'percentage' => $payment['percent'],
                    'remark' => $payment['remark'] ?? null,
                ]);
            }
        }

        foreach ($request->attachments as $key => $attachment) {

            if ($request->hasFile("attachments.$key.file")) {

                $file = $request->file("attachments.$key.file");

                $fileName = time().'_'.$file->getClientOriginalName();
                $filePath = 'uploads/documents/RetailSalesOrder/attachments/'.$fileName;

                $file->move(public_path('uploads/documents/RetailSalesOrder/attachments'), $fileName);

                $fileNameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                $salesOrder->attachments()->create([
                    'so_id' => $salesOrder->id,
                    'file_path' => $filePath,
                    'real_file_name' => $fileNameWithoutExt,
                    'remark' => $attachment['remark'] ?? null,
                ]);
            }
        }

        return redirect()->route('retail.sales-order.index')->with('success', 'Sales Order updated successfully.');
    }

    public function destroy(RetailSalesOrder $salesOrder)
    {
        $salesOrder->payments()->delete();
        $salesOrder->attachments()->delete();
        $salesOrder->items()->delete();
        RetailSalesOrder::where('id', $salesOrder->id)->delete();

        return redirect()->route('retail.sales-order.index')->with('success', 'Sales Order deleted successfully.');
    }

    public function approved($id)
    {
        $salesOrder = RetailSalesOrder::find($id);

        $salesOrder->update([
            'status' => 'Approved',
        ]);

        $quotation = RetailQuotation::findOrFail($salesOrder->quotation_id);

        RetailQuotation::where('id', $salesOrder->quotation_id)
            ->update(['status' => 'Won']);
        RetailEnquiry::where('id', $quotation->enquiry_id)
            ->update(['status' => 'Won']);

        return redirect()->route('retail.sales-order.index')->with('success', 'Sales Order approved successfully.');
    }

    public function dispatch(Request $request)
    {
        try {
            $salesOrder = RetailSalesOrder::findOrFail($request->sales_order_id);

            $salesOrder->update([
                'status' => 'Ready For Dispatch',
            ]);

            return redirect()->route('retail.sales-order.index')->with('success', 'Sales Order marked as Ready For Dispatch.');
        } catch (\Exception $e) {
            Log::error("Dispatch Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Error updating sales order status.');
        }
    }

    public function getQuotations($contact_id)
    {
        $quotations = RetailQuotation::where('contact_id', $contact_id)
            ->whereIn('status', ['Revised', 'Pending'])
            ->select('id', 'quotation_no')
            ->get();

        return response()->json($quotations);
    }

    public function getItems($id)
    {
        $items = RetailSalesOrderItem::where('so_id', $id)->get();

        return view('partials.sales_order.items_table', compact('items'))->render();
    }

    public function deleteAttachment($id)
    {
        try {

            $attachment = RetailSalesOrderAttachment::findOrFail($id);

            if ($attachment->file_path &&
                file_exists(public_path($attachment->file_path))) {

                unlink(public_path($attachment->file_path));
            }

            $attachment->delete();

            return response()->json([
                'success' => true,
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function salesOrderPdf($id)
    {
        $salesOrder = RetailSalesOrder::with(['items', 'quotation', 'contact', 'enquiry'])->findOrFail($id);

        $totalAmountInWords = $this->convertToWords($salesOrder->grand_total_amount);
        $company_settings = CompanySetting::first();
        $pdf = Pdf::loadView('retail.sales_order.PDF.so_pdf', compact('salesOrder', 'company_settings', 'totalAmountInWords'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Sales-Order.pdf');
    }

    public function convertToWords($number)
    {
        $words = [
            'Zero',
            'One',
            'Two',
            'Three',
            'Four',
            'Five',
            'Six',
            'Seven',
            'Eight',
            'Nine',
            'Ten',
            'Eleven',
            'Twelve',
            'Thirteen',
            'Fourteen',
            'Fifteen',
            'Sixteen',
            'Seventeen',
            'Eighteen',
            'Nineteen',
        ];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
        $units = ['', 'Thousand', 'Lakh', 'Crore'];

        if (! function_exists('numberToWords')) {
            function numberToWords($num, &$words, &$tens, &$units)
            {
                if ($num == 0) {
                    return 'Zero';
                }

                if ($num < 20) {
                    return $words[$num];
                } elseif ($num < 100) {
                    return $tens[floor($num / 10)].($num % 10 > 0 ? ' '.$words[$num % 10] : '');
                } elseif ($num < 1000) {
                    return $words[floor($num / 100)].' Hundred'.($num % 100 > 0 ? ' '.numberToWords($num % 100, $words, $tens, $units) : '');
                } elseif ($num < 100000) {
                    return numberToWords(floor($num / 1000), $words, $tens, $units).' Thousand'.($num % 1000 > 0 ? ' '.numberToWords($num % 1000, $words, $tens, $units) : '');
                } elseif ($num < 10000000) {
                    return numberToWords(floor($num / 100000), $words, $tens, $units).' Lakh'.($num % 100000 > 0 ? ' '.numberToWords($num % 100000, $words, $tens, $units) : '');
                } else {
                    return numberToWords(floor($num / 10000000), $words, $tens, $units).' Crore'.($num % 10000000 > 0 ? ' '.numberToWords($num % 10000000, $words, $tens, $units) : '');
                }
            }
        }

        if (! is_numeric($number)) {
            return 'Invalid number';
        }

        $wholePart = floor($number);
        $decimalPart = round(($number - $wholePart) * 100);

        $wholeWords = numberToWords($wholePart, $words, $tens, $units);
        $decimalWords = numberToWords($decimalPart, $words, $tens, $units);

        if ($decimalPart == 0) {
            return $wholeWords.' Rupees Only';
        } else {
            return $wholeWords.' Rupees and '.$decimalWords.' Paisa Only';
        }
    }

    public function changeStatus(Request $request)
    {
        try {
            $request->validate([
                'sales_order_id' => 'required|exists:retail_sales_orders,id',
                'status' => 'required|string',
            ]);

            $salesOrder = RetailSalesOrder::findOrFail($request->sales_order_id);
            $salesOrder->update([
                'status' => $request->status,
            ]);

            return redirect()->back()->with('success', 'Retail Sales Order status updated successfully.');
        } catch (\Exception $e) {
            Log::error("Retail Sales Order Change Status Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update Retail Sales Order status.');
        }
    }
}
