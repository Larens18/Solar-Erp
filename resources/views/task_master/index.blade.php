@extends('layouts.main')
@section('title', 'Task Master')

@section('content')
    <main id="main" class="main">
        @include('partials.alert.index')
        <div class="dashboard-header pagetitle">
            <h1>Task Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Task Master</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="row pt-3 mb-4 align-items-center">
                                <div class="col-md-6">
                                    <h4 class="text-dark fw-bold mb-0">
                                        <i class="bi bi-list-task text-primary me-2"></i>Task Management
                                    </h4>
                                </div>
                                <div class="col-md-6 d-flex justify-content-md-end mt-2 mt-md-0">
                                    <a class="btn btn-primary px-4 shadow-sm fw-bold"
                                        href="{{ route('task-master.create') }}">
                                        <i class="bi bi-plus-lg me-1"></i> ADD NEW TASK
                                    </a>
                                </div>
                            </div>

                            <div class="table-responsive" style="overflow: visible;">
                                <table id="Task_Master_table" class="table table-bordered table-hover align-middle w-100">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" width="5%">S.No</th>
                                            <th class="text-center">Project Type</th>
                                            <th class="text-center">Project Name</th>
                                            <th class="text-center">Phase Name</th>
                                            <th class="text-center">Total Tasks</th>
                                            <th class="text-center">Created Date</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center" width="8%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Yajra AJAX dynamic data -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Task Details Modal --}}
        <div class="modal fade" id="tasksModal" tabindex="-1" aria-labelledby="tasksModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content shadow-lg border-0">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold" id="tasksModalLabel">
                            <i class="bi bi-list-check me-2"></i>Task Details
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3 d-flex justify-content-between">
                            <div><strong>Project:</strong> <span id="modalProjectName" class="text-primary"></span></div>
                            <div><strong>Phase:</strong> <span id="modalPhaseName" class="text-secondary"></span></div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="10%">S.No</th>
                                        <th width="35%">Task Name</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody id="modalTasksBody">
                                    {{-- Tasks will be populated here --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            let table = $('#Task_Master_table').DataTable({
                processing: true,
                serverSide: true,
                 destroy: true,
                ajax: "{{ route('task-master.index') }}",
                responsive: true,
                fixedHeader: true,
                paging: true,
                scrollX: true,
                scrollY: 450,
                scrollCollapse: false,
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
                drawCallback: function (settings) {
                    let api = this.api();
                    let pageLength = api.page.len();
                    let $scrollBody = $(api.table().container()).find('.dataTables_scrollBody, .dt-scroll-body');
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
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'project_type', name: 'project_type' },
                    { data: 'project_name', name: 'project_name' },
                    { data: 'phase_name', name: 'phase_name' },
                    { data: 'total_tasks', name: 'total_tasks' },
                    { data: 'created_date', name: 'created_date' },
                    { data: 'status', name: 'status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                layout: {
                    topStart: {
                        buttons: [
                            { extend: 'pageLength' },
                            {
                                extend: 'excel',
                                text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                                className: 'btn btn-success btn-sm',
                                title: 'Task Master Details (Yasham Solar Erp)',
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5],
                                    format: {
                                        body: function (data, row, column, node) {
                                            var text = $("<div>").html(data).text();
                                            return text.replace(/\s+/g, " ").trim();
                                        }
                                    }
                                }
                            }
                        ]
                    }
                }
            });
            // Use delegation for all DataTables elements to support pagination
            $(document).on('click', '.view-tasks-btn', function () {
                const tasks = $(this).data('tasks');
                const project = $(this).data('project');
                const phase = $(this).data('phase');

                $('#modalProjectName').text(project);
                $('#modalPhaseName').text(phase);

                const tbody = $('#modalTasksBody');
                tbody.empty();

                if (tasks && tasks.length > 0) {
                    tasks.forEach((task, index) => {
                        tbody.append(`
                                <tr>
                                    <td class="text-center">${index + 1}</td>
                                    <td><strong>${task.task_name}</strong></td>
                                    <td>${task.description || '<span class="text-muted">N/A</span>'}</td>
                                </tr>
                            `);
                    });
                } else {
                    tbody.append('<tr><td colspan="3" class="text-center text-muted">No tasks found.</td></tr>');
                }

                $('#tasksModal').modal('show');
            });

            $(document).on('click', '.inactive-button', function () {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this task to Inactive?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Inactive it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            $(document).on('click', '.activate-button', function () {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this task to Active?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Activate it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            $(document).on('click', '.delete-permanent-button', function () {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This will permanently delete the task master and ALL its details. This cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it permanently!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // Robust fix: move dropdown to body to avoid ANY clipping by table containers
            var $dropdownMenu;
            $(document).on('show.bs.dropdown', '.table-responsive', function (e) {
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

            $(document).on('hide.bs.dropdown', '.table-responsive', function (e) {
                if ($dropdownMenu) {
                    $(e.target).closest('.dropdown').append($dropdownMenu.detach());
                    $dropdownMenu.hide();
                }
            });

            $(window).on('resize', function () {
                $('.dropdown-menu.show').removeClass('show').hide();
            });
        });
    </script>
@endpush