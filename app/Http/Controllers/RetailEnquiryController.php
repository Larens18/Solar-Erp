<?php

namespace App\Http\Controllers;

use App\Exports\EnquiryExport;
use App\Helpers\GetItemName;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Dealer;
use App\Models\EnquiryAttachment;
use App\Models\EnquiryFollowup;
use App\Models\ItemMaster;
use App\Models\KitMaster;
// use App\Helpers\GetItemName;
use App\Models\NewLeadSourceMaster;
use App\Models\RetailContact;
use App\Models\RetailEnquiry;
use App\Models\RetailEnquiryAttachment;
use App\Models\RetailEnquiryItem;
use App\Models\State;
use App\Models\Unit;
use App\Models\User;
use App\Services\TaxonomyGenerator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class RetailEnquiryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Dealer');
        $this->middleware('permission:Retail-Enquiry-Index', ['only' => ['index']]);
        $this->middleware('permission:Retail-Enquiry-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Retail-Enquiry-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Retail-Enquiry-View', ['only' => ['show']]);
    }

    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = RetailEnquiry::with(['contact', 'rm', 'items']);

                $timeSpan = $request->get('time_span', 'today');
                if ($timeSpan == 'today') {
                    $query->whereDate('enq_date', now()->toDateString());
                } elseif ($timeSpan == 'yesterday') {
                    $query->whereDate('enq_date', now()->subDay()->toDateString());
                } elseif ($timeSpan == 'week') {
                    $query->whereBetween('enq_date', [now()->startOfWeek(), now()]);
                } elseif ($timeSpan == 'month') {
                    $query->whereBetween('enq_date', [now()->startOfMonth(), now()]);
                }

                if ($request->has('from_date') && $request->filled('from_date')) {
                    $query->whereDate('enq_date', '>=', $request->from_date);
                }
                if ($request->has('to_date') && $request->filled('to_date')) {
                    $query->whereDate('enq_date', '<=', $request->to_date);
                }

                if ($request->filled('enq_no')) {
                    $query->where('enq_no', $request->enq_no);
                }
                if ($request->filled('enquiry_name')) {
                    $query->where('enquiry_name', $request->enquiry_name);
                }
                if ($request->filled('contact_id')) {
                    $query->where('contact_id', $request->contact_id);

                }
                if ($request->filled('status')) {
                    $query->where('status', $request->status);
                }

                $query->orderByDesc('id');

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('contact', function ($row) {
                        $name = $row->contact_name ?? 'N/A';
                        $mobile = $row->contact_mobile ?? '-';

                        return '<div class="fw-semibold">'.e($name).'</div>'.
                               '<small class="text-muted">'.e($mobile).'</small>';
                    })
                    ->addColumn('total_items', function ($row) {
                        return '<span class="badge border-primary border text-primary open-items-modal" style="cursor:pointer" data-id="'.$row->id.'">'.
                               $row->items->count().
                               '</span>';
                    })
                    ->addColumn('amount', function ($row) {
                        return number_format($row->grand_total_amount, 2);
                    })
                    ->addColumn('status', function ($row) {
                        $statusColors = [
                            'New' => 'primary',
                            'Quoted' => 'warning',
                            'Follow-up' => 'info',
                            'Won' => 'success',
                            'Lost' => 'danger',
                            'Deferred' => 'secondary',
                        ];
                        $color = $statusColors[$row->status] ?? 'secondary';

                        return '<span class="badge rounded-pill bg-'.$color.'-light text-'.$color.' border border-'.$color.'">'.
                               e($row->status).
                               '</span>';
                    })
                    ->addColumn('created_by', function ($row) {
                        $first = $row->rm->first_name ?? 'N/A';
                        $last = $row->rm->last_name ?? '';

                        return e(trim($first.' '.$last));
                    })
                    ->addColumn('action', function ($row) {
                        return view('retail.enquiry.actions', [
                            'id' => $row->id,
                            'status' => $row->status,
                        ])->render();
                    })
                    ->editColumn('enq_no', function ($row) {
                        return '<a href="'.route('retail.enquiry.show', $row->id).'" class="fw-bold text-primary">'.e($row->enq_no).'</a>';
                    })
                    ->editColumn('enq_date', function ($row) {
                        return $row->enq_date ? Carbon::parse($row->enq_date)->format('d-M-y') : '-';
                    })
                    ->rawColumns(['contact', 'total_items', 'status', 'action', 'enq_no'])
                    ->make(true);
            }

            $enquiries = RetailEnquiry::select('enq_no', 'enquiry_name', 'contact_id')->orderByDesc('id')->get();
            $contacts = RetailContact::select('id', 'first_name', 'last_name')->orderBy('first_name')->get();

            return view('retail.enquiry.index', compact('enquiries', 'contacts'));
        } catch (\Exception $e) {
            Log::error('Enquiry Index Error: '.$e->getMessage());

            if ($request->ajax()) {
                return response()->json(['error' => 'Could not load enquiries.'], 500);
            }

            return view('retail.enquiry.index')->with('error', 'Could not load enquiries.');
        }
    }

    public function create()
    {
        try {
            $contacts = RetailContact::where('status', 'active')
                ->orderBy('first_name')
                ->get(['id', 'first_name', 'last_name', 'phone', 'email', 'state', 'address_line_1']);
            $states = State::orderBy('gst_state_code', 'ASC')->get();

            $categories = Category::orderBy('name')->get(['id', 'name']);
            $units = Unit::orderBy('name')->get(['id', 'name']);
            $sources = NewLeadSourceMaster::where('status', 'Active')->pluck('source_name')->toArray();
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
            $user = User::with('roles')
                ->get()
                ->map(function ($u) {
                    $roles = $u->roles->pluck('name')->toArray();
                    $isDealer = $u->user_type === 'dealer' || in_array('Dealer', $roles);
                    $roleStr = $isDealer ? 'Dealer' : implode(', ', $roles);

                    return [
                        'id' => $u->id,
                        'name' => $u->name,
                        'roles' => $roles,
                        'is_dealer' => $isDealer,
                        'display_name' => $u->name.($roleStr ? " ({$roleStr})" : ''),
                    ];
                });

            // dd($units->toArray());
            return view('retail.enquiry.create', compact(
                'contacts',
                'sources',
                'priorities',
                'statuses',
                'categories',
                'brands',
                'items',
                'kits',
                'units',
                'user',
                'states',
            ));
        } catch (\Exception $e) {
            dd($e->getMessage());
            Log::error('Enquiry Create Error: '.$e->getMessage());

            return redirect()->route('retail.enquiry.index')->with('error', 'Could not load form.');
        }
    }

    public function store(Request $request)
    {
        // dd($request);
        try {
            $request->validate([
                'rows.*.type' => 'nullable|in:item,kit',
                'enquiry_description' => 'nullable|string',
            ]);

            $rows = $request->input('rows', []);

            // ✅ Check rows
            $hasRows = collect($rows)->contains(function ($row) {
                return ! empty($row['type']);
            });

            // ✅ Clean description (Summernote fix)
            $desc = trim(strip_tags($request->enquiry_description));
            $hasDescription = $desc !== '';

            // ❌ ONLY both NULL → error
            if (! $hasRows && ! $hasDescription) {
                return back()->with('msg', 'Either enquiry description or at least one row is required.')
                    ->withInput();
            }

            $validated = $request->validate([
                'contact_id' => 'required|exists:retail_contacts,id',
                'contact_mobile' => 'nullable|string|max:20',
                'contact_email' => 'nullable|email|max:100',
                'contact_state' => 'nullable|string|max:50',
                'enquiry_created_by' => 'nullable|string|max:50',
                'source' => 'required|string',
                'enq_date' => 'required|date',
                'priority' => 'nullable|in:High,Medium,Low',
                'remarks' => 'nullable|string',
                'net_amount' => 'nullable|numeric|min:0',

                'rows.*.type' => 'nullable|in:item,kit',
                'rows.*.ref_id' => 'nullable|integer',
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

            // dd("ROHIT");
            DB::transaction(function () use ($request, $validated) {

                $enq_no = TaxonomyGenerator::generate(RetailEnquiry::class, 'enq_no', 'RTLENQ');

                $contact = RetailContact::findOrFail($validated['contact_id']);

                $enquiry = RetailEnquiry::create([
                    'enq_no' => $enq_no,
                    'contact_id' => $validated['contact_id'],
                    'contact_name' => $contact->full_name,
                    'contact_mobile' => $validated['contact_mobile'] ?? $contact->phone,
                    'contact_email' => $validated['contact_email'] ?? $contact->email,
                    'contact_state' => $validated['contact_state'] ?? $contact->state,
                    'enquiry_created_by' => $validated['enquiry_created_by'] ?? null,
                    'user_id' => Auth::id(),
                    'source' => $validated['source'],
                    'enq_date' => $validated['enq_date'],
                    'priority' => $validated['priority'] ?? null,
                    'status' => 'New',
                    'remarks' => $validated['remarks'] ?? null,
                    'net_amount' => $validated['net_amount'] ?? null,
                    'enquiry_name' => $request->input('enquiry_name') ?? null,
                    'enquiry_description' => $request->input('enquiry_description') ?? null,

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
                ]);

                //  dd($enq_no);
                // 🔥 SAVE ITEMS
                if (! empty($validated['rows'])) {
                    foreach ($validated['rows'] as $row) {

                        RetailEnquiryItem::create([
                            'enquiry_id' => $enquiry->id,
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
                            'status' => 'New', // ✅ ALWAYS NEW
                            'item_name' => GetItemName::getitemname(
                                $row['ref_id'],
                                $row['type']
                            ),
                        ]);
                    }
                }
                if ($request->has('attachments') && is_array($request->attachments)) {
                    foreach ($request->attachments as $key => $attachment) {

                        if ($request->hasFile("attachments.$key.file")) {

                            $file = $request->file("attachments.$key.file");

                            $fileName = time().'_'.$file->getClientOriginalName();
                            $filePath = 'uploads/documents/retailenquiry/attachments/'.$fileName;

                            // Move file
                            $file->move(public_path('uploads/documents/retailenquiry/attachments'), $fileName);

                            $fileNameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                            // Save
                            $enquiry->attachments()->create([
                                'enquiry_id' => $enquiry->id,
                                'file_path' => $filePath,
                                'real_file_name' => $fileNameWithoutExt,
                                'remark' => $attachment['remark'] ?? null,
                            ]);
                        }
                    }
                }
            });

            return redirect()->route('retail.enquiry.index')->with('success', 'Enquiry created successfully.');

        } catch (\Exception $e) {
            dd($e->getMessage());
            Log::error('Enquiry Store Error: '.$e->getMessage());

            return back()->with('error', 'Failed to create enquiry.')->withInput();
        }
    }

    public function show(RetailEnquiry $enquiry)
    {
        try {
            $enquiry->load(['contact', 'rm', 'items', 'followups.followedBy']);
            $attachments = RetailEnquiryAttachment::where('enquiry_id', $enquiry->id)->get();

            return view('retail.enquiry.show', compact('enquiry', 'attachments'));
        } catch (\Exception $e) {
            Log::error('Enquiry Show Error: '.$e->getMessage());

            return redirect()->route('retail.enquiry.index')->with('error', 'Could not load enquiry.');
        }
    }

    public function storeFollowup(Request $request, RetailEnquiry $enquiry)
    {
        try {
            $validated = $request->validate([
                'followup_date' => 'required|date',
                'next_followup_date' => 'nullable|date|after_or_equal:followup_date',
                'remarks' => 'nullable|string|max:1000',
            ]);

            EnquiryFollowup::create([
                'enquiry_id' => $enquiry->id,
                'followup_date' => $validated['followup_date'],
                'next_followup_date' => $validated['next_followup_date'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'added_by' => Auth::id(),
            ]);

            $enquiry->update([
                'last_followup_date' => $validated['followup_date'],
                'next_followup_date' => $validated['next_followup_date'] ?? $enquiry->next_followup_date,
                'status' => 'Follow-up',
            ]);

            return back()->with('success', 'Follow-up recorded successfully.');
        } catch (\Exception $e) {
            Log::error('Enquiry Followup Error: '.$e->getMessage());

            return back()->with('error', 'Failed to save follow-up.');
        }
    }

    public function edit(RetailEnquiry $enquiry)
    {
        try {
            $enquiry->load(['items']);

            $contacts = RetailContact::where('status', 'active')
                ->orderBy('first_name')
                ->get(['id', 'first_name', 'last_name', 'phone', 'email', 'state', 'address_line_1']);
            $contactsJson = $contacts->keyBy('id')->map(fn ($c) => [
                'phone' => $c->phone,
                'email' => $c->email,
                'state' => $c->state,
                'full_name' => $c->full_name,
            ]);
            $states = State::orderBy('gst_state_code', 'ASC')->get();
            $sources = NewLeadSourceMaster::where('status', 'Active')->pluck('source_name')->toArray();
            $priorities = ['High', 'Medium', 'Low'];
            $statuses = ['New', 'Follow-up', 'Quoted', 'Won', 'Lost', 'Deferred'];
            $categories = Category::orderBy('name')->get(['id', 'name']);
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

            $units = Unit::orderBy('name')->get(['id', 'name']);
            $user = User::with('roles')
                ->get()
                ->map(function ($u) {
                    $roles = $u->roles->pluck('name')->toArray();
                    $isDealer = $u->user_type === 'dealer' || in_array('Dealer', $roles);
                    $roleStr = $isDealer ? 'Dealer' : implode(', ', $roles);

                    return [
                        'id' => $u->id,
                        'name' => $u->name,
                        'roles' => $roles,
                        'is_dealer' => $isDealer,
                        'display_name' => $u->name.($roleStr ? " ({$roleStr})" : ''),
                    ];
                });
            $attachments = RetailEnquiryAttachment::where('enquiry_id', $enquiry->id)->get();

            // dd($enquiry);
            return view('retail.enquiry.edit', compact(
                'enquiry',
                'contacts',
                'contactsJson',
                'sources',
                'priorities',
                'statuses',
                'categories',
                'brands',
                'items',
                'kits',
                'units',
                'user',
                'attachments',
                'states',
            ));
        } catch (\Exception $e) {
            dd($e->getMessage());
            Log::error('Enquiry Edit Error: '.$e->getMessage());

            return redirect()->route('retail.enquiry.index')->with('error', 'Could not load form.');
        }
    }

    public function update(Request $request, RetailEnquiry $enquiry)
    {
        // dd($request->all());
        $request->validate([
            'rows.*.type' => 'nullable|in:item,kit',
            'enquiry_description' => 'nullable|string',
        ]);

        $rows = $request->input('rows', []);

        // ✅ Check rows
        $hasRows = collect($rows)->contains(function ($row) {
            return ! empty($row['type']);
        });
        // dd($rows);
        // ✅ Clean description (Summernote fix)
        $desc = trim(strip_tags($request->enquiry_description));
        $hasDescription = $desc !== '';

        // ❌ ONLY both NULL → error
        if (! $hasRows && ! $hasDescription) {
            return back()->with('msg', 'Either enquiry description or at least one row is required.')
                ->withInput();
        }
        // dd($request->all());
        try {
            $validated = $request->validate([
                'contact_id' => 'required|exists:retail_contacts,id',
                'contact_mobile' => 'nullable|string|max:20',
                'contact_email' => 'nullable|email|max:100',
                'contact_state' => 'nullable|string|max:50',
                'source' => 'required|string',
                'enq_date' => 'required|date',
                'priority' => 'nullable|in:High,Medium,Low',
                'status' => 'nullable|in:New,Follow-up,Quoted,Won,Lost,Deferred',
                'remarks' => 'nullable|string',
                'enquiry_created_by' => 'nullable|string|max:50',
                'net_amount' => 'nullable|numeric|min:0',
                'enquiry_description' => 'nullable|string',
                // 'last_followup_date' => 'nullable|date',
                // 'next_followup_date' => 'nullable|date',
                'items' => 'nullable|array',
                'items.*.item_master_id' => 'nullable|exists:item_masters,id',
                'items.*.item_name' => 'nullable:items|string',
                'items.*.category_id' => 'nullable|exists:categories,id',
                'items.*.brand_id' => 'nullable|exists:brands,id',
                'items.*.qty' => 'nullable:items|numeric|min:0.01',
                'items.*.unit' => 'nullable|string',
                'items.*.enquiry_price' => 'nullable|numeric|min:0',
                'items.*.remark' => 'nullable|string',
                'kits' => 'nullable|array',
                'kits.*.kit_id' => 'nullable|exists:kit_masters,id',
                'kits.*.kit_name' => 'nullable:kits|string',
                'kits.*.capacity' => 'nullable|string',
                'kits.*.kit_price' => 'nullable|numeric',
                'kits.*.no_of_sets' => 'nullable:kits|integer|min:1',
                'kits.*.enquiry_price' => 'nullable|numeric|min:0',
                'kits.*.remark' => 'nullable|string',
                'kits.*.hsn_code' => 'nullable|string',

                'total_sub' => 'nullable|string',
                'taxable_amount' => 'nullable|string',
                'total_gst_percent' => 'nullable|string',
                'gst_tax_amount' => 'nullable|string',
                'grand_total_amount' => 'nullable|string',
                'total_items' => 'nullable|string',
                'total_kits' => 'nullable|string',
                'cgst_amount' => 'nullable|string',
                'sgst_amount' => 'nullable|string',
                'igst_amount' => 'nullable|string',
                'cgst_cgst_percent' => 'nullable|string',
                'sgst_sgst_percent' => 'nullable|string',
                'igst_igst_percent' => 'nullable|string',

            ]);

            $itemCount = count($request->input('items', []));
            $kitCount = count($request->input('kits', []));
            // if ($itemCount === 0 && $kitCount === 0) {
            //     return back()->withInput()->with('error', 'Please add at least one Item or Kit.');
            // }
            $data_rows = $request->input('rows', []);

            DB::transaction(function () use ($request, $validated, $enquiry, $data_rows) {
                $contact = RetailContact::findOrFail($validated['contact_id']);

                $enquiry->update([
                    'contact_id' => $validated['contact_id'],
                    'contact_name' => $contact->full_name,
                    'contact_mobile' => $validated['contact_mobile'] ?? $contact->phone,
                    'contact_email' => $validated['contact_email'] ?? $contact->email,
                    'contact_state' => $validated['contact_state'] ?? $contact->state,
                    'source' => $validated['source'],
                    'enq_date' => $validated['enq_date'],
                    'priority' => $validated['priority'] ?? null,
                    'status' => $validated['status'] ?? 'New',
                    'remarks' => $validated['remarks'] ?? null,
                    'enquiry_description' => $validated['enquiry_description'] ?? null,
                    'net_amount' => $validated['net_amount'] ?? null,
                    'enquiry_created_by' => $validated['enquiry_created_by'] ?? null,

                    'total_sub' => $validated['total_sub'] ?? null,
                    'taxable_amount' => $validated['taxable_amount'] ?? null,
                    'total_gst_percent' => $validated['total_gst_percent'] ?? null,
                    'gst_tax_amount' => $validated['gst_tax_amount'] ?? null,
                    'grand_total_amount' => $validated['grand_total_amount'] ?? null,

                    'total_items' => $validated['total_items'] ?? null,
                    'total_kits' => $validated['total_kits'] ?? null,
                    'cgst_amount' => $validated['cgst_amount'] ?? null,
                    'sgst_amount' => $validated['sgst_amount'] ?? null,
                    'igst_amount' => $validated['igst_amount'] ?? null,
                    'cgst_cgst_percent' => $validated['cgst_cgst_percent'] ?? null,
                    'sgst_sgst_percent' => $validated['sgst_sgst_percent'] ?? null,
                    'igst_igst_percent' => $validated['igst_igst_percent'] ?? null,

                ]);

                $enquiry->items()->delete();
                // dd($data_rows);

                if (! empty($data_rows)) {
                    // dd('trst');
                    foreach ($data_rows as $row) {

                        RetailEnquiryItem::create([
                            'enquiry_id' => $enquiry->id,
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
                            'status' => 'New', // ✅ ALWAYS NEW
                            'item_name' => GetItemName::getitemname(
                                $row['ref_id'],
                                $row['type']
                            ),
                        ]);
                    }
                }

                // Delete removed attachments
                if ($request->has('deleted_attachments')) {
                    foreach ($request->deleted_attachments as $delId) {
                        $delAttachment = RetailEnquiryAttachment::find($delId);
                        if ($delAttachment) {
                            if ($delAttachment->file_path && file_exists(public_path($delAttachment->file_path))) {
                                unlink(public_path($delAttachment->file_path));
                            }
                            $delAttachment->delete();
                        }
                    }
                }

                if ($request->has('attachments') && is_array($request->attachments)) {
                    foreach ($request->attachments as $key => $attachment) {

                        if ($request->hasFile("attachments.$key.file")) {

                            $file = $request->file("attachments.$key.file");

                            $fileName = time().'_'.$file->getClientOriginalName();
                            $filePath = 'uploads/documents/retailenquiry/attachments/'.$fileName;

                            // Move file
                            $file->move(public_path('uploads/documents/retailenquiry/attachments'), $fileName);

                            $fileNameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                            // Save
                            $enquiry->attachments()->create([
                                'enquiry_id' => $enquiry->id,
                                'file_path' => $filePath,
                                'real_file_name' => $fileNameWithoutExt,
                                'remark' => $attachment['remark'] ?? null,
                            ]);
                        } elseif (isset($attachment['id'])) {
                            $existingAttach = RetailEnquiryAttachment::find($attachment['id']);
                            if ($existingAttach) {
                                $existingAttach->update([
                                    'remark' => $attachment['remark'] ?? null,
                                ]);
                            }
                        }
                    }
                }

            });

            return redirect()->route('retail.enquiry.index')->with('success', 'Enquiry updated successfully.');
        } catch (\Exception $e) {
            dd($e->getMessage());
            Log::error('Enquiry Update Error: '.$e->getMessage());

            return back()->with('error', 'Failed to update enquiry.')->withInput();
        }
    }

    public function destroy(Request $request, RetailEnquiry $enquiry)
    {
        //    dd($request);

        try {

            $enquiry->update([

                'status' => 'Lost',

                'close_remarks' => $request->close_remarks,

                'close_date' => $request->close_date,

            ]);

            return back()->with(
                'success',
                'Enquiry Closed Successfully.'
            );

        } catch (\Exception $e) {

            Log::error(
                'Enquiry Close Error: '.$e->getMessage()
            );

            return back()->with(
                'error',
                'Failed to close enquiry.'
            );
        }
    }

    public function restore($id)
    {
        try {
            $enquiry = RetailEnquiry::withTrashed()->findOrFail($id);
            $enquiry->restore();

            return back()->with('success', 'Enquiry restored successfully.');
        } catch (\Exception $e) {
            Log::error('Enquiry Restore Error: '.$e->getMessage());

            return back()->with('error', 'Failed to restore enquiry.');
        }
    }

    public function getItemsList()
    {
        try {
            $items = ItemMaster::with(['category', 'unit'])
                ->where('status', 'active')
                ->orderBy('name')
                ->get()
                ->map(fn ($i) => [
                    'id' => $i->id,
                    'name' => $i->name,
                    'category' => $i->category?->name ?? '',
                    'unit' => $i->unit?->name ?? '',
                ]);

            return response()->json($items);
        } catch (\Exception $e) {
            Log::error('Get Items List Error: '.$e->getMessage());

            return response()->json([], 500);
        }
    }

    public function getKitsList()
    {
        try {
            $kits = KitMaster::orderBy('kit_name')
                ->get(['id', 'kit_name', 'capacity', 'kit_price'])
                ->map(fn ($k) => [
                    'id' => $k->id,
                    'kit_name' => $k->kit_name,
                    'capacity' => $k->capacity,
                    'kit_price' => $k->kit_price,
                ]);

            return response()->json($kits);
        } catch (\Exception $e) {
            Log::error('Get Kits List Error: '.$e->getMessage());

            return response()->json([], 500);
        }
    }

    public function getDealer($id)
    {
        try {
            $dealer = Dealer::withTrashed()->findOrFail($id, ['id', 'mobile', 'email', 'state', 'city']);

            return response()->json($dealer);
        } catch (\Exception $e) {
            Log::error('Dealer Restore Error: '.$e->getMessage());

            return response()->json([], 500);
        }
    }

    public function getEnquiry($id)
    {
        $enquiry = RetailEnquiry::with('contact')->findOrFail($id);

        return response()->json([
            'enquiry' => $enquiry,
            'contact' => $enquiry->contact,
        ]);
    }

    public function getEnquiryFullData($id)
    {
        $enquiry = RetailEnquiry::with('items')->findOrFail($id);

        $enquiryitems = RetailEnquiryItem::where('enquiry_id', $id)->get();

        foreach ($enquiryitems as $item) {
            if ($item->type === 'item') {
                $itemMaster = ItemMaster::find($item->ref_id);
                $item->item_name = $itemMaster ? $itemMaster->name : 'N/A';
            } elseif ($item->type === 'kit') {
                $kitMaster = KitMaster::find($item->ref_id);
                $item->item_name = $kitMaster ? $kitMaster->kit_name : 'N/A';
            } else {
                $item->item_name = 'N/A';
            }
        }

        return response()->json([
            'items' => $enquiryitems,
            'total' => $enquiry->grand_total_amount ?? $enquiry->net_amount ?? 0, // ✅ important
        ]);
    }

    public function getEnquiryItems($id)
    {
        $enquiry = RetailEnquiry::findOrFail($id);

        $items = RetailEnquiryItem::where('enquiry_id', $id)->get();

        return response()->json([
            'enquiry' => $enquiry,
            'items' => $items,
        ]);

    }

    public function getItems($id)
    {
        $enquiry = RetailEnquiry::with('items')->findOrFail($id);

        $enquiryitems = RetailEnquiryItem::where('enquiry_id', $id)->get();

        foreach ($enquiryitems as $item) {
            if ($item->type === 'item') {
                $itemMaster = ItemMaster::find($item->ref_id);
                $item->item_name = $itemMaster ? $itemMaster->name : 'N/A';
            } elseif ($item->type === 'kit') {
                $kitMaster = KitMaster::find($item->ref_id);
                $item->item_name = $kitMaster ? $kitMaster->kit_name : 'N/A';
            } else {
                $item->item_name = 'N/A';
            }
        }

        return response()->json([
            'items' => $enquiryitems,
            'total' => $enquiry->grand_total_amount ?? $enquiry->net_amount ?? 0, // ✅ important
        ]);
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new EnquiryExport($request->all()), 'Enquiry_Management_Details.xlsx');
    }

    public function deleteAttachment($id)
    {
        try {
            $attachment = EnquiryAttachment::findOrFail($id);

            if ($attachment->file_path && file_exists(public_path($attachment->file_path))) {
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
}
