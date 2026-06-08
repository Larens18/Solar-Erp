<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use App\Models\NewLeadSourceMaster;

class LeadSourceMasterController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:LeadSource-Index|LeadSource-Create|LeadSource-Edit|LeadSource-View|LeadSource-Active|LeadSource-Inactive', ['only' => ['index', 'show']]);
        $this->middleware('permission:LeadSource-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:LeadSource-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:LeadSource-Active|LeadSource-Inactive', ['only' => ['status']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = NewLeadSourceMaster::orderByRaw("status = 'Active' DESC")
                    ->orderBy('created_at', 'desc');

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->editColumn('source_name', function ($row) {
                        return '<strong>'.e($row->source_name).'</strong>';
                    })
                    ->editColumn('remark', function ($row) {
                        return $row->remark ? e($row->remark) : '-';
                    })
                    ->addColumn('created_date', function ($row) {
                        return $row->created_at ? $row->created_at->format('d M Y') : '-';
                    })
                    ->addColumn('status', function ($row) {
                        if ($row->status === 'Active') {
                            return '<span class="badge rounded-pill bg-success-light text-success border border-success px-3">Active</span>';
                        } else {
                            return '<span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">Inactive</span>';
                        }
                    })
                    ->addColumn('action', function ($row) {
                        return view('leadSourceMaster.actions', [
                            'id' => $row->id,
                            'status' => $row->status,
                        ])->render();
                    })
                    ->rawColumns(['source_name', 'status', 'action'])
                    ->make(true);
            }

            return view('leadSourceMaster.index');
        } catch (\Exception $e) {
            \Log::error('Lead Source Master Index Error: '.$e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Unable to load lead sources.'], 500);
            }

            return back()->with('error', 'Could not load lead sources.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('leadSourceMaster.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'source_name' => 'required|string|max:255|unique:lead_source_masters,source_name',
            'remark' => 'nullable|string',
        ]);

        NewLeadSourceMaster::create([
            'source_name' => $request->source_name,
            'remark' => $request->remark,
            'status' => 'Active',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('lead-source-master.index')
            ->with('success', 'Lead Source Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $leadSource = NewLeadSourceMaster::with('creator')->findOrFail($id);

        return view('leadSourceMaster.show', compact('leadSource'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $leadSource = NewLeadSourceMaster::findOrFail($id);

        return view('leadSourceMaster.edit', compact('leadSource'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $leadSource = NewLeadSourceMaster::findOrFail($id);

        $request->validate([
            'source_name' => 'required|string|max:255|unique:lead_source_masters,source_name,'.$id,
            'remark' => 'nullable|string',
        ]);

        $leadSource->update([
            'source_name' => $request->source_name,
            'remark' => $request->remark,
        ]);

        return redirect()->route('lead-source-master.index')
            ->with('success', 'Lead Source Updated Successfully');
    }

    /**
     * Toggle status between Active and Inactive.
     */
    public function status($id)
    {
        $leadSource = NewLeadSourceMaster::findOrFail($id);

        if ($leadSource->status === 'Active') {
            $leadSource->update(['status' => 'Inactive']);
            $msg = 'Lead Source Inactivated Successfully';
        } else {
            $leadSource->update(['status' => 'Active']);
            $msg = 'Lead Source Activated Successfully';
        }

        return redirect()->route('lead-source-master.index')
            ->with('success', $msg);
    }
}
