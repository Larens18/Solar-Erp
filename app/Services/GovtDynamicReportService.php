<?php

namespace App\Services;

use App\Models\GovtProject;
use App\Models\GovtTaskMaster;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * A genuine multi-dimensional, "build-your-own" pivot engine for one
 * government project — the Excel-like report builder.
 *
 * It supports:
 *   - any number of ROW dimensions     (nested, shown as leading columns)
 *   - any number of COLUMN dimensions  (nested, multi-level column headers)
 *   - any number of MEASURES           (count / distinct sites / completion %)
 *   - row totals (rightmost) + a grand-total row
 *   - a "detailed list" layout (pick raw columns; one row per record)
 *
 * It emits ONE general matrix shape consumed by the builder's own renderer,
 * PDF view (report_builder_pdf) and exporter (GovtPivotExport):
 *
 *   [
 *     title, subtitle, legend, layout,
 *     row_dims:     [label, ...],                       // leading column headers
 *     header_rows:  [[ {label,colspan,rowspan,is_total} ]],  // data-column header grid
 *     header_height: int,                               // rowspan for the row_dims headers
 *     leaf_count:   int,                                // number of data columns
 *     rows: [ {row_cells:[{value,bg,fg}], cells:[{value,bg,fg}], is_total} ],
 *   ]
 *
 * Correctness note: distinct-site counts and completion % are NOT additive
 * across groups, so totals are computed with their OWN aggregate queries
 * (grouped by fewer dimensions) rather than by summing the detail cells.
 */
class GovtDynamicReportService
{
    public const GRAINS = [
        'site' => 'Sites (one row per site)',
        'task' => 'Tasks (one row per site-task)',
    ];

    public const LAYOUTS = [
        'pivot' => 'Pivot table (rows × columns × measures)',
        'list'  => 'Detailed list (pick the columns you want)',
    ];

    /** measure key => short label (used as a column header). */
    public const MEASURES = [
        'count'          => 'Count',
        'distinct_sites' => 'Distinct sites',
        'completion_pct' => 'Completion %',
    ];

    private const MAX_ROW_DIMS = 4;
    private const MAX_COL_DIMS = 3;

    private const HEAT_BASE = '#0D6EFD';

    /** Dynamic site-form fields for this build: key => ['label','type']. */
    private array $formFields = [];

    /**
     * Dimension registry. grains = where it is offered; status = light tint in
     * list mode. SQL per grain is in resolve().
     */
    private const DIMENSIONS = [
        'state'        => ['label' => 'State',          'grains' => ['site', 'task']],
        'district'     => ['label' => 'District',       'grains' => ['site', 'task']],
        'block'        => ['label' => 'Block',          'grains' => ['site', 'task']],
        'village'      => ['label' => 'Village / Site', 'grains' => ['site', 'task']],
        'site_code'    => ['label' => 'Site ID',        'grains' => ['site', 'task']],
        'habitation'   => ['label' => 'Habitation',     'grains' => ['site', 'task']],
        'site_status'  => ['label' => 'Site Status',    'grains' => ['site', 'task'], 'status' => true],
        'contractor'   => ['label' => 'Contractor',     'grains' => ['site', 'task']],
        'employee'     => ['label' => 'Employee',       'grains' => ['site', 'task']],
        'phase'        => ['label' => 'Phase',          'grains' => ['task']],
        'task'         => ['label' => 'Task',           'grains' => ['task']],
        'task_status'        => ['label' => 'Task Status (static)', 'grains' => ['task'], 'status' => true],
        'task_custom_status' => ['label' => 'Task Status (custom)', 'grains' => ['task'], 'status' => true],
        'started_at'   => ['label' => 'Start Date',     'grains' => ['site', 'task']],
        'ended_at'     => ['label' => 'End Date',        'grains' => ['site', 'task']],
        'contact'      => ['label' => 'Contact Person', 'grains' => ['site', 'task']],
        'phone'        => ['label' => 'Contact Phone',  'grains' => ['site', 'task']],
        'address'      => ['label' => 'Address',        'grains' => ['site', 'task']],
        'remarks'      => ['label' => 'Remarks',        'grains' => ['task']],
    ];

    // ============================================================ public API

    /**
     * Dimension labels available for a grain (key => label), in registry order.
     * Dynamic site-form fields (passed in) are appended as `form:<key>`.
     */
    public function dimensionsFor(string $grain, array $formFields = []): array
    {
        $out = [];
        foreach (self::DIMENSIONS as $key => $def) {
            if (in_array($grain, $def['grains'], true)) {
                $out[$key] = $def['label'];
            }
        }
        // Site form fields live on the site, joined in both grains.
        foreach ($formFields as $f) {
            if (!empty($f['key'])) {
                $out['form:' . $f['key']] = ($f['label'] ?? $f['key']) . ' (site)';
            }
        }
        return $out;
    }

