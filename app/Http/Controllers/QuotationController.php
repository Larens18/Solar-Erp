<?php

namespace App\Http\Controllers;

use App\Helpers\GetItemName;
use App\Helpers\WhatsAppHelper;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CompanySetting;
use App\Models\Dealer;
use App\Models\Enquiry;
use App\Models\Godown;
use App\Models\ItemMaster;
use App\Models\KitMaster;
use App\Models\Quotation;
use App\Models\QuotationAttachment;
use App\Models\QuotationItem;
use App\Models\State;
use App\Models\TermsOfDelivery;
use App\Models\TermsOfPayments;
use App\Models\Unit;
use App\Models\WhatsAppScheduleReminder;
use App\Models\WhatsAppSendLogs;
use App\Models\WhatsAppTemplate;
use App\Services\TaxonomyGenerator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class QuotationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Dealer')
            ->except(['quotationPdf']);
        // $this->middleware('permission:Tab-Dealer');
        $this->middleware('permission:Quotation-Index', ['only' => ['index']]);
        $this->middleware('permission:Quotation-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Quotation-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Quotation-View', ['only' => ['show']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = Quotation::with(['dealer', 'enquiry']);

                $timeSpan = $request->get('time_span', 'today');
                if ($timeSpan == 'today') {
                    $query->whereDate('quotation_date', now()->toDateString());
                } elseif ($timeSpan == 'yesterday') {
                    $query->whereDate('quotation_date', now()->subDay()->toDateString());
                } elseif ($timeSpan == 'week') {
                    $query->whereBetween('quotation_date', [now()->startOfWeek(), now()->endOfWeek()]);
                } elseif ($timeSpan == 'month') {
                    $query->whereBetween('quotation_date', [now()->startOfMonth(), now()->endOfMonth()]);
                }

                if ($request->has('from_date') && $request->filled('from_date')) {
                    $query->whereDate('quotation_date', '>=', $request->from_date);
                }
                if ($request->has('to_date') && $request->filled('to_date')) {
                    $query->whereDate('quotation_date', '<=', $request->to_date);
                }

                if ($request->filled('quotation_no')) {
                    $query->where('quotation_no', $request->quotation_no);
                }
                if ($request->filled('enq_no')) {
                    $query->whereHas('enquiry', function ($q) use ($request) {
                        $q->where('enq_no', $request->enq_no);
                    });
                }
                if ($request->filled('dealer_id')) {
                    $query->where('dealer_id', $request->dealer_id);
                }
                if ($request->filled('status')) {
                    $query->where('status', $request->status);
                }

                $query->whereIn('id', function ($query) {
                    $query->selectRaw("
                            CASE 
                                WHEN SUM(CASE WHEN status = 'Won' THEN 1 ELSE 0 END) > 0 
                                THEN MAX(CASE WHEN status = 'Won' THEN id END)
                                ELSE MAX(id)
                            END as id
                        ")
                        ->from('quotations')
                        ->groupBy('enquiry_id');
                })
                    ->select('quotations.*')
                    ->selectSub(function ($subQuery) {
                        $subQuery->from('quotations as q2')
                            ->selectRaw('COUNT(*)')
                            ->whereColumn('q2.enquiry_id', 'quotations.enquiry_id');
                    }, 'revision_count_calc')
                    ->orderByDesc('quotations.id');

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('dealer', function ($row) {
                        $name = $row->dealer->name ?? 'N/A';
                        $mobile = $row->dealer_mobile ?? '-';

                        return '<div class="fw-semibold">'.e($name).'</div>'.
                               '<small class="text-muted">'.e($mobile).'</small>';
                    })
                    ->addColumn('revisions', function ($row) {
                        return '<div onclick="showRevisions('.$row->enquiry_id.')" '.
                               'style="border: 1px solid #0d6efd; background-color: #f0f7ff; color: #0d6efd; width: 34px; height: 34px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; cursor: pointer; transition: 0.2s;" '.
                               'onmouseover="this.style.background=\'#e0efff\'" '.
                               'onmouseout="this.style.background=\'#f0f7ff\'">'.
                               $row->revision_count_calc.
                               '</div>';
                    })
                    ->addColumn('amount', function ($row) {
                        return number_format($row->grand_total_amount, 2);
                    })
                    ->addColumn('status', function ($row) {
                        $statusColors = [
                            'Pending' => 'warning',
                            'Revised' => 'info',
                            'Won' => 'success',
                            'Rejected' => 'danger',
                        ];
                        $color = $statusColors[$row->status] ?? 'secondary';

                        return '<span class="badge rounded-pill bg-'.$color.'-light text-'.$color.' border border-'.$color.' px-3">'.
                               e($row->status).
                               '</span>';
                    })
                    ->addColumn('action', function ($row) {
                        return view('quotation.actions', [
                            'id' => $row->id,
                            'status' => $row->status,
                        ])->render();
                    })
                    ->editColumn('quotation_no', function ($row) {
                        return '<a href="'.route('quotation.show', $row->id).'" class="fw-bold text-primary">'.e($row->quotation_no).'</a>';
                    })
                    ->editColumn('enquiry_name', function ($row) {
                        return e($row->enquiry->enquiry_name ?? 'N/A');
                    })
                    ->editColumn('enq_no', function ($row) {
                        return '<span class="fw-bold text-secondary">'.e($row->enquiry->enq_no ?? 'N/A').'</span>';
                    })
                    ->editColumn('quotation_date', function ($row) {
                        return $row->quotation_date ? Carbon::parse($row->quotation_date)->format('d-M-y') : '-';
                    })
                    ->rawColumns(['dealer', 'revisions', 'status', 'action', 'quotation_no', 'enq_no'])
                    ->make(true);
            }

            $quotations = Quotation::select('quotation_no', 'enquiry_id', 'dealer_id')->with('enquiry:id,enq_no')->orderByDesc('id')->get();
            $dealers = Dealer::select('id', 'name')->whereIn('id', Quotation::select('dealer_id'))->orderBy('name')->get();

            return view('quotation.index', compact('quotations', 'dealers'));
        } catch (\Exception $e) {
            Log::error('Quotation Index Error: '.$e->getMessage());

            if ($request->ajax()) {
                return response()->json(['error' => 'Could not load quotations.'], 500);
            }

            return view('quotation.index')->with('error', 'Could not load quotations.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($enquiryId = null)
    {
        try {

            $dealer = null;
            $enquiries = Enquiry::whereDoesntHave('quotation')
                ->orderByDesc('id')
                ->get();

            $enquiry = null;

            if ($enquiryId) {
                $enquiry = Enquiry::with('items')->findOrFail($enquiryId);
                $dealer = Dealer::where('id', $enquiry->dealer_id)->first();
            }

            // For Enquiry Items Fetch Data
            $categories = Category::orderBy('name')->get(['id', 'name']);
            $units = Unit::orderBy('name')->get(['id', 'name']);
            $sources = ['WA', 'Phone', 'Mail', 'Call', 'Walk-in'];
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

            $states = State::orderBy('gst_state_code', 'ASC')->get();

            $terms_of_payments = TermsOfPayments::all();
            $terms_of_delivery = TermsOfDelivery::all();

            return view('quotation.create', compact('dealer', 'enquiries', 'enquiry', 'sources',
                'priorities',
                'statuses',
                'categories',
                'brands',
                'items',
                'kits',
                'units',
                'godowns',
                'company_sitting',
                'states',
                'terms_of_payments',
                'terms_of_delivery',

            ));

        } catch (\Exception $e) {
            Log::error('Quotation Create Error: '.$e->getMessage());

            return back()->with('msg', 'Something went wrong');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        try {
            // DB::beginTransaction();
            // $totalPercentage = collect($request->payments)->sum('percentage');

            // if ($totalPercentage > 100) {
            //     return back()->with('msg', 'Total payment percentage cannot exceed 100%');
            // } elseif ($totalPercentage < 100) {
            //     return back()->with('msg', 'Total payment percentage must be at least 100%');
            // }

            $validated = $request->validate([
                'quotation_date' => 'required|date',
                'dealer_id' => 'nullable|exists:dealers,id',
                'enquiry_id' => 'nullable|exists:enquiries,id',
                'ship_to' => 'nullable|string|max:100',
                'payment_terms' => 'nullable|string|max:100',
                'delivery_terms' => 'nullable|string|max:100',
                'dispatch_godown' => 'nullable|string|max:100',
                'reference_no' => 'nullable|string|max:100',
                'remarks' => 'nullable|string',
                'valid_till' => 'nullable|date',
                // 'subtotal' => 'nullable|numeric|min:0',
                'tax' => 'nullable|numeric|min:0',
                'discount' => 'nullable|numeric|min:0',

                // 'rows.*.rate' => 'required|numeric|min:0',
                // 'rows.*.amount' => 'required|numeric|min:0',

                'rows' => 'required|array|min:1',
                'rows.*.type' => 'required|in:item,kit',
                'rows.*.ref_id' => 'required|integer',
                'rows.*.category_capacity' => 'nullable|string|max:100',
                'rows.*.hsn_code' => 'nullable|string',
                'rows.*.price' => 'nullable|string',
                'rows.*.qty' => 'nullable|string',
                'rows.*.unit' => 'nullable|string',
                'rows.*.quote_price' => 'nullable|string',
                'rows.*.sub_total' => 'nullable|string',
                'rows.*.total_amount' => 'nullable|string',
                'rows.*.remarks_item' => 'nullable|string',
                'rows.*.gst_percent' => 'nullable|string',
                'is_consignee' => 'nullable|string|max:255',
                'consignee_name' => 'nullable|string|max:255',
                'consignee_mobile' => 'nullable|string|max:20',
                'consignee_gst' => 'nullable|string|max:50',
                'consignee_address' => 'nullable|string',
                'consignee_pincode' => 'nullable|string|max:10',
                'consignee_city' => 'nullable|string|max:100',
                'consignee_state' => 'nullable|string|max:100',
                'consignee_state_code' => 'nullable|string|max:10',

                'buyer_name' => 'nullable|string|max:255',
                'buyer_mobile' => 'nullable|string|max:20',
                'buyer_gst' => 'nullable|string|max:50',
                'buyer_address' => 'nullable|string',
                'buyer_pincode' => 'nullable|string|max:10',
                'buyer_city' => 'nullable|string|max:100',
                'buyer_state' => 'nullable|string|max:100',
                'buyer_state_code' => 'nullable|string|max:10',
                'place_of_supply' => 'nullable|string|max:100',
                // 'remarks' => 'nullable|string|max:100',
                'payments' => 'nullable|array',
                // 'payments.*.type' => 'required|string',
                // 'payments.*.percent' => 'required|numeric|min:0|max:100',
                'payments.*.remark' => 'nullable|string',

                'attachments' => 'nullable|array',
                'attachments.*.file' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
                'attachments.*.remark' => 'nullable|string',

                // 'payment_type' => 'nullable|string|max:255',
                // 'delivery_terms' =>'nullablestring|max:255',
                // 'dispatch_godown' =>'nullablestring|max:255',
                'delivery_note' => 'nullable|string|max:255',
                'dispatch_doc_no' => 'nullable|string|max:255',
                'delivery_note_date' => 'nullable|string|max:255',
                'dispatched_through' => 'nullable|string|max:255',
                'declaration' => 'nullable|string',

                'total_sub' => 'nullable|numeric|min:0',
                'taxable_amount' => 'nullable|numeric|min:0',
                'total_gst_percent' => 'nullable|numeric|min:0',
                'gst_tax_amount' => 'nullable|numeric|min:0',
                'grand_total_amount' => 'nullable|numeric|min:0',
                'total_items' => 'nullable|numeric|min:0',
                'total_kits' => 'nullable|numeric|min:0',
                'cgst_amount' => 'nullable|numeric|min:0',
                'sgst_amount' => 'nullable|numeric|min:0',
                'igst_amount' => 'nullable|numeric|min:0',
                'cgst_cgst_percent' => 'nullable|numeric|min:0',
                'sgst_sgst_percent' => 'nullable|numeric|min:0',
                'igst_igst_percent' => 'nullable|numeric|min:0',
            ]);

            $quotation = DB::transaction(function () use ($validated) {
                $quotationNo = TaxonomyGenerator::generate(Quotation::class, 'quotation_no', 'PI');

                $quotation = Quotation::create([
                    'quotation_no' => $quotationNo,
                    'quotation_date' => $validated['quotation_date'],
                    'dealer_id' => $validated['dealer_id'],
                    'enquiry_id' => $validated['enquiry_id'] ?? null,
                    'created_by' => auth()->id(),
                    'ship_to' => $validated['ship_to'] ?? null,
                    'payment_terms' => $validated['payment_terms'] ?? null,
                    'delivery_terms' => $validated['delivery_terms'] ?? null,
                    'dispatch_godown' => $validated['dispatch_godown'] ?? null,
                    'reference_no' => $validated['reference_no'] ?? null,
                    'valid_till' => $validated['valid_till'] ?? null,
                    'is_consignee' => $validated['is_consignee'] ?? null,
                    'consignee_name' => $validated['consignee_name'] ?? null,
                    'consignee_mobile' => $validated['consignee_mobile'] ?? null,
                    'consignee_gst' => $validated['consignee_gst'] ?? null,
                    'consignee_address' => $validated['consignee_address'] ?? null,
                    'consignee_pincode' => $validated['consignee_pincode'] ?? null,
                    'consignee_city' => $validated['consignee_city'] ?? null,
                    'consignee_state' => $validated['consignee_state'] ?? null,
                    'consignee_state_code' => $validated['consignee_state_code'] ?? null,

                    'buyer_name' => $validated['buyer_name'] ?? null,
                    'buyer_mobile' => $validated['buyer_mobile'] ?? null,
                    'buyer_gst' => $validated['buyer_gst'] ?? null,
                    'buyer_address' => $validated['buyer_address'] ?? null,
                    'buyer_pincode' => $validated['buyer_pincode'] ?? null,
                    'buyer_city' => $validated['buyer_city'] ?? null,
                    'buyer_state' => $validated['buyer_state'] ?? null,
                    'buyer_state_code' => $validated['buyer_state_code'] ?? null,
                    'place_of_supply' => $validated['place_of_supply'] ?? null,

                    'delivery_note' => $validated['delivery_note'] ?? null,
                    'dispatch_doc_no' => $validated['dispatch_doc_no'] ?? null,
                    'delivery_note_date' => $validated['delivery_note_date'] ?? null,
                    'dispatched_through' => $validated['dispatched_through'] ?? null,
                    'declaration' => $validated['declaration'] ?? null,

                    'total_sub' => $validated['total_sub'] ?? 0,
                    'taxable_amount' => $validated['taxable_amount'] ?? 0,
                    'total_gst_percent' => $validated['total_gst_percent'] ?? 0,
                    'gst_tax_amount' => $validated['gst_tax_amount'] ?? 0,
                    'grand_total_amount' => $validated['grand_total_amount'] ?? 0,
                    'total_items' => $validated['total_items'] ?? 0,
                    'total_kits' => $validated['total_kits'] ?? 0,
                    'cgst_amount' => $validated['cgst_amount'] ?? 0,
                    'sgst_amount' => $validated['sgst_amount'] ?? 0,
                    'igst_amount' => $validated['igst_amount'] ?? 0,
                    'cgst_cgst_percent' => $validated['cgst_cgst_percent'] ?? 0,
                    'sgst_sgst_percent' => $validated['sgst_sgst_percent'] ?? 0,
                    'igst_igst_percent' => $validated['igst_igst_percent'] ?? 0,
                    'remarks' => $validated['remarks'] ?? null,
                ]);

                foreach ($validated['rows'] as $row) {
                    QuotationItem::create([
                        'quotation_id' => $quotation->id,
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

                Enquiry::where('id', $quotation->enquiry_id)->update(['status' => 'Quoted']);

                return $quotation;

            });

            if ($request->payments) {
                foreach ($request->payments as $payment) {
                    $quotation->payments()->create([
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
                    $filePath = 'uploads/documents/quotation/attachments/'.$fileName;

                    // Move file
                    $file->move(public_path('uploads/documents/quotation/attachments'), $fileName);

                    $fileNameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                    // Save
                    $quotation->attachments()->create([
                        'quotation_id' => $quotation->id,
                        'file_path' => $filePath,
                        'real_file_name' => $fileNameWithoutExt,
                        'remark' => $attachment['remark'] ?? null,
                    ]);
                }
            }
            // dd('rsa11');
            DB::commit();

            return redirect()->route('quotation.index')
                ->with('success', 'Quotation saved successfully.');
        } catch (\Exception $e) {
            // dd($e->getMessage());
            DB::rollBack();
            Log::error('Quotation Store Error: '.$e->getMessage());

            return back()->withInput()->with('error', 'Failed to save quotation: '.$e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Quotation $quotation)
    {
        try {
            $quotation->load(['items', 'dealer', 'enquiry', 'parent', 'revisions', 'creator']);
            $godowns = Godown::all()->keyBy('id');

            // Load the full revision family (root + all its revisions)
            $root = $quotation->parent_id
                ? Quotation::with('revisions')->find($quotation->parent_id)
                : $quotation;

            $allVersions = collect([$root])
                ->concat($root->revisions ?? collect())
                ->sortBy('revision_no');
            $enquiry = Enquiry::with('items')->findOrFail($quotation->enquiry_id);
            $dealer = Dealer::where('id', $quotation->dealer_id)->first();

            return view('quotation.show', compact('quotation', 'godowns', 'allVersions', 'enquiry', 'dealer'));
        } catch (\Exception $e) {
            Log::error('Quotation Show Error: '.$e->getMessage());

            return back()->with('error', 'Could not load quotation.');
        }
    }

    /**
     * Create a revision (clone) of an existing quotation.
     */
    public function revise(Quotation $quotation)
    {
        $dealers = Dealer::orderBy('name')->get();

        // ✅ ADD THIS
        $enquiries = Enquiry::orderBy('id', 'desc')->get();

        // $enquiry = null;
        // dd($quotation->enquiry_id);
        // if ($enquiryId) {
        $enquiry = Enquiry::with('items')->findOrFail($quotation->enquiry_id);
        // }

        // For Enquiry Items Fetch Data
        $categories = Category::orderBy('name')->get(['id', 'name']);
        $units = Unit::orderBy('name')->get(['id', 'name']);
        $sources = ['WA', 'Phone', 'Mail', 'Call', 'Walk-in'];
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
        $states = State::orderBy('gst_state_code', 'ASC')->get();

        $terms_of_payments = TermsOfPayments::all();
        $terms_of_delivery = TermsOfDelivery::all();

        return view('quotation.revise', compact('dealers', 'enquiries', 'enquiry', 'sources',
            'priorities',
            'statuses',
            'categories',
            'brands',
            'items',
            'kits',
            'units',
            'quotation',
            'godowns',
            'states',
            'terms_of_payments',
            'terms_of_delivery',
        ));
    }

    public function revise_store(Request $request, Quotation $quotation)
    {
        // dd($request->all());
        try {
            $validated = $request->validate([
                'quotation_date' => 'required|date',
                'dealer_id' => 'nullable|exists:dealers,id',
                'enquiry_id' => 'nullable|exists:enquiries,id',
                'ship_to' => 'nullable|string|max:100',
                'payment_terms' => 'nullable|string|max:100',
                'delivery_terms' => 'nullable|string|max:100',
                'dispatch_godown' => 'nullable|string|max:100',
                'reference_no' => 'nullable|string|max:100',
                'remarks' => 'nullable|string',
                'valid_till' => 'nullable|date',
                // 'subtotal' => 'nullable|numeric|min:0',
                'tax' => 'nullable|numeric|min:0',
                'discount' => 'nullable|numeric|min:0',

                // 'rows.*.rate' => 'required|numeric|min:0',
                // 'rows.*.amount' => 'required|numeric|min:0',

                'rows' => 'required|array|min:1',
                'rows.*.type' => 'required|in:item,kit',
                'rows.*.ref_id' => 'required|integer',
                'rows.*.category_capacity' => 'nullable|string|max:100',
                'rows.*.hsn_code' => 'nullable|string',
                'rows.*.price' => 'nullable|string',
                'rows.*.qty' => 'nullable|string',
                'rows.*.unit' => 'nullable|string',
                'rows.*.quote_price' => 'nullable|string',
                'rows.*.sub_total' => 'nullable|string',
                'rows.*.total_amount' => 'nullable|string',
                'rows.*.remarks_item' => 'nullable|string',
                'rows.*.gst_percent' => 'nullable|string',
                'is_consignee' => 'nullable|string|max:255',
                'consignee_name' => 'nullable|string|max:255',
                'consignee_mobile' => 'nullable|string|max:20',
                'consignee_gst' => 'nullable|string|max:50',
                'consignee_address' => 'nullable|string',
                'consignee_pincode' => 'nullable|string|max:10',
                'consignee_city' => 'nullable|string|max:100',
                'consignee_state' => 'nullable|string|max:100',
                'consignee_state_code' => 'nullable|string|max:10',

                'buyer_name' => 'nullable|string|max:255',
                'buyer_mobile' => 'nullable|string|max:20',
                'buyer_gst' => 'nullable|string|max:50',
                'buyer_address' => 'nullable|string',
                'buyer_pincode' => 'nullable|string|max:10',
                'buyer_city' => 'nullable|string|max:100',
                'buyer_state' => 'nullable|string|max:100',
                'buyer_state_code' => 'nullable|string|max:10',
                'place_of_supply' => 'nullable|string|max:100',
                'payments' => 'nullable|array',
                'payments.*.type' => 'required|string',
                'payments.*.percent' => 'required|numeric|min:0|max:100',
                'payments.*.remark' => 'nullable|string',

                'attachments' => 'nullable|array',
                'attachments.*.file' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
                'attachments.*.remark' => 'nullable|string',

                //                 'payment_terms' =>'nullablestring|max:255',
                // 'delivery_terms' =>'nullablestring|max:255',
                // 'dispatch_godown' =>'nullablestring|max:255',
                'delivery_note' => 'nullable|string|max:255',
                'dispatch_doc_no' => 'nullable|string|max:255',
                'delivery_note_date' => 'nullable|string|max:255',
                'dispatched_through' => 'nullable|string|max:255',
                'declaration' => 'nullable|string',

                'total_sub' => 'nullable|numeric|min:0',
                'taxable_amount' => 'nullable|numeric|min:0',
                'total_gst_percent' => 'nullable|numeric|min:0',
                'gst_tax_amount' => 'nullable|numeric|min:0',
                'grand_total_amount' => 'nullable|numeric|min:0',
                'total_items' => 'nullable|numeric|min:0',
                'total_kits' => 'nullable|numeric|min:0',
                'cgst_amount' => 'nullable|numeric|min:0',
                'sgst_amount' => 'nullable|numeric|min:0',
                'igst_amount' => 'nullable|numeric|min:0',
                'cgst_cgst_percent' => 'nullable|numeric|min:0',
                'sgst_sgst_percent' => 'nullable|numeric|min:0',
                'igst_igst_percent' => 'nullable|numeric|min:0',
            ]);
            // Always use the root (original) quotation to determine numbering
            $root = $quotation;

            while ($root && $root->parent_id) {
                $root = Quotation::find($root->parent_id);
            }

            if (! $root) {
                throw new \Exception('Root quotation not found');
            }

            $newRevisionNo = $root->revision_count + 1;
            $newQuotationNo = $root->quotation_no.'-R'.$newRevisionNo;

            $revision = DB::transaction(function () use ($validated, $root, $newRevisionNo, $newQuotationNo) {
                // dd($root, $newRevisionNo, $newQuotationNo);
                $revision = Quotation::create([
                    'quotation_no' => $newQuotationNo,
                    'quotation_date' => $validated['quotation_date'],
                    'dealer_id' => $validated['dealer_id'],
                    'enquiry_id' => $validated['enquiry_id'] ?? null,
                    'created_by' => auth()->id(),
                    'ship_to' => $validated['ship_to'] ?? null,
                    'payment_terms' => $validated['payment_terms'] ?? null,
                    'delivery_terms' => $validated['delivery_terms'] ?? null,
                    'dispatch_godown' => $validated['dispatch_godown'] ?? null,
                    'reference_no' => $validated['reference_no'] ?? null,
                    'valid_till' => $validated['valid_till'] ?? null,
                    'is_consignee' => $validated['is_consignee'] ?? null,
                    'consignee_name' => $validated['consignee_name'] ?? null,
                    'consignee_mobile' => $validated['consignee_mobile'] ?? null,
                    'consignee_gst' => $validated['consignee_gst'] ?? null,
                    'consignee_address' => $validated['consignee_address'] ?? null,
                    'consignee_pincode' => $validated['consignee_pincode'] ?? null,
                    'consignee_city' => $validated['consignee_city'] ?? null,
                    'consignee_state' => $validated['consignee_state'] ?? null,
                    'consignee_state_code' => $validated['consignee_state_code'] ?? null,

                    'buyer_name' => $validated['buyer_name'] ?? null,
                    'buyer_mobile' => $validated['buyer_mobile'] ?? null,
                    'buyer_gst' => $validated['buyer_gst'] ?? null,
                    'buyer_address' => $validated['buyer_address'] ?? null,
                    'buyer_pincode' => $validated['buyer_pincode'] ?? null,
                    'buyer_city' => $validated['buyer_city'] ?? null,
                    'buyer_state' => $validated['buyer_state'] ?? null,
                    'buyer_state_code' => $validated['buyer_state_code'] ?? null,
                    'place_of_supply' => $validated['place_of_supply'] ?? null,

                    'delivery_note' => $validated['delivery_note'] ?? null,
                    'dispatch_doc_no' => $validated['dispatch_doc_no'] ?? null,
                    'delivery_note_date' => $validated['delivery_note_date'] ?? null,
                    'dispatched_through' => $validated['dispatched_through'] ?? null,
                    'declaration' => $validated['declaration'] ?? null,

                    'total_sub' => $validated['total_sub'] ?? 0,
                    'taxable_amount' => $validated['taxable_amount'] ?? 0,
                    'total_gst_percent' => $validated['total_gst_percent'] ?? 0,
                    'gst_tax_amount' => $validated['gst_tax_amount'] ?? 0,
                    'grand_total_amount' => $validated['grand_total_amount'] ?? 0,
                    'total_items' => $validated['total_items'] ?? 0,
                    'total_kits' => $validated['total_kits'] ?? 0,
                    'cgst_amount' => $validated['cgst_amount'] ?? 0,
                    'sgst_amount' => $validated['sgst_amount'] ?? 0,
                    'igst_amount' => $validated['igst_amount'] ?? 0,
                    'cgst_cgst_percent' => $validated['cgst_cgst_percent'] ?? 0,
                    'sgst_sgst_percent' => $validated['sgst_sgst_percent'] ?? 0,
                    'igst_igst_percent' => $validated['igst_igst_percent'] ?? 0,
                    'status' => 'Pending',
                    'parent_id' => $root->id,
                    'revision_no' => $newRevisionNo,
                    'remarks' => $validated['remarks'] ?? null,
                ]);

                foreach ($validated['rows'] as $row) {
                    QuotationItem::create([
                        'quotation_id' => $revision->id,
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

                // Enquiry::where('id', $quotation->enquiry_id)->update(['status' => 'Quoted']);
                // Mark the root as Revised and bump its revision_count
                $root->update([
                    'revision_count' => $newRevisionNo,
                    'status' => 'Revised',
                ]);
                Quotation::where('parent_id', $root->id)
                    ->where('id', '!=', $revision->id)
                    ->update(['status' => 'Revised']);
                Quotation::where('id', $root->id)
                    // ->where('id', '!=', $revision->id)
                    ->update(['status' => 'Revised']);

                return $revision;

            });

            if ($request->payments) {
                foreach ($request->payments as $payment) {
                    $revision->payments()->create([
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
                    $filePath = 'uploads/documents/quotation/attachments/'.$fileName;

                    // Move file
                    $file->move(public_path('uploads/documents/quotation/attachments'), $fileName);

                    $fileNameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                    // Save
                    $quotation->attachments()->create([
                        'quotation_id' => $quotation->id,
                        'file_path' => $filePath,
                        'real_file_name' => $fileNameWithoutExt,
                        'remark' => $attachment['remark'] ?? null,
                    ]);
                }
            }

            return redirect()->route('quotation.show', $revision->id)
                ->with('success', 'Revision '.$newQuotationNo.' created successfully. You can now edit it.');
        } catch (\Exception $e) {
            dd($e->getMessage());
            Log::error('Quotation Revise Error: '.$e->getMessage());

            return back()->with('error', 'Failed to create revision: '.$e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Quotation $quotation)
    {
        // try {

        $dealers = Dealer::orderBy('name')->get();

        // ✅ ADD THIS
        $enquiries = Enquiry::orderBy('id', 'desc')->get();

        // $enquiry = null;
        // dd($quotation->enquiry_id);
        // if ($enquiryId) {
        $enquiry = Enquiry::with('items')->findOrFail($quotation->enquiry_id);
        // }

        // For Enquiry Items Fetch Data
        $categories = Category::orderBy('name')->get(['id', 'name']);
        $units = Unit::orderBy('name')->get(['id', 'name']);
        $sources = ['WA', 'Phone', 'Mail', 'Call', 'Walk-in'];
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
        $states = State::orderBy('gst_state_code', 'ASC')->get();

        $terms_of_payments = TermsOfPayments::all();
        $terms_of_delivery = TermsOfDelivery::all();

        return view('quotation.edit', compact('dealers', 'enquiries', 'enquiry', 'sources',
            'priorities',
            'statuses',
            'categories',
            'brands',
            'items',
            'kits',
            'units',
            'quotation',
            'godowns',
            'states',
            'terms_of_payments',
            'terms_of_delivery', ));

        // } catch (\Exception $e) {
        //     // dd($e->getMessage());
        //     Log::error('Quotation Create Error: '.$e->getMessage());

        //     return back()->with('error', 'Something went wrong');
        // }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {

            DB::beginTransaction();

            $validated = $request->validate([
                'quotation_date' => 'required|date',
                // 'dealer_id' => 'nullable|exists:dealers,id',
                // 'enquiry_id' => 'nullable|exists:enquiries,id',
                'ship_to' => 'nullable|string|max:100',
                'payment_terms' => 'nullable|string|max:100',
                'delivery_terms' => 'nullable|string|max:100',
                'dispatch_godown' => 'nullable|string|max:100',
                'reference_no' => 'nullable|string|max:100',
                'remarks' => 'nullable|string',
                'valid_till' => 'nullable|date',
                // 'subtotal' => 'nullable|numeric|min:0',
                'tax' => 'nullable|numeric|min:0',
                'discount' => 'nullable|numeric|min:0',

                // 'rows.*.rate' => 'required|numeric|min:0',
                // 'rows.*.amount' => 'required|numeric|min:0',

                'rows' => 'required|array|min:1',
                'rows.*.type' => 'required|in:item,kit',
                'rows.*.ref_id' => 'required|integer',
                'rows.*.category_capacity' => 'nullable|string|max:100',
                'rows.*.hsn_code' => 'nullable|string',
                'rows.*.price' => 'nullable|string',
                'rows.*.qty' => 'nullable|string',
                'rows.*.unit' => 'nullable|string',
                'rows.*.quote_price' => 'nullable|string',
                'rows.*.sub_total' => 'nullable|string',
                'rows.*.total_amount' => 'nullable|string',
                'rows.*.remarks_item' => 'nullable|string',
                'rows.*.gst_percent' => 'nullable|string',
                'is_consignee' => 'nullable|string|max:255',
                'consignee_name' => 'nullable|string|max:255',
                'consignee_mobile' => 'nullable|string|max:20',
                'consignee_gst' => 'nullable|string|max:50',
                'consignee_address' => 'nullable|string',
                'consignee_pincode' => 'nullable|string|max:10',
                'consignee_city' => 'nullable|string|max:100',
                'consignee_state' => 'nullable|string|max:100',
                'consignee_state_code' => 'nullable|string|max:10',

                'buyer_name' => 'nullable|string|max:255',
                'buyer_mobile' => 'nullable|string|max:20',
                'buyer_gst' => 'nullable|string|max:50',
                'buyer_address' => 'nullable|string',
                'buyer_pincode' => 'nullable|string|max:10',
                'buyer_city' => 'nullable|string|max:100',
                'buyer_state' => 'nullable|string|max:100',
                'buyer_state_code' => 'nullable|string|max:10',
                'place_of_supply' => 'nullable|string|max:100',
                'payments' => 'nullable|array',
                // 'payments.*.type' => 'required|string',
                // 'payments.*.percent' => 'required|numeric|min:0|max:100',
                'payments.*.remark' => 'nullable|string',

                'attachments' => 'nullable|array',
                'attachments.*.file' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
                'attachments.*.remark' => 'nullable|string',

                //                 'payment_terms' =>'nullablestring|max:255',
                // 'delivery_terms' =>'nullablestring|max:255',
                // 'dispatch_godown' =>'nullablestring|max:255',
                'delivery_note' => 'nullable|string|max:255',
                'dispatch_doc_no' => 'nullable|string|max:255',
                'delivery_note_date' => 'nullable|string|max:255',
                'dispatched_through' => 'nullable|string|max:255',
                'declaration' => 'nullable|string',

                'total_sub' => 'nullable|numeric|min:0',
                'taxable_amount' => 'nullable|numeric|min:0',
                'total_gst_percent' => 'nullable|numeric|min:0',
                'gst_tax_amount' => 'nullable|numeric|min:0',
                'grand_total_amount' => 'nullable|numeric|min:0',
                'total_items' => 'nullable|numeric|min:0',
                'total_kits' => 'nullable|numeric|min:0',
                'cgst_amount' => 'nullable|numeric|min:0',
                'sgst_amount' => 'nullable|numeric|min:0',
                'igst_amount' => 'nullable|numeric|min:0',
                'cgst_cgst_percent' => 'nullable|numeric|min:0',
                'sgst_sgst_percent' => 'nullable|numeric|min:0',
                'igst_igst_percent' => 'nullable|numeric|min:0',
            ]);

            // Find quotation
            $quotation = Quotation::findOrFail($id);

            // 👉 If you don't want to change quotation_no, remove this
            // $quotationNo = $quotation->quotation_no;

            // Update main quotation
            $quotation->update([
                'quotation_date' => $validated['quotation_date'],
                // 'dealer_id' => $validated['dealer_id'],
                // 'enquiry_id' => $validated['enquiry_id'] ?? null,
                'ship_to' => $validated['ship_to'] ?? null,
                'payment_terms' => $validated['payment_terms'] ?? null,
                'delivery_terms' => $validated['delivery_terms'] ?? null,
                'dispatch_godown' => $validated['dispatch_godown'] ?? null,
                'reference_no' => $validated['reference_no'] ?? null,
                'valid_till' => $validated['valid_till'] ?? null,
                'is_consignee' => $validated['is_consignee'] ?? null,
                'consignee_name' => $validated['consignee_name'] ?? null,
                'consignee_mobile' => $validated['consignee_mobile'] ?? null,
                'consignee_gst' => $validated['consignee_gst'] ?? null,
                'consignee_address' => $validated['consignee_address'] ?? null,
                'consignee_pincode' => $validated['consignee_pincode'] ?? null,
                'consignee_city' => $validated['consignee_city'] ?? null,
                'consignee_state' => $validated['consignee_state'] ?? null,
                'consignee_state_code' => $validated['consignee_state_code'] ?? null,

                'buyer_name' => $validated['buyer_name'] ?? null,
                'buyer_mobile' => $validated['buyer_mobile'] ?? null,
                'buyer_gst' => $validated['buyer_gst'] ?? null,
                'buyer_address' => $validated['buyer_address'] ?? null,
                'buyer_pincode' => $validated['buyer_pincode'] ?? null,
                'buyer_city' => $validated['buyer_city'] ?? null,
                'buyer_state' => $validated['buyer_state'] ?? null,
                'buyer_state_code' => $validated['buyer_state_code'] ?? null,
                'place_of_supply' => $validated['place_of_supply'] ?? null,

                'delivery_note' => $validated['delivery_note'] ?? null,
                'dispatch_doc_no' => $validated['dispatch_doc_no'] ?? null,
                'delivery_note_date' => $validated['delivery_note_date'] ?? null,
                'dispatched_through' => $validated['dispatched_through'] ?? null,
                'declaration' => $validated['declaration'] ?? null,

                'total_sub' => $validated['total_sub'] ?? 0,
                'taxable_amount' => $validated['taxable_amount'] ?? 0,
                'total_gst_percent' => $validated['total_gst_percent'] ?? 0,
                'gst_tax_amount' => $validated['gst_tax_amount'] ?? 0,
                'grand_total_amount' => $validated['grand_total_amount'] ?? 0,
                'total_items' => $validated['total_items'] ?? 0,
                'total_kits' => $validated['total_kits'] ?? 0,
                'cgst_amount' => $validated['cgst_amount'] ?? 0,
                'sgst_amount' => $validated['sgst_amount'] ?? 0,
                'igst_amount' => $validated['igst_amount'] ?? 0,
                'cgst_cgst_percent' => $validated['cgst_cgst_percent'] ?? 0,
                'sgst_sgst_percent' => $validated['sgst_sgst_percent'] ?? 0,
                'igst_igst_percent' => $validated['igst_igst_percent'] ?? 0,
                'remarks' => $validated['remarks'] ?? null,
            ]);

            // Delete old items
            $quotation->items()->delete(); // assuming relationship

            // Insert new items
            foreach ($validated['rows'] as $row) {
                QuotationItem::create([
                    'quotation_id' => $quotation->id,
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

            $quotation->payments()->delete(); // assuming relationship

            if ($request->payments) {
                foreach ($request->payments as $payment) {
                    $quotation->payments()->create([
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
                    $filePath = 'uploads/documents/quotation/attachments/'.$fileName;

                    // Move file
                    $file->move(public_path('uploads/documents/quotation/attachments'), $fileName);

                    $fileNameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                    // Save
                    $quotation->attachments()->create([
                        'quotation_id' => $quotation->id,
                        'file_path' => $filePath,
                        'real_file_name' => $fileNameWithoutExt,
                        'remark' => $attachment['remark'] ?? null,
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('quotation.index')
                ->with('success', 'Quotation updated successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Quotation Update Error: '.$e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Failed to update quotation: '.$e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quotation $quotation)
    {
        //
    }

    public function getRevisions($enquiry_id)
    {
        $root = Quotation::where('enquiry_id', $enquiry_id)
            ->whereNull('parent_id')
            ->first();

        if (! $root) {
            return response()->json([]);
        }

        $data = Quotation::with(['dealer', 'enquiry'])
            ->where('parent_id', $root->id)
            ->orWhere('id', $root->id)
            ->orderBy('revision_no')
            ->get();

        return response()->json($data);
    }

    public function getQuotationEditData($id)
    {
        try {
            $quotation = Quotation::with(['items'])->where('id', $id)->latest()->firstOrFail();
            $items = $quotation->items;

            return response()->json([
                'enquiry' => $quotation,
                'items' => $items,
            ]);
        } catch (\Exception $e) {
            Log::error('Quotation Edit Data Error: '.$e->getMessage());

            return response()->json(['error' => 'Quotation not found'], 404);
        }
    }

    public function quotationPdf($id)
    {
        $quotation = Quotation::with(['items', 'payments', 'attachments'])->findOrFail($id);

        $totalAmountInWords = $this->convertToWords($quotation->grand_total_amount);
        $company_settings = CompanySetting::first();
        $pdf = Pdf::loadView('quotation.PDF.pi_pdf', compact('quotation', 'company_settings', 'totalAmountInWords'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Proforma-Invoice.pdf');
    }

    public function convert($id)
    {
        // $quotation = Quotation::findOrFail($id);

        // $root = $quotation;

        // while ($root && $root->parent_id) {
        //     $root = Quotation::find($root->parent_id);
        // }

        // if (! $root) {
        //     throw new \Exception('Root quotation not found');
        // }
        // Quotation::where('parent_id', $root->id)
        //     ->where('id', '!=', $id)
        //     ->update(['status' => 'Rejected']);

        Quotation::where('id', $id)
            ->update(['status' => 'Rejected']);

        return redirect()->back()
            ->with('success', 'Quotation converted Successfully.');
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

    public function deleteAttachment($id)
    {
        try {

            $attachment = QuotationAttachment::findOrFail($id);

            // delete physical file
            if ($attachment->file_path && file_exists(public_path($attachment->file_path))) {
                unlink(public_path($attachment->file_path));
            }

            // delete database row
            $attachment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Attachment deleted successfully',
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function whatsappDetails($id)
    {
        $quotation = Quotation::findOrFail($id);

        $template = WhatsAppTemplate::where('name', 'quotation')->first();
        // dd($template);
        $message = $template->body ?? '';

        $message = str_replace(
            '[Dealer Name]',
            $quotation->dealer->name ?? '',
            $message
        );

        $message = str_replace(
            '[Quotation No]',
            $quotation->quotation_no ?? 'N/A',
            $message
        );

        $message = str_replace(
            '[Amount]',
            $quotation->grand_total_amount ?? 0,
            $message
        );
        // dd($message);

        return response()->json([

            'customer_name' => $quotation->dealer->name,
            'id' => $quotation->id,

            'mobile' => $quotation->dealer->mobile,

            'message' => $message,

            'pdf_url' => route(
                'quotation.pdf',
                $quotation->id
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
            'quotation_id' => 'required|exists:quotations,id',
        ]);

        try {

            // Implement your WhatsApp sending logic here using the provided mobile, message, and pdf_url
            // This could involve calling an external API or service to send the WhatsApp message

            $quotation = Quotation::where('id', $request->quotation_id)->first();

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
                    'dealer_quotation_id' => $request->quotation_id,
                ]);

                return redirect()->back()->with(
                    'jssuccess',
                    'According to your WhatsApp Settings, the message sending time is out of range. The campaign has been scheduled for '.$scheduleDateTime->format('d-m-Y h:i A').'.'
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
                    'quotation.pdf',
                    $quotation->id
                );

                $response = Http::asForm()->post(
                    'https://www.cp.bigtos.com/api/v1/sendmessage',
                    [
                        'key' => $whatsapp_setting->api_key,
                        'mobileno' => $quotation->dealer->mobile,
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
                        'dealer_sales_id' => $request->quotation_id,
                        'contact_name' => $quotation->dealer->mobile,

                        'contact_number' => $quotation->dealer->mobile,

                        'message' => $message,

                        'response' => $response->body(),
                        'status' => 'delivered',
                        'created_by' => auth()->id(),
                    ]);

                    return redirect()->back()->with('success', 'WhatsApp message sent successfully.');
                } else {
                    // dd(2);

                    WhatsAppSendLogs::create([

                        'dealer_sales_id' => $request->quotation_id,

                        'contact_name' => $quotation->dealer->mobile,

                        'contact_number' => $quotation->dealer->mobile,

                        'message' => $message,

                        'response' => $response->body(),
                        'status' => 'failed',
                        'created_by' => auth()->id(),
                    ]);
                }

            } catch (\Exception $e) {
                // dd(3);
                WhatsAppSendLogs::create([
                    'dealer_sales_id' => $request->quotation_id,

                    'contact_name' => $quotation->dealer->mobile,
                    'contact_number' => $quotation->dealer->mobile,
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
