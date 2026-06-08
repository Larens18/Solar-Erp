@extends('layouts.main')
@section('title', 'Government Dashboard')

@php
    $statusBadge = [
        'Pending'     => 'bg-light text-dark border',
        'In Progress' => 'bg-warning text-dark',
        'Completed'   => 'bg-success text-white',
        'On Hold'     => 'bg-secondary text-white',
        'Cancelled'   => 'bg-danger text-white',
    ];
    $projStatusBadge = [
        'Confirmed'   => 'bg-info',
        'In Progress' => 'bg-warning text-dark',
        'Completed'   => 'bg-success',
        'On Hold'     => 'bg-secondary',
        'Cancelled'   => 'bg-danger',
    ];
@endphp

@section('content')
    <main id="main" class="main">
        <div class="dashboard-header pagetitle">
            <h1>Government Dashboard</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Government</li>
                </ol>
            </nav>
        </div>

        @include('partials.alert.index')

        <section class="section">
            {{-- Headline stats --}}
            <div class="row g-3 mb-1">
                <div class="col-6 col-lg-3">
                    <a href="{{ route('government.projects.index') }}" class="text-decoration-none">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body d-flex align-items-center">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white me-3" style="width:48px;height:48px;"><i class="bi bi-buildings fs-5"></i></span>
                                <div>
                                    <div class="fs-3 fw-bold text-dark">{{ $stats['projects'] }}</div>
                                    <div class="small text-muted">Projects</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-info text-white me-3" style="width:48px;height:48px;"><i class="bi bi-geo-alt fs-5"></i></span>
                            <div>
                                <div class="fs-3 fw-bold text-dark">{{ $stats['sites'] }}</div>
                                <div class="small text-muted">Total Sites</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <a href="{{ route('government.project-master.index') }}" class="text-decoration-none">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body d-flex align-items-center">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white me-3" style="width:48px;height:48px;"><i class="bi bi-collection fs-5"></i></span>
                                <div>
                                    <div class="fs-3 fw-bold text-dark">{{ $stats['templates'] }}</div>
                                    <div class="small text-muted">Templates</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <a href="{{ route('government.bom-master.index') }}" class="text-decoration-none">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body d-flex align-items-center">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning text-dark me-3" style="width:48px;height:48px;"><i class="bi bi-stack fs-5"></i></span>
                                <div>
                                    <div class="fs-3 fw-bold text-dark">{{ $stats['bom_masters'] }}</div>
                                    <div class="small text-muted">BOM Masters</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="row g-3">
                {{-- Sites by status --}}
                <div class="col-lg-7">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="mb-0 fw-bold text-secondary"><i class="bi bi-bar-chart me-1"></i> Sites by Status</h6>
                        </div>
                        <div class="card-body">
                            @php $totalSites = max($stats['sites'], 1); @endphp
                            @forelse (['Pending','In Progress','Completed','On Hold','Cancelled'] as $st)
                                @php $count = $sitesByStatus[$st] ?? 0; $pct = round($count / $totalSites * 100); @endphp
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span><span class="badge {{ $statusBadge[$st] }}">{{ $st }}</span></span>
                                        <span class="fw-bold">{{ $count }}</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar {{ $st === 'Completed' ? 'bg-success' : ($st === 'In Progress' ? 'bg-warning' : ($st === 'Cancelled' ? 'bg-danger' : 'bg-secondary')) }}"
                                            style="width: {{ $pct }}%;"></div>
                                    </div>
                                </div>
                            @empty
                            @endforelse
                            @if ($stats['sites'] === 0)
                                <p class="text-muted text-center mb-0 py-3">No sites yet.</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Quick links --}}
                <div class="col-lg-5">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="mb-0 fw-bold text-secondary"><i class="bi bi-lightning-charge me-1"></i> Quick Links</h6>
                        </div>
                        <div class="list-group list-group-flush">
                            <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="{{ route('government.projects.index') }}">
                                <span><i class="bi bi-buildings me-2 text-primary"></i> Projects</span><i class="bi bi-arrow-right"></i>
                            </a>
                            <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="{{ route('government.project-master.index') }}">
                                <span><i class="bi bi-collection me-2 text-success"></i> Project Templates</span><i class="bi bi-arrow-right"></i>
                            </a>
                            <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="{{ route('government.phase-master.index') }}">
                                <span><i class="bi bi-diagram-2 me-2 text-secondary"></i> Phase Master</span><i class="bi bi-arrow-right"></i>
                            </a>
                            <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="{{ route('government.task-master.index') }}">
                                <span><i class="bi bi-check2-square me-2 text-secondary"></i> Task Master</span><i class="bi bi-arrow-right"></i>
                            </a>
                            <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="{{ route('government.bom-master.index') }}">
                                <span><i class="bi bi-stack me-2 text-warning"></i> BOM Master</span><i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recent projects --}}
            <div class="card shadow-sm border-0 mt-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <h6 class="mb-0 fw-bold text-secondary"><i class="bi bi-clock-history me-1"></i> Recent Projects</h6>
                    <a href="{{ route('government.projects.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle me-1"></i> New Project</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Project</th>
                                    <th>Template</th>
                                    <th class="text-center">Sites</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentProjects as $project)
                                    <tr>
                                        <td class="fw-semibold">{{ $project->name }}</td>
                                        <td>{{ optional($project->template)->name ?? '—' }}</td>
                                        <td class="text-center"><span class="badge bg-info-light text-info border border-info">{{ $project->sites_count }}</span></td>
                                        <td class="text-center"><span class="badge {{ $projStatusBadge[$project->status] ?? 'bg-light text-dark border' }}">{{ $project->status }}</span></td>
                                        <td class="text-end"><a href="{{ route('government.projects.show', $project->id) }}" class="btn btn-sm btn-outline-primary">Manage <i class="bi bi-arrow-right"></i></a></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">No government projects yet. <a href="{{ route('government.projects.create') }}">Create the first one</a>.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
