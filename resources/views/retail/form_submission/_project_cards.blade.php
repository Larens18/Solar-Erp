@php
    $statusBadgeMap = [
        'Confirmed'   => 'bg-info text-white',
        'In Progress' => 'bg-warning text-dark',
        'Completed'   => 'bg-success text-white',
        'On Hold'     => 'bg-secondary text-white',
        'Cancelled'   => 'bg-danger text-white',
    ];
@endphp

@once
    @push('styles')
    <style>
        .project-fs-card {
            transition: transform .15s ease, box-shadow .15s ease;
            border-radius: 12px;
        }
        .project-fs-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 .75rem 1.5rem rgba(0,0,0,.08) !important;
        }
        .stat-pill {
            background: #eef5ff;
            border-radius: 8px;
            padding: 6px 4px;
            text-align: center;
        }
        .stat-pill.stat-pill-muted { background: #f4f6fb; }
        .stat-pill .stat-num { font-weight: 700; font-size: 1.05rem; line-height: 1.1; color: #3075ba; }
        .stat-pill.stat-pill-muted .stat-num { color: #6c757d; }
        .stat-pill .stat-lbl { font-size: .65rem; color: #6c757d; text-transform: uppercase; letter-spacing: .03em; }
    </style>
    @endpush
@endonce

@if ($engagements->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body py-5 text-center text-muted">
            <i class="bi bi-clipboard2 display-4 d-block mb-2 text-secondary"></i>
            No projects match the selected filters.
        </div>
    </div>
@else
    <div class="row g-3">
        @foreach ($engagements as $engagement)
            @php
                $contact   = $engagement->contact;
                $template  = $engagement->template;
                $subs      = $engagement->submission_count ?? 0;
                $forms     = $engagement->form_task_count ?? 0;
                $pct       = $forms > 0 ? min(100, round(($subs / $forms) * 100)) : 0;
                $statusCls = $statusBadgeMap[$engagement->status] ?? 'bg-light text-dark border';
            @endphp
            <div class="col-md-6 col-xl-4">
                <a href="{{ route('retail.form-submissions.project', $engagement->id) }}"
                    class="text-decoration-none">
                    <div class="card project-fs-card h-100 border-0 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2 gap-2">
                                <h6 class="card-title mb-0 fw-bold text-primary text-truncate">
                                    <i class="bi bi-clipboard-check me-1"></i> {{ $engagement->name }}
                                </h6>
                                <span class="badge {{ $statusCls }}">{{ $engagement->status }}</span>
                            </div>

                            <div class="small text-muted mb-2">
                                <div class="text-truncate">
                                    <i class="bi bi-person me-1"></i>
                                    {{ $contact?->full_name ?? optional($contact)->first_name }}
                                    @if (optional($contact)->phone) &middot; {{ $contact->phone }} @endif
                                </div>
                                <div class="text-truncate">
                                    <i class="bi bi-diagram-3 me-1"></i>
                                    {{ $template?->name ?? '—' }}
                                </div>
                            </div>

                            <div class="d-flex gap-2 mb-2">
                                <div class="stat-pill flex-grow-1">
                                    <div class="stat-num">{{ $subs }}</div>
                                    <div class="stat-lbl">Submitted</div>
                                </div>
                                <div class="stat-pill stat-pill-muted flex-grow-1">
                                    <div class="stat-num">{{ $forms }}</div>
                                    <div class="stat-lbl">Form Tasks</div>
                                </div>
                            </div>

                            @if ($forms > 0)
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" role="progressbar"
                                        style="width: {{ $pct }}%;"
                                        aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div class="small text-muted text-end mt-1">{{ $pct }}% submitted</div>
                            @else
                                <div class="small text-muted">No form-bearing tasks in this template.</div>
                            @endif

                            <div class="mt-auto pt-2 border-top d-flex justify-content-between small">
                                <span class="text-muted">
                                    @if ($engagement->last_submission_at)
                                        <i class="bi bi-clock-history me-1"></i>
                                        Last: {{ $engagement->last_submission_at->diffForHumans() }}
                                    @else
                                        <span class="text-muted">No submissions yet</span>
                                    @endif
                                </span>
                                <span class="text-primary fw-semibold">
                                    View <i class="bi bi-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endif
