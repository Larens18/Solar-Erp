<?php

namespace App\Http\Controllers;

use App\Models\CityState;
use App\Models\ContactPerson;
use App\Models\Contractor;
use App\Models\ContractorContactPerson;
use App\Models\District;
use App\Models\Specialization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;


use Yajra\DataTables\Facades\DataTables;

class ContractorController extends Controller
{



        public function __construct()
    {
        $this->middleware('permission:Contractor-Index', ['only' => ['index']]);
        $this->middleware('permission:Contractor-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Contractor-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Contractor-View', ['only' => ['show']]);
        $this->middleware('permission:Contractor-Active', ['only' => ['restore']]);
        $this->middleware('permission:Contractor-Inactive', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = Contractor::withTrashed()
               ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
                ->orderBy('created_at', 'desc');       // latest first

                $specializationsMap = Specialization::withTrashed()->pluck('name', 'id')->toArray();
                $districtsMap = District::withTrashed()->with(['state' => function ($q) { $q->withTrashed(); }])->get()->mapWithKeys(function ($district) {
                    $stateName = $district->state ? $district->state->name : '';
                    $fullName = $district->name . ($stateName ? ' (' . $stateName . ')' : '');
                    return [$district->id => $fullName];
                })->toArray();

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->editColumn('name', function ($row) {
                        return '<strong>' . e($row->name) . '</strong>';
                    })
                    ->addColumn('specialization_count', function ($row) use ($specializationsMap) {
                        $ids = $row->specializations ?? [];
                        $count = count($ids);
                        if ($count > 0) {
                            $names = [];
                            foreach ($ids as $id) {
                                if (isset($specializationsMap[$id])) {
                                    $names[] = $specializationsMap[$id];
                                }
                            }
                            $namesJson = htmlspecialchars(json_encode($names), ENT_QUOTES, 'UTF-8');
                            $namesList = implode(', ', $names);
                            return '<button type="button" class="btn btn-sm btn-outline-primary fw-bold show-details-modal" style="width: 32px; height: 32px; border-radius: 8px; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; border-width: 1.5px;" data-title="Specializations" data-contractor="' . htmlspecialchars($row->name, ENT_QUOTES, 'UTF-8') . '" data-items=\'' . $namesJson . '\'>' . $count . '</button><span class="d-none"> (' . htmlspecialchars($namesList, ENT_QUOTES, 'UTF-8') . ')</span>';
                        }
                        return '<button type="button" class="btn btn-sm btn-outline-secondary fw-bold" style="width: 32px; height: 32px; border-radius: 8px; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; border-width: 1.5px; opacity: 0.5; cursor: default;" disabled>0</button>';
                    })
                    ->addColumn('area_of_operation_count', function ($row) use ($districtsMap) {
                        $ids = $row->areas_of_operation ?? [];
                        $count = count($ids);
                        if ($count > 0) {
                            $names = [];
                            foreach ($ids as $id) {
                                if (isset($districtsMap[$id])) {
                                    $names[] = $districtsMap[$id];
                                }
                            }
                            $namesJson = htmlspecialchars(json_encode($names), ENT_QUOTES, 'UTF-8');
                            $namesList = implode(', ', $names);
                            return '<button type="button" class="btn btn-sm btn-outline-primary fw-bold show-details-modal" style="width: 32px; height: 32px; border-radius: 8px; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; border-width: 1.5px;" data-title="Areas of Operation" data-contractor="' . htmlspecialchars($row->name, ENT_QUOTES, 'UTF-8') . '" data-items=\'' . $namesJson . '\'>' . $count . '</button><span class="d-none"> (' . htmlspecialchars($namesList, ENT_QUOTES, 'UTF-8') . ')</span>';
                        }
                        return '<button type="button" class="btn btn-sm btn-outline-secondary fw-bold" style="width: 32px; height: 32px; border-radius: 8px; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; border-width: 1.5px; opacity: 0.5; cursor: default;" disabled>0</button>';
                    })
                    ->addColumn('status', function ($row) {
                        return view('contractor.status', [
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->addColumn('action', function ($row) {
                        return view('contractor.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->rawColumns(['name', 'status', 'action', 'specialization_count', 'area_of_operation_count'])
                    ->make(true);
            }

            return view('contractor.index');
        } catch (\Exception $e) {
            Log::error("Contractor Index Error: " . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Unable to load contractors.'], 500);
            }
            return view('contractor.index')->with('error', 'Unable to load contractors.');
        }
    }

    /**
     * Show the form for creating a new inventory record.
     */
     public function create()
    {
        try {
            $states = CityState::select('state')
                ->distinct()
                ->get();
            $districts = District::all();
            $specializations = Specialization::all();
            return view('contractor.create', compact('states', 'districts', 'specializations'));
        } catch (\Exception $e) {
            Log::error("Contractor Create View Error: " . $e->getMessage());
            return redirect()->route('contractor.index')->with('error', 'Unable to load contractor creation form. Please try again later.');
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:255',
            'mobile'             => 'required|digits:10|unique:contractors,mobile',
            'email'              => 'nullable|email|max:255',
            'gst_no'             => 'nullable|string|max:15|unique:contractors,gst_no',
            'specializations'    => 'nullable|array',
            'specializations.*'  => 'exists:specializations,id',
            'areas_of_operation' => 'nullable|array',
            'areas_of_operation.*' => 'exists:districts,id',
        ]);

        try {
            $contractor =  Contractor::create([
                'name'               => $request->name,
                'mobile'             => $request->mobile,
                'email'              => $request->email,
                'gst_no'             => $request->gst_no,
                'specializations'    => $request->specializations,
                'areas_of_operation' => $request->areas_of_operation,
                'remarks'            => $request->remarks,
                'address'            => $request->address,
                'pincode'            => $request->pincode,
                'state'              => $request->state,
                'city'               => $request->city,
                'created_by'         => auth()->id(),
            ]);

            if ($request->filled('contact_name')) {
                foreach ($request->contact_name as $index => $name) {
                    if (!empty($name)) {
                        ContractorContactPerson::create([
                            'contractor_id'  => $contractor->id,
                            'contact_name'   => $name,
                            'contact_mobile' => $request->contact_mobile[$index] ?? null,
                            'contact_email'  => $request->contact_email[$index] ?? null,
                        ]);
                    }
                }
            }

            return redirect()->route('contractor.index')->with('success', 'Contractor Created Successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $contractor = Contractor::with(['contactPersons', 'creator'])->withTrashed()->findOrFail($id);
            $specializationNames = Specialization::withTrashed()->whereIn('id', $contractor->specializations ?? [])->pluck('name')->toArray();
            $areaOfOperationNames = District::withTrashed()->with(['state' => function ($q) { $q->withTrashed(); }])
                ->whereIn('id', $contractor->areas_of_operation ?? [])
                ->get()
                ->map(function ($district) {
                    $stateName = $district->state ? $district->state->name : '';
                    return $district->name . ($stateName ? ' (' . $stateName . ')' : '');
                })
                ->toArray();
            return view('contractor.show', compact('contractor', 'specializationNames', 'areaOfOperationNames'));
        } catch (\Exception $e) {
            return redirect()->route('contractor.index')
                ->with('error', 'Contractor not found.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            // withTrashed() isliye taaki agar inactive ho toh bhi edit ho sake
            $contractor = Contractor::with('contactPersons')->withTrashed()->findOrFail($id);
            $persons = $contractor->contactPersons;
            // dd($persons);
            $states = CityState::select('state')
                ->distinct()
                ->get();
            $districts = District::withTrashed()
                ->with(['state' => function ($q) { $q->withTrashed(); }])
                ->where(function ($query) use ($contractor) {
                    $query->whereNull('deleted_at')
                          ->orWhereIn('id', $contractor->areas_of_operation ?? []);
                })
                ->get();
            $specializations = Specialization::withTrashed()
                ->where(function ($query) use ($contractor) {
                    $query->whereNull('deleted_at')
                          ->orWhereIn('id', $contractor->specializations ?? []);
                })
                ->get();
            return view('contractor.edit', compact('contractor', 'states', 'persons', 'districts', 'specializations'));
        } catch (\Exception $e) {
            return redirect()->route('contractor.index')
                ->with('error', 'Contractor not found.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // dd($request);
        $contractor = Contractor::findOrFail($id);

        $request->validate([
            'name'               => 'required|string|max:255',
            'mobile'             => 'required|digits:10|unique:contractors,mobile,' . $id,
            'email'              => 'nullable|email|max:255',
            'gst_no'             => 'nullable|string|max:15|unique:contractors,gst_no,' . $id,
            'specializations'    => 'nullable|array',
            'specializations.*'  => 'exists:specializations,id',
            'areas_of_operation' => 'nullable|array',
            'areas_of_operation.*' => 'exists:districts,id',
        ]);

        try {
            // Update Main Contractor Data
            $contractor->update([
                'name'               => $request->name,
                'mobile'             => $request->mobile,
                'email'              => $request->email,
                'gst_no'             => $request->gst_no,
                'specializations'    => $request->specializations,
                'areas_of_operation' => $request->areas_of_operation,
                'address'            => $request->address,
                'remarks'            => $request->remarks,
                'pincode'            => $request->pincode,
                'state'              => $request->state,
                'city'               => $request->city,
            ]);

            // Sync Contact Persons: Purane delete karke naye add karna best practice hai complex dynamic forms mein
            if ($request->filled('contact_name')) {
                // Pehle purane contact persons delete karein
                ContractorContactPerson::where('contractor_id', $id)->delete();

                foreach ($request->contact_name as $index => $name) {
                    if (!empty($name)) {
                        ContractorContactPerson::create([
                            'contractor_id'  => $id,
                            'contact_name'   => $name,
                            'contact_mobile' => $request->contact_mobile[$index] ?? null,
                            'contact_email'  => $request->contact_email[$index] ?? null,
                        ]);
                    }
                }
            }

            return redirect()->route('contractor.index')->with('success', 'Contractor updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Update Error: ' . $e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contractor $contractor): RedirectResponse
    {
        try {
            // Model mein SoftDeletes trait hone ki wajah se ye automatically handle hoga
            $contractor->delete();

            return redirect()->route('contractor.index')
                ->with('success', 'Contractor moved to trash successfully.');
        } catch (\Exception $e) {
            Log::error("Contractor Deletion Error: " . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Unable to delete contractor. Please try again.');
        }
    }


    public function restore($id): RedirectResponse
    {
        try {
            // Soft deleted records ko find karke restore karna
            $contractor = Contractor::withTrashed()->findOrFail($id);
            $contractor->restore();

            return redirect()->back()->with('success', 'Contractor restored successfully.');
        } catch (\Exception $e) {
            Log::error("Contractor Restore Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Restoration failed.');
        }
    }
    public function forceDelete($id): RedirectResponse
    {
        try {
            $contractor = Contractor::withTrashed()->findOrFail($id);

            // Check dependencies (Including Trashed)
            // Note: Ensuring godowns relationship exists in model
            $hasHistory = method_exists($contractor, 'godowns') && $contractor->godowns()->withTrashed()->exists();

            if ($hasHistory) {
                return back()->with('error', 'Cannot delete permanently. This contractor has historical records of assigned godowns.');
            }

            $contractor->forceDelete();
            return redirect()->route('contractor.index')->with('success', 'Contractor deleted permanently.');
        } catch (\Exception $e) {
            Log::error("Contractor ForceDelete Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Permanent deletion failed.');
        }
    }
}
