@extends('layouts.main')
@section('title', 'Government Project')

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
    $totalSites = $sites->count();
    $byStatus   = $sites->groupBy('status')->map->count();
    $doneSites  = $byStatus['Completed'] ?? 0;
    $progress   = $totalSites ? round($doneSites / $totalSites * 100) : 0;
@endphp

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Government Project',
            'breadcrumbs' => ['Projects' => route('government.projects.index'), $project->name => null],
            'back_url' => route('government.projects.index'),
            'edit_url' => route('government.projects.edit', $project->id),
        ])

        @include('partials.alert.index')

        @if (session('import_errors'))
            <div class="alert alert-warning">
                <strong><i class="bi bi-exclamation-triangle me-1"></i> Some rows were skipped during import:</strong>
                <ul class="mb-0 mt-1 small" style="max-height:160px;overflow:auto;">
                    @foreach (session('import_errors') as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        @endif

        <section class="section">
            {{-- Project summary --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                        <div>
                            <h4 class="mb-1 text-primary fw-bold"><i class="bi bi-buildings me-2"></i>{{ $project->name }}</h4>
                            <div class="text-muted small">
                                <span class="me-3"><i class="bi bi-kanban me-1"></i>{{ optional($project->template)->name ?? '—' }}</span>
                                <span class="badge {{ $projStatusBadge[$project->status] ?? 'bg-light text-dark border' }}">{{ $project->status }}</span>
                            </div>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSiteModal"><i class="bi bi-plus-circle me-1"></i> Add Site</button>
                            <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#importModal"><i class="bi bi-file-earmark-arrow-up me-1"></i> Import</button>
                            <a class="btn btn-outline-secondary" href="{{ route('government.projects.sites.export', $project->id) }}"><i class="bi bi-file-earmark-arrow-down me-1"></i> Export</a>
                            <a class="btn btn-outline-primary" href="{{ route('government.projects.report', $project->id) }}"><i class="bi bi-bar-chart me-1"></i> Create Report</a>
                        </div>
                    </div>

                    {{-- Stat tiles --}}
                    <div class="row g-2 mt-2">
                        <div class="col-6 col-md">
                            <div class="border rounded p-2 text-center h-100">
                                <div class="fs-4 fw-bold text-dark">{{ $totalSites }}</div>
                                <div class="small text-muted">Total Sites</div>
                            </div>
                        </div>
                        @foreach (['Pending','In Progress','Completed','On Hold','Cancelled'] as $st)
                            <div class="col-6 col-md">
                                <div class="border rounded p-2 text-center h-100">
                                    <div class="fs-4 fw-bold">{{ $byStatus[$st] ?? 0 }}</div>
                                    <div class="small"><span class="badge {{ $statusBadge[$st] }}">{{ $st }}</span></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex align-items-center gap-2 mt-3">
                        <div class="progress flex-grow-1" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: {{ $progress }}%;"></div>
                        </div>
                        <small class="text-muted text-nowrap">{{ $doneSites }} / {{ $totalSites }} completed</small>
                    </div>
                </div>
            </div>

            @include('government.project._tabs', ['tab' => 'sites'])

            {{-- Bulk toolbar (sticky so it stays visible while scrolling sites) --}}
            <div class="card shadow-sm border-primary mb-3 d-none" id="bulkBar" style="position: sticky; top: 8px; z-index: 5;">
                <div class="card-body py-2 d-flex align-items-center flex-wrap gap-2">
                    <span class="badge bg-primary"><span id="bulkCount">0</span> selected</span>
                    <div class="input-group input-group-sm" style="width:auto;">
                        <span class="input-group-text">Set status</span>
                        <select id="bulkStatusSelect" class="form-select form-select-sm">
                            @foreach ($statuses as $s)<option value="{{ $s }}">{{ $s }}</option>@endforeach
                        </select>
                        <button class="btn btn-sm btn-primary" id="bulkStatusBtn">Apply</button>
                    </div>
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#bulkAssignModal">
                        <i class="bi bi-person-gear me-1"></i> Assign Employee / Contractor
                    </button>
                    <button class="btn btn-sm btn-link text-muted ms-auto" id="clearSel">Clear selection</button>
                </div>
            </div>

            {{-- Sites --}}
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom">
                    <h6 class="mb-0 fw-bold text-secondary"><i class="bi bi-geo-alt me-1"></i> Sites <span class="text-muted">({{ $totalSites }})</span></h6>
                    @if ($totalSites)
                        <div class="d-flex gap-2 align-items-center flex-wrap">
                            <div class="input-group input-group-sm" style="max-width: 280px;">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" id="siteSearch" class="form-control" placeholder="Search site / district / code…">
                            </div>
                            <div class="btn-group btn-group-sm" role="group" id="siteViewToggle">
                                <button type="button" class="btn btn-primary active" data-view="list" title="List view"><i class="bi bi-list-ul"></i></button>
                                <button type="button" class="btn btn-outline-primary" data-view="cards" title="Card view"><i class="bi bi-grid-3x3-gap-fill"></i></button>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if ($totalSites === 0)
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                            No sites yet. Use <strong>Add Site</strong> or <strong>Import</strong> to add them.
                        </div>
                    @else
                        <div id="sitesListView">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="sitesTable">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="36" class="text-center"><input type="checkbox" class="form-check-input" id="selectAll" title="Select all"></th>
                                        <th width="11%">Site ID</th>
                                        <th>Site</th>
                                        <th>Block / Village / Habitation</th>
                                        <th width="11%">Status</th>
                                        <th width="12%">Employee</th>
                                        <th width="12%">Contractor</th>
                                        <th width="12%">Contact</th>
                                        <th width="80" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($grouped as $stateName => $stateDistricts)
                                        @php $sslug = \Illuminate\Support\Str::slug($stateName); @endphp
                                        <tr class="table-primary state-head" data-state="{{ $sslug }}"><td colspan="9" class="fw-bold text-primary">
                                            <i class="bi bi-geo-alt-fill me-1"></i>{{ $stateName }}
                                            <span class="badge bg-primary ms-1">{{ $stateDistricts->flatten(1)->count() }}</span>
                                        </td></tr>
                                        @foreach ($stateDistricts as $districtName => $districtSites)
                                            @php $dslug = \Illuminate\Support\Str::slug($stateName.'-'.$districtName); @endphp
                                            <tr class="table-light district-head" data-state="{{ $sslug }}" data-district="{{ $dslug }}"><td colspan="9">
                                                <input type="checkbox" class="form-check-input district-check me-2" data-district="{{ $dslug }}">
                                                <span class="fw-semibold"><i class="bi bi-pin-map me-1"></i>{{ $districtName }}</span>
                                                <span class="badge bg-secondary ms-1">{{ $districtSites->count() }}</span>
                                            </td></tr>
                                            @foreach ($districtSites as $site)
                                                <tr class="site-row" data-state="{{ $sslug }}" data-district="{{ $dslug }}" data-search="{{ strtolower($site->name.' '.$site->site_code.' '.$site->block.' '.$site->village.' '.$site->habitation.' '.$districtName.' '.$stateName) }}">
                                                    <td class="text-center">
                                                        <input type="checkbox" class="form-check-input site-check" value="{{ $site->id }}" data-district="{{ $dslug }}">
                                                    </td>
                                                    <td><span class="badge bg-dark-subtle text-dark border">{{ $site->site_code ?: '—' }}</span></td>
                                                    <td>
                                                        <div class="fw-semibold">{{ $site->name }}</div>
                                                        @if ($site->address)<small class="text-muted"><i class="bi bi-geo me-1"></i>{{ $site->address }}</small>@endif
                                                    </td>
                                                    <td class="small">
                                                        <div><span class="text-muted">Block:</span> {{ $site->block ?: '—' }}</div>
                                                        <div><span class="text-muted">Village:</span> {{ $site->village ?: '—' }}</div>
                                                        @if ($site->habitation)<div><span class="text-muted">Habitation:</span> {{ $site->habitation }}</div>@endif
                                                    </td>
                                                    <td><span class="badge {{ $statusBadge[$site->status] ?? 'bg-light text-dark border' }}">{{ $site->status }}</span></td>
                                                    <td>@if(optional($site->assignedEmployee)->full_name)<span class="badge bg-info-subtle text-info border border-info-subtle"><i class="bi bi-person-badge me-1"></i>{{ $site->assignedEmployee->full_name }}</span>@else<span class="text-muted">—</span>@endif</td>
                                                    <td>@if(optional($site->assignedContractor)->name)<span class="badge bg-warning-subtle text-warning border border-warning-subtle"><i class="bi bi-hammer me-1"></i>{{ $site->assignedContractor->name }}</span>@else<span class="text-muted">—</span>@endif</td>
                                                    <td class="small">
                                                        {{ $site->contact_person ?: '—' }}
                                                        @if ($site->contact_phone)<br><span class="text-muted"><i class="bi bi-telephone me-1"></i>{{ $site->contact_phone }}</span>@endif
                                                    </td>
                                                    <td class="text-end text-nowrap">
                                                        <a href="{{ route('government.projects.sites.manage', [$project->id, $site->id]) }}" class="btn btn-sm btn-outline-primary" title="Manage site"><i class="bi bi-grid-3x3-gap"></i></a>
                                                        <form action="{{ route('government.projects.sites.destroy', [$project->id, $site->id]) }}" method="POST" class="d-inline">
                                                            @csrf @method('DELETE')
                                                            <button type="button" class="btn btn-sm btn-outline-danger js-delete-btn" title="Delete site"><i class="bi bi-trash"></i></button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endforeach
                                    @endforeach
                                    <tr id="noSearchMatch" class="d-none"><td colspan="9" class="text-center text-muted py-4">No sites match your search.</td></tr>
                                </tbody>
                            </table>
                        </div>
                        </div>{{-- /#sitesListView --}}

                        {{-- ===== Card view: a big card per district, with site mini-cards ===== --}}
                        @php $cardPreview = 9; @endphp
                        <div id="sitesCardView" class="d-none p-3">
                            @foreach ($grouped as $stateName => $stateDistricts)
                                <div class="text-uppercase small fw-bold text-muted mb-2 mt-1"><i class="bi bi-map me-1"></i>{{ $stateName }}</div>
                                <div class="row g-3 mb-2">
                                    @foreach ($stateDistricts as $districtName => $districtSites)
                                        @php
                                            $dTotal = 0; $dDone = 0;
                                            foreach ($districtSites as $ds) { $ss = $siteStats[$ds->id] ?? null; $dTotal += $ss['total'] ?? 0; $dDone += $ss['done'] ?? 0; }
                                            $dPct = $dTotal ? round($dDone / $dTotal * 100) : 0;
                                            $dDoneSites = $districtSites->where('status', 'Completed')->count();
                                        @endphp
                                        <div class="col-12 col-xl-6 district-col"
                                            data-search="{{ strtolower($districtName.' '.$stateName) }}">
                                            <div class="card border shadow-sm h-100" data-district-card>
                                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <span class="fw-bold"><i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $districtName }}</span>
                                                        <span class="badge bg-secondary-subtle text-secondary border ms-1">{{ $districtSites->count() }} site{{ $districtSites->count() === 1 ? '' : 's' }}</span>
                                                    </div>
                                                    <div class="text-end" style="min-width:130px;">
                                                        <div class="small text-muted">{{ $dDoneSites }}/{{ $districtSites->count() }} sites done · {{ $dPct }}% tasks</div>
                                                        <div class="progress mt-1" style="height:5px;">
                                                            <div class="progress-bar {{ $dPct >= 100 ? 'bg-success' : ($dPct >= 50 ? 'bg-info' : ($dPct > 0 ? 'bg-warning' : 'bg-secondary')) }}" style="width:{{ $dPct }}%"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row g-2">
                                                        @foreach ($districtSites as $site)
                                                            @php
                                                                $st = $siteStats[$site->id] ?? ['total' => 0, 'done' => 0, 'pct' => 0, 'current' => null];
                                                                $bar = $st['pct'] >= 100 ? 'bg-success' : ($st['pct'] >= 50 ? 'bg-info' : ($st['pct'] > 0 ? 'bg-warning' : 'bg-secondary'));
                                                                $hidden = $loop->index >= $cardPreview;
                                                            @endphp
                                                            <div class="col-12 col-md-6 site-mini {{ $hidden ? 'd-none site-extra' : '' }}"
                                                                data-search="{{ strtolower($site->name.' '.$site->site_code.' '.$site->block.' '.$site->village.' '.$site->habitation.' '.$districtName.' '.$stateName) }}">
                                                                <div class="border rounded p-2 h-100">
                                                                    <div class="d-flex justify-content-between align-items-start">
                                                                        <div class="fw-semibold text-truncate" style="max-width:60%;" title="{{ $site->name }}">{{ $site->name }}</div>
                                                                        <span class="badge {{ $statusBadge[$site->status] ?? 'bg-light text-dark border' }}">{{ $site->status }}</span>
                                                                    </div>
                                                                    <div class="progress my-1" style="height:5px;">
                                                                        <div class="progress-bar {{ $bar }}" style="width:{{ $st['pct'] }}%"></div>
                                                                    </div>
                                                                    <div class="small text-muted d-flex justify-content-between">
                                                                        <span>{{ $st['done'] }}/{{ $st['total'] }} ({{ $st['pct'] }}%)</span>
                                                                        <a href="{{ route('government.projects.sites.manage', [$project->id, $site->id]) }}" class="text-decoration-none">Manage <i class="bi bi-arrow-right-short"></i></a>
                                                                    </div>
                                                                    <div class="small text-truncate"><i class="bi bi-arrow-right-circle me-1 text-primary"></i>{{ $st['current'] ?? ($st['total'] && $st['done'] === $st['total'] ? 'All complete' : '—') }}</div>
                                                                    <div class="small text-truncate text-muted"><i class="bi bi-hammer me-1 text-warning"></i>{{ optional($site->assignedContractor)->name ?? 'Unassigned' }}</div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                        <div class="col-12 text-muted small text-center py-2 d-none district-no-match">No sites match your search.</div>
                                                    </div>
                                                    @if ($districtSites->count() > $cardPreview)
                                                        <div class="text-center mt-2">
                                                            <button type="button" class="btn btn-sm btn-outline-primary district-viewall" data-count="{{ $districtSites->count() }}">
                                                                <i class="bi bi-grid me-1"></i>View all ({{ $districtSites->count() }})
                                                            </button>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                            <div id="noCardMatch" class="text-center text-muted py-4 d-none">No sites match your search.</div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- ===== Add Site Modal ===== --}}
        <div class="modal fade" id="addSiteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('government.projects.sites.store', $project->id) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="bi bi-plus-circle me-1 text-primary"></i> Add Site</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            @if ($errors->any())
                                <div class="alert alert-danger py-2 small mb-3">
                                    <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                                </div>
                            @endif
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">State <span class="text-danger">*</span></label>
                                    <select id="addSiteState" class="form-select form-select-sm no-select2">
                                        <option value="">Select state</option>
                                        @foreach ($states as $st)<option value="{{ $st->id }}">{{ $st->name }}</option>@endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">District <span class="text-danger">*</span></label>
                                    <select name="district_id" id="addSiteDistrict" class="form-select form-select-sm no-select2" required data-old="{{ old('district_id') }}">
                                        <option value="">Select district</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Site ID <span class="text-danger">*</span></label>
                                    <input type="text" name="site_code" class="form-control form-control-sm" value="{{ old('site_code') }}" placeholder="Unique per project" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Block <span class="text-danger">*</span></label>
                                    <input type="text" name="block" class="form-control form-control-sm" value="{{ old('block') }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Village <span class="text-danger">*</span></label>
                                    <input type="text" name="village" class="form-control form-control-sm" value="{{ old('village') }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Habitation</label>
                                    <input type="text" name="habitation" class="form-control form-control-sm" value="{{ old('habitation') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Address</label>
                                    <input type="text" name="address" class="form-control form-control-sm" value="{{ old('address') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Contact Person</label>
                                    <input type="text" name="contact_person" class="form-control form-control-sm" value="{{ old('contact_person') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Contact Phone</label>
                                    <input type="text" name="contact_phone" class="form-control form-control-sm" value="{{ old('contact_phone') }}">
                                </div>
                            </div>

                            @if (!empty(optional($project->template)->site_form))
                                <hr class="my-3">
                                <h6 class="fw-bold text-secondary small mb-2"><i class="bi bi-card-list me-1"></i> Site Details</h6>
                                @include('government.partials._form_inputs', [
                                    'fields'     => $project->template->site_form,
                                    'namePrefix' => 'form_data',
                                ])
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Add Site</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ===== Import Modal ===== --}}
        <div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('government.projects.sites.import', $project->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="bi bi-file-earmark-arrow-up me-1 text-success"></i> Import Sites</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="small text-muted">
                                Upload an Excel/CSV with columns: <strong>State, District, Block, Village, Site ID, Habitation, Address, Contact Person, Contact Phone</strong>.
                                State, District, Block, Village and Site ID are required; Site ID must be unique within the project.
                                In the template, State &amp; District are dropdowns. Each site is built from this project's template.
                            </p>
                            <a class="btn btn-sm btn-outline-secondary mb-3" href="{{ route('government.sites.import-template') }}">
                                <i class="bi bi-download me-1"></i> Download import template
                            </a>
                            <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success"><i class="bi bi-upload me-1"></i> Import</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ===== Bulk Assign Modal ===== --}}
        <div class="modal fade" id="bulkAssignModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="bi bi-person-gear me-1 text-primary"></i> Bulk Assign</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-muted">Applies to <strong><span class="bulk-modal-count">0</span></strong> selected site(s). Leave a field blank to keep it unchanged.</p>
                        <label class="form-label small fw-bold">Employee</label>
                        <select id="bulkEmployee" class="form-select form-select-sm mb-3">
                            <option value="">— Keep unchanged —</option>
                            @foreach ($employees as $e)<option value="{{ $e->id }}">{{ trim($e->first_name.' '.$e->last_name) }}</option>@endforeach
                        </select>
                        <label class="form-label small fw-bold">Contractor</label>
                        <select id="bulkContractor" class="form-select form-select-sm">
                            <option value="">— Keep unchanged —</option>
                            @foreach ($contractors as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="bulkAssignBtn"><i class="bi bi-check-circle me-1"></i> Assign</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
<script>
(function () {
    const csrf = $('meta[name="csrf-token"]').attr('content');
    const districts = @json($districts->values());   // master district list [{id,name,state_id}]
    const routes = {
        bulkStatus: "{{ route('government.projects.sites.bulk-status', $project->id) }}",
        bulkAssign: "{{ route('government.projects.sites.bulk-assign', $project->id) }}",
    };

    // ----- Add Site: state → district filter -----
    function fillDistricts(stateId, selectedDistrictId) {
        let opts = '<option value="">Select district</option>';
        (Array.isArray(districts) ? districts : []).filter(d => String(d.state_id) === String(stateId)).forEach(d => {
            const sel = selectedDistrictId && String(selectedDistrictId) === String(d.id) ? 'selected' : '';
            opts += `<option value="${d.id}" ${sel}>${$('<div>').text(d.name).html()}</option>`;
        });
        $('#addSiteDistrict').html(opts);
    }
    $('#addSiteState').on('change', function () { fillDistricts($(this).val(), null); });

    // Restore old district (after a validation error) and reopen the modal.
    (function restoreAddSite() {
        const oldDistrict = $('#addSiteDistrict').data('old');
        if (!oldDistrict) return;
        const d = (Array.isArray(districts) ? districts : []).find(x => String(x.id) === String(oldDistrict));
        if (d) {
            $('#addSiteState').val(d.state_id);
            fillDistricts(d.state_id, d.id);
        }
        const m = document.getElementById('addSiteModal');
        if (m) new bootstrap.Modal(m).show();
    })();

    // ----- Selection handling -----
    function checkedIds() { return $('.site-check:checked').map(function () { return $(this).val(); }).get(); }
    function refreshBar() {
        const n = checkedIds().length;
        $('#bulkCount').text(n);
        $('.bulk-modal-count').text(n);
        $('#bulkBar').toggleClass('d-none', n === 0);
    }
    $(document).on('change', '.site-check', refreshBar);
    $('#selectAll').on('change', function () { $('.site-check').prop('checked', this.checked); refreshBar(); });
    $(document).on('change', '.district-check', function () {
        const d = $(this).data('district');
        $(`.site-check[data-district="${d}"]`).prop('checked', this.checked);
        refreshBar();
    });
    $('#clearSel').on('click', function () { $('.site-check, .district-check, #selectAll').prop('checked', false); refreshBar(); });

    // ----- List / Card view toggle -----
    $('#siteViewToggle button').on('click', function () {
        const view = $(this).data('view');
        $('#siteViewToggle button').removeClass('active btn-primary').addClass('btn-outline-primary');
        $(this).addClass('active btn-primary').removeClass('btn-outline-primary');
        $('#sitesListView').toggleClass('d-none', view !== 'list');
        $('#sitesCardView').toggleClass('d-none', view !== 'cards');
    });

    // ----- Client-side site search (filters both list rows and cards) -----
    $('#siteSearch').on('input', function () {
        const q = ($(this).val() || '').toLowerCase().trim();
        let anyVisible = false;
        $('#sitesTable .site-row').each(function () {
            const match = !q || ($(this).data('search') || '').toString().indexOf(q) !== -1;
            $(this).toggleClass('d-none', !match);
            if (match) anyVisible = true;
        });
        // Hide district / state group headers that have no visible sites.
        $('#sitesTable .district-head').each(function () {
            const d = $(this).data('district');
            const has = $('#sitesTable .site-row[data-district="' + d + '"]:not(.d-none)').length > 0;
            $(this).toggleClass('d-none', !!q && !has);
        });
        $('#sitesTable .state-head').each(function () {
            const s = $(this).data('state');
            const has = $('#sitesTable .site-row[data-state="' + s + '"]:not(.d-none)').length > 0;
            $(this).toggleClass('d-none', !!q && !has);
        });
        $('#noSearchMatch').toggleClass('d-none', anyVisible || !q);

        filterCards(q);
    });

    // ----- District card view: "View all" accordion + search -----
    const CARD_PREVIEW = {{ $cardPreview ?? 9 }};

    // Expand one district to show all its sites; collapse any other expanded one.
    $('#sitesCardView').on('click', '.district-viewall', function () {
        const $card = $(this).closest('[data-district-card]');
        const expanding = !$card.hasClass('expanded');

        $('#sitesCardView [data-district-card]').each(function () {
            const $c = $(this);
            $c.removeClass('expanded');
            $c.find('.site-extra').addClass('d-none');
            const $btn = $c.find('.district-viewall');
            if ($btn.length) $btn.html('<i class="bi bi-grid me-1"></i>View all (' + $btn.data('count') + ')');
        });

        if (expanding) {
            $card.addClass('expanded');
            $card.find('.site-mini').removeClass('d-none');
            $(this).html('<i class="bi bi-chevron-up me-1"></i>Show less');
        }
    });

    // Restore the default preview (first N sites per district shown).
    function resetCardPreview() {
        $('#sitesCardView .district-col').removeClass('d-none');
        $('#sitesCardView [data-district-card]').each(function () {
            const $c = $(this);
            $c.removeClass('expanded');
            $c.find('.site-mini').each(function (i) {
                $(this).toggleClass('d-none', $(this).hasClass('site-extra'));
            });
            const $btn = $c.find('.district-viewall');
            if ($btn.length) $btn.removeClass('d-none').html('<i class="bi bi-grid me-1"></i>View all (' + $btn.data('count') + ')');
        });
        $('#noCardMatch').addClass('d-none');
    }

    function filterCards(q) {
        if (!q) { resetCardPreview(); return; }
        let anyDistrict = false;
        $('#sitesCardView .district-col').each(function () {
            const $col = $(this);
            let anyMini = false;
            $col.find('.site-mini').each(function () {
                const match = ($(this).data('search') || '').toString().indexOf(q) !== -1;
                $(this).toggleClass('d-none', !match); // show all matches, ignore preview limit
                if (match) anyMini = true;
            });
            $col.find('.district-viewall').addClass('d-none'); // all matches already shown
            $col.toggleClass('d-none', !anyMini);
            if (anyMini) anyDistrict = true;
        });
        $('#noCardMatch').toggleClass('d-none', anyDistrict);
    }

    function postJson(url, data, okMsg) {
        $.ajax({ url, method: 'POST', headers: { 'X-CSRF-TOKEN': csrf }, data, dataType: 'json' })
            .done(function (resp) {
                Swal.fire({ title: 'Done', text: resp.message || okMsg, icon: 'success', timer: 1400, showConfirmButton: false })
                    .then(() => window.location.reload());
            })
            .fail(function (xhr) {
                const j = xhr.responseJSON || {};
                Swal.fire({ title: 'Error', text: j.message || 'Could not complete the action.', icon: 'error' });
            });
    }

    $('#bulkStatusBtn').on('click', function () {
        const ids = checkedIds();
        if (!ids.length) return;
        postJson(routes.bulkStatus, { site_ids: ids, status: $('#bulkStatusSelect').val() });
    });

    $('#bulkAssignBtn').on('click', function () {
        const ids = checkedIds();
        if (!ids.length) return;
        const emp = $('#bulkEmployee').val();
        const con = $('#bulkContractor').val();
        if (!emp && !con) {
            Swal.fire({ title: 'Nothing to assign', text: 'Pick an employee and/or a contractor.', icon: 'info' });
            return;
        }
        postJson(routes.bulkAssign, { site_ids: ids, assigned_employee_id: emp || null, assigned_contractor_id: con || null });
    });

    $(document).on('click', '.js-delete-btn', function () {
        const form = $(this).closest('form');
        Swal.fire({ title: 'Delete this site?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Yes, delete' })
            .then((r) => { if (r.isConfirmed) form.submit(); });
    });

    // Searchable dropdowns for the (longer) employee / contractor lists.
    $('#bulkAssignModal').on('shown.bs.modal', function () {
        $('#bulkEmployee, #bulkContractor').each(function () {
            if ($.fn.select2 && !$(this).hasClass('select2-hidden-accessible')) {
                $(this).select2({ width: '100%', dropdownParent: $('#bulkAssignModal') });
            }
        });
    });
})();
</script>
@endpush
