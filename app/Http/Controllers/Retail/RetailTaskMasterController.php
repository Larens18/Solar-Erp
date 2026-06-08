<?php

namespace App\Http\Controllers\Retail;

use App\Http\Controllers\Controller;
use App\Models\RetailPhaseMaster;
use App\Models\RetailTaskMaster;
use App\Models\RetailTaskMasterForm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RetailTaskMasterController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
        $this->middleware('permission:Retail-Task-Master-Index', ['only' => ['index']]);
        $this->middleware('permission:Retail-Task-Master-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Retail-Task-Master-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Retail-Task-Master-View', ['only' => ['show']]);
        $this->middleware('permission:Retail-Task-Master-Active', ['only' => ['status']]);
    }

    public function index()
    {
        $tasks = RetailTaskMaster::with(['phaseMaster', 'creator', 'form'])
            ->orderByRaw("status = 'Inactive'")
            ->orderBy('sort_order')
            ->orderBy('id', 'desc')
            ->get();

        return view('retail.task_master.index', compact('tasks'));
    }

    public function create()
    {
        $phases = RetailPhaseMaster::where('status', 'Active')->orderBy('sort_order')->orderBy('name')->get();
        return view('retail.task_master.create', compact('phases'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateTask($request);

        $task = RetailTaskMaster::create([
            'retail_phase_master_id' => $validated['retail_phase_master_id'],
            'name' => $validated['name'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'status' => 'Active',
            'created_by' => Auth::id(),
        ]);

        $this->syncFormSchema($task, $request->input('form_schema_json'));

        return redirect()->route('retail.task-master.index')
            ->with('success', 'Task Master Created Successfully');
    }

    public function show($id)
    {
        $task = RetailTaskMaster::with(['phaseMaster', 'creator', 'form'])->findOrFail($id);
        return view('retail.task_master.show', compact('task'));
    }

    public function edit($id)
    {
        $task = RetailTaskMaster::with('form')->findOrFail($id);
        $phases = RetailPhaseMaster::where('status', 'Active')->orderBy('sort_order')->orderBy('name')->get();
        $formLocked = $task->isFormLocked();
        return view('retail.task_master.edit', compact('task', 'phases', 'formLocked'));
    }

    public function update(Request $request, $id)
    {
        $task = RetailTaskMaster::findOrFail($id);
        $validated = $this->validateTask($request, $id);

        $task->update([
            'retail_phase_master_id' => $validated['retail_phase_master_id'],
            'name' => $validated['name'],
            'sort_order' => $validated['sort_order'] ?? $task->sort_order,
        ]);

        // Server-side guard: refuse to touch the schema once the task has
        // been picked up by an actual project (engagement).
        if (!$task->isFormLocked()) {
            $this->syncFormSchema($task, $request->input('form_schema_json'));
        }

        return redirect()->route('retail.task-master.index')
            ->with('success', 'Task Master Updated Successfully');
    }

    public function destroy($id)
    {
        $task = RetailTaskMaster::findOrFail($id);
        $task->delete();
        return redirect()->route('retail.task-master.index')
            ->with('success', 'Task Master Deleted Successfully');
    }

    public function status($id)
    {
        $task = RetailTaskMaster::findOrFail($id);
        $task->status = $task->status === 'Active' ? 'Inactive' : 'Active';
        $task->save();

        return redirect()->back()->with('success', 'Status Updated Successfully');
    }

    public function quickStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'retail_phase_master_id' => 'required|exists:retail_phase_masters,id',
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('retail_task_masters', 'name')
                    ->where('retail_phase_master_id', $request->retail_phase_master_id),
            ],
            'form_schema_json' => 'nullable|string',
        ]);

        $task = RetailTaskMaster::create([
            'retail_phase_master_id' => $validated['retail_phase_master_id'],
            'name' => $validated['name'],
            'status' => 'Active',
            'created_by' => Auth::id(),
        ]);

        $this->syncFormSchema($task, $request->input('form_schema_json'));

        return response()->json([
            'ok' => true,
            'task' => [
                'id' => $task->id,
                'name' => $task->name,
                'retail_phase_master_id' => $task->retail_phase_master_id,
            ],
        ]);
    }

    public function tasksByPhase(int $phaseId): JsonResponse
    {
        $tasks = RetailTaskMaster::where('retail_phase_master_id', $phaseId)
            ->where('status', 'Active')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json([
            'ok' => true,
            'tasks' => $tasks,
        ]);
    }

    /**
     * Persist or remove the dynamic form schema attached to a task master.
     * Empty / no-fields payloads delete an existing schema.
     */
    private function syncFormSchema(RetailTaskMaster $task, ?string $schemaJson): void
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
                        'type'        => in_array($row['type'] ?? 'text', ['text','textarea','number','date','select','radio','multiselect','boolean','lookup','lookup_multi','bom'], true)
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
            RetailTaskMasterForm::where('retail_task_master_id', $task->id)->delete();
            return;
        }

        RetailTaskMasterForm::updateOrCreate(
            ['retail_task_master_id' => $task->id],
            ['schema' => $fields]
        );
    }

    private function validateTask(Request $request, $id = null): array
    {
        return $request->validate([
            'retail_phase_master_id' => 'required|exists:retail_phase_masters,id',
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('retail_task_masters', 'name')
                    ->where('retail_phase_master_id', $request->retail_phase_master_id)
                    ->ignore($id),
            ],
            'sort_order' => 'nullable|integer|min:0',
        ]);
    }
}
