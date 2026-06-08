@extends('layouts.main')
@section('title', 'Department Master')

@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>Department Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Employee and Attendance</a></li>
                    <li class="breadcrumb-item active">Department Master</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            {{-- Header Section --}}
                            <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-diagram-3 me-2 text-primary"></i>Department Master
                                </h5>
                                @can('Employee-DepartmentMaster-Create')
                                <a class="btn btn-primary px-4 shadow-sm" href="{{ route('department.create') }}">
                                    <i class="bi bi-plus-circle me-1"></i> Add New Department
                                </a>
                                @endcan
                            </div>

                            @include('partials.alert.index')

                            <div class="table-responsive">
                                <table id="Department_table" class="table table-bordered table-hover align-middle w-100">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%" class="text-center">S.No</th>
                                            <th width="25%" class="text-center">Department Name</th>
                                            <th width="30%" class="text-center">Remarks</th>
                                            <th width="12%" class="text-center">Created On</th>
                                            <th width="13%" class="text-center">Status</th>
                                            <th width="15%" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($departments as $department)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td class="text-center">
                                                    <div class="fw-bold text-dark">
                                                        {{ $department->name }}
                                                    </div>
                                                </td>
                                                <td class="text-center" title="{{ $department->remarks }}">
                                                    {{ $department->remarks ? \Illuminate\Support\Str::limit($department->remarks, 50, '...') : '-' }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $department->created_at ? $department->created_at->format('d M Y') : '-' }}
                                                </td>
                                                <td class="text-center">
                                                    @if ($department->status === 'Active')
                                                        <span class="badge rounded-pill bg-success-light text-success border border-success px-3">
                                                            Active
                                                        </span>
                                                    @else
                                                        <span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">
                                                            Inactive
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="dropdown">
                                                        <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
                                                            <i class="bi bi-three-dots-vertical"></i>
                                                        </a>
                                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                            @can('Employee-DepartmentMaster-View')
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('department.show', $department->id) }}">
                                                                    <i class="bi bi-eye text-info me-2"></i> View
                                                                </a>
                                                            </li>
                                                            @endcan
                                                            @can('Employee-DepartmentMaster-Edit')
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('department.edit', $department->id) }}">
                                                                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                                                                </a>
                                                            </li>
                                                            @endcan
                                                            @canany(['Employee-DepartmentMaster-Active', 'Employee-DepartmentMaster-Inactive'])
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li>
                                                                <form action="{{ route('department.status', $department->id) }}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    @if ($department->status === 'Active')
                                                                        @can('Employee-DepartmentMaster-Inactive')
                                                                        <button type="button" class="dropdown-item text-danger inactive-button">
                                                                            <i class="bi bi-slash-circle me-2"></i> Inactive
                                                                        </button>
                                                                        @endcan
                                                                    @else
                                                                        @can('Employee-DepartmentMaster-Active')
                                                                        <button type="button" class="dropdown-item text-success activate-button">
                                                                            <i class="bi bi-check-circle me-2"></i> Active
                                                                        </button>
                                                                        @endcan
                                                                    @endif
                                                                </form>
                                                            </li>
                                                            @endcanany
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

            $(document).on('click', '.inactive-button', function() {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this Department to Inactive?",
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
                    text: "You want to set this Department to Active?",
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

            // Move dropdown to body to avoid table clipping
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
