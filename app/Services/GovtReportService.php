<?php

namespace App\Services;

use App\Models\GovtPhaseMaster;
use App\Models\GovtProject;
use App\Models\GovtTaskMaster;
use Illuminate\Support\Facades\DB;

/**
 * Builds matrix-style, colour-coded reports for one government project.
 *
 * Every report returns the same shape so the preview view, PDF and Excel
 * exporter can render it the same way:
 *   [
 *     type, title, subtitle, legend,
 *     row_label,
 *     columns: [{key,label,category,is_total}],
 *     rows:    [{label,sub,cells:[{value,numeric,bg,fg}]}]
 *   ]
 */
class GovtReportService
{
    public const TYPES = [
        'contractor_task'              => 'Contractor × Task (completion)',
        'employee_task'                => 'Employee × Task (completion)',
        'task_status'                  => 'Task × Status (not-started / in-progress / completed)',
        'task_custom_status'           => 'Custom Statuses by District (single task)',
        'task_custom_by_district'      => 'All Tasks — Custom Status by District',
        'task_custom_by_contractor'    => 'All Tasks — Custom Status by Contractor',
        'district_status'              => 'District × Site Status',
    ];

    /** @param array $filters ['districts'=>int[], 'phase'=>?int, 'task'=>?int] */
    public function build(GovtProject $project, string $type, array $filters = []): array
    {
        return match ($type) {
            'contractor_task'              => $this->byAssignee($project, $filters, 'contractor'),
            'employee_task'                => $this->byAssignee($project, $filters, 'employee'),
            'task_status'                  => $this->taskStatus($project, $filters),
            'task_custom_status'           => $this->taskCustomStatus($project, $filters),
            'task_custom_by_district'      => $this->taskCustomByGroup($project, $filters, 'district'),
            'task_custom_by_contractor'    => $this->taskCustomByGroup($project, $filters, 'contractor'),
            'district_status'              => $this->districtStatus($project, $filters),
            default                        => throw new \InvalidArgumentException("Unknown report type: {$type}"),
        };
    }

    // =============================================================== reports

    /** Rows = contractors / employees; columns = tasks; cell = "done / total". */
    private function byAssignee(GovtProject $project, array $filters, string $kind): array
    {
        $assignCol  = $kind === 'contractor' ? 's.assigned_contractor_id' : 's.assigned_employee_id';
        $partyTable = $kind === 'contractor' ? 'contractors' : 'employees';

        // Template order — same helper used by every report so tasks always appear
        // in the order the user set them up in the template.
        $taskMasters = $this->projectTaskMasters($project, $filters);

        $effectiveLast = $taskMasters->mapWithKeys(fn ($tm) => [$tm->id => $this->lastEffective($tm)]);

        // Raw counts: per (assignee, task_master, status)
        $base = DB::table('govt_site_tasks as t')
            ->join('govt_site_phases as p', 't.govt_site_phase_id', '=', 'p.id')
            ->join('govt_sites as s', 'p.govt_site_id', '=', 's.id')
            ->where('s.govt_project_id', $project->id);
        $this->applyDistrict($base, 's.district_id', $filters);

        // COALESCE so NULL assignees become 0 (= "Unassigned"); keys stay consistent.
        $partyExpr = "COALESCE($assignCol, 0)";

        // Clone $base before each query — chained select()/groupBy() mutate
        // the builder, so a later (clone $base) would inherit stale state.
        $rows = (clone $base)
            ->whereIn('t.govt_task_master_id', $taskMasters->pluck('id'))
            ->select(DB::raw("$partyExpr as party_id"), 't.govt_task_master_id', 't.status', DB::raw('COUNT(*) as c'))
            ->groupBy(DB::raw($partyExpr), 't.govt_task_master_id', 't.status')
            ->get();

        $totals = (clone $base)
            ->select(DB::raw("$partyExpr as party_id"), DB::raw('COUNT(DISTINCT s.id) as c'))
            ->groupBy(DB::raw($partyExpr))
            ->pluck('c', 'party_id');

        // Resolve names (skip the synthetic "0 = unassigned" bucket).
        $partyIds = $rows->pluck('party_id')->merge($totals->keys())
            ->map(fn ($x) => (int) $x)->filter(fn ($x) => $x > 0)->unique()->all();
        $nameCol = $kind === 'contractor' ? "name" : "TRIM(CONCAT(COALESCE(first_name,''),' ',COALESCE(last_name,'')))";
        $names = $partyIds
            ? DB::table($partyTable)->whereIn('id', $partyIds)->select('id', DB::raw("$nameCol as label"))->pluck('label', 'id')
            : collect();

        $columns = $taskMasters->map(fn ($tm) => [
            'key' => 'task_' . $tm->id, 'label' => $tm->name, 'category' => 'task', 'is_total' => false,
        ])->push([
            'key' => 'total', 'label' => 'Total Sites', 'category' => 'total', 'is_total' => true,
        ])->values();

        $outRows = [];
        $unassignedTotal = 0;
        foreach ($totals as $pid => $totalSites) {
            $pid = (int) $pid;
            if ($pid === 0) { $unassignedTotal = (int) $totalSites; continue; }
            $label = trim((string) ($names[$pid] ?? '')) ?: ($kind . ' #' . $pid);
            $outRows[] = $this->assigneeRow($pid, $label, (int) $totalSites, $rows, $taskMasters, $effectiveLast);
        }
        usort($outRows, fn ($a, $b) => strcasecmp($a['label'], $b['label']));
        if ($unassignedTotal > 0) {
            $outRows[] = $this->assigneeRow(0, 'Unassigned', $unassignedTotal, $rows, $taskMasters, $effectiveLast);
        }

        return [
            'type'      => $kind === 'contractor' ? 'contractor_task' : 'employee_task',
            'title'     => ($kind === 'contractor' ? 'Contractor' : 'Employee') . ' Performance — by Task',
            'subtitle'  => $project->name . ' · ' . $project->sites()->count() . ' total sites',
            'legend'    => 'Cells show completed / total sites. Red <33%, yellow 33–67%, green ≥67%.',
            'row_label' => $kind === 'contractor' ? 'Contractor' : 'Employee',
            'columns'   => $columns->all(),
            'rows'      => $outRows,
        ];
    }

