<?php

namespace App\Http\Controllers\Government;

use App\Http\Controllers\Controller;
use App\Models\GovtPhaseMaster;
use App\Models\GovtProjectTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * The "project master" for government: reusable templates of phases + tasks
 * (with one BOM task and one Dispatch task) that every site of a project is
 * built from.
 */
class GovtProjectTemplateController extends Controller
{
    public function index()
    {
        $templates = GovtProjectTemplate::with(['phases.phaseMaster', 'phases.tasks.taskMaster', 'creator'])
            ->withCount('phases')
            ->orderByRaw("status = 'Inactive'")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('government.template.index', compact('templates'));
    }

    public function create()
    {
        return view('government.template.create', [
            'phaseMasters' => $this->loadActivePhaseMasters(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateTemplate($request);

        DB::transaction(function () use ($validated, $request) {
            $template = GovtProjectTemplate::create([
                'name'        => $validated['name'],
                'description' => $validated['description'] ?? null,
                'site_form'   => $this->parseSiteForm($request),
                'status'      => 'Active',
                'created_by'  => Auth::id(),
            ]);

            $this->syncPhasesAndTasks($template, $request->input('phases', []));
        });

        return redirect()->route('government.project-master.index')
            ->with('success', 'Government Project Template Created Successfully');
    }

    public function show($id)
    {
        $template = GovtProjectTemplate::with([
            'phases.phaseMaster',
            'phases.tasks.taskMaster.form',
            'creator',
        ])->findOrFail($id);

        return view('government.template.show', compact('template'));
    }

    public function edit($id)
    {
        $template = GovtProjectTemplate::with(['phases.phaseMaster', 'phases.tasks.taskMaster'])
            ->findOrFail($id);

        return view('government.template.edit', [
            'template'     => $template,
            'phaseMasters' => $this->loadActivePhaseMasters(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $template = GovtProjectTemplate::findOrFail($id);
        $validated = $this->validateTemplate($request, $id);

        DB::transaction(function () use ($template, $validated, $request) {
            $template->update([
                'name'        => $validated['name'],
                'description' => $validated['description'] ?? null,
                'site_form'   => $this->parseSiteForm($request),
            ]);

            $template->phases()->delete();
            $this->syncPhasesAndTasks($template, $request->input('phases', []));
        });

        return redirect()->route('government.project-master.index')
            ->with('success', 'Government Project Template Updated Successfully');
    }

    public function destroy($id)
    {
        $template = GovtProjectTemplate::withCount('projects')->findOrFail($id);

        if ($template->projects_count > 0) {
            return redirect()->back()->with('error', 'Cannot delete: this template is in use by one or more government projects.');
        }

        $template->delete();

        return redirect()->route('government.project-master.index')
            ->with('success', 'Government Project Template Deleted Successfully');
    }

    public function status($id)
    {
        $template = GovtProjectTemplate::findOrFail($id);
        $template->status = $template->status === 'Active' ? 'Inactive' : 'Active';
        $template->save();

        return redirect()->back()->with('success', 'Status Updated Successfully');
    }

    /**
     * Decode the Site Add Form schema posted by the form builder. Keeps only the
     * recognised field shape; returns null when empty so the column stays NULL.
     */
    private function parseSiteForm(Request $request): ?array
    {
        $decoded = json_decode((string) $request->input('site_form_json', ''), true);
        if (!is_array($decoded) || empty($decoded)) {
            return null;
        }

        $fields = [];
        foreach ($decoded as $f) {
            if (empty($f['key']) || empty($f['label'])) {
                continue;
            }
            if (($f['type'] ?? '') === 'bom') {
                continue; // BOM is not allowed on the site form
            }
            $fields[] = [
                'key'         => (string) $f['key'],
                'label'       => (string) $f['label'],
                'type'        => (string) ($f['type'] ?? 'text'),
                'required'    => (bool) ($f['required'] ?? false),
                'placeholder' => (string) ($f['placeholder'] ?? ''),
                'options'     => array_values(array_filter((array) ($f['options'] ?? []))),
                'source'      => (string) ($f['source'] ?? ''),
            ];
        }
        return $fields ?: null;
    }

    private function loadActivePhaseMasters()
    {
        return GovtPhaseMaster::with(['activeTasks' => fn ($q) => $q->orderBy('sort_order')->orderBy('name')])
            ->where('status', 'Active')
            ->orderBy('sort_order')->orderBy('name')
            ->get();
    }

    private function validateTemplate(Request $request, $id = null): array
    {
        $validated = $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('govt_project_templates', 'name')->ignore($id),
            ],
            'description' => 'nullable|string',
            'phases' => 'required|array|min:1',
            'phases.*.govt_phase_master_id' => [
                'required', 'integer', 'distinct',
                Rule::exists('govt_phase_masters', 'id'),
            ],
            'phases.*.tasks' => 'nullable|array',
            'phases.*.tasks.*.govt_task_master_id' => [
                'required', 'integer',
                Rule::exists('govt_task_masters', 'id'),
            ],
            'phases.*.tasks.*.task_kind' => 'nullable|in:normal,bom,dispatch',
        ], [
            'phases.required' => 'Add at least one phase.',
            'phases.*.govt_phase_master_id.required' => 'Select a phase.',
            'phases.*.govt_phase_master_id.distinct' => 'The same phase has been added more than once.',
            'phases.*.tasks.*.govt_task_master_id.required' => 'Select a task.',
        ]);

        // Exactly one BOM task and one Dispatch task per template.
        $bomCount = 0;
        $dispatchCount = 0;
        foreach ($validated['phases'] ?? [] as $phase) {
            foreach ($phase['tasks'] ?? [] as $task) {
                if (empty($task['govt_task_master_id'])) {
                    continue;
                }
                $kind = $task['task_kind'] ?? 'normal';
                if ($kind === 'bom') {
                    $bomCount++;
                } elseif ($kind === 'dispatch') {
                    $dispatchCount++;
                }
            }
        }

        $problems = [];
        if ($bomCount !== 1) {
            $problems[] = $bomCount === 0
                ? 'Mark exactly one task as the BOM Task.'
                : "Only one BOM Task is allowed (you marked {$bomCount}).";
        }
        if ($dispatchCount !== 1) {
            $problems[] = $dispatchCount === 0
                ? 'Mark exactly one task as the Dispatch Task.'
                : "Only one Dispatch Task is allowed (you marked {$dispatchCount}).";
        }
        if (!empty($problems)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'phases' => implode(' ', $problems),
            ]);
        }

        return $validated;
    }

    private function syncPhasesAndTasks(GovtProjectTemplate $template, array $phases): void
    {
        foreach (array_values($phases) as $phaseIndex => $phaseData) {
            $phase = $template->phases()->create([
                'govt_phase_master_id' => $phaseData['govt_phase_master_id'],
                'sort_order'           => $phaseIndex,
            ]);

            $tasks = $phaseData['tasks'] ?? [];
            $seenTaskIds = [];

            foreach (array_values($tasks) as $taskIndex => $taskData) {
                $taskMasterId = $taskData['govt_task_master_id'] ?? null;
                if (!$taskMasterId || in_array($taskMasterId, $seenTaskIds, true)) {
                    continue;
                }

                $kind = $taskData['task_kind'] ?? 'normal';
                $phase->tasks()->create([
                    'govt_task_master_id' => $taskMasterId,
                    'is_bom'              => $kind === 'bom',
                    'is_dispatch'         => $kind === 'dispatch',
                    'sort_order'          => $taskIndex,
                ]);

                $seenTaskIds[] = $taskMasterId;
            }
        }
    }
}