    /**
     * @param array $config [
     *   grain    => 'site'|'task',
     *   layout   => 'pivot'|'list',
     *   rows     => string[]  (pivot row dimensions, in order),
     *   cols     => string[]  (pivot column dimensions, in order),
     *   measures => string[]  (pivot measures, in order),
     *   fields   => string[]  (list columns, in order),
     *   filters  => ['districts'=>int[], 'phase'=>?int, 'task'=>?int, 'statuses'=>string[]],
     * ]
     */
    public function build(GovtProject $project, array $config): array
    {
        $grain   = in_array(($config['grain'] ?? 'site'), ['site', 'task'], true) ? $config['grain'] : 'site';
        $layout  = in_array(($config['layout'] ?? 'pivot'), ['pivot', 'list'], true) ? $config['layout'] : 'pivot';

        // Register dynamic site-form fields for this build (key => def).
        $this->formFields = [];
        foreach ((array) ($config['siteFormFields'] ?? []) as $f) {
            if (!empty($f['key'])) {
                $this->formFields[$f['key']] = ['label' => $f['label'] ?? $f['key'], 'type' => $f['type'] ?? 'text'];
            }
        }
        $filters = $this->normalizeFilters($config['filters'] ?? []);

        return $layout === 'list'
            ? $this->buildList($project, $grain, $config, $filters)
            : $this->buildPivot($project, $grain, $config, $filters);
    }

    // =============================================================== pivot

    private function buildPivot(GovtProject $project, string $grain, array $config, array $filters): array
    {
        $rowKeys = $this->validDims($config['rows'] ?? [], $grain, self::MAX_ROW_DIMS);
        $colKeys = $this->validDims($config['cols'] ?? [], $grain, self::MAX_COL_DIMS);
        // A dimension can't be on both axes.
        $colKeys = array_values(array_diff($colKeys, $rowKeys));
        $measures = $this->validMeasures($config['measures'] ?? []);

        if (empty($rowKeys)) {
            $rowKeys = [$grain === 'task' ? 'task' : 'district'];
        }

        $rowDims = array_map(fn ($k) => $this->resolve($k, $grain), $rowKeys);
        $colDims = array_map(fn ($k) => $this->resolve($k, $grain), $colKeys);

        // Per-top-level-group subtotal columns (e.g. a "Total" per task when the
        // columns are Task → Task Status). Only meaningful with ≥2 column dims.
        $subtotals = !empty($config['subtotals']) && count($colKeys) >= 2;

        $base = $this->base($project, $grain, $filters);
        $completedExpr = $this->completedExpr($project, $grain);
        $measureSel = $this->measureSelects($measures, $completedExpr);
        $M = count($measures);

        // --- aggregates (each computes measures correctly at its own grain) ---
        $detailMap = $colKeys
            ? $this->aggregate($base, array_merge($rowDims, $colDims), $measureSel)
            : [];
        $rowTotalMap = $this->aggregate($base, $rowDims, $measureSel);
        $colTotalMap = $colKeys ? $this->aggregate($base, $colDims, $measureSel) : [];
        $grand = $this->aggregateScalar($base, $measureSel);
        // Subtotal aggregates: per (row, first-col-dim) and per (first-col-dim).
        $groupTotalMap = $subtotals ? $this->aggregate($base, array_merge($rowDims, [$colDims[0]]), $measureSel) : [];
        $colLevel0Map  = $subtotals ? $this->aggregate($base, [$colDims[0]], $measureSel) : [];

        // --- axis combinations (rows and columns) ---
        // Honours custom-status order, the template phase→task order, and
        // per-task zero-fill: when Task is followed by Task Status, each task
        // shows its FULL defined custom-status list (including unused ones).
        $rowTuples = $this->buildCombos($rowKeys, $rowDims, $project, $filters, $base, array_keys($rowTotalMap));
        $colCombos = $colKeys ? $this->buildCombos($colKeys, $colDims, $project, $filters, $base, array_keys($colTotalMap)) : [];
        $zeroFilled = $this->hasZeroFill($rowKeys, $filters) || $this->hasZeroFill($colKeys, $filters);

        // --- leaf columns (data columns) in display order ---
        // Each leaf: kind = data | subtotal | grand, plus its measure index.
        // Data + (optional) subtotal leaves are emitted per top-level group so a
        // group's "Total" sits right after its own sub-columns.
        $C = count($colKeys);
        $leaves = [];
        if (!$colKeys) {
            for ($mi = 0; $mi < $M; $mi++) {
                $leaves[] = ['kind' => 'data', 'combo' => [], 'mi' => $mi];
            }
        } else {
            $i = 0;
            $n = count($colCombos);
            while ($i < $n) {
                $v0 = $colCombos[$i][0];
                $group = [];
                while ($i < $n && $colCombos[$i][0] === $v0) {
                    $group[] = $colCombos[$i];
                    $i++;
                }
                foreach ($group as $combo) {
                    for ($mi = 0; $mi < $M; $mi++) {
                        $leaves[] = ['kind' => 'data', 'combo' => $combo, 'mi' => $mi];
                    }
                }
                if ($subtotals) {
                    for ($mi = 0; $mi < $M; $mi++) {
                        $leaves[] = ['kind' => 'subtotal', 'level0' => $v0, 'mi' => $mi];
                    }
                }
            }
            for ($mi = 0; $mi < $M; $mi++) {
                $leaves[] = ['kind' => 'grand', 'mi' => $mi];
            }
        }

        // --- per-measure max for heat shading (over the displayed detail cells) ---
        $maxByMeasure = $this->measureMaxima($measures, $colKeys ? $detailMap : $rowTotalMap, $M);

        // --- column header grid ---
        [$headerRows, $headerHeight] = $this->buildColHeaders($leaves, $C, $M, $measures);

        // --- data rows ---
        $rows = [];
        foreach ($rowTuples as $rt) {
            $rowKey = implode("\0", $rt);
            $cells = [];
            foreach ($leaves as $leaf) {
                $cells[] = $this->measureCell(
                    $measures[$leaf['mi']],
                    $this->leafValue($leaf, false, $rowKey, $colKeys, $rowTotalMap, $detailMap, $groupTotalMap, $colTotalMap, $colLevel0Map, $grand),
                    $maxByMeasure[$leaf['mi']],
                    $leaf['kind'] !== 'data'
                );
            }
            $rows[] = [
                'row_cells' => array_map(fn ($v) => $this->plainCell($this->display($v)), $rt),
                'cells'     => $cells,
                'is_total'  => false,
            ];
        }

        // --- grand-total row ---
        if (count($rowTuples) > 1 || $colKeys) {
            $cells = [];
            foreach ($leaves as $leaf) {
                $cells[] = $this->measureCell(
                    $measures[$leaf['mi']],
                    $this->leafValue($leaf, true, '', $colKeys, $rowTotalMap, $detailMap, $groupTotalMap, $colTotalMap, $colLevel0Map, $grand),
                    $maxByMeasure[$leaf['mi']],
                    true
                );
            }
            $rowCells = [];
            foreach ($rowKeys as $i => $k) {
                $rowCells[] = $this->totalLabelCell($i === 0 ? 'Grand Total' : '');
            }
            $rows[] = ['row_cells' => $rowCells, 'cells' => $cells, 'is_total' => true];
        }

        $rowLabels = array_map(fn ($k) => $this->dimLabel($k), $rowKeys);
        $colLabels = array_map(fn ($k) => $this->dimLabel($k), $colKeys);
        $measLabels = array_map(fn ($k) => self::MEASURES[$k], $measures);

        $title = implode(' / ', $rowLabels)
            . ($colKeys ? ' × ' . implode(' / ', $colLabels) : '')
            . '  —  ' . implode(', ', $measLabels);

        return [
            'title'         => $title,
            'subtitle'      => $project->name . ' · ' . self::GRAINS[$grain] . ' · ' . ($grand[0] ?? 0) . ' records',
            'legend'        => $this->legendFor($measures, $zeroFilled),
            'layout'        => 'pivot',
            'row_dims'      => $rowLabels,
            'header_rows'   => $headerRows,
            'header_height' => $headerHeight,
            'leaf_count'    => count($leaves),
            'rows'          => $rows,
        ];
    }

