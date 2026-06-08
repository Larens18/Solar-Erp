@extends('layouts.main')
@section('title', 'Project Report')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Project Report',
            'breadcrumbs' => [
                'Projects' => route('government.projects.index'),
                $project->name => route('government.projects.show', $project->id),
                'Report' => null,
            ],
            'back_url' => route('government.projects.show', $project->id),
        ])

        @include('partials.alert.index')

        <section class="section">
            <h5 class="text-primary fw-bold mb-1"><i class="bi bi-buildings me-1"></i> {{ $project->name }}</h5>
            <p class="text-muted small">Template: {{ optional($project->template)->name ?? '—' }}</p>

            @include('government.project._tabs', ['tab' => 'report'])

            {{-- Controls --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Report based on</label>
                            <select id="rptType" class="form-select no-select2">
                                @foreach ($reportTypes as $key => $label)
                                    <option value="{{ $key }}" {{ $type === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Filter by District <span class="text-muted fw-normal">(optional)</span></label>
                            <select id="rptDistricts" name="districts[]" class="form-select" multiple>
                                @foreach ($projectDistricts as $d)
                                    <option value="{{ $d->id }}">{{ $d->name }}{{ optional($d->state)->name ? ' — '.$d->state->name : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Phase <span class="text-muted fw-normal">(optional)</span></label>
                            <select id="rptPhase" class="form-select">
                                <option value="">All</option>
                                @foreach ($projectPhases as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 text-end">
                            <button id="rptApply" type="button" class="btn btn-primary"><i class="bi bi-arrow-clockwise me-1"></i> Apply</button>
                        </div>

                        {{-- Task picker — appears for the "Custom Statuses (single task)" report. --}}
                        <div class="col-12 d-none" id="rptTaskRow">
                            <label class="form-label small fw-bold mb-1">Task <span class="text-danger">*</span></label>
                            <select id="rptTask" class="form-select no-select2">
                                <option value="">Select a task…</option>
                                @foreach ($projectTasks as $phaseName => $tasks)
                                    <optgroup label="{{ $phaseName }}">
                                        @foreach ($tasks as $t)
                                            @php $st = is_array($t->statuses) && count($t->statuses) ? ' (' . implode(' / ', $t->statuses) . ')' : ''; @endphp
                                            <option value="{{ $t->id }}">{{ $t->name }}{{ $st }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <small class="text-muted">Status columns are taken from this task's own custom status list.</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <span class="small text-muted"><i class="bi bi-info-circle me-1"></i> Filters apply to the matrix and to the exported PDF / Excel.</span>
                        <div class="d-flex gap-2">
                            <a id="rptPdfBtn" href="#" target="_blank" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Export PDF</a>
                            <a id="rptExcelBtn" href="#" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i> Export Excel</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Report area --}}
            <div class="card shadow-sm border-0 position-relative" id="rptCard">
                <div id="rptLoader" class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center bg-white d-none" style="z-index: 5;">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div class="mt-2 small text-muted">Generating report…</div>
                </div>
                <div class="card-body" id="rptBody">
                    <p class="text-muted text-center py-4 mb-0">Loading report…</p>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
<script>
(function () {
    const projectId = {{ $project->id }};
    const routes = {
        data:  "{{ route('government.projects.report.data', $project->id) }}",
        pdf:   "{{ route('government.projects.report.pdf', $project->id) }}",
        excel: "{{ route('government.projects.report.excel', $project->id) }}",
    };

    function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

    function currentParams() {
        return {
            type:      $('#rptType').val(),
            districts: ($('#rptDistricts').val() || []).map(Number),
            phase:     $('#rptPhase').val() || null,
            task:      $('#rptTask').val() || null,
        };
    }

    function syncControlsForType() {
        const needsTask = $('#rptType').val() === 'task_custom_status';
        $('#rptTaskRow').toggleClass('d-none', !needsTask);
    }

    function updateExportLinks() {
        const params = $.param(currentParams(), true);
        $('#rptPdfBtn').attr('href',   routes.pdf   + '?' + params);
        $('#rptExcelBtn').attr('href', routes.excel + '?' + params);
    }

    function showLoader(on) {
        $('#rptLoader').toggleClass('d-none', !on);
        $('#rptApply, #rptType, #rptDistricts, #rptPhase, #rptTask, #rptPdfBtn, #rptExcelBtn').prop('disabled', on);
    }

    function renderMatrix(matrix) {
        if (!matrix.rows || !matrix.rows.length) {
            return '<p class="text-center text-muted py-3 mb-0">No data.</p>';
        }
        const grouped = !!matrix.has_grouped_columns;
        let html = '<div class="table-responsive"><table class="table table-bordered align-middle small mb-0">';
        html += '<thead class="bg-light">';
        if (grouped) {
            // Top header row: row-label cell spans both header rows, then task names with colspan.
            html += '<tr>';
            html += `<th rowspan="2" class="align-middle" style="min-width:160px;">${esc(matrix.row_label)}</th>`;
            (matrix.column_groups || []).forEach(function (g, i) {
                const tone = i % 2 === 0 ? '#EEF4FF' : '#F4ECFF';
                html += `<th colspan="${g.span}" class="text-center" style="background:${tone};">`
                     +  `<div class="fw-bold">${esc(g.label)}</div>`
                     +  (g.sub ? `<small class="text-muted">${esc(g.sub)}</small>` : '')
                     +  '</th>';
            });
            html += '</tr><tr>';
            matrix.columns.forEach(function (c) {
                html += `<th class="text-center" style="min-width:70px;">${esc(c.label)}</th>`;
            });
            html += '</tr>';
        } else {
            html += '<tr>';
            html += `<th style="min-width:160px;">${esc(matrix.row_label)}</th>`;
            matrix.columns.forEach(function (c) {
                html += `<th class="text-center" style="min-width:80px;">${esc(c.label)}</th>`;
            });
            html += '</tr>';
        }
        html += '</thead><tbody>';
        matrix.rows.forEach(function (row) {
            html += '<tr>';
            html += `<td><div class="fw-semibold">${esc(row.label)}</div>` +
                    (row.sub ? `<small class="text-muted">${esc(row.sub)}</small>` : '') +
                    '</td>';
            row.cells.forEach(function (cell) {
                const bg = cell.bg || '#FFFFFF';
                const fg = cell.fg || '#212529';
                html += `<td class="text-center fw-semibold" style="background-color:${bg};color:${fg};">${esc(cell.value)}</td>`;
            });
            html += '</tr>';
        });
        html += '</tbody></table></div>';
        return html;
    }

    function renderReport(rep) {
        let html = '';
        html += `<div class="mb-3">
            <h5 class="mb-1 fw-bold text-secondary">${esc(rep.title)}</h5>
            <div class="small text-muted">${esc(rep.subtitle)}</div>
            ${rep.legend ? `<div class="small text-muted mt-1"><i class="bi bi-palette me-1"></i>${esc(rep.legend)}</div>` : ''}
        </div>`;

        if (!rep.rows || !rep.rows.length) {
            html += '<p class="text-center text-muted py-4">No data for the current filters.</p>';
        } else {
            html += renderMatrix(rep);
        }

        $('#rptBody').html(html);
    }

    function loadReport() {
        const params = currentParams();
        showLoader(true);
        $.get(routes.data, params)
            .done(function (resp) { renderReport(resp.report); updateExportLinks(); })
            .fail(function (xhr) {
                $('#rptBody').html('<div class="alert alert-danger">Could not generate the report. ' +
                    esc((xhr.responseJSON && xhr.responseJSON.message) || '') + '</div>');
            })
            .always(function () { showLoader(false); });
    }

    $('#rptApply').on('click', loadReport);
    $('#rptType').on('change', function () { syncControlsForType(); loadReport(); });
    $('#rptTask').on('change', loadReport);

    // Initial state.
    syncControlsForType();
    loadReport();
})();
</script>
@endpush
