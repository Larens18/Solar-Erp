@extends('layouts.main')
@section('title', 'Dashboard ')

@section('content')
    <main id="main" class="main">
        @if ($message = Session::get('success'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-check check"></i>
                    <div class="message">
                        <span class="text text-1">Success</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif
        <div class="dashboard-header pagetitle">
            <h1>Dashboard</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section dashboard">
            <!-- Quick Stats Row -->
            <div class="row mb-4">
                <!-- Dealers -->
                <div class="col-xxl-4 col-md-4 col-sm-6">
                    <a href="{{ route('users.index') }}" class="text-decoration-none" target="_blank">
                        <div class="card info-card uniform-card enhanced-card quick-stat-card dealers-card">
                            <div class="card-body text-center">
                                <div class="mb-2">
                                    <div
                                        class="card-icon-large rounded-circle d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 border border-primary-subtle mx-auto mb-2">
                                        <i class="fas fa-users fs-3 text-primary"></i>
                                    </div>
                                </div>
                                @php
                                $totalUsers=\App\Models\User::count();
                                @endphp
                                <h6 class="card-title mb-1 fw-semibold text-dark">Total Users</h6>
                                <h2 class="fw-bold text-primary mb-2 quick-stat-count">{{ $totalUsers }}</h2>
                                <div class="bg-light rounded p-1">
                                    <small class="text-muted d-block">Manage your users</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Distributors -->
                <div class="col-xxl-4 col-md-4 col-sm-6">
                    <a href="#" class="text-decoration-none">
                        <div class="card info-card uniform-card enhanced-card quick-stat-card distributors-card">
                            <div class="card-body text-center">
                                <div class="mb-2">
                                    <div
                                        class="card-icon-large rounded-circle d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 border border-success-subtle mx-auto mb-2">
                                        <i class="bi bi-people fs-3 text-success"></i>
                                    </div>
                                </div>
                                <h6 class="card-title mb-1 fw-semibold text-dark">Total Supplier </h6>
                                <h2 class="fw-bold text-success mb-2 quick-stat-count">50</h2>
                                <div class="bg-light rounded p-1">
                                    <small class="text-muted d-block">Master  Supplier </small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xxl-4 col-md-4 col-sm-6">
                    <a href="#" class="text-decoration-none">
                        <div class="card info-card uniform-card enhanced-card quick-stat-card distributors-card">
                            <div class="card-body text-center">
                                <div class="mb-2">
                                    <div
                                        class="card-icon-large rounded-circle d-inline-flex align-items-center justify-content-center bg-info bg-opacity-10 border border-info-subtle mx-auto mb-2">
                                        <i class="bi bi-person-gear fs-3 text-info"></i>
                                    </div>
                                </div>
                                <h6 class="card-title mb-1 fw-semibold text-dark">Total Contractor  </h6>
                                <h2 class="fw-bold text-info mb-2 quick-stat-count">60</h2>
                                <div class="bg-light rounded p-1">
                                    <small class="text-muted d-block">Master  Contractor </small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </section>

    </main><!-- End #main -->

    @push('styles')
        <style>
            .enhanced-card {
                transition: all 0.3s ease-in-out;
                border: none;
                box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
                border-radius: 0.75rem;
                overflow: hidden;
                background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            }

            .enhanced-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.15);
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            }

            .enhanced-card .card-body {
                padding: 1.75rem;
            }

            .enhanced-card .card-icon {
                width: 55px;
                height: 55px;
                border: 2px solid rgba(0, 0, 0, 0.05);
            }

            .enhanced-card .card-icon-large {
                width: 60px;
                height: 60px;
                border: 2px solid rgba(0, 0, 0, 0.05);
            }

            .quick-stat-card .card-body {
                padding: 1.5rem 1rem;
            }

            .mt-stat-card .card-body {
                padding: 1.75rem;
            }

            .mt-stat-card .card-icon {
                width: 60px;
                height: 60px;
            }

            .quick-stat-count,
            .mt-stat-count {
                font-size: 2.5rem;
                line-height: 1;
                letter-spacing: -0.02em;
            }

            .enhanced-card h3.card-title {
                font-size: 1.25rem;
                margin-bottom: 0;
                font-weight: 700;
            }

            .enhanced-card h2 {
                font-size: 2.5rem;
                margin-bottom: 0;
            }

            .enhanced-card h5.card-title {
                font-size: 1.1rem;
                font-weight: 600;
                color: #495057;
                margin-bottom: 0.25rem;
            }

            .enhanced-card h6.card-title {
                font-size: 0.95rem;
                font-weight: 600;
                color: #495057;
                margin-bottom: 0.25rem;
            }

            .enhanced-card h6.card-subtitle {
                font-size: 0.8rem;
            }

            .enhanced-card .title-focus {
                font-size: 1rem;
                color: inherit;
                font-weight: 600;
                text-transform: none;
            }

            .enhanced-card .status-text {
                font-size: 0.75rem;
                color: #6c757d;
                font-weight: 500;
            }

            .enhanced-card small {
                font-size: 0.8rem;
            }

            .progress {
                border-radius: 10px;
                overflow: hidden;
            }

            .progress-bar {
                border-radius: 10px;
                transition: width 0.6s ease;
            }

            .section-title {
                position: relative;
            }

            .section-title::after {
                content: '';
                position: absolute;
                bottom: -8px;
                left: 0;
                width: 50px;
                height: 3px;
                background: linear-gradient(90deg, #007bff, #0056b3);
                border-radius: 2px;
            }
        </style>
    @endpush
@endsection