    private function assigneeRow(?int $partyId, string $label, int $totalSites, $rows, $taskMasters, $effectiveLast): array
    {
        $partyRows = $rows->where('party_id', $partyId);
        $cells = [];
        foreach ($taskMasters as $tm) {
            $taskRows = $partyRows->where('govt_task_master_id', $tm->id);
            $completedStatus = $effectiveLast[$tm->id];
            $done = (int) $taskRows->where('status', $completedStatus)->sum('c');
            $cells[] = [
                'value'   => $totalSites > 0 ? "{$done} / {$totalSites}" : '—',
                'numeric' => $totalSites > 0 ? $done / max(1, $totalSites) : 0,
            ] + $this->completionColor($totalSites > 0 ? $done / $totalSites : null);
        }
        $cells[] = ['value' => (string) $totalSites, 'numeric' => $totalSites, 'bg' => '#F8F9FA', 'fg' => '#212529'];

        return ['label' => $label, 'sub' => null, 'cells' => $cells];
    }

    /** Rows = tasks; columns = Not Started / In Progress / Completed / Total. */
    private function taskStatus(GovtProject $project, array $filters): array
    {
        $taskMasters = $this->projectTaskMasters($project, $filters);

        $base = DB::table('govt_site_tasks as t')
            ->join('govt_site_phases as p', 't.govt_site_phase_id', '=', 'p.id')
            ->join('govt_sites as s', 'p.govt_site_id', '=', 's.id')
            ->where('s.govt_project_id', $project->id);
        $this->applyDistrict($base, 's.district_id', $filters);

        $counts = $base->whereIn('t.govt_task_master_id', $taskMasters->pluck('id'))
            ->select('t.govt_task_master_id', 't.status', DB::raw('COUNT(*) as c'))
            ->groupBy('t.govt_task_master_id', 't.status')
            ->get();

        $columns = [
            ['key' => 'not_started', 'label' => 'Not Started', 'category' => 'not_started', 'is_total' => false],
            ['key' => 'in_progress', 'label' => 'In Progress', 'category' => 'in_progress', 'is_total' => false],
            ['key' => 'completed',   'label' => 'Completed',   'category' => 'completed',   'is_total' => false],
            ['key' => 'total',       'label' => 'Total Sites', 'category' => 'total',       'is_total' => true],
        ];

        // Find max per column for heat shading.
        $perTask = [];
        foreach ($taskMasters as $tm) {
            $eff = $this->effectiveStatusList($tm);
            $first = $eff[0] ?? null;
            $last  = end($eff) ?: null;
            $byStatus = $counts->where('govt_task_master_id', $tm->id)->pluck('c', 'status');
            $ns = (int) ($byStatus[$first] ?? 0);
            $cp = (int) ($byStatus[$last]  ?? 0);
            $total = (int) $byStatus->sum();
            $ip = max(0, $total - $ns - $cp);
            $perTask[$tm->id] = compact('ns','ip','cp','total');
        }
        $maxNs = max(1, max(array_column($perTask, 'ns')));
        $maxIp = max(1, max(array_column($perTask, 'ip')));
        $maxCp = max(1, max(array_column($perTask, 'cp')));

        $outRows = [];
        foreach ($taskMasters as $tm) {
            $p = $perTask[$tm->id];
            $outRows[] = [
                'label' => $tm->name,
                'sub'   => $tm->phaseMaster->name ?? null,
                'cells' => [
                    $this->statusCell($p['ns'], $maxNs, 'not_started'),
                    $this->statusCell($p['ip'], $maxIp, 'in_progress'),
                    $this->statusCell($p['cp'], $maxCp, 'completed'),
                    ['value' => (string) $p['total'], 'numeric' => $p['total'], 'bg' => '#F8F9FA', 'fg' => '#212529'],
                ],
            ];
        }

        return [
            'type'      => 'task_status',
            'title'     => 'Task Status across Sites',
            'subtitle'  => $project->name . ' · ' . $project->sites()->count() . ' total sites',
            'legend'    => 'Sites per task by category — cell shade scales with the count.',
            'row_label' => 'Task',
            'columns'   => $columns,
            'rows'      => $outRows,
        ];
    }

