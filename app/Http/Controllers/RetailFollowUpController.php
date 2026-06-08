<?php

namespace App\Http\Controllers;

use App\Models\NewLeadSourceMaster;
use App\Models\RetailContact;
use App\Models\RetailEnquiry;
use App\Models\RetailFollowUp;
use App\Models\RetailQuotation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RetailFollowUpController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Dealer');
        $this->middleware('permission:Retail-Follow-up-Index', ['only' => ['index']]);
        $this->middleware('permission:Retail-Follow-up-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Retail-Follow-up-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Retail-Follow-up-View', ['only' => ['show']]);
        $this->middleware('permission:Retail-Follow-up-Delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = RetailFollowUp::with([
                    'contact',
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

                if ($request->filled('contact_id')) {
                    $query->where('contact_id', $request->contact_id);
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

                $query->orderByDesc('retail_follow_ups.id');

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->filterColumn('followedBy.name', function ($query, $keyword) {
                        $query->whereHas('followedBy', function ($q) use ($keyword) {
                            $q->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$keyword}%"]);
                        });
                    })
                    ->addColumn('date', function ($row) {
                        $date = Carbon::parse($row->follow_date)->format('j M Y');
                        $time = Carbon::parse($row->follow_time)->format('g:i A');

                        return $date.' <span class="text-muted small d-block">'.$time.'</span>';
                    })
                    ->addColumn('contact', function ($row) {
                        return e($row->contact->full_name ?? 'N/A');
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
                            return '<a href="'.route('retail.enquiry.show', $row->enquiry_id).'" class="fw-bold text-primary">'.e($row->FollowUpEnquiry->enq_no ?? 'N/A').'</a>';
                        }

                        return e($row->FollowUpEnquiry->enq_no ?? 'N/A');
                    })
                    ->addColumn('quot_no', function ($row) {
                        if (isset($row->quotation_id)) {
                            return '<a href="'.route('retail.quotation.show', $row->quotation_id).'" class="fw-bold text-success">'.e($row->FollowUpQuotation->quotation_no ?? 'N/A').'</a>';
                        }

                        return e($row->FollowUpQuotation->quotation_no ?? 'N/A');
                    })
                    ->addColumn('action', function ($row) {
                        return view('retail.follow_up.actions', [
                            'id' => $row->id,
                        ])->render();
                    })
                    ->rawColumns(['date', 'action', 'enq_no', 'quot_no'])
                    ->make(true);
            }

            $contacts = RetailContact::whereIn('id', RetailFollowUp::select('contact_id'))->orderBy('first_name')->get();
            $enquiries = RetailEnquiry::select('id', 'enq_no', 'contact_id')->whereIn('id', RetailFollowUp::select('enquiry_id'))->orderByDesc('id')->get();
            $quotations = RetailQuotation::select('id', 'quotation_no', 'enquiry_id', 'contact_id')->with('enquiry:id,enq_no')->whereIn('id', RetailFollowUp::select('quotation_id'))->orderByDesc('id')->get();

            return view('retail.follow_up.index', compact('contacts', 'enquiries', 'quotations'));
        } catch (\Exception $e) {
            \Log::error('Follow-up Index Error: '.$e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Could not load follow-ups.'], 500);
            }

            return view('retail.follow_up.index')->with('error', 'Could not load follow-ups.');
        }
    }

    public function create()
    {
        $users = User::with('roles')->get();
        $contacts = RetailContact::all();
        $enquiries = RetailEnquiry::all();
        $quotations = RetailQuotation::all();
        $followUpTypes = NewLeadSourceMaster::where('status', 'Active')->pluck('source_name')->toArray();

        return view('retail.follow_up.create', compact('contacts', 'users', 'enquiries', 'quotations', 'followUpTypes'));
    }

    public function enquiry_follow_up($id)
    {
        $user = User::with('roles')->get();
        $enquiry = RetailEnquiry::with(['contact'])->where('id', $id)->first();
        $contact = RetailContact::where('id', $enquiry->contact_id)->first();
        $followUpTypes = NewLeadSourceMaster::where('status', 'Active')->pluck('source_name')->toArray();

        return view('retail.follow_up.enquiry_create', compact('contact', 'user', 'enquiry', 'followUpTypes'));
    }

    public function quotation_follow_up($id)
    {
        $user = User::with('roles')->get();
        $quotation = RetailQuotation::with(['enquiry'])->where('id', $id)->first();
        $contact = RetailContact::where('id', $quotation->contact_id)->first();
        $followUpTypes = NewLeadSourceMaster::where('status', 'Active')->pluck('source_name')->toArray();

        return view('retail.follow_up.quotation_create', compact('contact', 'user', 'quotation', 'followUpTypes'));
    }

    public function get_client_data(Request $request)
    {
        $contactId = $request->contact_id;

        // Fetch the contact
        $contact = RetailContact::find($contactId);

        // Fetch enquiries for the contact
        $enquiries = RetailEnquiry::where('contact_id', $contactId)->get();

        // Initialize quotations as empty collection
        $quotations = collect();

        // If at least one enquiry exists, get quotations for the contact
        if ($enquiries->isNotEmpty()) {
            $quotations = RetailQuotation::where('contact_id', $contactId)->get();
        }

        return response()->json([
            'contact_name' => $contact->full_name ?? '',
            'mobile' => $contact->phone ?? '',
            'email' => $contact->email ?? '',
            'enquiries' => $enquiries,
            'quotations' => $quotations,
        ]);
    }

    public function store(Request $request)
    {
        // dd($request);

        $folloup_data = [
            'contact_id' => $request->contact_id,
            'enquiry_id' => $request->enquiry_id,
            'quotation_id' => $request->quotation_id,
            'follow_by' => $request->follow_by,
            'follow_type' => $request->follow_type,
            'follow_remarks' => $request->follow_remarks,
            'follow_date' => $request->follow_date,
            'follow_time' => $request->follow_time,
            'follow_client_name' => $request->follow_client_name,
            'follow_client_mobile' => $request->follow_client_mobile,
            'follow_client_email' => $request->follow_client_email,
        ];

        RetailFollowUp::create($folloup_data);

        return redirect()->route('retail.follow-up.index')->with('success', 'Follow Up Created Successfully');
    }

    public function edit($id)
    {
        $user = User::with('roles')->get();
        $contacts = RetailContact::orderBy('first_name')->get();
        $followUp = RetailFollowUp::where('id', $id)->first();

        // Filter initially by the follow-up's contact
        $enquiry = $followUp && $followUp->contact_id ? RetailEnquiry::where('contact_id', $followUp->contact_id)->get() : collect();
        $quotation = $followUp && $followUp->contact_id ? RetailQuotation::where('contact_id', $followUp->contact_id)->get() : collect();
        $followUpTypes = NewLeadSourceMaster::where('status', 'Active')->pluck('source_name')->toArray();

        return view('retail.follow_up.edit', compact('contacts', 'user', 'enquiry', 'quotation', 'followUp', 'followUpTypes'));
    }

    public function update(Request $request, $id)
    {
        // dd($request);

        $folloup_data = [
            'contact_id' => $request->contact_id,
            'enquiry_id' => $request->enquiry_id,
            'quotation_id' => $request->quotation_id,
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
        RetailFollowUp::where('id', $id)->update($folloup_data);

        return redirect()->route('retail.follow-up.index')->with('success', 'Follow Up Updated Successfully');
    }

    public function show($id)
    {

        $data = RetailFollowUp::where('id', $id)->with('FollowUpEnquiry', 'contact', 'FollowUpQuotation', 'followedBy')->first();

        // dd($data);
        return view('retail.follow_up.show', compact('data'));
    }

    public function delete($id)
    {

        RetailFollowUp::where('id', $id)->delete();

        return redirect()->route('retail.follow-up.index')->with('success', 'Follow Up Deleted Successfully');
    }
}
