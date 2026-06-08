<?php

namespace App\Http\Controllers\Government;

use App\Exports\GovtPivotExport;
use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\GovtPhaseMaster;
use App\Models\GovtProject;
use App\Models\GovtSavedReport;
use App\Models\GovtTaskMaster;
use App\Services\GovtDynamicReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

/**
 * The "build-your-own" report builder for a government project. The heavy
 * lifting is in GovtDynamicReportService; this controller wires the shell view,
 * the AJAX preview, and PDF / Excel exports (which reuse the same matrix shape
 * and therefore the existing report_pdf view + GovtReportExport).
 */
class GovtDynamicReportController extends Controller
{
    public function index(Request $request, $projectId, GovtDynamicReportService $service)
    {
        $project = GovtProject::with('template')->findOrFail($projectId);

        $projectDistricts = District::with('state')
            ->whereIn('id', $project->sites()->pluck('district_id')->filter()->unique())
            ->orderBy('name')->get();

        $projectPhases = GovtPhaseMaster::whereIn('id', function ($q) use ($project) {
            $q->select('govt_phase_master_id')->from('govt_template_phases')
                ->where('govt_project_template_id', $project->govt_project_template_id);
        })->orderBy('sort_order')->orderBy('name')->get(['id', 'name']);

        $projectTasks = GovtTaskMaster::with('phaseMaster')
            ->whereIn('id', function ($q) use ($project) {
                $q->select('tt.govt_task_master_id')->from('govt_template_tasks as tt')
                    ->join('govt_template_phases as tp', 'tt.govt_template_phase_id', '=', 'tp.id')
                    ->where('tp.govt_project_template_id', $project->govt_project_template_id);
            })
            ->orderBy('sort_order')->orderBy('name')
            ->get(['id', 'name', 'govt_phase_master_id'])
            ->groupBy(fn ($t) => optional($t->phaseMaster)->name ?? 'Other');

        $formFields = $this->siteFormFields($project);

        return view('government.project.report_builder', [
            'project'          => $project,
            'grains'           => GovtDynamicReportService::GRAINS,
            'layouts'          => GovtDynamicReportService::LAYOUTS,
            'measures'         => GovtDynamicReportService::MEASURES,
            'dimsByGrain'      => [
                'site' => $service->dimensionsFor('site', $formFields),
                'task' => $service->dimensionsFor('task', $formFields),
            ],
            'projectDistricts' => $projectDistricts,
            'projectPhases'    => $projectPhases,
            'projectTasks'     => $projectTasks,
            'statusOptions'    => $this->statusOptions($project),
            'prebuiltReports'  => $this->prebuiltReports(),
            'savedReports'     => GovtSavedReport::where('govt_project_id', $project->id)
                ->orderBy('name')->get(['id', 'name', 'config']),
        ]);
    }

    /** Persist a report-builder configuration for one-click reopening. */
    public function save(Request $request, $projectId): JsonResponse
    {
        $project = GovtProject::findOrFail($projectId);

        $v = $request->validate([
            'name'   => 'required|string|max:120',
            'config' => 'required|array',
        ]);

        $report = GovtSavedReport::create([
            'govt_project_id' => $project->id,
            'name'            => trim($v['name']),
            'config'          => $this->sanitizeConfig($v['config']),
            'created_by'      => $request->user()?->id,
        ]);

        return response()->json([
            'ok'     => true,
            'report' => ['id' => $report->id, 'name' => $report->name, 'config' => $report->config],
        ]);
    }

    public function destroy($projectId, $reportId): JsonResponse
    {
        GovtSavedReport::where('govt_project_id', $projectId)->where('id', $reportId)->delete();

        return response()->json(['ok' => true]);
    }

    public function data(Request $request, $projectId, GovtDynamicReportService $service): JsonResponse
    {
        $project = GovtProject::with('template')->findOrFail($projectId);
        $report = $service->build($project, $this->collectConfig($request, $project));

        return response()->json(['ok' => true, 'report' => $report]);
    }

    public function pdf(Request $request, $projectId, GovtDynamicReportService $service)
    {
        $project = GovtProject::with('template')->findOrFail($projectId);
        $report = $service->build($project, $this->collectConfig($request, $project));

        $orientation = (int) ($report['leaf_count'] ?? 0) + count($report['row_dims'] ?? []) > 6 ? 'landscape' : 'portrait';
        $pdf = Pdf::loadView('government.project.report_builder_pdf', [
            'project' => $project, 'report' => $report,
        ])->setPaper('a4', $orientation);

        $name = 'GovtReport-' . Str::slug($project->name) . '-custom-' . now()->format('Ymd_His') . '.pdf';
        return $pdf->stream($name);
    }

