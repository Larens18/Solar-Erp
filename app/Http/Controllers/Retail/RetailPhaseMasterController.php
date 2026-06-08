<?php

namespace App\Http\Controllers\Retail;

use App\Http\Controllers\Controller;
use App\Models\RetailPhaseMaster;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RetailPhaseMasterController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
        $this->middleware('permission:Retail-Phase-Master-Index', ['only' => ['index']]);
        $this->middleware('permission:Retail-Phase-Master-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Retail-Phase-Master-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Retail-Phase-Master-View', ['only' => ['show']]);
        $this->middleware('permission:Retail-Phase-Master-Active', ['only' => ['status']]);
    }

    public function index()
    {
        $phases = RetailPhaseMaster::with('creator')
            ->withCount('tasks')
            ->orderByRaw("status = 'Inactive'")
            ->orderBy('sort_order')
            ->orderBy('id', 'desc')
            ->get();

        return view('retail.phase_master.index', compact('phases'));
    }

    public function create()
    {
        return view('retail.phase_master.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatePhase($request);

        $phase = RetailPhaseMaster::create([
            'name' => $validated['name'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'status' => 'Active',
            'created_by' => Auth::id(),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'phase' => [
                    'id' => $phase->id,
                    'name' => $phase->name,
                ],
            ]);
        }

        return redirect()->route('retail.phase-master.index')
            ->with('success', 'Phase Master Created Successfully');
    }

    public function show($id)
    {
        $phase = RetailPhaseMaster::with(['tasks', 'creator'])->findOrFail($id);
        return view('retail.phase_master.show', compact('phase'));
    }

    public function edit($id)
    {
        $phase = RetailPhaseMaster::findOrFail($id);
        return view('retail.phase_master.edit', compact('phase'));
    }

    public function update(Request $request, $id)
    {
        $phase = RetailPhaseMaster::findOrFail($id);
        $validated = $this->validatePhase($request, $id);

        $phase->update([
            'name' => $validated['name'],
            'sort_order' => $validated['sort_order'] ?? $phase->sort_order,
        ]);

        return redirect()->route('retail.phase-master.index')
            ->with('success', 'Phase Master Updated Successfully');
    }

    public function destroy($id)
    {
        $phase = RetailPhaseMaster::withCount('projectPhases')->findOrFail($id);

        if ($phase->project_phases_count > 0) {
            return redirect()->back()->with('error', 'Cannot delete: this phase is used in one or more project templates.');
        }

        $phase->delete();
        return redirect()->route('retail.phase-master.index')
            ->with('success', 'Phase Master Deleted Successfully');
    }

    public function status($id)
    {
        $phase = RetailPhaseMaster::findOrFail($id);
        $phase->status = $phase->status === 'Active' ? 'Inactive' : 'Active';
        $phase->save();

        return redirect()->back()->with('success', 'Status Updated Successfully');
    }

    public function quickStore(Request $request): JsonResponse
    {
        $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('retail_phase_masters', 'name'),
            ],
        ]);

        $phase = RetailPhaseMaster::create([
            'name' => $request->name,
            'status' => 'Active',
            'created_by' => Auth::id(),
        ]);

        return response()->json([
            'ok' => true,
            'phase' => [
                'id' => $phase->id,
                'name' => $phase->name,
            ],
        ]);
    }

    private function validatePhase(Request $request, $id = null): array
    {
        return $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('retail_phase_masters', 'name')->ignore($id),
            ],
            'sort_order' => 'nullable|integer|min:0',
        ]);
    }
}
