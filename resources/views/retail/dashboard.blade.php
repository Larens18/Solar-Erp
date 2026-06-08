@extends('layouts.main')
@section('title', 'Retail Dashboard')

@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>Retail & Commercial Dashboard</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Retail Dashboard</li>
                </ol>
            </nav>
        </div>

        @include('partials.alert.index')

        <section class="section">
            <div class="row g-3">
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white"
                                    style="width:48px;height:48px;">
                                    <i class="bi bi-file-earmark-text"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1 text-secondary">Sales Order</h6>
                                <a href="{{ route('retail.sales-order.index') }}"
                                    class="fw-bold text-primary text-decoration-none">
                                    Manage Sales Orders <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white"
                                    style="width:48px;height:48px;">
                                    <i class="bi bi-credit-card"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1 text-secondary">Payment</h6>
                                <a href="{{ route('retail.sales-payment.index') }}"
                                    class="fw-bold text-success text-decoration-none">
                                    Manage Payments <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger text-white"
                                    style="width:48px;height:48px;">
                                    <i class="bi bi-question-circle"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1 text-secondary">Enquiry</h6>
                                <a href="{{ route('retail.enquiry.index') }}"
                                    class="fw-bold text-danger text-decoration-none">
                                    Manage Enquiries <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-secondary text-white"
                                    style="width:48px;height:48px;">
                                    <i class="bi bi-file-earmark-text"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1 text-secondary">Quotation</h6>
                                <a href="{{ route('retail.quotation.index') }}"
                                    class="fw-bold text-secondary text-decoration-none">
                                    Manage Quotations <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-info text-white"
                                    style="width:48px;height:48px;">
                                    <i class="bi bi-kanban"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1 text-secondary">Project Master</h6>
                                <a href="{{ route('retail.project-master.index') }}"
                                    class="fw-bold text-info text-decoration-none">
                                    Manage Project Templates <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white"
                                    style="width:48px;height:48px;">
                                    <i class="bi bi-people"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1 text-secondary">Contacts</h6>
                                <a href="{{ route('retail.contacts.index') }}"
                                    class="fw-bold text-success text-decoration-none">
                                    Manage Contacts <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning text-white"
                                    style="width:48px;height:48px;">
                                    <i class="bi bi-clipboard-check"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1 text-secondary">Projects</h6>
                                <a href="{{ route('retail.engagements.index') }}"
                                    class="fw-bold text-warning text-decoration-none">
                                    Confirmed Projects <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-info text-white"
                                    style="width:48px;height:48px;">
                                    <i class="bi bi-stack"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1 text-secondary">BOM Master</h6>
                                <a href="{{ route('retail.bom-master.index') }}"
                                    class="fw-bold text-info text-decoration-none">
                                    Bill of Materials <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
