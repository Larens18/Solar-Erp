<?php

namespace App\Http\Controllers;

use App\Models\HsnMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class HsnMasterController extends Controller
{

        public function __construct()
    {
        $this->middleware('permission:Tab-Dealer');
        $this->middleware('permission:HSNCode-Index', ['only' => ['index']]);
        $this->middleware('permission:HSNCode-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:HSNCode-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:HSNCode-View', ['only' => ['show']]);
        $this->middleware('permission:HSNCode-Active', ['only' => ['restore']]);
        $this->middleware('permission:HSNCode-Inactive', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = HsnMaster::withTrashed()
               ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
                ->orderBy('created_at', 'desc');       // latest first

            if ($request->ajax()) {
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->editColumn('hsn_code', function ($row) {
                        return '<strong>' . $row->hsn_code . '</strong>';
                    })
                    ->editColumn('gst', function ($row) {
                        return '<strong>' . number_format($row->gst, 2) . '%</strong>';
                    })
                    ->addColumn('effective_date', function ($row) {
                        return '<strong>' . \Carbon\Carbon::parse($row->effective_date)->format('d-M-y') . '</strong>';
                    })
                    ->addColumn('status', 'hsn-master.status')
                    ->addColumn('action', function ($row) {
                        // Check if used in Item or Kit relations
                        $hasKits = $row->kit()->exists();
                        $hasItems = $row->item()->exists();

                        return view('hsn-master.actions', [
                            'id' => $row->id,
                            'effective_date' => $row->effective_date,
                            'deleted_at' => $row->deleted_at,
                            'has_kits' => $hasKits,
                            'has_items' => $hasItems
                        ])->render();
                    })
                    ->rawColumns(['hsn_code', 'gst', 'effective_date', 'status', 'action'])
                    ->make(true);
            }

            return view('hsn-master.index');
        } catch (\Exception $e) {
            Log::error('HsnMaster Index Error: '.$e->getMessage());

            return back()->with('error', 'Could not load HSN Master records.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('hsn-master.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'hsn_code' => [
                'required',
                Rule::unique('hsn_masters')->where(function ($query) use ($request) {
                    return $query->where('effective_date', $request->effective_date);
                }),
            ],
            'gst' => 'required',
            'effective_date' => 'required|date',
        ], [
            'hsn_code.unique' => 'This HSN Code already exists for the selected Effective Date.',
        ]);

        try {

            HsnMaster::create([
                'hsn_code' => $request->hsn_code,
                'gst' => $request->gst,
                'remark' => $request->remark,
                'effective_date' => $request->effective_date,
                'created_by' => auth()->id(),
            ]);

            return redirect()
                ->route('hsn-masters.index')
                ->with('success', 'HSN record created successfully.');

        } catch (\Exception $e) {

            Log::error('HsnMaster Store Error: '.$e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Something went wrong while saving HSN record.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $hsnMaster = HsnMaster::withTrashed()->findOrFail($id);

            return view('hsn-master.show', compact('hsnMaster'));
        } catch (\Exception $e) {
            Log::error('HsnMaster Show Error: '.$e->getMessage());

            return redirect()->route('hsn-masters.index')->with('error', 'HSN record not found.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $hsnMaster = HsnMaster::withTrashed()->findOrFail($id);

            return view('hsn-master.edit', compact('hsnMaster'));
        } catch (\Exception $e) {
            Log::error('HsnMaster Edit Error: '.$e->getMessage());

            return redirect()->route('hsn-masters.index')->with('error', 'HSN record not found.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $hsnMaster = HsnMaster::withTrashed()->findOrFail($id);

        $request->validate([
            'hsn_code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('hsn_masters')
                    ->where(function ($query) use ($request) {
                        return $query->where('effective_date', $request->effective_date);
                    })
                    ->ignore($hsnMaster->id),
            ],

            'effective_date' => 'required|date',

            'gst' => 'required|numeric|min:0|max:100',

            'remark' => 'nullable|string',

        ], [
            'hsn_code.unique' => 'This HSN Code already exists for the selected Effective Date.',
        ]);

        try {

            $hsnMaster->update([
                'hsn_code' => $request->hsn_code,
                'gst' => $request->gst,
                'remark' => $request->remark,
                'effective_date' => $request->effective_date,
            ]);

            return redirect()
                ->route('hsn-masters.index')
                ->with('success', 'HSN record updated successfully.');

        } catch (\Exception $e) {

            Log::error('HsnMaster Update Error: '.$e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Failed to update HSN record.');
        }
    }

    /**
     * Remove the specified resource from storage (Soft Delete / Inactivate).
     */
    public function destroy($id)
    {
        try {
            $hsn = HsnMaster::findOrFail($id);
            $isUsed = $hsn->kit()->exists() || $hsn->item()->exists();

            if ($isUsed) {
                return redirect()->back()
                    ->with('error', 'HSN Code already used in Item or Kit.');
            }

            $hsnMaster = HsnMaster::findOrFail($id);
            $hsnMaster->delete();

            return redirect()->route('hsn-masters.index')->with('success', 'HSN record inactivated successfully.');
        } catch (\Exception $e) {
            Log::error('HsnMaster Delete Error: '.$e->getMessage());

            return back()->with('error', 'Inactivation failed.');
        }
    }

    /**
     * Restore the soft deleted record (Activate).
     */
    public function restore($id)
    {
        try {
            $hsnMaster = HsnMaster::withTrashed()->findOrFail($id);
            $hsnMaster->restore();

            return redirect()->back()->with('success', 'HSN record activated successfully.');
        } catch (\Exception $e) {
            Log::error('HsnMaster Restore Error: '.$e->getMessage());

            return back()->with('error', 'Activation failed.');
        }
    }

    /**
     * Permanently delete the record from storage.
     */
    public function forceDelete($id)
    {
        try {
            $hsn = HsnMaster::withTrashed()->findOrFail($id);

            $isUsed = $hsn->kit()->exists() || $hsn->item()->exists();

            if ($isUsed) {
                return redirect()->back()
                    ->with('error', 'HSN Code already used in Item or Kit.');
            }

            $hsnMaster = HsnMaster::withTrashed()->findOrFail($id);
            $hsnMaster->forceDelete();

            return back()->with('success', 'HSN record deleted permanently.');
        } catch (\Exception $e) {
            Log::error('HsnMaster ForceDelete Error: '.$e->getMessage());

            return back()->with('error', 'Permanent deletion failed.');
        }
    }
}
