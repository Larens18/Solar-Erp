<?php

namespace App\Http\Controllers;

use App\Helpers\GetItemName;
use App\Helpers\SalesOrderHelper;
use App\Helpers\WhatsAppHelper;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CompanySetting;
use App\Models\Dealer;
use App\Models\DealerBom;
use App\Models\DealerBomItem;
use App\Models\Enquiry;
use App\Models\Godown;
use App\Models\ItemMaster;
use App\Models\KitMaster;
use App\Models\Packinglist;
use App\Models\Quotation;
use App\Models\SalesOrdeAttachment;
use App\Models\SalesOrder;
use App\Models\SalesOrderItems;
use App\Models\State;
use App\Models\TermsOfDelivery;
use App\Models\TermsOfPayments;
use App\Models\Unit;
use App\Models\WhatsAppScheduleReminder;
use App\Models\WhatsAppSendLogs;
use App\Models\WhatsAppTemplate;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;

class SalesOrderController extends Controller
{
    public function __construct()
    {
        // $this->middleware('permission:Tab-Dealer');
        $this->middleware('permission:Sales-Order-Index', ['only' => ['index']]);
        $this->middleware('permission:Sales-Order-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Sales-Order-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Sales-Order-View', ['only' => ['show']]);
        $this->middleware('permission:Sales-Order-Delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = SalesOrder::with(['quotation.dealer', 'items']);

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
                if ($request->filled('dealer_id')) {
                    $query->where('dealer_id', $request->dealer_id);
                }
                if ($request->filled('status')) {
                    $query->where('status', $request->status);
                }

                $query->latest('id');

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->editColumn('sales_order_number', function ($row) {
                        return '<a href="'.route('sales-order.show', $row->id).'"><strong>'.$row->sales_order_number.'</strong></a>';
                    })
                    ->editColumn('sales_order_date', function ($row) {
                        return $row->sales_order_date;
                    })
                    ->addColumn('quotation_no', function ($row) {
                        return $row->quotation->quotation_no ?? '-';
                    })
                    ->addColumn('dealer_name', function ($row) {
                        return $row->quotation->dealer->name ?? '-';
                    })
                    ->editColumn('gst_tax_amount', function ($row) {
                        return number_format($row->gst_tax_amount, 2);
                    })
                    ->editColumn('grand_total_amount', function ($row) {
                        return number_format($row->grand_total_amount, 2);
                    })
                    ->addColumn('order_items', function ($row) {
                        $count = $row->items->count() ?? 0;

                        return '<div onclick="showsalesitem('.$row->id.')" style="border:1px solid #0d6efd; padding:6px 12px; border-radius:8px; display:inline-block; cursor:pointer; background:#f0f7ff;">
                                    <strong class="text-primary">'.$count.'</strong>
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

                        return '<span class="badge rounded-pill bg-'.$color.'-light text-'.$color.' border border-'.$color.'">'.$row->status.'</span>';
                    })
                    ->addColumn('action', function ($row) {
                        return view('sales_order.actions', [
                            'sales' => $row,
                        ])->render();
                    })
                    ->rawColumns(['sales_order_number', 'order_items', 'status', 'action'])
                    ->make(true);
            }

            $salesOrders = SalesOrder::select('id', 'quotation_id', 'enquiry_id', 'dealer_id', 'sales_order_number')->with(['quotation:id,quotation_no', 'enquiry:id,enq_no'])->orderByDesc('id')->get();
            $dealers = Dealer::orderBy('name')->get();

            return view('sales_order.index', compact('salesOrders', 'dealers'));
        } catch (\Exception $e) {
            \Log::error('SalesOrder Index Error: '.$e->getMessage());

            return view('sales_order.index')->with('error', 'Could not load sales orders.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        $quotation = Quotation::find($id);
        if ($quotation) {
            $existingSO = SalesOrder::where('enquiry_id', $quotation->enquiry_id)->exists();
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
        // dd($godowns);
        $company_sitting = CompanySetting::first();

        $dealer = $quotation->dealer;

        $terms_of_payments = TermsOfPayments::all();
        $terms_of_delivery = TermsOfDelivery::all();

        return view('sales_order.create', compact('id', 'quotation', 'states',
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
            'dealer',
            'terms_of_payments',
            'terms_of_delivery', ));
    }

    public function directCreate($quotation_id)
    {
        $quotation = Quotation::find($quotation_id);
        if ($quotation) {
            $existingSO = SalesOrder::where('enquiry_id', $quotation->enquiry_id)->exists();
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
                // $latestPrice = $i->itemkitpricemaster;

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
        // dd($godowns);
        $company_sitting = CompanySetting::first();

        $dealer = $quotation->dealer;

        $terms_of_payments = TermsOfPayments::all();

        return view('sales_order.create', compact('quotation_id', 'quotation', 'states',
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
            'dealer',
            'terms_of_payments'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $salesOrderNumber = SalesOrderHelper::sales_order_number();

        $salesOrder = SalesOrder::create([
            'sales_order_number' => $salesOrderNumber,
            'quotation_id' => $request->quotation_id,
            'enquiry_id' => $request->enquiry_id,
            'dealer_id' => $request->dealer_id,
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
            SalesOrderItems::create([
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
                $filePath = 'uploads/documents/SalesOrder/attachments/'.$fileName;

                // Move file
                $file->move(public_path('uploads/documents/SalesOrder/attachments'), $fileName);

                $fileNameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                // Save
                $salesOrder->attachments()->create([
                    'so_id' => $salesOrder->id,
                    'file_path' => $filePath,
                    'real_file_name' => $fileNameWithoutExt,
                    'remark' => $attachment['remark'] ?? null,
                ]);
                // dd('check');

            }
        }
        // $quotation = Quotation::findOrFail($request->quotation_id);

        // $root = $quotation;

        // while ($root && $root->parent_id) {
        //     $root = Quotation::find($root->parent_id);
        // }

        // if (! $root) {
        //     throw new \Exception('Root quotation not found');
        // }
        // Quotation::where('parent_id', $root->id)
        //     ->where('id', '!=', $request->quotation_id)
        //     ->update(['status' => 'Rejected']);
        //  Quotation::where('id', $root->id)->update(['status' => 'Rejected']);
        //  Quotation::where('id', $request->quotation_id)->update(['status' => 'Won']);

        return redirect()->route('sales-order.index')->with('success', 'Sales Order created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SalesOrder $salesOrder)
    {
        $salesOrder->load('creator');
        $dealer = $salesOrder->quotation->dealer;
        $quotation = $salesOrder->quotation;

        return view('sales_order.show', compact('salesOrder', 'quotation', 'dealer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SalesOrder $salesOrder)
    {
        $quotation = Quotation::find($salesOrder->quotation_id);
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
                // $latestPrice = $i->itemkitpricemaster;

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
        // dd($godowns);
        $company_sitting = CompanySetting::first();

        $dealer = $quotation->dealer;
        $terms_of_payments = TermsOfPayments::all();

        return view('sales_order.edit', compact('salesOrder', 'quotation', 'states',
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
            'dealer', 'terms_of_payments', ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SalesOrder $salesOrder)
    {
        // dd($request->all());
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
            SalesOrderItems::create([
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
                $filePath = 'uploads/documents/SalesOrder/attachments/'.$fileName;

                // Move file
                $file->move(public_path('uploads/documents/SalesOrder/attachments'), $fileName);

                $fileNameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                // Save
                $salesOrder->attachments()->create([
                    'so_id' => $salesOrder->id,
                    'file_path' => $filePath,
                    'real_file_name' => $fileNameWithoutExt,
                    'remark' => $attachment['remark'] ?? null,
                ]);
            }
        }

        return redirect()->route('sales-order.index')->with('success', 'Sales Order Update successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SalesOrder $salesOrder)
    {
        $salesOrder->payments()->delete();
        $salesOrder->attachments()->delete();
        $salesOrder->items()->delete();
        SalesOrder::where('id', $salesOrder->id)->delete();

        return redirect()->route('sales-order.index')->with('success', 'Sales Order Update successfully.');

    }

    public function approved($id)
    {

        $salesOrder = SalesOrder::find($id);
        //    foreach ($salesOrder->items as $row) {

        // ITEM => Single Row
        //         if ($row->type == 'item') {
        // $packing_number = SalesOrderHelper::packing_number();
        //             Packinglist::create([
        //                 'packing_number' => $packing_number,
        //                 'so_id' => $salesOrder->id,
        //                 'so_item_id' => $row->id,
        //                 'type' => $row->type,
        //                 'ref_id' => $row->ref_id,
        //                 'hsn_code' => $row->hsn_code,
        //                 'price' => $row->price ?? 0,
        //                 'qty' => 1,
        //                 'unit' => $row->unit,
        //                 'so_price' => $row->quote_price ?? 0,
        //                 'sub_total' => $row->sub_total ?? 0,
        //                 'gst_percent' => $row->gst_percent ?? 0,
        //                 'total_amount' => $row->total_amount ?? 0,
        //                 'remarks_item' => null,
        //                 'category_capacity' => $row->category_capacity,
        //             ]);
        //         }

        //         // KIT => Qty Wise Multiple Rows
        //         elseif ($row->type == 'kit') {

        //             for ($i = 0; $i < $row->qty; $i++) {

        //                 Packinglist::create([
        //                     'so_id' => $salesOrder->id,
        //                     'so_item_id' => $row->id,
        //                     'type' => $row->type,
        //                     'ref_id' => $row->ref_id,
        //                     'hsn_code' => $row->hsn_code,
        //                     'price' => $row->price ?? 0,
        //                     'qty' => 1,
        //                     'unit' => $row->unit,
        //                     'so_price' => $row->quote_price ?? 0,
        //                     'sub_total' => $row->quote_price ?? 0,
        //                     'gst_percent' => $row->gst_percent ?? 0,
        //                     'total_amount' => $row->quote_price ?? 0,
        //                     'remarks_item' => null,
        //                     'category_capacity' => $row->category_capacity,
        //                 ]);
        //             }
        //         }
        //     }

        $salesOrder->update([
            'status' => 'Approved',
        ]);

        $quotation = Quotation::findOrFail($salesOrder->quotation_id);

        // $root = $quotation;

        // while ($root && $root->parent_id) {
        //     $root = Quotation::find($root->parent_id);
        // }

        // if (! $root) {
        //     throw new \Exception('Root quotation not found');
        // }
        // Quotation::where('parent_id', $root->id)
        //     ->where('id', '!=', $salesOrder->quotation_id)
        //     ->update(['status' => 'Rejected']);

        Quotation::where('id', $salesOrder->quotation_id)
            ->update(['status' => 'Won']);
        Enquiry::where('id', $quotation->enquiry_id)
            ->update(['status' => 'Won']);

        return redirect()->route('sales-order.index')->with('success', 'Sales Order Approved successfully.');
    }

    public function getQuotations($dealer_id)
    {
        $quotations = Quotation::where('dealer_id', $dealer_id)
            ->whereIn('status', ['Revised', 'Pending'])
            ->select('id', 'quotation_no')
            ->get();

        return response()->json($quotations);
    }

    public function getSalesOrders($dealer_id)
    {
        $salesOrders = SalesOrder::where('dealer_id', $dealer_id)
            ->select('id', 'sales_order_number', 'grand_total_amount')
            ->latest()
            ->get()
            ->map(function ($so) {
                return [
                    'id' => $so->id,
                    'text' => $so->sales_order_number.' - ₹'.number_format($so->grand_total_amount, 0),
                ];
            });

        return response()->json($salesOrders);
    }

    public function getSalesOrderItems($salesOrderId)
    {
        $items = SalesOrderItems::where('so_id', $salesOrderId)
            ->select('id', 'item_name', 'type', 'qty')
            ->get();

        // Get all BOM items already added for this SO with quantities
        $bomItems = DealerBomItem::whereHas('bom', function ($query) use ($salesOrderId) {
            $query->where('sales_order_id', $salesOrderId);
        })->get();

        // Add remaining quantities to each item
        $items = $items->map(function ($item) use ($bomItems) {
            $addedQty = $bomItems->where('sales_order_item_id', $item->id)->sum('qty');
            $remainingQty = $item->qty - $addedQty;

            return [
                'id' => $item->id,
                'item_name' => $item->item_name,
                'type' => $item->type,
                'qty' => $item->qty,
                'added_qty' => $addedQty,
                'remaining_qty' => $remainingQty,
            ];
        })->values();

        return response()->json($items);
    }

    public function getItems($id)
    {
        $items = SalesOrderItems::where('so_id', $id)->get();

        return view('partials.sales_order.items_table', compact('items'))->render();
    }

    public function deleteAttachment($id)
    {
        try {

            $attachment = SalesOrdeAttachment::findOrFail($id);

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
        $salesOrder = SalesOrder::with(['items', 'quotation', 'dealer', 'enquiry'])->findOrFail($id);

        $totalAmountInWords = $this->convertToWords($salesOrder->grand_total_amount);
        $company_settings = CompanySetting::first();
        $pdf = Pdf::loadView('sales_order.PDF.so_pdf', compact('salesOrder', 'company_settings', 'totalAmountInWords'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Sales-Order.pdf');
    }

    public function convertToWords($number)
    {
        // Arrays to store number words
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

        // Function to convert numbers to words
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
                } elseif ($num < 100000) { // For Thousands
                    return numberToWords(floor($num / 1000), $words, $tens, $units).' Thousand'.($num % 1000 > 0 ? ' '.numberToWords($num % 1000, $words, $tens, $units) : '');
                } elseif ($num < 10000000) { // For Lakhs
                    return numberToWords(floor($num / 100000), $words, $tens, $units).' Lakh'.($num % 100000 > 0 ? ' '.numberToWords($num % 100000, $words, $tens, $units) : '');
                } else { // For Crores
                    return numberToWords(floor($num / 10000000), $words, $tens, $units).' Crore'.($num % 10000000 > 0 ? ' '.numberToWords($num % 10000000, $words, $tens, $units) : '');
                }
            }
        }

        // Ensure number is a valid number
        if (! is_numeric($number)) {
            return 'Invalid number';
        }

        // Split the number into whole and decimal parts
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

    public function checkSalesOrderItemsForBomCreation($salesOrderId)
    {
        try {
            // Get all items from the sales order
            $soItems = SalesOrderItems::where('so_id', $salesOrderId)->get();

            if ($soItems->isEmpty()) {
                return response()->json([
                    'available_items' => 0,
                    'message' => 'No items found in this sales order.',
                ]);
            }

            // Get all BOMs for this sales order
            $bomItemIds = DealerBom::where('sales_order_id', $salesOrderId)
                ->with('items')
                ->get()
                ->pluck('items.*.sales_order_item_id')
                ->flatten()
                ->unique()
                ->toArray();

            // Count items that haven't been added to any BOM
            $availableItemsCount = $soItems->filter(function ($item) use ($bomItemIds) {
                return ! in_array($item->id, $bomItemIds);
            })->count();

            return response()->json([
                'available_items' => $availableItemsCount,
                'total_items' => $soItems->count(),
                'added_items' => count($bomItemIds),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error checking sales order items: '.$e->getMessage(),
            ], 500);
        }
    }

    public function changeStatus(Request $request)
    {
        try {
            $request->validate([
                'sales_order_id' => 'required|exists:sales_orders,id',
                'status' => 'required|string',
            ]);

            $salesOrder = SalesOrder::findOrFail($request->sales_order_id);
            $salesOrder->update([
                'status' => $request->status,
            ]);

            return redirect()->back()->with('success', 'Sales Order status updated successfully.');
        } catch (\Exception $e) {
            \Log::error('SalesOrder Change Status Error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Failed to update Sales Order status.');
        }
    }

    public function whatsappDetails($id)
    {
        $salesOrder = SalesOrder::findOrFail($id);

        $template = WhatsAppTemplate::where('name', 'sales_order')->first();
        // dd($template);
        $message = $template->body ?? '';

        $message = str_replace(
            '[Dealer Name]',
            $salesOrder->dealer->name ?? '',
            $message
        );

        $message = str_replace(
            '[Sales Order No]',
            $salesOrder->sales_order_number ?? 'N/A',
            $message
        );

        $message = str_replace(
            '[Amount]',
            $salesOrder->grand_total_amount ?? 0,
            $message
        );
        // dd($message);

        return response()->json([

            'customer_name' => $salesOrder->dealer->name,
            'id' => $salesOrder->id,

            'mobile' => $salesOrder->dealer->mobile,

            'message' => $message,

            'pdf_url' => route(
                'sales-order.pdf',
                $salesOrder->id
            ),
        ]);
    }

    public function send_whatsapp(Request $request)
    {
        // dd($request->all());
        $request->validate([
            // 'mobile' => 'required|string',
            'message' => 'required|string',
            // 'pdf_url' => 'nullable|url',
            'dealer_sales_id' => 'required|exists:sales_orders,id',
        ]);

        try {

            // Implement your WhatsApp sending logic here using the provided mobile, message, and pdf_url
            // This could involve calling an external API or service to send the WhatsApp message

            $salesOrder = SalesOrder::where('id', $request->dealer_sales_id)->first();

            $whatsapp_setting = WhatsAppHelper::whatsapp_setting();
            if (! $whatsapp_setting) {
                return redirect()
                    ->back()
                    ->with(
                        'msg',
                        'WhatsApp API is disabled. Please enable it from settings to send campaign.'
                    );
            }
            if (! $whatsapp_setting->api_key) {
                return redirect()
                    ->back()->with('msg', 'WhatsApp API Key is missing. Please add it in settings to send campaign.');
            }
            $currentTime = now()->format('H:i:s');

            $fromTime = Carbon::parse($whatsapp_setting->from_time)->format('H:i:s');
            $toTime = Carbon::parse($whatsapp_setting->to_time)->format('H:i:s');

            if ($currentTime >= $fromTime && $currentTime <= $toTime) {

                // Allowed timing ke andar hai
                // Campaign abhi send karo

                // your send campaign code here

            } else {

                // Allowed timing ke bahar hai
                // Schedule karo

                $scheduleDateTime = now();

                // Agar current time to_time ke baad hai to kal ke from_time par schedule karo
                if ($currentTime > $toTime) {
                    $scheduleDateTime = now()->addDay();
                }

                $scheduleDateTime->setTimeFrom(
                    Carbon::parse($whatsapp_setting->from_time)
                );

                WhatsAppScheduleReminder::create([
                    'message' => $request->message,
                    'schedule_at' => $scheduleDateTime,
                    'status' => 'Scheduled',
                    'created_by' => auth()->id(),
                    'dealer_sales_id' => $request->dealer_sales_id,
                ]);

                return redirect()->back()->with(
                    'jssuccess',
                    'According to your WhatsApp Settings, the message sending time is out of range. The Sales Order Message has been scheduled for '.$scheduleDateTime->format('d-m-Y h:i A').'.'
                );
            }

            try {
                //    dd(1);
                /*
                |--------------------------------------------------------------------------
                | Dynamic Placeholder Replace
                |--------------------------------------------------------------------------
                */

                $message = $request->message;

                /*
                |--------------------------------------------------------------------------
                | Send WhatsApp Message
                |--------------------------------------------------------------------------
                */

                $pdfUrl = route(
                    'sales-order.pdf',
                    $salesOrder->id
                );

                $response = Http::asForm()->post(
                    // 'https://www.cp.bigtos.com/api/v1/sendmessage',
                    'https://www.cp.bigtos.com/api/text/v1/sendmessage',
                    [
                        'key' => $whatsapp_setting->api_key,
                        'mobileno' => $salesOrder->dealer->mobile,
                        'msg' => $message,
                        'File' => $pdfUrl,
                        // 'File' => 'https://devguptaagro.myakola.com/public/quotation-quotationPdf/4/proforma-invoice',
                        'type' => 'File',
                    ]
                );

                /*
                |--------------------------------------------------------------------------
                | Success Response
                |--------------------------------------------------------------------------
                */

                if ($response->successful()) {

                    WhatsAppSendLogs::create([

                        // 'campaign_id' => $campaign->id,

                        // 'contact_id' => $item->contact_id,
                        'dealer_sales_id' => $request->dealer_sales_id,
                        'contact_name' => $salesOrder->dealer->mobile,

                        'contact_number' => $salesOrder->dealer->mobile,

                        'message' => $message,

                        'response' => $response->body(),
                        'status' => 'delivered',
                        'created_by' => auth()->id(),
                    ]);

                    return redirect()->back()->with('success', 'WhatsApp message sent successfully.');
                } else {
                    // dd(2);

                    WhatsAppSendLogs::create([

                        'dealer_sales_id' => $request->dealer_sales_id,

                        'contact_name' => $salesOrder->dealer->mobile,

                        'contact_number' => $salesOrder->dealer->mobile,

                        'message' => $message,

                        'response' => $response->body(),
                        'status' => 'failed',
                        'created_by' => auth()->id(),
                    ]);

                    // return redirect()->back()->with('error', 'Failed to send WhatsApp message.');
                }

            } catch (\Exception $e) {
                // dd($e->getMessage());
                WhatsAppSendLogs::create([
                    'dealer_sales_id' => $request->dealer_sales_id,

                    'contact_name' => $salesOrder->dealer->mobile,
                    'contact_number' => $salesOrder->dealer->mobile,
                    'message' => $message,
                    'response' => $e->getMessage(),
                    'status' => 'failed',
                    'created_by' => auth()->id(),
                ]);
            }

            // For demonstration, we'll just return a success response
            // return response()->json([
            //     'success' => true,
            //     'message' => 'WhatsApp message sent successfully',
            // ]);
            return redirect()->back()->with('error', 'Failed to send WhatsApp message.');
        } catch (\Exception $e) {
            // dd(4);

            // return response()->json([
            //     'success' => false,
            //     'message' => 'Failed to send WhatsApp message: '.$e->getMessage(),
            // ], 500);
            return redirect()->back()->with('error', 'Failed to send WhatsApp message.');
        }
    }
}
