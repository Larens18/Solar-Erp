@extends('layouts.main')
@section('title', 'Project Template Details')

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Project Template Details',
            'breadcrumbs' => [
                'Project Master' => route('retail.project-master.index'),
                'Details' => null,
            ],
            'back_url' => route('retail.project-master.index'),
        ])

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <i class="bi bi-briefcase text-primary fs-4"></i>
                        <div>
                            <label for="project-switcher" class="form-label small text-muted mb-1">Project Template</label>
                            <select id="project-switcher"
                                class="form-select form-select-sm fw-bold text-primary border-primary"
                                style="min-width: 280px;">
                                @foreach ($allProjects as $p)
                                    <option value="{{ route('retail.project-master.show', $p->id) }}"
                                        {{ $p->id === $project->id ? 'selected' : '' }}>
                                        {{ $p->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted d-block mt-1">
                                {{ $project->phases->count() }} Phases •
                                {{ $project->phases->sum(fn($p) => $p->tasks->count()) }} Tasks
                            </small>
                        </div>
                    </div>
                    <div>
                        @if ($project->status === 'Active')
                            <span class="badge bg-success px-3 py-2">Active</span>
                        @else
                            <span class="badge bg-danger px-3 py-2">Inactive</span>
                        @endif
                    </div>
                </div>

                <div class="card-body p-4">

                    <!-- Basic Info -->
                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Basic Information</h6>
                                <table class="table table-sm table-borderless">
                                    <tr><th width="40%">Project Name</th><td>: {{ $project->name }}</td></tr>
                                    <tr><th>Total Phases</th><td>: {{ $project->phases->count() }}</td></tr>
                                    <tr><th>Total Tasks</th><td>: {{ $project->phases->sum(fn($p) => $p->tasks->count()) }}</td></tr>
                                </table>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Description</h6>
                                <div class="text-dark" style="white-space: pre-wrap; line-height: 1.6;">
                                    {{ $project->description ?? 'No description provided.' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Phases & Tasks - Horizontal Layout -->
                    <h6 class="fw-bold text-secondary border-bottom pb-2 mb-4">PROJECT PHASES</h6>

                    <div class="phases-container overflow-auto pb-3" style="scrollbar-width: thin;">
                        <div class="d-flex gap-4" style="min-width: max-content;">

                            @forelse ($project->phases as $phase)
                                <div class="phase-card border rounded-3 shadow-sm bg-white" style="width: 280px; flex-shrink: 0;">

                                    <!-- Phase Header -->
                                    <div class="p-3 border-bottom d-flex align-items-center gap-2"
                                         style="background: linear-gradient(135deg, #f8f9ff 0%, #f0f3ff 100%); border-radius: 12px 12px 0 0;">
                                        <span class="badge rounded-pill bg-primary fs-6 px-3 py-1">
                                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <div>
                                            <h6 class="mb-0 fw-bold text-primary">{{ $phase->phaseMaster->name ?? 'Untitled Phase' }}</h6>
                                            <small class="text-muted">
                                                {{ $phase->tasks->count() }} task{{ $phase->tasks->count() !== 1 ? 's' : '' }}
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Tasks -->
                                    <div class="p-3">
                                        @if ($phase->tasks->count())
                                            <div class="task-list d-flex flex-column gap-2">
                                                @foreach ($phase->tasks as $task)
                                                    @php
                                                        $tm     = $task->taskMaster;
                                                        $fcount = $tm && $tm->form ? count($tm->form->schema ?? []) : 0;
                                                    @endphp
                                                    <div class="task-item border rounded-3 p-3 small">
                                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                                            <div class="flex-grow-1">
                                                                <div class="fw-medium text-dark mb-1">
                                                                    {{ $tm->name ?? 'Untitled Task' }}
                                                                </div>
                                                                <div class="d-flex flex-wrap gap-1">
                                                                    @if ($fcount > 0)
                                                                        <a href="{{ $tm ? route('retail.task-master.show', $tm->id) : '#' }}"
                                                                            class="badge bg-primary-subtle text-primary border border-primary-subtle text-decoration-none"
                                                                            title="View form fields">
                                                                            <i class="bi bi-input-cursor-text me-1"></i>
                                                                            {{ $fcount }} field{{ $fcount === 1 ? '' : 's' }}
                                                                        </a>
                                                                    @else
                                                                        <span class="badge bg-light text-muted border" title="No form attached">
                                                                            <i class="bi bi-dash-circle me-1"></i> No form
                                                                        </span>
                                                                    @endif
                                                                    @if ($task->is_bom)
                                                                        <span class="badge bg-warning text-dark" title="BOM creation task">
                                                                            <i class="bi bi-stack me-1"></i> BOM Task
                                                                        </span>
                                                                    @endif
                                                                    @if ($task->is_dispatch)
                                                                        <span class="badge bg-primary text-white" title="Dispatch task">
                                                                            <i class="bi bi-truck me-1"></i> Dispatch Task
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-muted text-center py-4 small">No tasks assigned</p>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5 text-muted">No phases found.</div>
                            @endforelse

                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>
@endsection

@push('styles')
    <style>
        .phases-container {
            scrollbar-height: thin;
        }
        .phases-container::-webkit-scrollbar {
            height: 8px;
        }
        .phase-card {
            transition: all 0.2s ease;
        }
        .phase-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
        }
        .task-item {
            background: #f8f9ff;
            border-left: 3px solid #0d6efd;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#project-switcher').on('change', function () {
                const url = $(this).val();
                if (url) {
                    window.location.href = url;
                }
            });
        });
    </script>
@endpush