    /** The header path of a non-grand leaf (length C). */
    private function leafPath(array $leaf, int $C): array
    {
        if ($leaf['kind'] === 'data') {
            return $leaf['combo'];
        }
        // subtotal: sits under its top-level group, labelled "Total" beneath.
        $p = [$leaf['level0']];
        for ($x = 1; $x < $C; $x++) {
            $p[] = 'Total';
        }
        return $p;
    }

    /**
     * Build the multi-level column-header grid from the leaf list.
     * Returns [headerRows, headerHeight]; each cell is
     * ['label','colspan','rowspan','is_total']. Grand-total leaves render as one
     * "Total" cell spanning all column-dimension rows; subtotal leaves render a
     * "Total" cell within their group.
     */
    private function buildColHeaders(array $leaves, int $C, int $M, array $measures): array
    {
        $measShort = array_map(fn ($k) => self::MEASURES[$k], $measures);

        // No column dimensions → a single header row of measure names.
        if ($C === 0) {
            $row = [];
            foreach ($measShort as $label) {
                $row[] = ['label' => $label, 'colspan' => 1, 'rowspan' => 1, 'is_total' => false];
            }
            return [[$row], 1];
        }

        // Split the trailing grand-total leaves off; they get one rowspan cell.
        $main = array_values(array_filter($leaves, fn ($l) => $l['kind'] !== 'grand'));
        $headerRows = [];

        for ($level = 0; $level < $C; $level++) {
            $cells = [];
            $i = 0;
            $n = count($main);
            while ($i < $n) {
                $prefix = array_slice($this->leafPath($main[$i], $C), 0, $level + 1);
                $j = $i;
                $allTotal = true;
                while ($j < $n && array_slice($this->leafPath($main[$j], $C), 0, $level + 1) === $prefix) {
                    if ($main[$j]['kind'] === 'data') {
                        $allTotal = false;
                    }
                    $j++;
                }
                $cells[] = [
                    'label'    => $this->display($prefix[$level]),
                    'colspan'  => $j - $i,
                    'rowspan'  => 1,
                    'is_total' => $allTotal,
                ];
                $i = $j;
            }
            if ($level === 0) {
                $cells[] = ['label' => 'Total', 'colspan' => $M, 'rowspan' => $C, 'is_total' => true];
            }
            $headerRows[] = $cells;
        }

        // Measure sub-header row (only when more than one measure).
        if ($M > 1) {
            $mrow = [];
            foreach ($main as $l) {
                $mrow[] = ['label' => $measShort[$l['mi']], 'colspan' => 1, 'rowspan' => 1, 'is_total' => $l['kind'] !== 'data'];
            }
            for ($mi = 0; $mi < $M; $mi++) {
                $mrow[] = ['label' => $measShort[$mi], 'colspan' => 1, 'rowspan' => 1, 'is_total' => true];
            }
            $headerRows[] = $mrow;
            return [$headerRows, $C + 1];
        }

        return [$headerRows, $C];
    }

