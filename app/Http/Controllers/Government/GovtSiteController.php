<?php

namespace App\Http\Controllers\Government;

use App\Exports\GovtSitesExport;
use App\Http\Controllers\Controller;
use App\Imports\GovtSitesImport;
use App\Models\GovtProject;
use App\Models\GovtSite;
use App\Models\GovtSitePhase;
use App\Models\GovtSiteTask;
use App\Services\GovtSiteFactory;
use App\Services\RetailAssignmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class GovtSiteController extends Controller
{
    /** Add a single site to a project (template instantiated onto it). */
    public function store(Request $request, $projectId, GovtSiteFactory $factory)
    {
        $project = GovtProject::with('template')->findOrFail($projectId);

        // The template's dynamic "Add Site" form (if any) contributes extra rules.
        $siteForm = (array) (optional($project->template)->site_form ?? []);
        [$formRules, $formMessages] = $this->siteFormRules($siteForm);

        $validated = $request->validate(array_merge([
            'district_id'    => 'required|integer|exists:districts,id',
            'block'          => 'required|string|max:255',
            'village'        => 'required|string|max:255',
            // site_code holds the unique "Site ID" (unique within the project).
            'site_code'      => ['required', 'string', 'max:255',
                Rule::unique('govt_sites', 'site_code')->where('govt_project_id', $project->id)],
            'habitation'     => 'nullable|string|max:255',
            'address'        => 'nullable|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'contact_phone'  => 'nullable|string|max:50',
        ], $formRules), $formMessages, ['site_code' => 'Site ID']);

        $formData = $this->collectFormData($siteForm, $request->input('form_data', []));

        DB::transaction(function () use ($project, $validated, $factory, $formData) {
            $factory->create($project, [
                'district_id'    => $validated['district_id'],
                // The village is used as the site's display name.
                'name'           => $validated['village'],
                'site_code'      => $validated['site_code'],
                'block'          => $validated['block'],
                'village'        => $validated['village'],
                'habitation'     => $validated['habitation'] ?? null,
                'address'        => $validated['address'] ?? null,
                'contact_person' => $validated['contact_person'] ?? null,
                'contact_phone'  => $validated['contact_phone'] ?? null,
                'status'         => 'Pending',
                'form_data'      => $formData ?: null,
                'created_by'     => Auth::id(),
            ]);
        });

        return redirect()->route('government.projects.show', $project->id)
            ->with('success', 'Site added.');
    }

    /** Build validation rules + messages from a site form schema. */
    private function siteFormRules(array $schema): array
    {
        $rules = [];
        $messages = [];
        foreach ($schema as $field) {
            $key = $field['key'] ?? null;
            if (!$key) continue;
            $type  = $field['type'] ?? 'text';
            $label = $field['label'] ?? $key;
            $base  = !empty($field['required']) ? 'required' : 'nullable';

            switch ($type) {
                case 'number':
                    $rules["form_data.$key"] = "$base|numeric"; break;
                case 'date':
                    $rules["form_data.$key"] = "$base|date"; break;
                case 'boolean':
                    $rules["form_data.$key"] = "$base|in:Yes,No"; break;
                case 'select':
                case 'radio':
                    $opts = $field['options'] ?? [];
                    $rules["form_data.$key"] = "$base|string" . (empty($opts) ? '' : '|in:' . implode(',', $opts));
                    break;
                case 'multiselect':
                case 'lookup_multi':
                    $rules["form_data.$key"] = "$base|array"; break;
                default: // text, textarea, lookup
                    $rules["form_data.$key"] = "$base|string|max:5000";
            }
            $messages["form_data.$key.required"] = $label . ' is required.';
        }
        return [$rules, $messages];
    }

    /** Keep only schema-defined keys; drop empties. */
    private function collectFormData(array $schema, array $input): array
    {
        $out = [];
        foreach ($schema as $field) {
            $key = $field['key'] ?? null;
            if (!$key || !array_key_exists($key, $input)) continue;
            $val = $input[$key];
            if (is_array($val)) {
                $val = array_values(array_filter($val, fn ($v) => $v !== '' && $v !== null));
                if (!empty($val)) $out[$key] = $val;
            } elseif ($val !== '' && $val !== null) {
                $out[$key] = $val;
            }
        }
        return $out;
    }

    public function destroy($projectId, $siteId)
    {
        $site = GovtSite::where('govt_project_id', $projectId)->findOrFail($siteId);
        $site->delete();

        return redirect()->route('government.projects.show', $projectId)
            ->with('success', 'Site deleted.');
    }

    /** Per-site management: phases + tasks status, with assignment per level. */
    public function manage($projectId, $siteId)
    {
        $project = GovtProject::findOrFail($projectId);
        $site = GovtSite::with([
            'district.state',
            'assignedEmployee', 'assignedContractor',
            'phases.phaseMaster',
            'phases.assignedEmployee', 'phases.assignedContractor',
            'phases.tasks.taskMaster.form',
            'phases.tasks.submission',
            'phases.tasks.bomSelection',
            'phases.tasks.dispatches',
            'phases.tasks.assignedEmployee', 'phases.tasks.assignedContractor',
        ])->where('govt_project_id', $projectId)->findOrFail($siteId);

        $siteStatuses  = ['Pending', 'In Progress', 'Completed', 'On Hold', 'Cancelled'];
        $phaseStatuses = ['Pending', 'In Progress', 'Completed', 'On Hold'];
        // Every task now carries the static lifecycle status; tasks whose master
        // defines custom statuses also get a second (custom) dropdown.
        $taskStatuses  = \App\Models\GovtTaskMaster::STATIC_STATUSES;

        return view('government.site.manage', compact('project', 'site', 'siteStatuses', 'phaseStatuses', 'taskStatuses'));
    }

    public function updateManage(Request $request, $projectId, $siteId)
    {
        $site = GovtSite::with('phases.tasks')->where('govt_project_id', $projectId)->findOrFail($siteId);

        $validated = $request->validate([
            'site_status'             => 'required|in:Pending,In Progress,Completed,On Hold,Cancelled',
            'phases'                  => 'nullable|array',
            // Statuses are user-definable per phase/task master, so accept any label.
            'phases.*.status'         => 'required|string|max:50',
            'phases.*.started_at'     => 'nullable|date',
            'phases.*.ended_at'       => 'nullable|date|after_or_equal:phases.*.started_at',
            'phases.*.running_remarks'=> 'nullable|string',
            'phases.*.remarks'        => 'nullable|string',
            'tasks'                   => 'nullable|array',
            'tasks.*.status'          => 'required|string|max:50',
            'tasks.*.custom_status'   => 'nullable|string|max:50',
            'tasks.*.started_at'      => 'nullable|date',
            'tasks.*.ended_at'        => 'nullable|date|after_or_equal:tasks.*.started_at',
            'tasks.*.running_remarks' => 'nullable|string',
            'tasks.*.remarks'         => 'nullable|string',
        ]);

        DB::transaction(function () use ($site, $validated, $request) {
            $site->update(['status' => $validated['site_status']]);

            $phaseIds = $site->phases->pluck('id')->all();
            $taskIds  = $site->phases->flatMap->tasks->pluck('id')->all();

            foreach ((array) $request->input('phases', []) as $phaseId => $data) {
                if (!in_array((int) $phaseId, $phaseIds, true)) continue;
                GovtSitePhase::where('id', $phaseId)->update([
                    'status'          => $data['status'],
                    'started_at'      => $data['started_at'] ?? null,
                    'ended_at'        => $data['ended_at'] ?? null,
                    'running_remarks' => $data['running_remarks'] ?? null,
                    'remarks'         => $data['remarks'] ?? null,
                ]);
            }

            foreach ((array) $request->input('tasks', []) as $taskId => $data) {
                if (!in_array((int) $taskId, $taskIds, true)) continue;
                GovtSiteTask::where('id', $taskId)->update([
                    'status'          => $data['status'],
                    'custom_status'   => ($data['custom_status'] ?? '') !== '' ? $data['custom_status'] : null,
                    'started_at'      => $data['started_at'] ?? null,
                    'ended_at'        => $data['ended_at'] ?? null,
                    'running_remarks' => $data['running_remarks'] ?? null,
                    'remarks'         => $data['remarks'] ?? null,
                ]);
            }
        });

        return redirect()->route('government.projects.sites.manage', [$projectId, $siteId])
            ->with('success', 'Site updated.');
    }

    /** Bulk-set the status of the selected sites. */
    public function bulkStatus(Request $request, $projectId): JsonResponse
    {
        $validated = $request->validate([
            'site_ids'   => 'required|array|min:1',
            'site_ids.*' => 'integer',
            'status'     => 'required|in:Pending,In Progress,Completed,On Hold,Cancelled',
        ]);

        $count = GovtSite::where('govt_project_id', $projectId)
            ->whereIn('id', $validated['site_ids'])
            ->update(['status' => $validated['status']]);

        return response()->json([
            'ok' => true,
            'message' => "{$count} site(s) set to {$validated['status']}.",
        ]);
    }

    /** Bulk-assign employee and/or contractor to the selected sites. */
    public function bulkAssign(Request $request, $projectId, RetailAssignmentService $service): JsonResponse
    {
        $validated = $request->validate([
            'site_ids'               => 'required|array|min:1',
            'site_ids.*'             => 'integer',
            'assigned_employee_id'   => ['nullable', 'integer',
                Rule::exists('employees', 'id')->where('status', 'Active')],
            'assigned_contractor_id' => 'nullable|integer|exists:contractors,id',
        ], [
            'assigned_employee_id.exists' => 'That employee is inactive and cannot be assigned.',
        ]);

        if (!$request->filled('assigned_employee_id') && !$request->filled('assigned_contractor_id')) {
            return response()->json(['ok' => false, 'message' => 'Choose an employee and/or a contractor to assign.'], 422);
        }

        $sites = GovtSite::where('govt_project_id', $projectId)
            ->whereIn('id', $validated['site_ids'])
            ->get();

        DB::transaction(function () use ($sites, $request, $service) {
            foreach ($sites as $site) {
                // Only change a field that was actually provided; keep the other as-is.
                $emp = $request->filled('assigned_employee_id')
                    ? (int) $request->assigned_employee_id
                    : $site->assigned_employee_id;
                $con = $request->filled('assigned_contractor_id')
                    ? (int) $request->assigned_contractor_id
                    : $site->assigned_contractor_id;

                $service->apply($site, $emp ?: null, $con ?: null, Auth::id());
            }
        });

        return response()->json(['ok' => true, 'message' => $sites->count() . ' site(s) assigned.']);
    }

    /** Import many sites from an Excel/CSV sheet. */
    public function import(Request $request, $projectId, GovtSiteFactory $factory)
    {
        $project = GovtProject::findOrFail($projectId);

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt',
        ]);

        $import = new GovtSitesImport($project, $factory);
        Excel::import($import, $request->file('file'));

        $msg = "{$import->importedCount} site(s) imported.";
        if (!empty($import->errors)) {
            $msg .= ' ' . count($import->errors) . ' row(s) skipped.';
            return redirect()->route('government.projects.show', $project->id)
                ->with('success', $msg)
                ->with('import_errors', array_slice($import->errors, 0, 50));
        }

        return redirect()->route('government.projects.show', $project->id)->with('success', $msg);
    }

    public function export($projectId)
    {
        $project = GovtProject::findOrFail($projectId);
        $name = 'govt-sites-' . \Illuminate\Support\Str::slug($project->name) . '-' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new GovtSitesExport($project), $name);
    }

    /** A headings-only sheet users can fill and import. */
    public function importTemplate()
    {
        return Excel::download(new GovtSitesExport(null, true), 'govt-sites-import-template.xlsx');
    }
}
