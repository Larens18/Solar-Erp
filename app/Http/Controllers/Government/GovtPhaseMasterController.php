<?php

namespace App\Http\Controllers\Government;

use App\Http\Controllers\Controller;
use App\Models\GovtPhaseMaster;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class GovtPhaseMasterController extends Controller
{
    public function index()
    {
        $phases = GovtPhaseMaster::with('creator')
            ->withCount('tasks')
            ->orderByRaw("status = 'Inactive'")
            ->orderBy('sort_order')
            ->orderBy('id', 'desc')
            ->get();

        return view('government.phase_master.index', compact('phases'));
    }

    public function create()
    {
        return view('government.phase_master.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatePhase($request);

        GovtPhaseMaster::create([
            'name'       => $validated['name'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'statuses'   => $this->parseStatuses($request->input('statuses')),
            'status'     => 'Active',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('government.phase-master.index')
            ->with('success', 'Government Phase Master Created Successfully');
    }

    public function edit($id)
    {
        $phase = GovtPhaseMaster::findOrFail($id);
        return view('government.phase_master.edit', compact('phase'));
    }

    public function update(Request $request, $id)
    {
        $phase = GovtPhaseMaster::findOrFail($id);
        $validated = $this->validatePhase($request, $id);

        $phase->update([
            'name'       => $validated['name'],
            'sort_order' => $validated['sort_order'] ?? $phase->sort_order,
            'statuses'   => $this->parseStatuses($request->input('statuses')),
        ]);

        return redirect()->route('government.phase-master.index')
            ->with('success', 'Government Phase Master Updated Successfully');
    }

    public function destroy($id)
    {
        $phase = GovtPhaseMaster::withCount('templatePhases')->findOrFail($id);

        if ($phase->template_phases_count > 0) {
            return redirect()->back()->with('error', 'Cannot delete: this phase is used in one or more project templates.');
        }

        $phase->delete();
        return redirect()->route('government.phase-master.index')
            ->with('success', 'Government Phase Master Deleted Successfully');
    }

    public function status($id)
    {
        $phase = GovtPhaseMaster::findOrFail($id);
        $phase->status = $phase->status === 'Active' ? 'Inactive' : 'Active';
        $phase->save();

        return redirect()->back()->with('success', 'Status Updated Successfully');
    }

    public function quickStore(Request $request): JsonResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('govt_phase_masters', 'name')],
        ]);

        $phase = GovtPhaseMaster::create([
            'name'       => $request->name,
            'status'     => 'Active',
            'created_by' => Auth::id(),
        ]);

        return response()->json(['ok' => true, 'phase' => ['id' => $phase->id, 'name' => $phase->name]]);
    }

    private function validatePhase(Request $request, $id = null): array
    {
        return $request->validate([
            'name'       => ['required', 'string', 'max:255', Rule::unique('govt_phase_masters', 'name')->ignore($id)],
            'sort_order' => 'nullable|integer|min:0',
            'statuses'   => 'nullable|string|max:2000',
        ]);
    }

    /** Comma-separated statuses → clean unique array (null = use defaults). */
    private function parseStatuses(?string $raw): ?array
    {
        $list = collect(explode(',', (string) $raw))
            ->map(fn ($s) => trim($s))
            ->filter()
            ->unique()
            ->values()
            ->all();

        return empty($list) ? null : $list;
    }
}
