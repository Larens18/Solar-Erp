@extends('layouts.main')
@section('title', 'Task Management')

@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>Task Management</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}">Employee Management</a></li>
                    <li class="breadcrumb-item active">Task Management</li>
                </ol>
            </nav>
        </div>

        @include('partials.alert.index')

        <section class="section">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="bi bi-people-fill me-1"></i> Pick an employee to manage their tasks
                    </h5>
                    <small class="text-muted">Showing only Active employees</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <input id="employeeSearch" type="text" class="form-control form-control-sm"
                        placeholder="Search by name / dept / designation..." style="min-width: 280px;">
                </div>
            </div>

            @if ($employees->isEmpty())
                <div class="alert alert-info">No active employees yet. Add one from the Employees module.</div>
            @endif

            <div class="row g-3" id="employeeCards">
                @foreach ($employees as $emp)
                    <div class="col-md-6 col-lg-4 col-xl-3 emp-card-wrap"
                        data-name="{{ strtolower($emp->first_name . ' ' . $emp->last_name) }}"
                        data-dept="{{ strtolower(optional($emp->department)->name ?? '') }}"
                        data-designation="{{ strtolower($emp->designation ?? '') }}">
                        <a href="{{ route('employee.tasks.board', $emp->id) }}" class="text-decoration-none">
                            <div class="card emp-task-card shadow-sm border-0 h-100">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="emp-avatar me-3">
                                            {{ strtoupper(substr($emp->first_name ?? '?', 0, 1) . substr($emp->last_name ?? '', 0, 1)) }}
                                        </div>
                                        <div class="flex-grow-1 text-truncate">
                                            <div class="fw-bold text-dark text-truncate">{{ $emp->first_name }} {{ $emp->last_name }}</div>
                                            <div class="small text-muted text-truncate">
                                                {{ $emp->designation ?? '-' }}
                                                @if ($emp->department) &middot; {{ $emp->department->name }} @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-2 mt-auto text-center">
                                        <div class="col-6">
                                            <div class="stat-tile stat-today">
                                                <div class="stat-num">{{ $emp->todays_count }}</div>
                                                <div class="stat-label">Today</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="stat-tile stat-pending">
                                                <div class="stat-num">{{ $emp->pending_count }}</div>
                                                <div class="stat-label">Pending</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="stat-tile stat-progress">
                                                <div class="stat-num">{{ $emp->in_progress_count }}</div>
                                                <div class="stat-label">In Progress</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="stat-tile stat-done">
                                                <div class="stat-num">{{ $emp->completed_today_count }}</div>
                                                <div class="stat-label">Done Today</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-end mt-3">
                                        <span class="small text-primary fw-semibold">
                                            Open Board <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    </main>
@endsection

@push('styles')
<style>
    .emp-task-card {
        transition: transform .15s ease, box-shadow .15s ease;
        border-radius: 12px;
    }
    .emp-task-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 .75rem 1.5rem rgba(0,0,0,.10) !important;
    }
    .emp-avatar {
        width: 48px; height: 48px; border-radius: 50%;
        background: linear-gradient(135deg, #6f7df8, #3075ba);
        color: #fff; font-weight: 700; font-size: 1.05rem;
        display: inline-flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .stat-tile {
        border-radius: 8px;
        padding: 6px 4px;
        background: #f8f9fc;
    }
    .stat-num { font-weight: 700; font-size: 1.05rem; line-height: 1.1; }
    .stat-label { font-size: .68rem; color: #6c757d; text-transform: uppercase; letter-spacing: .03em; }
    .stat-today    .stat-num { color: #0d6efd; }
    .stat-pending  .stat-num { color: #fd7e14; }
    .stat-progress .stat-num { color: #6f42c1; }
    .stat-done     .stat-num { color: #198754; }
</style>
@endpush

@push('scripts')
<script>
    (function(){
        const input = document.getElementById('employeeSearch');
        if (!input) return;
        input.addEventListener('input', function(){
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.emp-card-wrap').forEach(function(card){
                const hay = (card.dataset.name + ' ' + card.dataset.dept + ' ' + card.dataset.designation);
                card.style.display = (q === '' || hay.indexOf(q) !== -1) ? '' : 'none';
            });
        });
    })();
</script>
@endpush