    /**
     * Rows = districts; columns = the chosen task master's actual statuses
     * (custom statuses preserved, e.g. "Clear / Not Clear / Re-Survey").
     * Requires filters['task'] = task master id.
     */
    private function taskCustomStatus(GovtProject $project, array $filters): array
    {
        $taskMasterId = (int) ($filters['task'] ?? 0);
        $emptyReport = [
            'type'      => 'task_custom_status',
            'title'     => 'Custom Statuses by District',
            'subtitle'  => $project->name . ($taskMasterId ? '' : ' — pick a task in the filter above to generate this report.'),
            'legend'    => 'Each column is one of the task\'s own custom statuses. First status shades red, last green, middle yellow.',
            'row_label' => 'District',
            'columns'   => [],
            'rows'      => [],
        ];

        if (!$taskMasterId) {
            return $emptyReport;
        }

        $tm = GovtTaskMaster::find($taskMasterId);
        if (!$tm) {
            return $emptyReport;
        }

        $effective = $this->effectiveStatusList($tm);
        $first = $effective[0] ?? null;
        $last  = end($effective) ?: null;
        $categoryOf = function ($status) use ($first, $last) {
            if ($status === $first) return 'not_started';
            if ($status === $last)  return 'completed';
            return 'in_progress';
        };

        $base = DB::table('govt_site_tasks as t')
            ->join('govt_site_phases as p', 't.govt_site_phase_id', '=', 'p.id')
            ->join('govt_sites as s', 'p.govt_site_id', '=', 's.id')
            ->where('s.govt_project_id', $project->id)
            ->where('t.govt_task_master_id', $taskMasterId);
        $this->applyDistrict($base, 's.district_id', $filters);

        $counts = $base->select('s.district_id', 't.status', DB::raw('COUNT(*) as c'))
            ->groupBy('s.district_id', 't.status')
            ->get();

        // Include "extra" statuses that exist in the data but aren't in the
        // master's list (e.g. left over from legacy edits) so we never hide them.
        $rawStatuses = $counts->pluck('status')->unique()->filter()->all();
        $extras = array_values(array_diff($rawStatuses, $effective));
        $columnsStatuses = array_merge($effective, $extras);

        $districtIds = $counts->pluck('district_id')->filter()->unique()->all();
        $districts = DB::table('districts as d')
            ->leftJoin('states as st', 'd.state_id', '=', 'st.id')
            ->whereIn('d.id', $districtIds)
            ->select('d.id', 'd.name', 'st.name as state_name')
            ->get()->keyBy('id');

        // Per-status maxima for shading.
        $maxByStatus = [];
        foreach ($columnsStatuses as $s) {
            $maxByStatus[$s] = max(1, (int) $counts->where('status', $s)->sum('c'));
        }

        $columns = [];
        foreach ($columnsStatuses as $s) {
            $columns[] = [
                'key' => $s, 'label' => $s,
                'category' => $categoryOf($s),
                'is_total' => false,
            ];
        }
        $columns[] = ['key' => 'total', 'label' => 'Total', 'category' => 'total', 'is_total' => true];

        $outRows = [];
        foreach ($districts as $d) {
            $byStatus = $counts->where('district_id', $d->id)->pluck('c', 'status');
            $cells = [];
            $total = 0;
            foreach ($columnsStatuses as $s) {
                $count = (int) ($byStatus[$s] ?? 0);
                $total += $count;
                $cells[] = $this->statusCell($count, $maxByStatus[$s], $categoryOf($s));
            }
            $cells[] = ['value' => (string) $total, 'numeric' => $total, 'bg' => '#F8F9FA', 'fg' => '#212529'];
            $outRows[] = ['label' => $d->name, 'sub' => $d->state_name, 'cells' => $cells];
        }
        usort($outRows, fn ($a, $b) => strcasecmp($a['sub'] . $a['label'], $b['sub'] . $b['label']));

        return [
            'type'      => 'task_custom_status',
            'title'     => $tm->name . ' — Status by District',
            'subtitle'  => $project->name . ' · Task: ' . $tm->name . ' · Statuses: ' . implode(' / ', $effective),
            'legend'    => 'Sites per status for this task, using the task\'s own custom statuses.',
            'row_label' => 'District',
            'columns'   => $columns,
            'rows'      => $outRows,
        ];
    }