    /** Resolve the raw measure value for a leaf, in a data row or the grand row. */
    private function leafValue(array $leaf, bool $grandRow, string $rowKey, array $colKeys, array $rowTotalMap, array $detailMap, array $groupTotalMap, array $colTotalMap, array $colLevel0Map, array $grand)
    {
        $mi = $leaf['mi'];

        if ($leaf['kind'] === 'grand') {
            return $grandRow ? ($grand[$mi] ?? null) : ($rowTotalMap[$rowKey][$mi] ?? null);
        }

        if ($leaf['kind'] === 'subtotal') {
            return $grandRow
                ? ($colLevel0Map[$leaf['level0']][$mi] ?? null)
                : ($groupTotalMap[$rowKey . "\0" . $leaf['level0']][$mi] ?? null);
        }

        // data
        if (!$colKeys) {
            return $grandRow ? ($grand[$mi] ?? null) : ($rowTotalMap[$rowKey][$mi] ?? null);
        }
        $combo = implode("\0", $leaf['combo']);
        return $grandRow
            ? ($colTotalMap[$combo][$mi] ?? null)
            : ($detailMap[$rowKey . "\0" . $combo][$mi] ?? null);
    }

    // ================================================================ list

    private function buildList(GovtProject $project, string $grain, array $config, array $filters): array
    {
        $fields = array_values(array_filter(
            (array) ($config['fields'] ?? []),
            fn ($f) => is_string($f) && $this->dimAvailable($f, $grain)
        ));
        if (empty($fields)) {
            $fields = $grain === 'task'
                ? ['village', 'district', 'phase', 'task', 'task_status']
                : ['village', 'site_code', 'district', 'site_status', 'contractor'];
            $fields = array_values(array_filter($fields, fn ($f) => $this->dimAvailable($f, $grain)));
        }
        $labelOf = fn ($k) => $this->dimLabel($k);

        $base = $this->base($project, $grain, $filters);

        $select = [];
        foreach ($fields as $i => $key) {
            $dim = $this->resolve($key, $grain);
            $select[] = DB::raw("{$dim['expr']} as f{$i}");
        }
        $first = $this->resolve($fields[0], $grain);
        $idCol = $grain === 'task' ? 't.id' : 's.id';
        $records = (clone $base)
            ->select(array_merge($select, [DB::raw("$idCol as _id")]))
            ->orderBy(DB::raw($first['expr']))
            ->orderBy(DB::raw($idCol))
            ->get();

        $statusFlags = [];
        foreach ($fields as $key) {
            $statusFlags[$key] = !empty(self::DIMENSIONS[$key]['status'] ?? null);
        }

        $rows = [];
        foreach ($records as $rec) {
            $rowCells = [];
            foreach ($fields as $i => $key) {
                $val = $this->display($rec->{'f' . $i});
                $rowCells[] = $statusFlags[$key] ? $this->statusTintCell($val) : $this->plainCell($val);
            }
            $rows[] = ['row_cells' => $rowCells, 'cells' => [], 'is_total' => false];
        }

        return [
            'title'         => 'Detailed List — ' . implode(', ', array_map($labelOf, $fields)),
            'subtitle'      => $project->name . ' · ' . self::GRAINS[$grain] . ' · ' . count($rows) . ' record(s)',
            'legend'        => 'One row per ' . ($grain === 'task' ? 'site-task' : 'site') . '. Choose any columns above, in any order.',
            'layout'        => 'list',
            'row_dims'      => array_map($labelOf, $fields),
            'header_rows'   => [],
            'header_height' => 1,
            'leaf_count'    => 0,
            'rows'          => $rows,
        ];
    }

    // ============================================================ query base

    private function base(GovtProject $project, string $grain, array $filters): Builder
    {
        if ($grain === 'task') {
            $q = DB::table('govt_site_tasks as t')
                ->join('govt_site_phases as p', 't.govt_site_phase_id', '=', 'p.id')
                ->join('govt_sites as s', 'p.govt_site_id', '=', 's.id')
                ->leftJoin('districts as d', 's.district_id', '=', 'd.id')
                ->leftJoin('states as st', 'd.state_id', '=', 'st.id')
                ->leftJoin('govt_task_masters as tm', 't.govt_task_master_id', '=', 'tm.id')
                ->leftJoin('govt_phase_masters as pm', 'p.govt_phase_master_id', '=', 'pm.id')
                // Assignment in the govt module is primarily at the SITE level, so
                // resolve names for both the task's own assignee (c/e) and the
                // site's (sc/se); the dimension prefers the task, falling back to
                // the site (see resolve()).
                ->leftJoin('contractors as c', 't.assigned_contractor_id', '=', 'c.id')
                ->leftJoin('contractors as sc', 's.assigned_contractor_id', '=', 'sc.id')
                ->leftJoin('employees as e', 't.assigned_employee_id', '=', 'e.id')
                ->leftJoin('employees as se', 's.assigned_employee_id', '=', 'se.id')
                ->where('s.govt_project_id', $project->id);

            if (!empty($filters['phase']))    { $q->where('p.govt_phase_master_id', $filters['phase']); }
            if (!empty($filters['task']))     { $q->where('t.govt_task_master_id', $filters['task']); }
            if (!empty($filters['statuses'])) { $q->whereIn('t.status', $filters['statuses']); }
        } else {
            $q = DB::table('govt_sites as s')
                ->leftJoin('districts as d', 's.district_id', '=', 'd.id')
                ->leftJoin('states as st', 'd.state_id', '=', 'st.id')
                ->leftJoin('contractors as c', 's.assigned_contractor_id', '=', 'c.id')
                ->leftJoin('employees as e', 's.assigned_employee_id', '=', 'e.id')
                ->where('s.govt_project_id', $project->id);

            if (!empty($filters['statuses'])) { $q->whereIn('s.status', $filters['statuses']); }
        }

        if (!empty($filters['districts'])) {
            $q->whereIn('s.district_id', $filters['districts']);
        }

        return $q;
    }

