@extends('layouts.main')
@section('title', 'Projects')

@php
    $statusBadge = [
        'Confirmed'   => 'bg-info-light text-info border border-info',
        'In Progress' => 'bg-warning-light text-warning border border-warning',
        'Completed'   => 'bg-success-light text-success border border-success',
        'On Hold'     => 'bg-secondary-light text-secondary border border-secondary',
        'Cancelled'   => 'bg-danger-light text-danger border border-danger',
    ];
@endphp

@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>Projects</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('retail.dashboard') }}">Retail</a></li>
                    <li class="breadcrumb-item active">Projects</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            @include('partials.alert.index')

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <ul class="nav nav-pills" id="projViewTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="proj-list-tab" data-bs-toggle="pill"
                            data-bs-target="#proj-list-pane" type="button" role="tab">
                            <i class="bi bi-list-ul me-1"></i> List
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="proj-card-tab" data-bs-toggle="pill"
                            data-bs-target="#proj-card-pane" type="button" role="tab">
                            <i class="bi bi-grid-3x3-gap me-1"></i> Card
                        </button>
                    </li>
                </ul>
                @can('Retail-Project-Create')
                    <a class="btn btn-primary px-4 shadow-sm" href="{{ route('retail.engagements.create') }}">
                        <i class="bi bi-plus-circle me-1"></i> New Project
                    </a>
                @endcan
            </div>

            <div class="tab-content" id="projViewTabsContent">

            {{-- ===== LIST TAB (default — existing table) ===== --}}
            <div class="tab-pane fade show active" id="proj-list-pane" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-clipboard-check me-2 text-primary"></i>Confirmed Projects
                        </h5>
                    </div>

                    <div class="table-responsive">
                        <table id="Retail_Engagement_table" class="table table-hover align-middle w-100">
                            <thead class="bg-light">
                                <tr>
                                    <th width="4%" class="text-center">S.No</th>
                                    <th width="22%">Project</th>
                                    <th width="18%">Customer</th>
                                    <th width="14%">Template</th>
                                    <th width="9%" class="text-center">Phases</th>
                                    <th width="13%">Estimated</th>
                                    <th width="11%" class="text-center">Status</th>
                                    <th width="9%" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($engagements as $engagement)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="{{ route('retail.engagements.show', $engagement->id) }}"
                                                class="fw-bold text-primary text-decoration-none">
                                                {{ $engagement->name }}
                                            </a>
                                            @if ($engagement->description)
                                                <div class="small text-muted">
                                                    {{ \Illuminate\Support\Str::limit($engagement->description, 60, '...') }}
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            {{ optional($engagement->contact)->full_name ?: '-' }}
                                            @if (optional($engagement->contact)->phone)
                                                <div class="small text-muted">{{ $engagement->contact->phone }}</div>
                                            @endif
                                        </td>
                                        <td>{{ optional($engagement->template)->name ?: '-' }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-info-light text-info border border-info">
                                                {{ $engagement->phases->count() }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($engagement->estimated_start_date)
                                                <div class="small">
                                                    <span class="text-muted">From:</span>
                                                    {{ $engagement->estimated_start_date->format('d M Y') }}
                                                </div>
                                            @endif
                                            @if ($engagement->estimated_end_date)
                                                <div class="small">
                                                    <span class="text-muted">To:</span>
                                                    {{ $engagement->estimated_end_date->format('d M Y') }}
                                                </div>
                                            @endif
                                            @if (!$engagement->estimated_start_date && !$engagement->estimated_end_date)
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill px-3 {{ $statusBadge[$engagement->status] ?? 'bg-light text-dark border' }}">
                                                {{ $engagement->status }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <a class="icon" href="#" data-bs-toggle="dropdown">
                                                    <i class="bi bi-three-dots-vertical"></i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                    @can('Retail-Project-View')
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('retail.engagements.show', $engagement->id) }}">
                                                                <i class="bi bi-eye text-info me-2"></i> View
                                                            </a>
                                                        </li>
                                                    @endcan
                                                    @can('Retail-Project-Edit')
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('retail.engagements.edit', $engagement->id) }}">
                                                                <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                                                            </a>
                                                        </li>
                                                    @endcan
                                                    @can('Retail-Project-Delete')
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <form action="{{ route('retail.engagements.destroy', $engagement->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button" class="dropdown-item text-danger delete-button">
                                                                    <i class="bi bi-trash me-2"></i> Delete
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endcan
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            </div> {{-- /proj-list-pane --}}

            {{-- ===== CARD TAB (project overview with forms) ===== --}}
            <div class="tab-pane fade" id="proj-card-pane" role="tabpanel">
                @include('retail.form_submission._project_cards', ['engagements' => $engagements])
            </div> {{-- /proj-card-pane --}}

            </div> {{-- /tab-content --}}
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $(document).on('click', '.delete-button', function () {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Delete this project?', text: "This will remove all phases and tasks too.",
                    icon: 'warning', showCancelButton: true,
                    confirmButtonColor: '#d33', cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((r) => { if (r.isConfirmed) form.submit(); });
            });

            var $dropdownMenu;
            $(document).on('show.bs.dropdown', '.table-responsive', function (e) {
                $dropdownMenu = $(e.target).closest('.dropdown').find('.dropdown-menu');
                $('body').append($dropdownMenu.detach());
                var eOffset = $(e.target).offset();
                $dropdownMenu.css({
                    'display': 'block',
                    'top': eOffset.top + $(e.target).outerHeight(),
                    'left': eOffset.left - $dropdownMenu.outerWidth() + $(e.target).outerWidth(),
                    'right': 'auto', 'position': 'absolute', 'z-index': 9999, 'min-width': '160px'
                });
            });
            $(document).on('hide.bs.dropdown', '.table-responsive', function (e) {
                if ($dropdownMenu) { $(e.target).closest('.dropdown').append($dropdownMenu.detach()); $dropdownMenu.hide(); }
            });
            $(window).on('resize', function () { $('.dropdown-menu.show').removeClass('show').hide(); });
        });
    </script>
@endpush
