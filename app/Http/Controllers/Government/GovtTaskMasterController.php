<?php

namespace App\Http\Controllers\Government;

use App\Http\Controllers\Controller;
use App\Models\GovtPhaseMaster;
use App\Models\GovtTaskMaster;
use App\Models\GovtTaskMasterForm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GovtTaskMasterController extends Controller
{
    public function index()
    {
        $tasks = GovtTaskMaster::with(['phaseMaster', 'creator', 'form'])
            ->orderByRaw("status = 'Inactive'")
            ->orderBy('sort_order')
            ->orderBy('id', 'desc')
            ->get();

        return view('government.task_master.index', compact('tasks'));
    }

    public function create()
    {
        $phases = GovtPhaseMaster::where('status', 'Active')->orderBy('sort_order')->orderBy('name')->get();
        return view('government.task_master.create', compact('phases'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateTask($request);

        $task = GovtTaskMaster::create([
            'govt_phase_master_id' => $validated['govt_phase_master_id'],
            'name'                 => $validated['name'],
            'sort_order'           => $validated['sort_order'] ?? 0,
            'statuses'             => $this->parseStatuses($request->input('statuses')),
            'status'               => 'Active',
            'created_by'           => Auth::id(),
        ]);

        $this->syncFormSchema($task, $request->input('form_schema_json'));

        return redirect()->route('government.task-master.index')
            ->with('success', 'Government Task Master Created Successfully');
    }

    public function edit($id)
    {
        $task = GovtTaskMaster::with('form')->findOrFail($id);
        $phases = GovtPhaseMaster::where('status', 'Active')->orderBy('sort_order')->orderBy('name')->get();
        $formLocked = $task->isFormLocked();
        return view('government.task_master.edit', compact('task', 'phases', 'formLocked'));
    }

    public function update(Request $request, $id)
    {
        $task = GovtTaskMaster::findOrFail($id);
        $validated = $this->validateTask($request, $id);

        $task->update([
            'govt_phase_master_id' => $validated['govt_phase_master_id'],
            'name'                 => $validated['name'],
            'sort_order'           => $validated['sort_order'] ?? $task->sort_order,
            'statuses'             => $this->parseStatuses($request->input('statuses')),
        ]);

        if (!$task->isFormLocked()) {
            $this->syncFormSchema($task, $request->input('form_schema_json'));
        }

        return redirect()->route('government.task-master.index')
            ->with('success', 'Government Task Master Updated Successfully');
    }

    public function destroy($id)
    {
        $task = GovtTaskMaster::findOrFail($id);
        $task->delete();
        return redirect()->route('government.task-master.index')
            ->with('success', 'Government Task Master Deleted Successfully');
    }

    public function status($id)
    {
        $task = GovtTaskMaster::findOrFail($id);
        $task->status = $task->status === 'Active' ? 'Inactive' : 'Active';
        $task->save();

        return redirect()->back()->with('success', 'Status Updated Successfully');
    }

    public function tasksByPhase(int $phaseId): JsonResponse
    {
        $tasks = GovtTaskMaster::where('govt_phase_master_id', $phaseId)
            ->where('status', 'Active')
            ->orderBy('sort_order')->orderBy('name')
            ->get(['id', 'name']);

        return response()->json(['ok' => true, 'tasks' => $tasks]);
    }

    /** Persist or remove the dynamic form schema attached to a task master. */
    private function syncFormSchema(GovtTaskMaster $task, ?string $schemaJson): void
    {
        $fields = [];
        if (!empty($schemaJson)) {
            $decoded = json_decode($schemaJson, true);
            if (is_array($decoded)) {
                foreach ($decoded as $row) {
                    if (!is_array($row)) continue;
                    $label = trim((string) ($row['label'] ?? ''));
                    if ($label === '') continue;
                    $fields[] = [
                        'key'         => (string) ($row['key'] ?? Str::slug($label, '_')),
                        'label'       => $label,
                        'type'        => in_array($row['type'] ?? 'text', ['text','textarea','number','date','select','radio','multiselect','boolean','lookup','lookup_multi','bom','attachment'], true)
                                            ? $row['type'] : 'text',
                        'required'    => !empty($row['required']),
                        'placeholder' => (string) ($row['placeholder'] ?? ''),
                        'options'     => array_values(array_filter(array_map('trim', (array) ($row['options'] ?? [])))),
                        'source'      => (string) ($row['source'] ?? ''),
                    ];
                }
            }
        }

        if (empty($fields)) {
            GovtTaskMasterForm::where('govt_task_master_id', $task->id)->delete();
            return;
        }

        GovtTaskMasterForm::updateOrCreate(
            ['govt_task_master_id' => $task->id],
            ['schema' => $fields]
        );
    }

    private function validateTask(Request $request, $id = null): array
    {
        return $request->validate([
            'govt_phase_master_id' => 'required|exists:govt_phase_masters,id',
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('govt_task_masters', 'name')
                    ->where('govt_phase_master_id', $request->govt_phase_master_id)
                    ->ignore($id),
            ],
            'sort_order' => 'nullable|integer|min:0',
            'statuses'   => 'nullable|string|max:2000',
        ]);
    }

    /** Comma-separated statuses → clean unique array (null = use defaults). */
    private function parseStatuses(?string $raw): ?array
    {
        $list = collect(explode(',', (string) $raw))
            ->map(fn ($s) => trim($s))->filter()->unique()->values()->all();

        return empty($list) ? null : $list;
    }
}
