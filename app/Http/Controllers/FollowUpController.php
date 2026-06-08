<?php

namespace App\Http\Controllers;

use App\Models\Dealer;
use App\Models\Enquiry;
use App\Models\FollowUp;
use App\Models\NewLeadSourceMaster;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;
use App\Models\NewNewLeadSourceMaster;

class FollowUpController extends Controller
{


        public function __construct()
    {
        $this->middleware('permission:Tab-Dealer');
        $this->middleware('permission:Follow-up-Index', ['only' => ['index']]);
        $this->middleware('permission:Follow-up-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Follow-up-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Follow-up-View', ['only' => ['show']]);
        $this->middleware('permission:Follow-up-Delete', ['only' => ['destroy']]);
    }

    // function __construct()
    // {
    //     $this->middleware('permission:FollowUp', ['only' => ['index']]);
    //     $this->middleware('permission:FollowUp-Create', ['only' => ['create', 'store']]);
    //     $this->middleware('permission:FollowUp-Edit', ['only' => ['edit', 'update']]);
    //     $this->middleware('permission:FollowUp-Delete', ['only' => ['delete']]);
    //     $this->middleware('permission:FollowUp-View', ['only' => ['show']]);
    // }

    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = FollowUp::with([
                    'dealer',
                    'FollowUpEnquiry',
                    'FollowUpQuotation',
                    'followedBy',
                ]);

                $timeSpan = $request->get('time_span', 'today');
                if ($timeSpan == 'today') {
                    $query->whereDate('follow_date', now()->toDateString());
                } elseif ($timeSpan == 'yesterday') {
                    $query->whereDate('follow_date', now()->subDay()->toDateString());
                } elseif ($timeSpan == 'week') {
                    $query->whereBetween('follow_date', [now()->startOfWeek(), now()->endOfWeek()]);
                } elseif ($timeSpan == 'month') {
                    $query->whereBetween('follow_date', [now()->startOfMonth(), now()->endOfMonth()]);
                }

                if ($request->has('from_date') && $request->filled('from_date')) {
                    $query->whereDate('follow_date', '>=', $request->from_date);
                }
                if ($request->has('to_date') && $request->filled('to_date')) {
                    $query->whereDate('follow_date', '<=', $request->to_date);
                }

                if ($request->filled('dealer_id')) {
                    $query->where('dealer_id', $request->dealer_id);
                }
                if ($request->filled('enq_no')) {
                    $query->whereHas('FollowUpEnquiry', function ($q) use ($request) {
                        $q->where('enq_no', $request->enq_no);
                    });
                }
                if ($request->filled('quotation_no')) {
                    $query->whereHas('FollowUpQuotation', function ($q) use ($request) {
                        $q->where('quotation_no', $request->quotation_no);
                    });
                }

