<?php

namespace App\Http\Controllers\Government;

use App\Exports\GovtReportExport;
use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\GovtPhaseMaster;
use App\Models\GovtProject;
use App\Models\GovtTaskMaster;
use App\Services\GovtReportService;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class GovtReportController extends Controller
{
    /** The report shell (selectors + filters + table area). Data loads via AJAX. */
    public function index(Request $request, $projectId)
    {
        $project = GovtProject::with('template')->findOrFail($projectId);
        $type = $this->validType($request->query('type', 'task_status'));

        // Filter options derived from this project's sites + template.
        $projectDistricts = District::with('state')
            ->whereIn('id', $project->sites()->pluck('district_id')->filter()->unique())
            ->orderBy('name')->get();
        $projectPhases = GovtPhaseMaster::whereIn('id', function ($q) use ($project) {
            $q->select('govt_phase_master_id')->from('govt_template_phases')
                ->where('govt_project_template_id', $project->govt_project_template_id);
        })->orderBy('sort_order')->orderBy('name')->get(['id', 'name']);

        // Tasks (in this project's template) grouped by phase for an optgroup picker.
        $projectTasks = GovtTaskMaster::with('phaseMaster')
            ->whereIn('id', function ($q) use ($project) {
                $q->select('tt.govt_task_master_id')->from('govt_template_tasks as tt')
                    ->join('govt_template_phases as tp', 'tt.govt_template_phase_id', '=', 'tp.id')
                    ->where('tp.govt_project_template_id', $project->govt_project_template_id);
            })
            ->orderBy('sort_order')->orderBy('name')
            ->get(['id', 'name', 'govt_phase_master_id', 'statuses'])
            ->groupBy(fn ($t) => optional($t->phaseMaster)->name ?? 'Other');

        return view('government.project.report', [
            'project'          => $project,
            'type'             => $type,
            'reportTypes'      => GovtReportService::TYPES,
            'projectDistricts' => $projectDistricts,
            'projectPhases'    => $projectPhases,
            'projectTasks'     => $projectTasks,
        ]);
    }

    /** JSON payload — used by the report view's AJAX. */
    public function data(Request $request, $projectId, GovtReportService $service): JsonResponse
    {
        $project = GovtProject::findOrFail($projectId);
        $type = $this->validType($request->query('type'));
        $filters = $this->collectFilters($request);

        $report = $service->build($project, $type, $filters);

        return response()->json(['ok' => true, 'report' => $report]);
    }

    /** Download a colour-coded PDF of the current report. */
    public function pdf(Request $request, $projectId, GovtReportService $service)
    {
        $project = GovtProject::with('template')->findOrFail($projectId);
        $type = $this->validType($request->query('type'));
        $filters = $this->collectFilters($request);
        $report = $service->build($project, $type, $filters);

        $orientation = count($report['columns'] ?? []) > 6 ? 'landscape' : 'portrait';
        $pdf = Pdf::loadView('government.project.report_pdf', [
            'project' => $project, 'report' => $report,
        ])->setPaper('a4', $orientation);

        $name = 'GovtReport-' . Str::slug($project->name) . '-' . $type . '-' . now()->format('Ymd_His') . '.pdf';
        return $pdf->stream($name);
    }

    /** Download a colour-coded Excel of the current report. */
    public function excel(Request $request, $projectId, GovtReportService $service)
    {
        $project = GovtProject::findOrFail($projectId);
        $type = $this->validType($request->query('type'));
        $filters = $this->collectFilters($request);
        $report = $service->build($project, $type, $filters);

        $name = 'GovtReport-' . Str::slug($project->name) . '-' . $type . '-' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new GovtReportExport($report), $name);
    }

    // ---------------------------------------------------------------- helpers

    private function validType(?string $type): string
    {
        $types = array_keys(GovtReportService::TYPES);
        return in_array($type, $types, true) ? $type : 'task_status';
    }

    private function collectFilters(Request $request): array
    {
        $v = Validator::make($request->all(), [
            'districts'   => 'nullable|array',
            'districts.*' => 'integer',
            'phase'       => 'nullable|integer',
            'task'        => 'nullable|integer',
        ])->validate();

        return [
            'districts' => $v['districts'] ?? [],
            'phase'     => $v['phase'] ?? null,
            'task'      => $v['task']  ?? null,
        ];
    }
}
