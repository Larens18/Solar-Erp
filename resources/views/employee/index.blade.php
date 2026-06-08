@extends('layouts.main')
@section('title', 'Employees')

@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>Employees</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Employee Management</a></li>
                    <li class="breadcrumb-item active">Employees</li>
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
                                    <i class="bi bi-people me-2 text-primary"></i>Employee List
                                </h5>
                                @can('EmployeeMaster-Create')
                                <a class="btn btn-primary px-4 shadow-sm" href="{{ route('employees.create') }}">
                                    <i class="bi bi-plus-circle me-1"></i> Add New Employee
                                </a>
                                @endcan
                            </div>

                            @include('partials.alert.index')

                            <div class="table-responsive">
                                <table id="Employee_table" class="table table-bordered table-hover align-middle w-100">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">S.No</th>
                                            <th class="text-center">Employee ID</th>
                                            <th class="text-center">Name</th>
                                            <th class="text-center">Mobile</th>
                                            <th class="text-center">Email</th>
                                            <th class="text-center">Department</th>
                                            <th class="text-center">Designation</th>
                                            <th class="text-center">Role</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($employees as $employee)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td class="text-center fw-bold">{{ $employee->employee_id }}</td>
                                                <td class="text-center">
                                                    <div class="fw-semibold text-dark">
                                                        {{ $employee->first_name }} {{ $employee->last_name }}
                                                    </div>
                                                </td>
                                                <td class="text-center">{{ $employee->mobile }}</td>
                                                <td class="text-center">{{ $employee->email }}</td>
                                                <td class="text-center">{{ $employee->department->name ?? '-' }}</td>
                                                <td class="text-center">{{ $employee->designation ?? '-' }}</td>
                                                <td class="text-center">
                                                    @if ($employee->user && !empty($employee->user->getRoleNames()))
                                                        @foreach ($employee->user->getRoleNames() as $v)
                                                            <span class="badge rounded-pill bg-primary-light text-primary border border-primary px-2">{{ $v }}</span>
                                                        @endforeach
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if ($employee->status === 'Active')
                                                        <span class="badge rounded-pill bg-success-light text-success border border-success px-3">Active</span>
                                                    @else
                                                        <span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">Inactive</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="dropdown">
                                                        <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
                                                            <i class="bi bi-three-dots-vertical"></i>
                                                        </a>
                                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                            @can('EmployeeMaster-View')
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('employees.show', $employee->id) }}">
                                                                    <i class="bi bi-eye text-info me-2"></i> View
                                                                </a>
                                                            </li>
                                                            @endcan
                                                            @can('EmployeeMaster-Edit')
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('employees.edit', $employee->id) }}">
                                                                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                                                                </a>
                                                            </li>
                                                            @endcan
                                                            @php
                                                                $isSuperAdmin = $employee->user && $employee->user->hasRole('Super Admin');
                                                            @endphp
                                                            @unless ($isSuperAdmin)
                                                                @canany(['EmployeeMaster-Active', 'EmployeeMaster-Inactive'])
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <form action="{{ route('employees.status', $employee->id) }}" method="POST" class="d-inline">
                                                                        @csrf
                                                                        @if ($employee->status === 'Active')
                                                                            @can('EmployeeMaster-Inactive')
                                                                            <button type="button" class="dropdown-item text-danger inactive-button">
                                                                                <i class="bi bi-slash-circle me-2"></i> Inactive
                                                                            </button>
                                                                            @endcan
                                                                        @else
                                                                            @can('EmployeeMaster-Active')
                                                                            <button type="button" class="dropdown-item text-success activate-button">
                                                                                <i class="bi bi-check-circle me-2"></i> Active
                                                                            </button>
                                                                            @endcan
                                                                        @endif
                                                                    </form>
                                                                </li>
                                                                @endcanany
                                                            @endunless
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
            // Client-side DataTable over the server-rendered rows (assets loaded globally).
            if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#Employee_table')) {
                $('#Employee_table').DataTable({
                    paging: true,
                    pageLength: 25,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
                    order: [[2, 'asc']],          // Name
                    scrollX: true,
                    columnDefs: [
                        { targets: [0, 9], orderable: false, searchable: false } // S.No, Action
                    ],
                });
            }

            $(document).on('click', '.inactive-button', function() {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this Employee to Inactive?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Inactivate it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            $(document).on('click', '.activate-button', function() {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this Employee to Active?",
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
