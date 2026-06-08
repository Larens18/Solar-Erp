@extends('layouts.main')
@section('title', 'Project Details')

@php
    $engagementStatusBadge = [
        'Confirmed'   => 'bg-info',
        'In Progress' => 'bg-warning text-dark',
        'Completed'   => 'bg-success',
        'On Hold'     => 'bg-secondary',
        'Cancelled'   => 'bg-danger',
    ];
    $phaseStatusBadge = [
        'Pending'     => 'bg-light text-dark border',
        'In Progress' => 'bg-warning text-dark',
        'Completed'   => 'bg-success text-white',
        'On Hold'     => 'bg-secondary text-white',
    ];
    $totalTasks = $engagement->phases->sum(fn($p) => $p->tasks->count());
    $completedTasks = $engagement->phases->sum(fn($p) =>
        $p->tasks->where('status', 'Completed')->count()
    );
    $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
@endphp

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Project Details',
            'breadcrumbs' => [
                'Projects' => route('retail.engagements.index'),
                'Details' => null,
            ],
            'back_url' => route('retail.engagements.index'),
            'edit_url' => null,
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom">
                    <div>
                        <h5 class="card-title mb-0 text-primary fw-bold">
                            <i class="bi bi-clipboard-check me-2"></i> {{ $engagement->name }}
                        </h5>
                        <small class="text-muted">
                            Template: <strong>{{ optional($engagement->template)->name ?? '-' }}</strong>
                            &middot; Customer: <strong>{{ optional($engagement->contact)->full_name ?? '-' }}</strong>
                            @if (optional($engagement->contact)->phone)
                                &middot; {{ $engagement->contact->phone }}
                            @endif
                        </small>
                    </div>
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="badge px-3 py-2 {{ $engagementStatusBadge[$engagement->status] ?? 'bg-light text-dark border' }}">
                            {{ $engagement->status }}
                        </span>
                        @include('retail.partials.assign_badges', [
                            'type' => 'engagement',
                            'id' => $engagement->id,
                            'label' => $engagement->name,
                            'employee' => $engagement->assignedEmployee,
                            'contractor' => $engagement->assignedContractor,
                        ])
                        <a href="{{ route('retail.engagements.edit', $engagement->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </a>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Schedule</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <th width="40%">Estimated Start</th>
                                        <td>: {{ optional($engagement->estimated_start_date)->format('d M Y') ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Estimated End</th>
                                        <td>: {{ optional($engagement->estimated_end_date)->format('d M Y') ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Actual Start</th>
                                        <td>: {{ optional($engagement->actual_start_date)->format('d M Y') ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Actual End</th>
                                        <td>: {{ optional($engagement->actual_end_date)->format('d M Y') ?: '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Description &amp; Notes</h6>
                                <div class="mb-3">
                                    <div class="small text-muted">Description</div>
                                    <div class="text-dark" style="white-space: pre-wrap;">
                                        {{ $engagement->description ?: '—' }}
                                    </div>
                                </div>
                                <div>
                                    <div class="small text-muted">Notes</div>
                                    <div class="text-dark" style="white-space: pre-wrap;">
                                        {{ $engagement->notes ?: '—' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-secondary mb-0">PROGRESS</h6>
                        <small class="text-muted">{{ $completedTasks }} / {{ $totalTasks }} tasks completed</small>
                    </div>
                    <div class="progress mb-4" style="height: 12px;">
                        <div class="progress-bar bg-success" role="progressbar"
                            style="width: {{ $progress }}%;"
                            aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                            {{ $progress }}%
                        </div>
                    </div>

                    <h6 class="fw-bold text-secondary border-bottom pb-2 mb-4">PROJECT PHASES <small class="text-muted ms-2">(click a phase to manage tasks)</small></h6>

                    <div class="phases-container overflow-auto pb-3" style="scrollbar-width: thin;">
                        <div class="d-flex gap-4" style="min-width: max-content;">
                            @forelse ($engagement->phases as $phase)
                                @php
                                    $pTotal = $phase->tasks->count();
                                    $pDone = $phase->tasks->where('status', 'Completed')->count();
                                    $pPct = $pTotal > 0 ? round(($pDone / $pTotal) * 100) : 0;
                                @endphp
                                <a href="{{ route('retail.engagements.phases.show', [$engagement->id, $phase->id]) }}"
                                    class="phase-card border rounded-3 shadow-sm bg-white text-decoration-none text-dark"
                                    style="width: 280px; flex-shrink: 0;">

                                    <div class="p-3 border-bottom d-flex align-items-center gap-2"
                                        style="background: linear-gradient(135deg, #f8f9ff 0%, #f0f3ff 100%); border-radius: 12px 12px 0 0;">
                                        <span class="badge rounded-pill bg-primary fs-6 px-3 py-1">
                                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0 fw-bold text-primary">
                                                {{ optional($phase->phaseMaster)->name ?? 'Untitled Phase' }}
                                            </h6>
                                            <small class="text-muted">
                                                {{ $pTotal }} task{{ $pTotal !== 1 ? 's' : '' }}
                                            </small>
                                        </div>
                                        <span class="badge {{ $phaseStatusBadge[$phase->status] ?? 'bg-light text-dark border' }}">
                                            {{ $phase->status }}
                                        </span>
                                    </div>

                                    <div class="p-3">
                                        <div class="small mb-2 d-flex justify-content-between">
                                            <span class="text-muted">Progress</span>
                                            <span class="fw-bold">{{ $pPct }}%</span>
                                        </div>
                                        <div class="progress mb-3" style="height: 6px;">
                                            <div class="progress-bar bg-success" style="width: {{ $pPct }}%;"></div>
                                        </div>

                                        <div class="small text-muted mb-2">Tasks</div>
                                        @if ($phase->tasks->count())
                                            <ul class="list-unstyled small mb-0">
                                                @foreach ($phase->tasks as $task)
                                                    @php
                                                        $tm = $task->taskMaster;
                                                        $fcount = $tm && $tm->form ? count($tm->form->schema ?? []) : 0;
                                                    @endphp
                                                    <li class="mb-1 d-flex align-items-center gap-2">
                                                        @if ($task->status === 'Completed')
                                                            <i class="bi bi-check-circle-fill text-success"></i>
                                                        @elseif ($task->status === 'In Progress')
                                                            <i class="bi bi-arrow-right-circle-fill text-warning"></i>
                                                        @elseif ($task->status === 'Skipped')
                                                            <i class="bi bi-dash-circle text-secondary"></i>
                                                        @else
                                                            <i class="bi bi-circle text-muted"></i>
                                                        @endif
                                                        <span class="flex-grow-1 text-truncate">{{ $tm->name ?? 'Task' }}</span>
                                                        @if ($fcount > 0)
                                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle"
                                                                title="{{ $fcount }} form field{{ $fcount === 1 ? '' : 's' }}">
                                                                <i class="bi bi-input-cursor-text"></i> {{ $fcount }}
                                                            </span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <p class="text-muted small mb-0">No tasks</p>
                                        @endif

                                        <div class="text-end mt-3">
                                            <span class="small text-primary fw-semibold">
                                                Manage <i class="bi bi-arrow-right"></i>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="text-center py-5 text-muted">No phases configured.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========== Employee / Contractor Assignment Side Panel ========== --}}
        @include('retail.partials.assignment_panel')
    </main>
@endsection

@push('styles')
    <style>
        .phase-card { transition: all 0.2s ease; }
        .phase-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
        }
    </style>
@endpush
