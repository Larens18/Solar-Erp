@extends('layouts.main')
@section('title', 'Project Master')

@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>Project Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('retail.dashboard') }}">Retail</a></li>
                    <li class="breadcrumb-item active">Project Master</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-kanban me-2 text-primary"></i>Project Templates
                                </h5>
                                @can('Retail-Project-Create')
                                    <a class="btn btn-primary px-4 shadow-sm"
                                        href="{{ route('retail.project-master.create') }}">
                                        <i class="bi bi-plus-circle me-1"></i> Add New Project
                                    </a>
                                @endcan
                            </div>

                            @include('partials.alert.index')

                            <div class="table-responsive">
                                <table id="Retail_Project_table" class="table table-bordered table-hover align-middle" style="width:100%">
                                    <thead class="bg-light">
                                        <tr>
                                            <th width="5%" class="text-center">S.No</th>
                                            <th width="30%">Project Name</th>
                                            <th width="25%">Description</th>
                                            <th width="10%" class="text-center">Phases</th>
                                            <th width="12%" class="text-center">Created On</th>
                                            <th width="10%" class="text-center">Status</th>
                                            <th width="8%" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($projects as $project)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>
                                                    <a href="{{ route('retail.project-master.show', $project->id) }}"
                                                        class="fw-bold text-primary text-decoration-none project-name-link">
                                                        {{ $project->name }}
                                                    </a>
                                                </td>
                                                <td title="{{ $project->description }}">
                                                    {{ $project->description ? \Illuminate\Support\Str::limit($project->description, 50, '...') : '-' }}
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info-light text-info border border-info">
                                                        {{ $project->phases_count }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    {{ $project->created_at ? $project->created_at->format('d M Y') : '-' }}
                                                </td>
                                                <td class="text-center">
                                                    @if ($project->status === 'Active')
                                                        <span
                                                            class="badge rounded-pill bg-success-light text-success border border-success px-3">Active</span>
                                                    @else
                                                        <span
                                                            class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">Inactive</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="dropdown">
                                                        <a class="icon" href="#" data-bs-toggle="dropdown">
                                                            <i class="bi bi-three-dots-vertical"></i>
                                                        </a>
                                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                            @can('Retail-Project-Templates-View')
                                                                <li>
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('retail.project-master.show', $project->id) }}">
                                                                        <i class="bi bi-eye text-info me-2"></i> View
                                                                    </a>
                                                                </li>
                                                            @endcan
                                                            @can('Retail-Project-Templates-Edit')
                                                                <li>
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('retail.project-master.edit', $project->id) }}">
                                                                        <i class="bi bi-pencil-square text-primary me-2"></i>
                                                                        Edit
                                                                    </a>
                                                                </li>
                                                            @endcan
                                                            <li>
                                                                <hr class="dropdown-divider">
                                                            </li>
                                                            <li>
                                                                <form
                                                                    action="{{ route('retail.project-master.status', $project->id) }}"
                                                                    method="POST" class="d-inline">
                                                                    @csrf
                                                                    @if ($project->status === 'Active')
                                                                        @can('Retail-Project-Templates-Inactive')
                                                                            <button type="button"
                                                                                class="dropdown-item text-danger inactive-button">
                                                                                <i class="bi bi-slash-circle me-2"></i> Inactive
                                                                            </button>
                                                                        @endcan
                                                                    @else
                                                                        @can('Retail-Project-Templates-Active')
                                                                            <button type="button"
                                                                                class="dropdown-item text-success activate-button">
                                                                                <i class="bi bi-check-circle me-2"></i> Active
                                                                            </button>
                                                                        @endcan
                                                                    @endif
                                                                </form>
                                                            </li>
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
                                title: "Retail Projects",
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

            $('#Retail_Project_table').DataTable(options);

            $(document).on('click', '.inactive-button', function() {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Set this Project to Inactive?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Inactivate it!'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });

            $(document).on('click', '.activate-button', function() {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Set this Project to Active?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Activate it!'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });

            var $dropdownMenu;
            $(document).on('show.bs.dropdown', '.table-responsive', function(e) {
                $dropdownMenu = $(e.target).closest('.dropdown').find('.dropdown-menu');
                $('body').append($dropdownMenu.detach());
                var eOffset = $(e.target).offset();
                $dropdownMenu.css({
                    'display': 'block',
                    'top': eOffset.top + $(e.target).outerHeight(),
                    'left': eOffset.left - $dropdownMenu.outerWidth() + $(e.target).outerWidth(),
                    'right': 'auto',
                    'position': 'absolute',
                    'z-index': 9999,
                    'min-width': '150px'
                });
            });

            $(document).on('hide.bs.dropdown', '.table-responsive', function(e) {
                if ($dropdownMenu) {
                    $(e.target).closest('.dropdown').append($dropdownMenu.detach());
                    $dropdownMenu.hide();
                }
            });

            $(window).on('resize', function() {
                $('.dropdown-menu.show').removeClass('show').hide();
            });
        });
    </script>
@endpush