    /**
     * Group $base by the given ordered dimensions and compute the measures.
     * Returns a map keyed by the NUL-joined dimension-value tuple → [mi => value].
     */
    private function aggregate(Builder $base, array $dims, array $measureSel): array
    {
        $select = [];
        $groupAliases = [];
        foreach ($dims as $i => $dim) {
            $select[] = DB::raw("{$dim['expr']} as g{$i}");
            $groupAliases[] = "g{$i}";
        }
        foreach ($measureSel as $alias => $raw) {
            $select[] = DB::raw("$raw as $alias");
        }

        $q = (clone $base)->select($select);
        if ($groupAliases) {
            $q->groupByRaw(implode(', ', $groupAliases));
        }

        $out = [];
        foreach ($q->get() as $r) {
            $parts = [];
            for ($i = 0; $i < count($dims); $i++) {
                $parts[] = (string) $r->{'g' . $i};
            }
            $measures = [];
            for ($mi = 0; array_key_exists('m' . $mi, (array) $r); $mi++) {
                $measures[$mi] = $r->{'m' . $mi};
            }
            $out[implode("\0", $parts)] = $measures;
        }
        return $out;
    }

    /** Measures over the whole filtered scope (no grouping) → [mi => value]. */
    private function aggregateScalar(Builder $base, array $measureSel): array
    {
        $select = [];
        foreach ($measureSel as $alias => $raw) {
            $select[] = DB::raw("$raw as $alias");
        }
        $r = (clone $base)->select($select)->first();
        $out = [];
        for ($mi = 0; $r && array_key_exists('m' . $mi, (array) $r); $mi++) {
            $out[$mi] = $r->{'m' . $mi};
        }
        return $out;
    }

    /** Distinct values for a dimension, in the dimension's natural order. */
    private function orderedValues(Builder $base, array $dim): array
    {
        return (clone $base)
            ->select(DB::raw("{$dim['expr']} as v"))
            ->groupByRaw('v')
            ->orderByRaw("MIN({$dim['order']})")
            ->pluck('v')
            ->map(fn ($x) => (string) $x)
            ->all();
    }

    // ============================================================ measures

    /** SQL fragments for each measure, aliased m0, m1, … (keeps map order). */
    private function measureSelects(array $measures, string $completedExpr): array
    {
        $out = [];
        foreach ($measures as $i => $key) {
            $out['m' . $i] = match ($key) {
                'distinct_sites' => 'COUNT(DISTINCT s.id)',
                'completion_pct' => "ROUND(100 * SUM($completedExpr) / NULLIF(COUNT(*), 0), 0)",
                default          => 'COUNT(*)',
            };
        }
        return $out;
    }

    /**
     * A 0/1 SQL expression that is 1 when a record counts as "completed".
     * Every site/task now carries the static lifecycle status, so completion is
     * simply the static status being 'Completed'.
     */
    private function completedExpr(GovtProject $project, string $grain): string
    {
        return $grain === 'site' ? "(s.status = 'Completed')" : "(t.status = 'Completed')";
    }

    private function measureMaxima(array $measures, array $map, int $M): array
    {
        $max = array_fill(0, $M, 1);
        foreach ($map as $row) {
            foreach ($measures as $mi => $key) {
                if ($key === 'completion_pct') {
                    continue;
                }
                $max[$mi] = max($max[$mi], (int) ($row[$mi] ?? 0));
            }
        }
        return $max;
    }

    // ============================================================ dimensions

    private function resolve(string $key, string $grain): array
    {
        // Dynamic site-form field → JSON extract off s.form_data.
        if (str_starts_with($key, 'form:')) {
            $fk = substr($key, 5);
            $json = 's.form_data';
            // JSON_UNQUOTE(JSON_EXTRACT(...)) yields the scalar value; double-quote the key.
            $exprCol = "JSON_UNQUOTE(JSON_EXTRACT($json, '$.\"" . str_replace('"', '', $fk) . "\"'))";
            $expr = "COALESCE(NULLIF(TRIM($exprCol), ''), '—')";
            return ['expr' => $expr, 'order' => $expr];
        }

        $emp     = "TRIM(CONCAT(COALESCE(e.first_name,''),' ',COALESCE(e.last_name,'')))";
        $siteEmp = "TRIM(CONCAT(COALESCE(se.first_name,''),' ',COALESCE(se.last_name,'')))";

        // Assignment lives at the site level; a task may override it. At task
        // grain prefer the task's assignee, else fall back to the site's.
        $contractorCol = $grain === 'task'
            ? "COALESCE(NULLIF(TRIM(c.name), ''), sc.name)"
            : 'c.name';
        $employeeCol = $grain === 'task'
            ? "COALESCE(NULLIF($emp, ''), $siteEmp)"
            : $emp;

        $raw = match ($key) {
            'state'       => ['st.name', null],
            'district'    => ['d.name', null],
            'block'       => ['s.block', null],
            'village'     => ['s.village', null],
            'site_code'   => ['s.site_code', null],
            'habitation'  => ['s.habitation', null],
            'site_status' => ['s.status', null],
            'contractor'  => [$contractorCol, null],
            'employee'    => [$employeeCol, null],
            // Order phases/tasks by the TEMPLATE arrangement instantiated onto
            // the sites — phase order, then task order within the phase — not
            // each master's own global sort_order.
            'phase'       => ['pm.name', 'p.sort_order'],
            'task'        => ['tm.name', 'p.sort_order * 100000 + t.sort_order'],
            'task_status' => ['t.status', null],
            // Custom status if the task has one, otherwise the static status.
            'task_custom_status' => ["COALESCE(NULLIF(TRIM(t.custom_status), ''), t.status)", null],
            'started_at'  => [$grain === 'task' ? 't.started_at' : 's.started_at', null],
            'ended_at'    => [$grain === 'task' ? 't.ended_at' : 's.ended_at', null],
            'contact'     => ['s.contact_person', null],
            'phone'       => ['s.contact_phone', null],
            'address'     => ['s.address', null],
            'remarks'     => ['t.remarks', null],
            default       => ['s.village', null],
        };

        $exprCol = $raw[0];
        $fallback = in_array($key, ['contractor', 'employee'], true) ? 'Unassigned' : '—';
        $expr = "COALESCE(NULLIF(TRIM($exprCol), ''), '" . str_replace("'", "''", $fallback) . "')";

        return ['expr' => $expr, 'order' => $raw[1] ?? $expr];
    }