    public function excel(Request $request, $projectId, GovtDynamicReportService $service)
    {
        $project = GovtProject::with('template')->findOrFail($projectId);
        $report = $service->build($project, $this->collectConfig($request, $project));

        $name = 'GovtReport-' . Str::slug($project->name) . '-custom-' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new GovtPivotExport($report), $name);
    }

    // ---------------------------------------------------------------- helpers

    /**
     * The built-in ("Prebuilt") reports shown in the reports list. Each is the
     * same config shape the builder posts, so clicking one just fills the form.
     */
    private function prebuiltReports(): array
    {
        $r = fn ($name, $cfg) => ['name' => $name, 'config' => $cfg];
        return [
            $r('Tasks × Custom Status by District', [
                'grain' => 'task', 'layout' => 'pivot', 'rows' => ['district'],
                'cols' => ['task', 'task_custom_status'], 'measures' => ['count'], 'subtotals' => true,
            ]),
            $r('Tasks × Custom Status by Contractor', [
                'grain' => 'task', 'layout' => 'pivot', 'rows' => ['contractor'],
                'cols' => ['task', 'task_custom_status'], 'measures' => ['count'], 'subtotals' => true,
            ]),
            $r('Tasks × Static Status by District', [
                'grain' => 'task', 'layout' => 'pivot', 'rows' => ['district'],
                'cols' => ['task', 'task_status'], 'measures' => ['count'], 'subtotals' => true,
            ]),
            $r('Site Status by District', [
                'grain' => 'site', 'layout' => 'pivot', 'rows' => ['district'],
                'cols' => ['site_status'], 'measures' => ['count'], 'subtotals' => false,
            ]),
            $r('Completion % by Phase', [
                'grain' => 'task', 'layout' => 'pivot', 'rows' => ['phase'],
                'cols' => [], 'measures' => ['completion_pct', 'count'], 'subtotals' => false,
            ]),
        ];
    }

    /** Keep only the recognised builder keys when persisting a config. */
    private function sanitizeConfig(array $cfg): array
    {
        $arr = fn ($v) => array_values(array_filter((array) $v, fn ($x) => is_scalar($x)));
        return [
            'grain'     => (string) ($cfg['grain'] ?? 'site'),
            'layout'    => (string) ($cfg['layout'] ?? 'pivot'),
            'rows'      => $arr($cfg['rows'] ?? []),
            'cols'      => $arr($cfg['cols'] ?? []),
            'measures'  => $arr($cfg['measures'] ?? []),
            'subtotals' => !empty($cfg['subtotals']) && $cfg['subtotals'] !== '0',
            'fields'    => $arr($cfg['fields'] ?? []),
            'districts' => array_map('intval', $arr($cfg['districts'] ?? [])),
            'phase'     => $cfg['phase'] ?? null,
            'task'      => $cfg['task'] ?? null,
            'statuses'  => $arr($cfg['statuses'] ?? []),
        ];
    }

    /** The template's dynamic site-form fields (key/label/type), or []. */
    private function siteFormFields(GovtProject $project): array
    {
        return array_values(array_filter(
            (array) (optional($project->template)->site_form ?? []),
            fn ($f) => is_array($f) && !empty($f['key'])
        ));
    }

    /** Distinct statuses actually present in this project (sites + tasks), de-duped. */
    private function statusOptions(GovtProject $project): array
    {
        $siteStatuses = DB::table('govt_sites')
            ->where('govt_project_id', $project->id)
            ->whereNotNull('status')->where('status', '!=', '')
            ->distinct()->pluck('status');

        $taskStatuses = DB::table('govt_site_tasks as t')
            ->join('govt_site_phases as p', 't.govt_site_phase_id', '=', 'p.id')
            ->join('govt_sites as s', 'p.govt_site_id', '=', 's.id')
            ->where('s.govt_project_id', $project->id)
            ->whereNotNull('t.status')->where('t.status', '!=', '')
            ->distinct()->pluck('t.status');

        return $siteStatuses->merge($taskStatuses)->unique()->sort()->values()->all();
    }

    private function collectConfig(Request $request, GovtProject $project): array
    {
        $v = Validator::make($request->all(), [
            'grain'        => 'nullable|string',
            'layout'       => 'nullable|string',
            'rows'         => 'nullable|array',
            'rows.*'       => 'string',
            'cols'         => 'nullable|array',
            'cols.*'       => 'string',
            'measures'     => 'nullable|array',
            'measures.*'   => 'string',
            'subtotals'    => 'nullable|boolean',
            'fields'       => 'nullable|array',
            'fields.*'     => 'string',
            'districts'    => 'nullable|array',
            'districts.*'  => 'integer',
            'phase'        => 'nullable|integer',
            'task'         => 'nullable|integer',
            'statuses'     => 'nullable|array',
            'statuses.*'   => 'string',
        ])->validate();

        return [
            'grain'    => $v['grain'] ?? 'site',
            'layout'   => $v['layout'] ?? 'pivot',
            'rows'      => $v['rows'] ?? [],
            'cols'      => $v['cols'] ?? [],
            'measures'  => $v['measures'] ?? [],
            'subtotals' => !empty($v['subtotals']),
            'fields'    => $v['fields'] ?? [],
            'siteFormFields' => $this->siteFormFields($project),
            'filters'  => [
                'districts' => $v['districts'] ?? [],
                'phase'     => $v['phase'] ?? null,
                'task'      => $v['task'] ?? null,
                'statuses'  => $v['statuses'] ?? [],
            ],
        ];
    }
}
