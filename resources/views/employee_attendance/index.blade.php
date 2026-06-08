@extends('layouts.main')
@section('title', 'Employee Attendance Logs')
@section('content')
    <main id="main" class="main">
        @include('partials.alert.index')

        <div class="dashboard-header pagetitle">
            <h1>Employee Attendance Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Employee Management</a></li>
                    <li class="breadcrumb-item active">Employee Attendance</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm pt-4">
                        <div class="card-body">
                            <div class="row pt-2 mb-4 align-items-center">
                                <div class="col-md-6 col-sm-12">
                                    <h4 class="mb-0 card-title">
                                        <i class="bi bi-calendar-check-fill me-2 fs-3 text-primary"></i>Employee Attendance Logs
                                    </h4>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end">
                                    <a class="btn btn-primary px-4 shadow-sm" href="{{ route('employee-attendance.create') }}">
                                        <i class="bi bi-plus-circle me-1"></i> Add Attendance
                                    </a>
                                </div>
                            </div>

                            <!-- Filters Bar -->
                            <div class="card bg-light border-0 mb-4">
                                <div class="card-body p-3">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-2 col-sm-6">
                                            <label for="filter_time_span" class="form-label fw-semibold text-secondary mb-1" style="font-size: 0.85rem;">
                                                <i class="bi bi-clock-history me-1 text-info"></i> Time Span
                                            </label>
                                            <select id="filter_time_span" class="form-select" style="height: 38px;">
                                                <option value="today" selected>Today</option>
                                                <option value="yesterday">Yesterday</option>
                                                <option value="week">This Week</option>
                                                <option value="month">This Month</option>
                                                <option value="last_month">Last Month</option>
                                                <option value="all">All</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="filter_employee" class="form-label fw-semibold text-secondary mb-1" style="font-size: 0.85rem;">Employee Name</label>
                                            <select id="filter_employee" class="form-select select2" style="height: 38px;">
                                                <option value="">All Employees</option>
                                                @foreach($employees as $emp)
                                                    <option value="{{ $emp->id }}">{{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->department->name ?? 'No Department' }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2 col-sm-6">
                                            <label for="filter_department" class="form-label fw-semibold text-secondary mb-1" style="font-size: 0.85rem;">Department</label>
                                            <select id="filter_department" class="form-select" style="height: 38px;">
                                                <option value="">All Departments</option>
                                                @foreach($departments as $dept)
                                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2 col-sm-6">
                                            <label for="filter_status" class="form-label fw-semibold text-secondary mb-1" style="font-size: 0.85rem;">Status</label>
                                            <select id="filter_status" class="form-select" style="height: 38px;">
                                                <option value="">All Status</option>
                                                <option value="Present">Present</option>
                                                <option value="Absent">Absent</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 col-sm-12 text-end d-flex gap-2">
                                            <button type="button" id="btn_filter" class="btn btn-primary w-50 d-inline-flex align-items-center justify-content-center" style="height: 38px;" title="Apply Filters">
                                                <i class="bi bi-filter me-1"></i> Filter
                                            </button>
                                            <button type="button" id="btn_clear_filters" class="btn btn-outline-secondary w-50 d-inline-flex align-items-center justify-content-center" style="height: 38px;" title="Clear Filters">
                                                <i class="bi bi-x-circle me-1"></i> Clear
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="Attendance_Logs_table" class="table table-bordered table-hover align-middle"
                                    style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width: 60px;">S.No</th>
                                            <th class="text-center">Employee</th>
                                            <th class="text-center">Designation</th>
                                            <th class="text-center">Department</th>
                                            <th class="text-center">Punch Date</th>
                                            <th class="text-center">Punch Times</th>
                                            <th class="text-center" style="width: 120px;">Total Punches</th>
                                            <th class="text-center">Last Punch Time</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center" style="width: 80px;">Action</th>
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

    </main><!-- End #main -->
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            let isMobile = window.matchMedia("(max-width: 768px)").matches;

            $('#filter_employee').select2({
                placeholder: "All Employees",
                allowClear: true,
                width: '100%'
            });

            function getDateRangeForTimeSpan(timeSpan) {
                let today = new Date();
                let startDate = '';
                let endDate = '';

                function formatDate(date) {
                    let y = date.getFullYear();
                    let m = String(date.getMonth() + 1).padStart(2, '0');
                    let d = String(date.getDate()).padStart(2, '0');
                    return `${y}-${m}-${d}`;
                }

                if (timeSpan === 'today') {
                    startDate = formatDate(today);
                    endDate = formatDate(today);
                } else if (timeSpan === 'yesterday') {
                    let yesterday = new Date();
                    yesterday.setDate(today.getDate() - 1);
                    startDate = formatDate(yesterday);
                    endDate = formatDate(yesterday);
                } else if (timeSpan === 'week') {
                    let day = today.getDay();
                    let diff = today.getDate() - day + (day === 0 ? -6 : 1); // Monday
                    let startOfWeek = new Date(today.setDate(diff));
                    startDate = formatDate(startOfWeek);
                    endDate = formatDate(new Date()); // today
                } else if (timeSpan === 'month') {
                    let startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
                    startDate = formatDate(startOfMonth);
                    endDate = formatDate(new Date()); // today
                } else if (timeSpan === 'last_month') {
                    let startOfLastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                    let endOfLastMonth = new Date(today.getFullYear(), today.getMonth(), 0);
                    startDate = formatDate(startOfLastMonth);
                    endDate = formatDate(endOfLastMonth);
                }

                return { start_date: startDate, end_date: endDate };
            }

            let options = {
                processing: true,
                serverSide: true,
                destroy: true,
                ajax: {
                    url: "{{ route('employee-attendance.index') }}",
                    data: function (d) {
                        let range = getDateRangeForTimeSpan($('#filter_time_span').val());
                        d.start_date = range.start_date;
                        d.end_date = range.end_date;
                        d.employee_id = $('#filter_employee').val();
                        d.department_id = $('#filter_department').val();
                        d.status = $('#filter_status').val();
                    }
                },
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

                    // Re-initialize all tooltips on page change/draw
                    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                        return new bootstrap.Tooltip(tooltipTriggerEl, {
                            container: 'body'
                        })
                    });
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    { data: 'employee_name_mobile', name: 'employee_name_mobile' },
                    { data: 'designation', name: 'designation'},
                    { data: 'department', name: 'department'},
                    { data: 'punch_date', name: 'punch_date'},
                    { data: 'punch_times', name: 'punch_times', orderable: false, searchable: false },
                    { data: 'total_punches_badge', name: 'total_punches_badge' , class: 'text-center' },
                    { data: 'last_punch_time', name: 'last_punch_time', class: 'text-center' },
                    { data: 'status_badge', name: 'status_badge' , class: 'text-center'},
                    { data: 'action', name: 'action', class: 'text-center', orderable: false, searchable: false }
                ],
                layout: {
                    topStart: {
                        buttons: [
                            { extend: 'pageLength' },
                            {
                                extend: 'excel',
                                text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                                className: 'btn btn-success btn-sm',
                                title: 'Employee Attendance Logs (Yasham Solar Erp)',
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8],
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
            };

            if (!isMobile) {
                options.fixedColumns = {
                    right: 1
                };
            }

            // Initialize DataTable
            let table = $('#Attendance_Logs_table').DataTable(options);

            // Trigger redraw on filter button click
            $('#btn_filter').on('click', function () {
                table.draw();
            });

            // Clear filters button
            $('#btn_clear_filters').on('click', function () {
                $('#filter_time_span').val('today');
                $('#filter_employee').val('').trigger('change');
                $('#filter_department').val('');
                $('#filter_status').val('');
                table.draw();
            });
        });
    </script>
@endpush