    /**
     * Wide single-matrix report — ONE row per district/contractor, columns
     * grouped by task: each task contributes a `column_groups` entry (the
     * task name spanning its own statuses + a Total sub-column) and the
     * row cells run horizontally across every task in template order.
     *
     * Shape adds:
     *   has_grouped_columns => true
     *   column_groups       => [ {label, span}, ... ]   one per task
     * and columns / cells are flat, aligned 1:1 in the same order.
     */
    private function taskCustomByGroup(GovtProject $project, array $filters, string $kind): array
    {
        $taskMasters = $this->projectTaskMasters($project, $filters);

        $titlePrefix = $kind === 'district' ? 'District' : 'Contractor';
        $base = DB::table('govt_site_tasks as t')
            ->join('govt_site_phases as p', 't.govt_site_phase_id', '=', 'p.id')
            ->join('govt_sites as s', 'p.govt_site_id', '=', 's.id')
            ->where('s.govt_project_id', $project->id)
            ->whereIn('t.govt_task_master_id', $taskMasters->pluck('id'));
        $this->applyDistrict($base, 's.district_id', $filters);

        // Districts always use the real id (NULL districts on sites are invalid);
        // contractors COALESCE NULL → 0 to bucket "Unassigned".
        $groupExpr = $kind === 'district' ? 's.district_id' : "COALESCE(s.assigned_contractor_id, 0)";

        $counts = (clone $base)->select(
                DB::raw("$groupExpr as group_id"),
                't.govt_task_master_id',
                't.status',
                DB::raw('COUNT(*) as c')
            )
            ->groupBy(DB::raw($groupExpr), 't.govt_task_master_id', 't.status')
            ->get();

        // Per-task picked status set: master's effective list + any extras seen in data.
        $taskInfo = [];          // [task_id => ['statuses' => [...], 'first'=>?, 'last'=>?, 'maxByStatus' => [...]]]
        $columnGroups = [];      // [['label' => task name, 'span' => N+1]]
        $columns      = [];      // flat sub-headers in render order
        $taskColRanges = [];     // [task_id => ['statuses' => [status => colIdx], 'total' => colIdx]]

        foreach ($taskMasters as $tm) {
            $taskRows = $counts->where('govt_task_master_id', $tm->id);
            $effective = $this->effectiveStatusList($tm);
            $rawStatuses = $taskRows->pluck('status')->unique()->filter()->all();
            $extras = array_values(array_diff($rawStatuses, $effective));
            $statuses = array_merge($effective, $extras);
            $first = $statuses[0] ?? null;
            $last  = end($statuses) ?: null;

            $maxByStatus = [];
            foreach ($statuses as $st) {
                $maxByStatus[$st] = max(1, (int) $taskRows->where('status', $st)->sum('c'));
            }

            $statusToCol = [];
            foreach ($statuses as $st) {
                $statusToCol[$st] = count($columns);
                $columns[] = [
                    'key'      => 'task' . $tm->id . '_' . $st,
                    'label'    => $st,
                    'category' => ($st === $first) ? 'not_started' : (($st === $last) ? 'completed' : 'in_progress'),
                    'is_total' => false,
                ];
            }
            $totalIdx = count($columns);
            $columns[] = [
                'key'      => 'task' . $tm->id . '_total',
                'label'    => 'Total',
                'category' => 'total',
                'is_total' => true,
            ];

            $columnGroups[] = [
                'label' => $tm->name,
                'sub'   => optional($tm->phaseMaster)->name,
                'span'  => count($statuses) + 1,
            ];
            $taskInfo[$tm->id] = [
                'statuses'     => $statuses,
                'first'        => $first,
                'last'         => $last,
                'maxByStatus'  => $maxByStatus,
            ];
            $taskColRanges[$tm->id] = ['statuses' => $statusToCol, 'total' => $totalIdx];
        }

        // Universe of groups: every (district or contractor) that has at least one task on a site
        // in the filtered scope — same scope as the counts so we never invent empty rows.
        $groupIds = (clone $base)->select(DB::raw("$groupExpr as group_id"))
            ->groupBy(DB::raw($groupExpr))->pluck('group_id')
            ->map(fn ($x) => (int) $x)->unique()->values()->all();
        $namedIds = array_values(array_filter($groupIds, fn ($id) => $id > 0));
        $groupInfo = $this->resolveGroupLabels($kind, $namedIds);

        $outRows = [];
        foreach ($groupIds as $gid) {
            $cells = [];
            // Pre-fill every column with an empty cell so cells align with columns even for tasks
            // this group has zero data on.
            foreach ($columns as $col) {
                $cells[] = $col['is_total']
                    ? ['value' => '0', 'numeric' => 0, 'bg' => '#F8F9FA', 'fg' => '#212529']
                    : ['value' => '0', 'numeric' => 0, 'bg' => '#FFFFFF', 'fg' => '#212529'];
            }

            foreach ($taskMasters as $tm) {
                $info  = $taskInfo[$tm->id];
                $range = $taskColRanges[$tm->id];
                $byStatus = $counts->where('govt_task_master_id', $tm->id)
                    ->where('group_id', $gid)
                    ->pluck('c', 'status');
                $total = 0;
                foreach ($info['statuses'] as $st) {
                    $count = (int) ($byStatus[$st] ?? 0);
                    $total += $count;
                    $category = ($st === $info['first']) ? 'not_started'
                              : (($st === $info['last'])  ? 'completed' : 'in_progress');
                    $cells[$range['statuses'][$st]] = $this->statusCell($count, $info['maxByStatus'][$st], $category);
                }
                $cells[$range['total']] = ['value' => (string) $total, 'numeric' => $total, 'bg' => '#F8F9FA', 'fg' => '#212529'];
            }

            if ($gid === 0 && $kind === 'contractor') {
                $outRows[] = ['label' => 'Unassigned', 'sub' => null, 'cells' => $cells, '_sortKey' => 'zzz_unassigned'];
            } else {
                $g = $groupInfo[$gid] ?? null;
                $label = $g['label'] ?? ($titlePrefix . ' #' . $gid);
                $sub   = $g['sub']   ?? null;
                $outRows[] = ['label' => $label, 'sub' => $sub, 'cells' => $cells, '_sortKey' => strtolower(($sub ?? '') . ' ' . $label)];
            }
        }
        usort($outRows, fn ($a, $b) => strcmp($a['_sortKey'], $b['_sortKey']));
        $outRows = array_map(function ($r) { unset($r['_sortKey']); return $r; }, $outRows);

        return [
            'type'                => $kind === 'district' ? 'task_custom_by_district' : 'task_custom_by_contractor',
            'title'               => 'All Tasks — Custom Status by ' . $titlePrefix,
            'subtitle'            => $project->name . ' · ' . count($taskMasters) . ' task(s) across ' . count($outRows) . ' ' . strtolower($titlePrefix) . (count($outRows) === 1 ? '' : 's'),
            'legend'              => 'Each task spans its own custom-status sub-columns. First status red, last green, middle yellow; cell shade scales with the count.',
            'row_label'           => $titlePrefix,
            'has_grouped_columns' => true,
            'column_groups'       => $columnGroups,
            'columns'             => $columns,
            'rows'                => $outRows,
        ];
    }

