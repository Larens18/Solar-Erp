@extends('layouts.main')
@section('title', 'Form Submissions — ' . $engagement->name)

@php
    $engagementStatusBadge = [
        'Confirmed'   => 'bg-info text-white',
        'In Progress' => 'bg-warning text-dark',
        'Completed'   => 'bg-success text-white',
        'On Hold'     => 'bg-secondary text-white',
        'Cancelled'   => 'bg-danger text-white',
    ];
    $statusCls = $engagementStatusBadge[$engagement->status] ?? 'bg-light text-dark border';
@endphp

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Form Submissions',
            'breadcrumbs' => [
                'Retail' => route('retail.dashboard'),
                'Form Submissions' => route('retail.form-submissions.index'),
                $engagement->name => null,
            ],
            'back_url' => route('retail.form-submissions.index'),
        ])

        <section class="section">
            {{-- Project header --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                        <div class="flex-grow-1">
                            <h5 class="fw-bold text-primary mb-1">
                                <i class="bi bi-clipboard-check me-1"></i> {{ $engagement->name }}
                            </h5>
                            <div class="small text-muted">
                                <span class="me-3"><i class="bi bi-person me-1"></i>
                                    {{ optional($engagement->contact)->full_name ?? '—' }}
                                    @if (optional($engagement->contact)->phone) &middot; {{ $engagement->contact->phone }} @endif
                                </span>
                                <span class="me-3"><i class="bi bi-diagram-3 me-1"></i>
                                    {{ optional($engagement->template)->name ?? '—' }}
                                </span>
                            </div>
                        </div>
                        <div class="d-flex flex-column align-items-end gap-1">
                            <span class="badge {{ $statusCls }} px-3 py-2">{{ $engagement->status }}</span>
                            <a href="{{ route('retail.engagements.show', $engagement->id) }}"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-arrow-up-right"></i> Open Project
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Phase tabs --}}
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <ul class="nav nav-tabs nav-tabs-fs px-3 pt-3" id="phaseTabs" role="tablist">
                        @foreach ($phases as $i => $phase)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $i === 0 ? 'active' : '' }} d-flex align-items-center gap-2"
                                    id="phase-tab-{{ $phase['phase_id'] }}"
                                    data-bs-toggle="tab"
                                    data-bs-target="#phase-pane-{{ $phase['phase_id'] }}"
                                    type="button" role="tab">
                                    <span class="phase-num badge rounded-pill bg-light text-dark border">
                                        {{ str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span class="fw-semibold">{{ $phase['phase_name'] }}</span>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1">
                                        {{ $phase['submitted_count'] }} / {{ $phase['task_count'] }}
                                    </span>
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content p-3" id="phaseTabsContent">
                        @foreach ($phases as $i => $phase)
                            <div class="tab-pane fade {{ $i === 0 ? 'show active' : '' }}"
                                id="phase-pane-{{ $phase['phase_id'] }}" role="tabpanel">

                                @if ($phase['tasks']->isEmpty())
                                    <div class="text-center text-muted py-4 small">
                                        <i class="bi bi-clipboard2 d-block fs-4 mb-1 text-secondary"></i>
                                        No submissions yet for tasks in this phase.
                                    </div>
                                @else
                                    <div class="list-group list-group-flush">
                                        @foreach ($phase['tasks'] as $row)
                                            @php
                                                $sub = $row['submission'];
                                                $payload = [
                                                    'task'    => $row['task_name'],
                                                    'phase'   => $phase['phase_name'],
                                                    'project' => $engagement->name,
                                                    'who'     => $sub['submitter'],
                                                    'when'    => $sub['submitted_at'],
                                                    'humans'  => $sub['humans'],
                                                    'schema'  => $sub['schema'],
                                                    'data'    => $sub['data'],
                                                    'labels'  => $sub['labels'],
                                                    'bom'     => $sub['bom'],
                                                ];
                                            @endphp
                                            <button type="button"
                                                class="list-group-item list-group-item-action view-submission-btn d-flex align-items-start gap-3 py-3 text-start"
                                                data-submission="{{ json_encode($payload) }}">
                                                <div class="flex-shrink-0">
                                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary"
                                                        style="width: 40px; height: 40px;">
                                                        <i class="bi bi-card-checklist"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                                        <div>
                                                            <div class="fw-bold text-dark">{{ $row['task_name'] }}</div>
                                                            <div class="small text-muted">
                                                                {{ count($sub['schema']) }} field{{ count($sub['schema']) === 1 ? '' : 's' }}
                                                                &middot; Submitted by
                                                                <strong>{{ $sub['submitter'] ?? '—' }}</strong>
                                                            </div>
                                                        </div>
                                                        <div class="text-end small text-muted">
                                                            {{ $sub['submitted_at'] ?? '—' }}
                                                            @if ($sub['humans'])
                                                                <div class="text-muted">{{ $sub['humans'] }}</div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="text-primary align-self-center small fw-semibold">
                                                    View <i class="bi bi-chevron-right"></i>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Submission detail modal --}}
        <div class="modal fade" id="submissionDetailModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-card-checklist me-1 text-primary"></i> Submission Details
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="submissionDetailBody">—</div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('styles')
<style>
    .nav-tabs-fs .nav-link {
        color: #4a5568;
        border: 1px solid transparent;
        border-bottom: none;
        padding: 0.55rem 0.9rem;
        border-radius: 8px 8px 0 0;
        background: transparent;
    }
    .nav-tabs-fs .nav-link:hover {
        color: #3075ba;
        background: #eef5ff;
    }
    .nav-tabs-fs .nav-link.active {
        color: #3075ba;
        background: #fff;
        border-color: #e7eaf0 #e7eaf0 #fff;
    }
    .nav-tabs-fs .nav-link.active .phase-num {
        background: #3075ba !important;
        color: #fff !important;
        border-color: #3075ba !important;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function () {
        function escapeHtml(s) {
            return String(s ?? '').replace(/[&<>"']/g, c => ({
                '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
            }[c]));
        }
        function fmtValue(v) {
            if (v === null || v === undefined || v === '') return '<span class="text-muted">—</span>';
            if (Array.isArray(v)) return v.map(x => escapeHtml(x)).join(', ');
            if (typeof v === 'boolean') return v ? 'Yes' : 'No';
            return escapeHtml(String(v));
        }

        $(document).on('click', '.view-submission-btn', function () {
            const s = $(this).data('submission');
            const meta = `
                <div class="mb-3 small text-muted">
                    <div><strong>Project:</strong> ${escapeHtml(s.project || '—')}</div>
                    <div><strong>Phase:</strong> ${escapeHtml(s.phase || '—')}</div>
                    <div><strong>Task:</strong> ${escapeHtml(s.task || '—')}</div>
                    <div><strong>Submitted by:</strong> ${escapeHtml(s.who || '—')} on ${escapeHtml(s.when || '—')}${s.humans ? ' (' + escapeHtml(s.humans) + ')' : ''}</div>
                </div>`;

            let rows = '';
            (s.schema || []).forEach(function (f) {
                const labels = (s.labels || {})[f.key];
                let display;
                if (f.type === 'lookup') {
                    display = labels ? escapeHtml(labels) : '<span class="text-muted">—</span>';
                } else if (f.type === 'lookup_multi') {
                    const arr = Array.isArray(labels) ? labels : [];
                    display = arr.length ? arr.map(escapeHtml).join(', ') : '<span class="text-muted">—</span>';
                } else if (f.type === 'bom') {
                    const bom = s.bom || null;
                    if (!bom || !(bom.items || []).length) {
                        display = '<span class="text-muted">No items selected.</span>';
                    } else {
                        let lines = '';
                        (bom.items || []).forEach(function (it, i) {
                            const tag = it.type === 'kit'
                                ? '<span class="badge bg-warning-light text-warning border border-warning">Kit</span>'
                                : '<span class="badge bg-primary-light text-primary border border-primary">Item</span>';
                            lines += `<tr>
                                <td class="text-center text-muted small">${i + 1}</td>
                                <td>${tag}</td>
                                <td>${escapeHtml(it.label || '')}</td>
                                <td class="text-end">${escapeHtml(String(it.qty ?? ''))}</td>
                                <td class="small text-muted">${escapeHtml(it.remark || '')}</td>
                            </tr>`;
                        });
                        display = `
                            <div class="small mb-1">
                                ${bom.master ? '<strong>Template:</strong> ' + escapeHtml(bom.master) : '<span class="text-muted">No template (ad-hoc)</span>'}
                            </div>
                            <table class="table table-sm table-bordered mb-1">
                                <thead class="bg-light"><tr>
                                    <th style="width:30px;">#</th>
                                    <th style="width:60px;">Type</th>
                                    <th>Item / Kit</th>
                                    <th style="width:60px;" class="text-end">Qty</th>
                                    <th>Remark</th>
                                </tr></thead>
                                <tbody>${lines}</tbody>
                            </table>
                            ${bom.notes ? '<div class="small text-muted"><strong>Notes:</strong> ' + escapeHtml(bom.notes) + '</div>' : ''}
                        `;
                    }
                } else {
                    display = fmtValue((s.data || {})[f.key]);
                }
                rows += `
                    <tr>
                        <td class="fw-bold align-top" style="width:30%;">${escapeHtml(f.label || f.key)}</td>
                        <td>${display}</td>
                    </tr>`;
            });
            if (!rows) rows = '<tr><td colspan="2" class="text-muted text-center">No fields.</td></tr>';

            $('#submissionDetailBody').html(meta +
                '<table class="table table-sm table-borderless mb-0">' +
                '<tbody>' + rows + '</tbody></table>');
            new bootstrap.Modal(document.getElementById('submissionDetailModal')).show();
        });
    });
</script>
@endpush
