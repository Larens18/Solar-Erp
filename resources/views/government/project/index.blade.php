@extends('layouts.main')
@section('title', 'Government Projects')

@php
    $statusBadge = [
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
            <h1>Government — Projects</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('government.projects.index') }}">Government</a></li>
                    <li class="breadcrumb-item active">Projects</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
                        <h5 class="card-title mb-0"><i class="bi bi-buildings me-2 text-primary"></i>Projects</h5>
                        <a class="btn btn-primary px-4 shadow-sm" href="{{ route('government.projects.create') }}">
                            <i class="bi bi-plus-circle me-1"></i> New Project
                        </a>
                    </div>

                    @include('partials.alert.index')

                    <div class="table-responsive">
                        <table id="projects_table" class="table table-bordered table-hover align-middle" style="width:100%">
                            <thead class="bg-light">
                                <tr>
                                    <th width="5%" class="text-center">S.No</th>
                                    <th>Project</th>
                                    <th>Template</th>
                                    <th width="10%" class="text-center">Sites</th>
                                    <th width="12%" class="text-center">Status</th>
                                    <th width="18%" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($projects as $project)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="{{ route('government.projects.show', $project->id) }}" class="fw-bold text-decoration-none">{{ $project->name }}</a>
                                            @if ($project->description)<br><small class="text-muted">{{ \Illuminate\Support\Str::limit($project->description, 70) }}</small>@endif
                                        </td>
                                        <td>{{ optional($project->template)->name ?? '-' }}</td>
                                        <td class="text-center"><span class="badge bg-info-light text-info border border-info">{{ $project->sites_count }}</span></td>
                                        <td class="text-center"><span class="badge {{ $statusBadge[$project->status] ?? 'bg-light text-dark border' }} px-3 py-2">{{ $project->status }}</span></td>
                                        <td class="text-center">
                                            <a href="{{ route('government.projects.show', $project->id) }}" class="btn btn-sm btn-outline-info" title="Manage sites"><i class="bi bi-grid-3x3-gap"></i></a>
                                            <a href="{{ route('government.projects.report', $project->id) }}" class="btn btn-sm btn-outline-primary" title="Create Report"><i class="bi bi-bar-chart"></i></a>
                                            <a href="{{ route('government.projects.edit', $project->id) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                            <form action="{{ route('government.projects.destroy', $project->id) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-outline-danger js-delete-btn" title="Delete"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let isMobile = window.matchMedia("(max-width: 768px)").matches;

            let options = {
                responsive: true,
                fixedHeader: true,
                paging: true,
                scrollCollapse: false,
                scrollX: true,
                scrollY: 450,
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"],
                ],
                drawCallback: function(settings) {
                    let api = this.api();
                    let pageLength = api.page.len();
                    let $scrollBody = $(api.table().container()).find(
                        '.dataTables_scrollBody, .dt-scroll-body');

                    if (pageLength === -1) {
                        $scrollBody.css({
                            'height': 'auto',
                            'max-height': 'none'
                        });
                    } else {
                        $scrollBody.css({
                            'height': '450px',
                            'max-height': '450px'
                        });
                    }
                },
                layout: {
                    topStart: {
                        buttons: [{
                                extend: "pageLength",
                            },
                            {
                                extend: "excel",
                                text: '<i class="bi bi-file-earmark-excel"></i>Excel',
                                className: "btn btn-success btn-sm",
                                title: "Government Projects",
                                exportOptions: {
                                    columns: ':visible:not(:last-child)',
                                    format: {
                                        body: function(data, row, column, node) {
                                            var text = $("<div>").html(data).text();
                                            return text.replace(/\s+/g, " ").trim();
                                        },
                                    },
                                },
                            },
                        ],
                    },
                },
            };

            if (!isMobile) {
                options.fixedColumns = {
                    right: 1,
                };
            }

            $('#projects_table').DataTable(options);
        });

        $(document).on('click', '.js-delete-btn', function () {
            var form = $(this).closest('form');
            Swal.fire({
                title: 'Delete this project?', text: 'All its sites, phases and tasks will be removed.', icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Yes, delete'
            }).then((r) => { if (r.isConfirmed) form.submit(); });
        });
    </script>
@endpush
