<?php

namespace App\Http\Controllers;

use App\Models\Phase; // Make sure your model name is Phase or PhaseMaster
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

use Yajra\DataTables\Facades\DataTables;

class PhaseMasterController extends Controller
{
    /**
     * Display a listing of the phases.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = Phase::withTrashed()
                    ->withCount([
                        // Total Usage (including soft-deleted) - for Delete button rule
                        'taskMasters as total_task_masters_count' => fn($q) => $q->withTrashed(),
                        
                        // Active Usage - for Inactive button rule
                        'taskMasters'
                    ])
                    ->latest();

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('name', function ($row) {
                        return '<strong>' . e($row->name) . '</strong>';
                    })
                    ->addColumn('phase_type', function ($row) {
                        return $row->phase_type ? $row->phase_type : 'N/A';
                    })
                    ->addColumn('description', function ($row) {
                        return $row->description ? e($row->description) : 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        return view('phase_master.status', [
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->addColumn('action', function ($row) {
                        return view('phase_master.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at,
                            'totalUsage' => $row->total_task_masters_count,
                            'activeUsage' => $row->task_masters_count
                        ])->render();
                    })
                    ->rawColumns(['name', 'status', 'action'])
                    ->make(true);
            }

            return view('phase_master.index');
        } catch (\Exception $e) {
            Log::error("Phase Index Error: " . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Unable to load phases.'], 500);
            }
            return view('phase_master.index')->with('error', 'Could not load phases.');
        }
    }

    /**
     * Show the form for creating a new phase.
     */
    public function create(): View
    {
        return view('phase_master.create');
    }

    /**
     * Store a newly created phase in storage.
     */

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phase_type' => 'required|in:Global,Project,Site', // Validating allowed values
            'phase_type_id' => 'nullable|integer',
            // 'sequence_order' => 'nullable|integer',
        ]);

        try {
            Phase::create([
                'name'           => $request->name,
                'phase_type'     => $request->phase_type,
                // 'sequence_order' => $request->sequence_order ?? 0,
                // 1/0 ki jagah Yes/No store karne ke liye logic
                // 'is_mandatory'   => $request->has('is_mandatory') ? 'Yes' : 'No',
                'description'    => $request->description,
            ]);

            return redirect()->route('phase-master.index')
                ->with('success', 'Phase created successfully.');
        } catch (\Exception $e) {
            // Log details with full context
            Log::error("Phase Creation Error: " . $e->getMessage(), [
                'input' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Something went wrong. Please check if the phase type is valid.');
        }
    }

    /**
     * Display the specified phase.
     */
    public function show($id): View
    {
        try {
            $phase = Phase::withTrashed()->findOrFail($id);
            return view('phase_master.show', compact('phase'));
        } catch (\Exception $e) {
            Log::error("Phase Show Error: " . $e->getMessage());
            return redirect()->route('phase-master.index')->with('error', 'Phase not found.');
        }
    }

    /**
     * Show the form for editing the specified phase.
     */
    public function edit($id): View
    {
        try {
            $phase = Phase::withTrashed()->findOrFail($id);
            return view('phase_master.edit', compact('phase'));
        } catch (\Exception $e) {
            Log::error("Phase Edit Error: " . $e->getMessage());
            return redirect()->route('phase-master.index')->with('error', 'Unable to load edit form.');
        }
    }

    /**
     * Update the specified phase in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        try {
            $phase = Phase::withTrashed()->findOrFail($id);

            $phase->update([
                'name' => $request->name,
                'phase_type' => $request->phase_type,
                // 'sequence_order' => $request->sequence_order,
                'is_mandatory' => $request->has('is_mandatory') ? true : false,
                'description' => $request->description,
            ]);

            return redirect()->route('phase-master.index')
                ->with('success', 'Phase updated successfully.');
        } catch (\Exception $e) {
            Log::error("Phase Update Error: " . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Update failed.');
        }
    }

    /**
     * Soft delete the specified phase.
     */
    public function destroy($id): RedirectResponse
    {
        try {
            $phase = Phase::findOrFail($id);

            // Block inactivation if used anywhere dynamically
            if ($phase->isUsedInAnyTransaction()) {
                return back()->with('msg', 'Cannot Inactivate: This Phase is currently in use in transaction records.');
            }

            $phase->delete();

            return redirect()->route('phase-master.index')
                ->with('success', 'Phase deactivated successfully.');
        } catch (\Exception $e) {
            Log::error("Phase Deletion Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to deactivate phase.');
        }
    }

    /**
     * Restore the soft deleted phase.
     */
    public function restore($id): RedirectResponse
    {
        try {
            $phase = Phase::withTrashed()->findOrFail($id);
            $phase->restore();

            return redirect()->back()->with('success', 'Phase activated successfully.');
        } catch (\Exception $e) {
            Log::error("Phase Restore Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Restoration failed.');
        }
    }

    /**
     * Permanent Delete the phase.
     */
    public function forceDelete(int $id): RedirectResponse
    {
        try {
            $phase = Phase::withTrashed()->findOrFail($id);

            // Check total historical usage dynamically
            if ($phase->isUsedInAnyTransaction()) {
                return back()->with('error', 'Cannot delete permanently. This Phase is currently in use in transaction records.');
            }

            $phase->forceDelete();
            return back()->with('success', 'Phase deleted permanently.');
        } catch (\Exception $e) {
            Log::error("Phase ForceDelete Error: " . $e->getMessage());
            return back()->with('error', 'Error: Something went wrong while deleting.');
        }
    }
}