                $query->orderBy('follow_ups.id', 'desc');

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->filterColumn('followedBy.name', function($query, $keyword) {
                        $query->whereHas('followedBy', function($q) use ($keyword) {
                            $q->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$keyword}%"]);
                        });
                    })
                    ->addColumn('date', function ($row) {
                        $date = \Carbon\Carbon::parse($row->follow_date)->format('j M Y');
                        $time = \Carbon\Carbon::parse($row->follow_time)->format('g:i A');
                        return $date . ' <span class="text-muted small d-block">' . $time . '</span>';
                    })
                    ->addColumn('dealer', function ($row) {
                        return e($row->dealer->name ?? 'N/A');
                    })
                    ->addColumn('followed_by', function ($row) {
                        if (isset($row->followedBy)) {
                            $name = $row->followedBy->name;
                            if ($row->followedBy->user_type === 'dealer') {
                                $name .= ' (Dealer)';
                            }
                            return e($name);
                        }
                        return 'N/A';
                    })
                    ->addColumn('follow_type', function ($row) {
                        return e($row->follow_type);
                    })
                    ->addColumn('enq_no', function ($row) {
                        if (isset($row->enquiry_id)) {
                            return '<a href="'.route('enquiry.show', $row->enquiry_id).'" class="fw-bold text-primary">'.e($row->FollowUpEnquiry->enq_no ?? 'N/A').'</a>';
                        }
                        return e($row->FollowUpEnquiry->enq_no ?? 'N/A');
                    })
                    ->addColumn('quot_no', function ($row) {
                        if (isset($row->quotation_id)) {
                            return '<a href="'.route('quotation.show', $row->quotation_id).'" class="fw-bold text-success">'.e($row->FollowUpQuotation->quotation_no ?? 'N/A').'</a>';
                        }
                        return e($row->FollowUpQuotation->quotation_no ?? 'N/A');
                    })
                    ->addColumn('action', function ($row) {
                        return view('follow_up.actions', [
                            'id' => $row->id
                        ])->render();
                    })
                    ->rawColumns(['date', 'action', 'enq_no', 'quot_no'])
                    ->make(true);
            }

            $dealers = Dealer::select('id', 'name')->whereIn('id', FollowUp::select('dealer_id'))->orderBy('name')->get();
            $enquiries = Enquiry::select('id', 'enq_no', 'dealer_id')->whereIn('id', FollowUp::select('enquiry_id'))->orderByDesc('id')->get();
            $quotations = Quotation::select('id', 'quotation_no', 'enquiry_id', 'dealer_id')->with('enquiry:id,enq_no')->whereIn('id', FollowUp::select('quotation_id'))->orderByDesc('id')->get();

            return view('follow_up.index', compact('dealers', 'enquiries', 'quotations'));
        } catch (\Exception $e) {
            \Log::error('Follow-up Index Error: '.$e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Could not load follow-ups.'], 500);
            }
            return view('follow_up.index')->with('error', 'Could not load follow-ups.');
        }
    }

    public function create()
    {
        $user = User::with('roles')->get();
        // dd( $user);
        $company = Dealer::all();
        $enquiry = Enquiry::all();
        $quotation = Quotation::all();
        $followUpTypes = NewLeadSourceMaster::where('status', 'Active')->pluck('source_name')->toArray();

        return view('follow_up.create', compact('company', 'user', 'enquiry', 'quotation', 'followUpTypes'));
    }

    public function enquiry_follow_up($id)
    {
        $user = User::with('roles')->get();
        $enquiry = Enquiry::with(['dealer'])->where('id', $id)->first();
        $company = Dealer::where('id', $enquiry->dealer_id)->first();
        $followUpTypes = NewLeadSourceMaster::where('status', 'Active')->pluck('source_name')->toArray();

        return view('follow_up.enquiry_create', compact('company', 'user', 'enquiry', 'followUpTypes'));
    }

    public function quotation_follow_up($id)
    {
        $user = User::with('roles')->get();
        $quotation = Quotation::with(['enquiry'])->where('id', $id)->first();
        $company = Dealer::where('id', $quotation->enquiry->company_id)->first();
        $followUpTypes = NewLeadSourceMaster::where('status', 'Active')->pluck('source_name')->toArray();

        return view('follow_up.quotation_create', compact('company', 'user', 'quotation', 'followUpTypes'));
    }

    public function get_client_data(Request $request)
    {
        $clientId = $request->client_id;

        // Fetch the company and contact person
        $company = Dealer::find($clientId);
        $company_contact = \App\Models\DealerContactPerson::where('dealer_id', $clientId)->first();

        // Fetch enquiries for the company
        //   $enquiries = Enquiry::where('company_id', $clientId)->get();
        $enquiries = Enquiry::where('dealer_id', $clientId)->get();

        // Initialize offers as empty collection
        $offers = collect();

        // If at least one enquiry exists, get quotations for the first enquiry
        if ($enquiries->isNotEmpty()) {
            $offers = Quotation::where('enquiry_id', $enquiries->first()->id)->get();
        }

        return response()->json([
            'company' => $company,
            'company_contact' => $company_contact,
            'enquiry' => $enquiries,
            'offer' => $offers,
        ]);
    }

    public function store(Request $request)
    {
        // dd($request);

        $folloup_data = [
            'dealer_id' => $request->client_vendor,
            'enquiry_id' => $request->enquiry_id,
            'quotation_id' => $request->offer_id,
            'follow_by' => $request->follow_by,
            'follow_type' => $request->follow_up_type,
            'follow_remarks' => $request->follow_up_remarks,
            'follow_date' => $request->follow_date,
            'follow_time' => $request->follow_time,
            'follow_client_name' => $request->follow_client_name,
            'follow_client_mobile' => $request->follow_client_mobile,
            'follow_client_email' => $request->follow_client_email,
        ];

        // dd($folloup_data);

        FollowUp::create($folloup_data);

        return redirect()->route('follow_up.index')->with('success', 'FollowUp Created Successfully');
    }

    public function edit($id)
    {
        $user = User::with('roles')->get();
        // dd( $user);
        $company = Dealer::all();
        $followUp = FollowUp::where('id', $id)->first();
        
        // Filter initially by the follow-up's dealer
        $enquiry = $followUp && $followUp->dealer_id ? Enquiry::where('dealer_id', $followUp->dealer_id)->get() : collect();
        $quotation = $followUp && $followUp->dealer_id ? Quotation::where('dealer_id', $followUp->dealer_id)->get() : collect();
        $followUpTypes = NewLeadSourceMaster::where('status', 'Active')->pluck('source_name')->toArray();

        return view('follow_up.edit', compact('company', 'user', 'enquiry', 'quotation', 'followUp', 'followUpTypes'));
    }

    public function update(Request $request, $id)
    {
        // dd($request);

        $folloup_data = [
            'dealer_id' => $request->client_vendor,
            'enquiry_id' => $request->enquiry_id,
            'quotation_id' => $request->offer_id,
            'follow_by' => $request->follow_by,
            'follow_type' => $request->follow_up_type,
            'follow_remarks' => $request->follow_up_remarks,
            'follow_date' => $request->follow_date,
            'follow_time' => $request->follow_time,
            'follow_client_name' => $request->follow_client_name,
            'follow_client_mobile' => $request->follow_client_mobile,
            'follow_client_email' => $request->follow_client_email,
        ];

        // dd($folloup_data);
        FollowUp::where('id', $id)->update($folloup_data);

        return redirect()->route('follow_up.index')->with('success', 'FollowUp Created Successfully');
    }

    public function show($id)
    {

        $data = FollowUp::where('id', $id)->with('FollowUpEnquiry', 'dealer', 'FollowUpQuotation', 'followedBy')->first();

        // dd($data);
        return view('follow_up.show', compact('data'));
    }

    public function delete($id)
    {

        FollowUp::where('id', $id)->delete();

        return redirect()->route('follow_up.index')->with('delete', 'FollowUp Deleted Successfully');
    }
}