    /** Resolve labels (and optional sub-label) for the row grouping. */
    private function resolveGroupLabels(string $kind, array $groupIds): array
    {
        if (empty($groupIds)) {
            return [];
        }

        if ($kind === 'district') {
            $rows = DB::table('districts as d')
                ->leftJoin('states as st', 'd.state_id', '=', 'st.id')
                ->whereIn('d.id', $groupIds)
                ->select('d.id', 'd.name as label', 'st.name as sub')
                ->get();
            $out = [];
            foreach ($rows as $r) { $out[(int) $r->id] = ['label' => $r->label, 'sub' => $r->sub]; }
            return $out;
        }

        // contractor
        $rows = DB::table('contractors')->whereIn('id', $groupIds)->select('id', 'name as label')->get();
        $out = [];
        foreach ($rows as $r) { $out[(int) $r->id] = ['label' => trim($r->label) ?: ('Contractor #' . $r->id), 'sub' => null]; }
        return $out;
    }

    /** Rows = districts (grouped by state); columns = site statuses. */
    private function districtStatus(GovtProject $project, array $filters): array
    {
        $statuses = ['Pending', 'In Progress', 'Completed', 'On Hold', 'Cancelled'];

        $q = $project->sites()->getQuery();
        $this->applyDistrict($q, 'govt_sites.district_id', $filters);

        $rows = $q->select('district_id', 'status', DB::raw('COUNT(*) as c'))
            ->groupBy('district_id', 'status')
            ->get();

        $districtIds = $rows->pluck('district_id')->filter()->unique()->all();
        $districts = DB::table('districts as d')
            ->leftJoin('states as st', 'd.state_id', '=', 'st.id')
            ->whereIn('d.id', $districtIds)
            ->select('d.id', 'd.name', 'st.name as state_name')
            ->get()->keyBy('id');

        // Per-status max for shading.
        $maxByStatus = [];
        foreach ($statuses as $s) {
            $maxByStatus[$s] = max(1, (int) $rows->where('status', $s)->sum('c'));
        }

        $columns = collect($statuses)->map(fn ($s) => [
            'key' => $s, 'label' => $s, 'category' => $this->statusToCategory($s), 'is_total' => false,
        ])->push(['key' => 'total', 'label' => 'Total', 'category' => 'total', 'is_total' => true])
        ->all();

        $outRows = [];
        foreach ($districts as $d) {
            $byStatus = $rows->where('district_id', $d->id)->pluck('c', 'status');
            $cells = [];
            $total = 0;
            foreach ($statuses as $s) {
                $count = (int) ($byStatus[$s] ?? 0);
                $total += $count;
                $cells[] = $this->statusCell($count, $maxByStatus[$s], $this->statusToCategory($s));
            }
            $cells[] = ['value' => (string) $total, 'numeric' => $total, 'bg' => '#F8F9FA', 'fg' => '#212529'];
            $outRows[] = ['label' => $d->name, 'sub' => $d->state_name, 'cells' => $cells];
        }
        usort($outRows, fn ($a, $b) => strcasecmp($a['sub'] . $a['label'], $b['sub'] . $b['label']));

        return [
            'type'      => 'district_status',
            'title'     => 'Site Status by District',
            'subtitle'  => $project->name . ' · ' . $project->sites()->count() . ' total sites',
            'legend'    => 'Sites in each status per district — cell shade scales with the count.',
            'row_label' => 'District',
            'columns'   => $columns,
            'rows'      => $outRows,
        ];
    }

