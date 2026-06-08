@extends('layouts.main')
@section('title', 'Employee Management Dashboard')

@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>Employee Management Dashboard</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Employee Management</li>
                </ol>
            </nav>
        </div>

        @include('partials.alert.index')

        <section class="section">
            <div class="row g-3">
                @can('EmployeeMaster-Index')
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('employees.index') }}" class="text-decoration-none">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="me-3">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white"
                                        style="width:48px;height:48px;">
                                        <i class="bi bi-people"></i>
                                    </span>
                                </div>
                                <div>
                                    <h6 class="mb-1 text-secondary">Total Employees</h6>
                                    <h3 class="fw-bold mb-0 text-primary">{{ $totalEmployees }}</h3>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endcan

                <div class="col-md-6 col-lg-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white"
                                    style="width:48px;height:48px;">
                                    <i class="bi bi-check-circle"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1 text-secondary">Active</h6>
                                <h3 class="fw-bold mb-0 text-success">{{ $activeEmployees }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger text-white"
                                    style="width:48px;height:48px;">
                                    <i class="bi bi-slash-circle"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1 text-secondary">Inactive</h6>
                                <h3 class="fw-bold mb-0 text-danger">{{ $inactiveEmployees }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                @can('Employee-DepartmentMaster-Index')
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('department.index') }}" class="text-decoration-none">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="me-3">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-info text-white"
                                        style="width:48px;height:48px;">
                                        <i class="bi bi-diagram-3"></i>
                                    </span>
                                </div>
                                <div>
                                    <h6 class="mb-1 text-secondary">Departments</h6>
                                    <h3 class="fw-bold mb-0 text-info">{{ $totalDepartments }}</h3>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endcan
            </div>

            <div class="row g-3 mt-2">
                @can('EmployeeMaster-Index')
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary"
                                    style="width:48px;height:48px;">
                                    <i class="bi bi-person-plus"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1 text-secondary">Employees</h6>
                                <a href="{{ route('employees.index') }}"
                                    class="fw-bold text-primary text-decoration-none">
                                    Manage Employees <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endcan

                @can('Employee-DepartmentMaster-Index')
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-info-subtle text-info"
                                    style="width:48px;height:48px;">
                                    <i class="bi bi-diagram-3"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1 text-secondary">Department Master</h6>
                                <a href="{{ route('department.index') }}"
                                    class="fw-bold text-info text-decoration-none">
                                    Manage Departments <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endcan
            </div>
        </section>

    </main>
@endsection