    // ============================================================ helpers

    private function normalizeFilters(array $f): array
    {
        return [
            'districts' => array_values(array_filter(array_map('intval', (array) ($f['districts'] ?? [])))),
            'phase'     => !empty($f['phase']) ? (int) $f['phase'] : null,
            'task'      => !empty($f['task']) ? (int) $f['task'] : null,
            'statuses'  => array_values(array_filter(array_map(fn ($s) => trim((string) $s), (array) ($f['statuses'] ?? [])), fn ($s) => $s !== '')),
        ];
    }

    /** Keep valid, available dimension keys, de-duped, in order, capped. */
    private function validDims($keys, string $grain, int $cap): array
    {
        $out = [];
        foreach ((array) $keys as $k) {
            if (is_string($k) && $this->dimAvailable($k, $grain) && !in_array($k, $out, true)) {
                $out[] = $k;
            }
            if (count($out) >= $cap) {
                break;
            }
        }
        return $out;
    }

    /** Whether a dimension key (static or `form:<key>`) is valid for the grain. */
    private function dimAvailable(string $key, string $grain): bool
    {
        if (str_starts_with($key, 'form:')) {
            return isset($this->formFields[substr($key, 5)]); // form fields valid on both grains
        }
        return isset(self::DIMENSIONS[$key]) && in_array($grain, self::DIMENSIONS[$key]['grains'], true);
    }

    /** Human label for a dimension key (static or `form:<key>`). */
    private function dimLabel(string $key): string
    {
        if (str_starts_with($key, 'form:')) {
            $fk = substr($key, 5);
            return ($this->formFields[$fk]['label'] ?? $fk) . ' (site)';
        }
        return self::DIMENSIONS[$key]['label'] ?? $key;
    }

    private function validMeasures($keys): array
    {
        $out = [];
        foreach ((array) $keys as $k) {
            if (is_string($k) && isset(self::MEASURES[$k]) && !in_array($k, $out, true)) {
                $out[] = $k;
            }
        }
        return $out ?: ['count'];
    }

    private function legendFor(array $measures, bool $zeroFilled = false): string
    {
        $bits = [];
        if (array_intersect($measures, ['count', 'distinct_sites'])) {
            $bits[] = 'Count cells are heat-shaded (darker = more), like Excel conditional formatting.';
        }
        if (in_array('completion_pct', $measures, true)) {
            $bits[] = 'Completion % is red < 33%, yellow 33–67%, green ≥ 67%.';
        }
        if ($zeroFilled) {
            $bits[] = 'Task Status shows each task\'s full status list in defined order (including statuses with no records yet); tasks follow the template\'s phase → task order.';
        }
        return implode(' ', $bits);
    }

    // ----------------------------------------------------- axis / custom status

    private const STATUS_DIMS = ['task_status', 'task_custom_status'];

    /** True when this status axis should be zero-filled to a task's full status set. */
    private function isZeroFill(string $key, array $filters): bool
    {
        return in_array($key, self::STATUS_DIMS, true) && !empty($filters['task']);
    }

    /**
     * The ordered set of values for an axis dimension.
     *
     * Status dimensions honour a defined order: `task_status` uses the fixed
     * static lifecycle; `task_custom_status` uses each task master's defined
     * custom statuses. When a single Task is filtered the COMPLETE list is used
     * (so unused statuses still appear as 0 columns).
     */
    private function axisValues(Builder $base, array $dim, GovtProject $project, string $key, array $filters): array
    {
        if (!in_array($key, self::STATUS_DIMS, true)) {
            return $this->orderedValues($base, $dim);
        }

        $present = $this->orderedValues($base, $dim);
        $defined = $this->statusUniverseFor($key, $project, $filters);

        if (!empty($filters['task'])) {
            $extras = array_values(array_diff($present, $defined));
            return array_merge($defined, $extras);
        }
        if (empty($defined)) {
            return $present;
        }
        $idx = array_flip($defined);
        usort($present, function ($a, $b) use ($idx) {
            $ai = $idx[$a] ?? PHP_INT_MAX;
            $bi = $idx[$b] ?? PHP_INT_MAX;
            return $ai !== $bi ? $ai <=> $bi : strcasecmp($a, $b);
        });
        return $present;
    }