    // ================================================================ helpers

    /**
     * Task masters belonging to this project's template, ordered by the TEMPLATE's
     * phase sort_order then the per-phase task sort_order (i.e. the order the user
     * built them up in the project template — not each master's own global sort_order).
     * De-dupes by task-master id, preserving first occurrence.
     */
    private function projectTaskMasters(GovtProject $project, array $filters)
    {
        $orderedIds = DB::table('govt_template_tasks as tt')
            ->join('govt_template_phases as tp', 'tt.govt_template_phase_id', '=', 'tp.id')
            ->where('tp.govt_project_template_id', $project->govt_project_template_id)
            ->when(!empty($filters['phase']), fn ($q) => $q->where('tp.govt_phase_master_id', (int) $filters['phase']))
            ->orderBy('tp.sort_order')->orderBy('tp.id')
            ->orderBy('tt.sort_order')->orderBy('tt.id')
            ->pluck('tt.govt_task_master_id')
            ->unique()->values();

        if ($orderedIds->isEmpty()) {
            return collect();
        }

        $masters = GovtTaskMaster::with('phaseMaster')->whereIn('id', $orderedIds)->get()->keyBy('id');
        return $orderedIds->map(fn ($id) => $masters[$id] ?? null)->filter()->values();
    }

    private function effectiveStatusList(GovtTaskMaster $tm): array
    {
        return $tm->effectiveStatuses() ?: GovtTaskMaster::DEFAULT_STATUSES;
    }

