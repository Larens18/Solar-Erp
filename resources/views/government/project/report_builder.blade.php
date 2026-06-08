@extends('layouts.main')
@section('title', 'Report Builder')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Report Builder',
            'breadcrumbs' => [
                'Projects' => route('government.projects.index'),
                $project->name => route('government.projects.show', $project->id),
                'Report Builder' => null,
            ],
            'back_url' => route('government.projects.show', $project->id),
        ])

        @include('partials.alert.index')

        <section class="section">
            <h5 class="text-primary fw-bold mb-1"><i class="bi bi-grid-3x3-gap me-1"></i> {{ $project->name }}</h5>
            <p class="text-muted small">Template: {{ optional($project->template)->name ?? '—' }} — build any pivot or list you like, then export it.</p>

            @include('government.project._tabs', ['tab' => 'report-builder'])

            {{-- ============================ Reports list ============================ --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                    <span class="small fw-bold text-secondary"><i class="bi bi-collection me-1"></i> Reports</span>
                    <span class="small text-muted">Click a report to open it below.</span>
                </div>
                <div class="card-body py-2">
                    <div class="list-group list-group-flush" id="rbReportsList">
                        @foreach ($prebuiltReports as $rep)
                            <button type="button"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center rb-report-item"
                                data-config='@json($rep['config'])'>
                                <span><i class="bi bi-star-fill text-warning me-2"></i>{{ $rep['name'] }}</span>
                                <span class="badge bg-secondary-subtle text-secondary border">Prebuilt</span>
                            </button>
                        @endforeach
                        @foreach ($savedReports as $rep)
                            <div class="list-group-item d-flex justify-content-between align-items-center rb-saved-row" data-id="{{ $rep->id }}">
                                <button type="button" class="btn btn-link p-0 text-start text-decoration-none flex-grow-1 rb-report-item"
                                    data-config='@json($rep->config)'>
                                    <i class="bi bi-bookmark-fill text-primary me-2"></i>{{ $rep->name }}
                                </button>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary-subtle text-primary border">Custom</span>
                                    <button type="button" class="btn btn-sm btn-link text-danger p-0 rb-report-delete" title="Delete report"><i class="bi bi-trash"></i></button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div id="rbNoSaved" class="small text-muted px-1 py-1 {{ count($savedReports) ? 'd-none' : '' }}">
                        <i class="bi bi-info-circle me-1"></i>No custom reports yet — build one below and click <strong>Save this Report</strong>.
                    </div>
                </div>
            </div>

            {{-- ============================ Builder controls ============================ --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Report on</label>
                            <select id="rbGrain" class="form-select no-select2">
                                @foreach ($grains as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Layout</label>
                            <select id="rbLayout" class="form-select no-select2">
                                @foreach ($layouts as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Pivot controls --}}
                        <div class="col-md-6 rb-pivot">
                            <label class="form-label small fw-bold mb-1">Measures <span class="text-muted fw-normal">(what to compute — pick one or more)</span></label>
                            <select id="rbMeasures" class="form-select" multiple>
                                @foreach ($measures as $key => $label)
                                    <option value="{{ $key }}" {{ $key === 'count' ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 rb-pivot">
                            <label class="form-label small fw-bold mb-1">Rows <span class="text-muted fw-normal">(group down — nests in the order you pick)</span></label>
                            <select id="rbRows" class="form-select" multiple></select>
                        </div>
                        <div class="col-md-6 rb-pivot">
                            <label class="form-label small fw-bold mb-1">Columns <span class="text-muted fw-normal">(spread across — optional, nests in order)</span></label>
                            <select id="rbCols" class="form-select" multiple></select>
                        </div>
                        <div class="col-12 rb-pivot">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="rbSubtotals">
                                <label class="form-check-label small" for="rbSubtotals">
                                    Add a <strong>subtotal column</strong> per first-column group <span class="text-muted">(needs 2+ Columns — e.g. a "Total" after each task's statuses)</span>
                                </label>
                            </div>
                        </div>

                        {{-- List controls --}}
                        <div class="col-12 rb-list d-none">
                            <label class="form-label small fw-bold mb-1">Columns to show <span class="text-muted fw-normal">(in the order you want them)</span></label>
                            <select id="rbFields" class="form-select" multiple></select>
                        </div>
                    </div>

                    <hr class="my-3">

                    {{-- Filters --}}
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Filter: District</label>
                            <select id="rbDistricts" class="form-select" multiple>
                                @foreach ($projectDistricts as $d)
                                    <option value="{{ $d->id }}">{{ $d->name }}{{ optional($d->state)->name ? ' — '.$d->state->name : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 rb-task-filter">
                            <label class="form-label small fw-bold mb-1">Filter: Phase</label>
                            <select id="rbPhase" class="form-select no-select2">
                                <option value="">All phases</option>
                                @foreach ($projectPhases as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5 rb-task-filter">
                            <label class="form-label small fw-bold mb-1">Filter: Task</label>
                            <select id="rbTask" class="form-select no-select2">
                                <option value="">All tasks</option>
                                @foreach ($projectTasks as $phaseName => $tasks)
                                    <optgroup label="{{ $phaseName }}">
                                        @foreach ($tasks as $t)
                                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <small class="text-muted rb-task-filter d-block mt-1">
                                <i class="bi bi-lightbulb me-1"></i>Pick a task here and put <strong>Task Status</strong> in Rows or Columns to break it down by that task's own custom statuses (including unused ones).
                            </small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Filter: Status <span class="text-muted fw-normal">(site or task status)</span></label>
                            <select id="rbStatuses" class="form-select" multiple>
                                @foreach ($statusOptions as $s)
                                    <option value="{{ $s }}">{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 text-end">
                            <button id="rbSave" type="button" class="btn btn-outline-primary me-1"><i class="bi bi-bookmark-plus me-1"></i> Save this Report</button>
                            <button id="rbApply" type="button" class="btn btn-primary"><i class="bi bi-arrow-clockwise me-1"></i> Generate</button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <span class="small text-muted"><i class="bi bi-info-circle me-1"></i> Your selections apply to the preview and to the exported PDF / Excel.</span>
                        <div class="d-flex gap-2">
                            <a id="rbPdfBtn" href="#" target="_blank" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Export PDF</a>
                            <a id="rbExcelBtn" href="#" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i> Export Excel</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============================ Report area ============================ --}}
            <div class="card shadow-sm border-0 position-relative" id="rbCard">
                <div id="rbLoader" class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center bg-white d-none" style="z-index: 5;">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div class="mt-2 small text-muted">Generating report…</div>
                </div>
                <div class="card-body" id="rbBody">
                    <p class="text-muted text-center py-4 mb-0">Choose your options and click <strong>Generate</strong>.</p>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
<script>
(function () {
    const routes = {
        data:  "{{ route('government.projects.report-builder.data', $project->id) }}",
        pdf:   "{{ route('government.projects.report-builder.pdf', $project->id) }}",
        excel: "{{ route('government.projects.report-builder.excel', $project->id) }}",
        save:  "{{ route('government.projects.report-builder.save', $project->id) }}",
        del:   "{{ url('government/projects/'.$project->id.'/report-builder') }}", // + '/' + id
    };
    const DIMS = @json($dimsByGrain); // {grain: {key: label}}

    function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

    // ----------------------------------------------------- option wiring

    function optionsHtml(grain) {
        const dims = DIMS[grain] || {};
        return Object.keys(dims).map(k => `<option value="${k}">${esc(dims[k])}</option>`).join('');
    }

    // Refill a multi-select for the grain, keeping the still-valid picks (order
    // preserved — Select2 keeps selection order, which drives nesting order).
    function refillMulti($sel, grain, fallback) {
        const dims = DIMS[grain] || {};
        let prev = ($sel.val() || []).filter(k => dims[k]);
        if (!prev.length && fallback) { prev = fallback.filter(k => dims[k]); }
        $sel.html(optionsHtml(grain));
        if ($sel.hasClass('select2-hidden-accessible')) {
            $sel.val(prev).trigger('change.select2');
        } else {
            $sel.val(prev);
        }
    }

    function repopulateDims() {
        const grain = $('#rbGrain').val();
        refillMulti($('#rbRows'),   grain, [grain === 'task' ? 'task' : 'district']);
        refillMulti($('#rbCols'),   grain, []);
        refillMulti($('#rbFields'), grain, []);

        $('.rb-task-filter').toggleClass('d-none', grain !== 'task');
        if (grain !== 'task') { $('#rbPhase, #rbTask').val(''); }
    }

    function syncLayout() {
        const list = $('#rbLayout').val() === 'list';
        $('.rb-pivot').toggleClass('d-none', list);
        $('.rb-list').toggleClass('d-none', !list);
    }

    // ------------------------------------------------------------ parameters

    function currentParams() {
        return {
            grain:     $('#rbGrain').val(),
            layout:    $('#rbLayout').val(),
            rows:      $('#rbRows').val() || [],
            cols:      $('#rbCols').val() || [],
            measures:  $('#rbMeasures').val() || [],
            subtotals: $('#rbSubtotals').is(':checked') ? 1 : 0,
            fields:    $('#rbFields').val() || [],
            districts: ($('#rbDistricts').val() || []).map(Number),
            phase:     $('#rbPhase').val() || null,
            task:      $('#rbTask').val() || null,
            statuses:  $('#rbStatuses').val() || [],
        };
    }

    function updateExportLinks() {
        const params = $.param(currentParams(), true);
        $('#rbPdfBtn').attr('href',   routes.pdf   + '?' + params);
        $('#rbExcelBtn').attr('href', routes.excel + '?' + params);
    }

    function showLoader(on) {
        $('#rbLoader').toggleClass('d-none', !on);
        $('#rbApply, #rbPdfBtn, #rbExcelBtn').prop('disabled', on);
    }

    // ----------------------------------------------------- general renderer
    // Handles N leading row-dimension columns + a multi-level column-header
    // grid (header_rows, each cell {label,colspan,rowspan,is_total}).

    function renderReport(rep) {
        let html = `<div class="mb-3">
            <h5 class="mb-1 fw-bold text-secondary">${esc(rep.title)}</h5>
            <div class="small text-muted">${esc(rep.subtitle)}</div>
            ${rep.legend ? `<div class="small text-muted mt-1"><i class="bi bi-palette me-1"></i>${esc(rep.legend)}</div>` : ''}
        </div>`;

        if (!rep.rows || !rep.rows.length) {
            html += '<p class="text-center text-muted py-4 mb-0">No data for the current selections.</p>';
            $('#rbBody').html(html);
            return;
        }

        const rowDims = rep.row_dims || [];
        const headerRows = rep.header_rows || [];
        const headerH = Math.max(1, rep.header_height || 1);

        html += '<div class="table-responsive"><table class="table table-bordered align-middle small mb-0" style="width:auto;min-width:100%;">';
        html += '<thead class="bg-light">';
        if (!headerRows.length) {
            html += '<tr>' + rowDims.map(l => `<th>${esc(l)}</th>`).join('') + '</tr>';
        } else {
            headerRows.forEach(function (cells, ri) {
                html += '<tr>';
                if (ri === 0) {
                    rowDims.forEach(l => { html += `<th rowspan="${headerH}" class="align-middle" style="min-width:120px;">${esc(l)}</th>`; });
                }
                cells.forEach(function (c) {
                    const tone = c.is_total ? 'background:#dde3ea;' : '';
                    html += `<th class="text-center align-middle" colspan="${c.colspan || 1}" rowspan="${c.rowspan || 1}" style="${tone}min-width:64px;">${esc(c.label)}</th>`;
                });
                html += '</tr>';
            });
        }
        html += '</thead><tbody>';

        rep.rows.forEach(function (row) {
            html += `<tr class="${row.is_total ? 'table-secondary fw-bold' : ''}">`;
            (row.row_cells || []).forEach(function (cell) {
                const bg = cell.bg || '#FFFFFF', fg = cell.fg || '#212529';
                html += `<td class="fw-semibold" style="background-color:${bg};color:${fg};">${esc(cell.value)}</td>`;
            });
            (row.cells || []).forEach(function (cell) {
                const bg = cell.bg || '#FFFFFF', fg = cell.fg || '#212529';
                html += `<td class="text-center fw-semibold" style="background-color:${bg};color:${fg};">${esc(cell.value)}</td>`;
            });
            html += '</tr>';
        });
        html += '</tbody></table></div>';
        $('#rbBody').html(html);
    }

    function loadReport() {
        showLoader(true);
        $.get(routes.data, currentParams())
            .done(function (resp) { renderReport(resp.report); updateExportLinks(); })
            .fail(function (xhr) {
                $('#rbBody').html('<div class="alert alert-danger">Could not generate the report. ' +
                    esc((xhr.responseJSON && xhr.responseJSON.message) || '') + '</div>');
            })
            .always(function () { showLoader(false); });
    }

    // ------------------------------------------------------------- bindings

    // These controls live outside a <form>, so the global Select2 auto-init
    // (which only targets `form select`) skips them. Initialise explicitly so
    // the multi-selects keep SELECTION order — that order drives row/column
    // nesting and the list-column sequence.
    ['#rbRows', '#rbCols', '#rbMeasures', '#rbFields', '#rbDistricts', '#rbStatuses'].forEach(function (sel) {
        const $s = $(sel);
        if ($.fn.select2 && !$s.hasClass('select2-hidden-accessible')) {
            $s.select2({ width: '100%', placeholder: 'Select…', allowClear: false });
        }
    });

    function setMulti(sel, vals) {
        const $s = $(sel);
        $s.val(vals || []);
        if ($s.hasClass('select2-hidden-accessible')) { $s.trigger('change.select2'); }
    }

    // Apply a saved/prebuilt report config: set grain, rebuild dimension
    // options, then fill rows/cols/measures, the filters, and generate.
    function applyConfig(p) {
        p = p || {};
        $('#rbGrain').val(p.grain || 'site');
        repopulateDims();
        $('#rbLayout').val(p.layout || 'pivot');
        syncLayout();
        setMulti('#rbRows', p.rows);
        setMulti('#rbCols', p.cols);
        setMulti('#rbMeasures', (p.measures && p.measures.length) ? p.measures : ['count']);
        setMulti('#rbFields', p.fields);
        $('#rbSubtotals').prop('checked', !!p.subtotals && p.subtotals !== '0');
        // Filters
        setMulti('#rbDistricts', (p.districts || []).map(String));
        setMulti('#rbStatuses', p.statuses || []);
        $('#rbPhase').val(p.phase || '');
        $('#rbTask').val(p.task || '');
        loadReport();
    }

    // Click a report in the list → open it below.
    $('#rbReportsList').on('click', '.rb-report-item', function () {
        applyConfig($(this).data('config'));
    });

    // Save the current configuration as a custom report.
    const csrf = $('meta[name="csrf-token"]').attr('content');
    function addSavedItem(rep) {
        const $row = $(
            '<div class="list-group-item d-flex justify-content-between align-items-center rb-saved-row">' +
            '<button type="button" class="btn btn-link p-0 text-start text-decoration-none flex-grow-1 rb-report-item"></button>' +
            '<div class="d-flex align-items-center gap-2"><span class="badge bg-primary-subtle text-primary border">Custom</span>' +
            '<button type="button" class="btn btn-sm btn-link text-danger p-0 rb-report-delete" title="Delete report"><i class="bi bi-trash"></i></button>' +
            '</div></div>'
        ).attr('data-id', rep.id);
        $row.find('.rb-report-item')
            .html('<i class="bi bi-bookmark-fill text-primary me-2"></i>' + esc(rep.name))
            .data('config', rep.config);
        $('#rbReportsList').append($row);
        $('#rbNoSaved').addClass('d-none');
    }

    $('#rbSave').on('click', function () {
        Swal.fire({
            title: 'Save this report?',
            text: 'Saves your current selections so you can reopen it anytime.',
            icon: 'question', showCancelButton: true,
            confirmButtonText: 'Yes, save', cancelButtonText: 'Cancel',
        }).then(function (res) {
            if (!res.isConfirmed) return;
            Swal.fire({
                title: 'Report name', input: 'text',
                inputPlaceholder: 'e.g. District-wise survey status',
                showCancelButton: true, confirmButtonText: 'Save',
                inputValidator: function (v) { return (!v || !v.trim()) ? 'Please enter a name' : undefined; },
            }).then(function (r2) {
                if (!r2.isConfirmed) return;
                $.ajax({
                    url: routes.save, method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf },
                    data: { name: (r2.value || '').trim(), config: currentParams() },
                }).done(function (resp) {
                    addSavedItem(resp.report);
                    Swal.fire({ icon: 'success', title: 'Saved', timer: 1200, showConfirmButton: false });
                }).fail(function () {
                    Swal.fire({ icon: 'error', title: 'Could not save the report' });
                });
            });
        });
    });

    // Delete a custom report.
    $('#rbReportsList').on('click', '.rb-report-delete', function (e) {
        e.stopPropagation();
        const $row = $(this).closest('.rb-saved-row');
        const id = $row.data('id');
        Swal.fire({
            title: 'Delete this report?', icon: 'warning', showCancelButton: true,
            confirmButtonText: 'Delete', confirmButtonColor: '#d33',
        }).then(function (res) {
            if (!res.isConfirmed) return;
            $.ajax({
                url: routes.del + '/' + id, method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf }, data: { _method: 'DELETE' },
            }).done(function () {
                $row.remove();
                if (!$('.rb-saved-row').length) $('#rbNoSaved').removeClass('d-none');
            }).fail(function () {
                Swal.fire({ icon: 'error', title: 'Could not delete' });
            });
        });
    });

    $('#rbGrain').on('change', repopulateDims);
    $('#rbLayout').on('change', syncLayout);
    $('#rbApply').on('click', loadReport);

    repopulateDims();
    syncLayout();
    loadReport();
})();
</script>
@endpush