    /**
     * The defined status universe for a status dimension.
     *   - task_status (static): the fixed lifecycle, same for every task.
     *   - task_custom_status: the filtered task's custom statuses (fallback to
     *     static if it has none), else the union across the project's tasks.
     */
    private function statusUniverseFor(string $key, GovtProject $project, array $filters): array
    {
        if ($key === 'task_status') {
            return GovtTaskMaster::STATIC_STATUSES;
        }

        // task_custom_status
        if (!empty($filters['task'])) {
            $tm = GovtTaskMaster::find((int) $filters['task']);
            return $tm && $tm->hasCustomStatuses() ? $tm->customStatuses() : GovtTaskMaster::STATIC_STATUSES;
        }

        $out = [];
        foreach ($this->projectTaskMasters($project) as $tm) {
            foreach (($tm->hasCustomStatuses() ? $tm->customStatuses() : GovtTaskMaster::STATIC_STATUSES) as $st) {
                if (!in_array($st, $out, true)) {
                    $out[] = $st;
                }
            }
        }
        return $out;
    }

    /** Task masters used in this project, in template (sort) order. */
    private function projectTaskMasters(GovtProject $project)
    {
        $ids = DB::table('govt_site_tasks as t')
            ->join('govt_site_phases as p', 't.govt_site_phase_id', '=', 'p.id')
            ->join('govt_sites as s', 'p.govt_site_id', '=', 's.id')
            ->where('s.govt_project_id', $project->id)
            ->distinct()->pluck('t.govt_task_master_id')->filter()->all();

        return $ids ? GovtTaskMaster::whereIn('id', $ids)->orderBy('sort_order')->orderBy('id')->get() : collect();
    }

    /** The status dimension key adjacent to a Task column, if any (else null). */
    private function adjacentStatusDim(array $keys, int $i): ?string
    {
        $next = $keys[$i + 1] ?? null;
        return ($keys[$i] === 'task' && in_array($next, self::STATUS_DIMS, true)) ? $next : null;
    }