    private function lastEffective(GovtTaskMaster $tm): string
    {
        $list = $this->effectiveStatusList($tm);
        return end($list) ?: 'Completed';
    }

    private function applyDistrict($query, string $column, array $filters): void
    {
        if (!empty($filters['districts']) && is_array($filters['districts'])) {
            $query->whereIn($column, array_map('intval', $filters['districts']));
        }
    }

    private function statusToCategory(string $status): string
    {
        return match ($status) {
            'Completed'    => 'completed',
            'In Progress'  => 'in_progress',
            'On Hold'      => 'hold',
            'Cancelled'    => 'cancelled',
            default        => 'not_started',
        };
    }

    /** Status-colored cell shaded by count/max. */
    private function statusCell(int $count, int $max, string $category): array
    {
        $base = $this->categoryColor($category);
        $intensity = $count > 0 ? min(1, $count / $max) : 0;
        $bg = $count > 0 ? $this->shade($base, max(0.25, $intensity)) : '#FFFFFF';
        return [
            'value'   => (string) $count,
            'numeric' => $count,
            'bg'      => $bg,
            'fg'      => $count > 0 && $intensity > 0.6 ? '#FFFFFF' : '#212529',
        ];
    }

    /** Completion ratio cell: red <33%, yellow 33-67%, green ≥67%. */
    private function completionColor(?float $ratio): array
    {
        if ($ratio === null) return ['bg' => '#F8F9FA', 'fg' => '#6C757D'];
        if ($ratio < 1/3)    return ['bg' => '#F8D7DA', 'fg' => '#842029'];
        if ($ratio < 2/3)    return ['bg' => '#FFF3CD', 'fg' => '#664D03'];
        return ['bg' => '#D1E7DD', 'fg' => '#0F5132'];
    }

    private function categoryColor(string $category): string
    {
        return [
            'not_started' => '#DC3545',
            'in_progress' => '#FFC107',
            'completed'   => '#198754',
            'hold'        => '#6C757D',
            'cancelled'   => '#6F42C1',
            'total'       => '#F8F9FA',
        ][$category] ?? '#0D6EFD';
    }

    /** Mix baseHex toward white by (1-intensity). 0=white, 1=base. */
    private function shade(string $baseHex, float $intensity): string
    {
        $h = ltrim($baseHex, '#');
        $r = hexdec(substr($h, 0, 2));
        $g = hexdec(substr($h, 2, 2));
        $b = hexdec(substr($h, 4, 2));
        $r = (int) round(255 - ($intensity * (255 - $r)));
        $g = (int) round(255 - ($intensity * (255 - $g)));
        $b = (int) round(255 - ($intensity * (255 - $b)));
        return sprintf('#%02X%02X%02X', $r, $g, $b);
    }
}