    /** True if an axis would zero-fill (filtered-task statuses, or Task→status). */
    private function hasZeroFill(array $keys, array $filters): bool
    {
        foreach ($keys as $i => $k) {
            if ($this->isZeroFill($k, $filters) || $this->adjacentStatusDim($keys, $i)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Build the ordered tuples for an axis set, built up from "segments":
     *   - an adjacent Task → Task Status pair becomes one segment whose tuples
     *     are (task, status) for EACH task's own full defined statuses — so
     *     every task shows its custom statuses in order, zero-filling unused
     *     ones (this is the "custom status by district/contractor" layout);
     *   - every other dimension is a one-value-per-tuple segment.
     *
     * When any segment zero-fills we take the cartesian product of segments
     * (so unused values still get a row/column); otherwise we keep the combos
     * actually present, ordered by each dimension.
     */
    private function buildCombos(array $keys, array $dims, GovtProject $project, array $filters, Builder $base, array $presentKeys): array
    {
        if (empty($keys)) {
            return [];
        }

        $segments = [];
        $index = [];        // position => value→order index (for the present-combo path)
        $anyZero = false;
        $i = 0;
        $n = count($keys);

        while ($i < $n) {
            $statusDimKey = $this->adjacentStatusDim($keys, $i);
            if ($statusDimKey) {
                $mode = $statusDimKey === 'task_status' ? 'static' : 'custom';
                $segments[] = $this->taskStatusPairs($project, $base, $dims[$i], $dims[$i + 1], $mode);
                // The pair occupies two tuple positions; index unused (zero-fill path).
                $anyZero = true;
                $i += 2;
                continue;
            }
            $vals = $this->axisValues($base, $dims[$i], $project, $keys[$i], $filters);
            if ($this->isZeroFill($keys[$i], $filters)) {
                $anyZero = true;
            }
            $segments[] = array_map(fn ($v) => [(string) $v], $vals);
            $index[count($index)] = array_flip($vals);
            $i++;
        }

        if ($anyZero) {
            return $this->cartesianConcat($segments);
        }

        // No zero-fill and no Task→Status pair: keep present combos, ordered.
        return $this->sortTuples($presentKeys, $index);
    }

    /** Cartesian product of segments, where each segment element is itself a tuple. */
    private function cartesianConcat(array $segments): array
    {
        $result = [[]];
        foreach ($segments as $seg) {
            $next = [];
            foreach ($result as $prefix) {
                foreach ($seg as $tuple) {
                    $next[] = array_merge($prefix, $tuple);
                }
            }
            $result = $next;
        }
        return $result;
    }

    /**
     * (task, status) tuples: every task present (in template phase→task order),
     * each followed by its full status list for the chosen mode:
     *   - 'static' → the fixed lifecycle (same for every task);
     *   - 'custom' → that task master's defined custom statuses (or the static
     *     set if it has none).
     * Any extra statuses seen in the data are appended so nothing is hidden;
     * unused statuses appear as zero columns.
     */
    private function taskStatusPairs(GovtProject $project, Builder $base, array $taskDim, array $statusDim, string $mode): array
    {
        $taskNames = $this->orderedValues($base, $taskDim);          // template order
        $defined   = $this->taskNameStatuses($project, $mode);       // name => [statuses]

        // Statuses actually present per task (to surface any legacy extras).
        $presentByTask = [];
        $rows = (clone $base)
            ->select(DB::raw("{$taskDim['expr']} as tname"), DB::raw("{$statusDim['expr']} as st"))
            ->groupByRaw('tname, st')->get();
        foreach ($rows as $r) {
            $presentByTask[(string) $r->tname][] = (string) $r->st;
        }

        $pairs = [];
        foreach ($taskNames as $tname) {
            $statuses = $defined[$tname] ?? GovtTaskMaster::STATIC_STATUSES;
            $extras   = array_values(array_diff($presentByTask[$tname] ?? [], $statuses));
            $all      = array_merge($statuses, $extras) ?: ($presentByTask[$tname] ?? ['—']);
            foreach ($all as $st) {
                $pairs[] = [(string) $tname, (string) $st];
            }
        }
        return $pairs;
    }

    /**
     * Map task-master name => its status list for the mode:
     *   'static' → STATIC_STATUSES for every task;
     *   'custom' → that master's custom statuses (or STATIC_STATUSES if none).
     */
    private function taskNameStatuses(GovtProject $project, string $mode): array
    {
        $out = [];
        foreach ($this->projectTaskMasters($project) as $tm) {
            $name = trim((string) $tm->name);
            $statuses = $mode === 'static'
                ? GovtTaskMaster::STATIC_STATUSES
                : ($tm->hasCustomStatuses() ? $tm->customStatuses() : GovtTaskMaster::STATIC_STATUSES);
            if (isset($out[$name])) {
                foreach ($statuses as $st) {
                    if (!in_array($st, $out[$name], true)) {
                        $out[$name][] = $st;
                    }
                }
            } else {
                $out[$name] = $statuses;
            }
        }
        return $out;
    }

    private function display($v): string
    {
        $v = (string) ($v ?? '');
        if (preg_match('/^(\d{4}-\d{2}-\d{2}) 00:00:00$/', $v, $m)) {
            return $m[1];
        }
        return $v === '' ? '—' : $v;
    }

    // ------------------------------------------------------------- cells

    private function plainCell(string $value): array
    {
        return ['value' => $value, 'numeric' => 0, 'bg' => '#FFFFFF', 'fg' => '#212529'];
    }

    private function totalLabelCell(string $value): array
    {
        return ['value' => $value, 'numeric' => 0, 'bg' => '#E9ECEF', 'fg' => '#212529'];
    }

    /** A measure cell, coloured according to the measure type. */
    private function measureCell(string $measure, $raw, int $max, bool $isTotalRow = false): array
    {
        if ($measure === 'completion_pct') {
            if ($raw === null) {
                return ['value' => '—', 'numeric' => 0, 'bg' => $isTotalRow ? '#E9ECEF' : '#F8F9FA', 'fg' => '#6C757D'];
            }
            $pct = (float) $raw;
            return ['value' => round($pct) . '%', 'numeric' => $pct] + $this->completionColor($pct / 100);
        }

        $n = (int) ($raw ?? 0);
        if ($isTotalRow) {
            return ['value' => (string) $n, 'numeric' => $n, 'bg' => '#E9ECEF', 'fg' => '#212529'];
        }
        return $this->heatCell($n, $max);
    }

    private function heatCell(int $count, int $max): array
    {
        if ($count <= 0) {
            return ['value' => '0', 'numeric' => 0, 'bg' => '#FFFFFF', 'fg' => '#ADB5BD'];
        }
        $intensity = $max > 0 ? max(0.18, min(1, $count / $max)) : 0.5;
        return [
            'value'   => (string) $count,
            'numeric' => $count,
            'bg'      => $this->shade(self::HEAT_BASE, $intensity),
            'fg'      => $intensity > 0.6 ? '#FFFFFF' : '#212529',
        ];
    }

    private function statusTintCell(string $value): array
    {
        $cat = match ($value) {
            'Completed'              => '#198754',
            'In Progress'            => '#FFC107',
            'On Hold'                => '#6C757D',
            'Cancelled', 'Skipped'   => '#6F42C1',
            'Pending', 'Not Started' => '#DC3545',
            default                  => null,
        };
        if ($cat === null || $value === '—' || $value === '') {
            return $this->plainCell($value ?: '—');
        }
        return ['value' => $value, 'numeric' => 0, 'bg' => $this->shade($cat, 0.22), 'fg' => '#212529'];
    }

    private function completionColor(?float $ratio): array
    {
        if ($ratio === null) return ['bg' => '#F8F9FA', 'fg' => '#6C757D'];
        if ($ratio < 1 / 3)  return ['bg' => '#F8D7DA', 'fg' => '#842029'];
        if ($ratio < 2 / 3)  return ['bg' => '#FFF3CD', 'fg' => '#664D03'];
        return ['bg' => '#D1E7DD', 'fg' => '#0F5132'];
    }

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

    // ------------------------------------------------------------- tuples

    /**
     * Sort NUL-joined tuple keys by each dimension's natural order (using the
     * pre-built value→index maps), returning an array of value arrays.
     */
    private function sortTuples(array $keys, array $indexMaps): array
    {
        $tuples = array_map(fn ($k) => explode("\0", $k), $keys);
        usort($tuples, function ($a, $b) use ($indexMaps) {
            foreach ($a as $i => $av) {
                $ai = $indexMaps[$i][$av] ?? PHP_INT_MAX;
                $bi = $indexMaps[$i][$b[$i] ?? ''] ?? PHP_INT_MAX;
                if ($ai !== $bi) {
                    return $ai <=> $bi;
                }
                $cmp = strcasecmp((string) $av, (string) ($b[$i] ?? ''));
                if ($cmp !== 0) {
                    return $cmp;
                }
            }
            return 0;
        });
        return $tuples;
    }
}
