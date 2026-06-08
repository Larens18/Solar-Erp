@extends('layouts.main')

@section('title', 'Sales Order')



@section('content')

    @php

        $defaultFrom = '';

        $defaultTo = '';

        $ts = request('time_span', 'today');

        if ($ts == 'today') {
            $defaultFrom = now()->toDateString();

            $defaultTo = now()->toDateString();
        } elseif ($ts == 'yesterday') {
            $defaultFrom = now()->subDay()->toDateString();

            $defaultTo = now()->subDay()->toDateString();
        } elseif ($ts == 'week') {
            $defaultFrom = now()->startOfWeek()->toDateString();

            $defaultTo = now()->toDateString();
        } elseif ($ts == 'month') {
            $defaultFrom = now()->startOfMonth()->toDateString();

            $defaultTo = now()->toDateString();
        }

    @endphp

    <main id="main" class="main">

        <style>
            td {

                white-space: nowrap;

                text-align: center;

            }



            th {

                white-space: nowrap;

                text-align: center !important;

            }



            /* Select2 Input Group Styling */

            .input-group-sm .select2-container {

                flex: 1 1 auto !important;

                width: 1% !important;

            }



            /* Force standard inputs, selects, and icons inside .input-group-sm to be exactly 31px high */

            .input-group-sm .form-control,

            .input-group-sm .form-select,

            .input-group-sm .input-group-text {

                height: 38px !important;

                font-size: 0.8rem !important;

                padding-top: 0 !important;

                padding-bottom: 0 !important;

            }



            .input-group-sm .select2-container--default .select2-selection--single {

                height: 38px !important;

                padding: 2px 8px !important;

                font-size: 0.8rem !important;

                font-weight: 500 !important;

                border: 1px solid #ced4da !important;

                border-left: none !important;

                border-top-right-radius: 6px !important;

                border-bottom-right-radius: 6px !important;

                border-top-left-radius: 0 !important;

                border-bottom-left-radius: 0 !important;

                box-shadow: none !important;

                display: flex !important;

                align-items: center !important;

                background-color: #fff !important;

            }



            .input-group-sm .select2-container--default .select2-selection--single .select2-selection__arrow {

                height: 29px !important;

                right: 4px !important;

            }



            .input-group-sm .select2-container--default .select2-selection--single .select2-selection__rendered {

                line-height: normal !important;

                padding-left: 0 !important;

                color: #212529 !important;

            }



            .input-group-sm .select2-container--open .select2-selection--single {

                border-color: #86b7fe !important;

            }



            .select2-dropdown {

                font-size: 0.8rem !important;

                border-radius: 6px !important;

                border-color: #ced4da !important;

                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;

            }
        </style>

        <div class="dashboard-header pagetitle">

            <h1>Sales Order</h1>

            <nav>

                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active">Sales Order</li>

                </ol>

            </nav>

        </div>

        @include('partials.alert.index')



        <!-- Premium Date Filter Card -->

        <div class="card p-3 mb-4 shadow-sm border-0"
            style="background: linear-gradient(145deg, #ffffff, #f8fafc); border-radius: 12px;">

            <form method="GET" action="{{ route('sales-order.index') }}" class="row g-2 align-items-end">

                <!-- Time Span Select -->

                <div class="col-12 col-lg">

                    <label for="time_span" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-clock-history me-1 text-info"></i> Time Span

                    </label>

                    <div class="input-group input-group-sm shadow-sm"
                        style="border-radius: 6px; overflow: hidden; flex-wrap: nowrap !important;">

                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-clock-history"></i></span>

                        <select name="time_span" id="time_span"
                            class="form-select form-select-sm border-start-0 ps-1 fw-semibold no-select2"
                            style="font-size: 0.8rem;">

                            <option value="today" {{ request('time_span', 'today') == 'today' ? 'selected' : '' }}>Today
                            </option>

                            <option value="yesterday" {{ request('time_span') == 'yesterday' ? 'selected' : '' }}>Yesterday
                            </option>

                            <option value="week" {{ request('time_span') == 'week' ? 'selected' : '' }}>This Week</option>

                            <option value="month" {{ request('time_span') == 'month' ? 'selected' : '' }}>This Month
                            </option>

                            <option value="custom" {{ request('time_span') == 'custom' ? 'selected' : '' }}>Custom</option>

                        </select>

                    </div>

                </div>



                <!-- From Date -->

                <div class="col-12 col-lg date-filter-group" style="display: none;">

                    <label for="from_date" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-calendar-event me-1 text-primary"></i> From Date

                    </label>

                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">

                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-calendar-event"></i></span>

                        <input type="date" name="from_date" id="from_date"
                            class="form-control form-control-sm border-start-0 ps-0 fw-medium" style="font-size: 0.8rem;"
                            value="{{ request('from_date', $defaultFrom) }}">

                    </div>

                </div>



                <!-- To Date -->

                <div class="col-12 col-lg date-filter-group" style="display: none;">

                    <label for="to_date" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-calendar-check me-1 text-success"></i> To Date

                    </label>

                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">

                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-calendar-check"></i></span>

                        <input type="date" name="to_date" id="to_date"
                            class="form-control form-control-sm border-start-0 ps-0 fw-medium" style="font-size: 0.8rem;"
                            value="{{ request('to_date', $defaultTo) }}">

                    </div>

                </div>



                <!-- Dealer Name -->

                <div class="col-12 col-lg">

                    <label for="filter_dealer_id" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-person-badge me-1 text-primary"></i> Dealer Name

                    </label>

                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">

                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-person-badge"></i></span>

                        <select name="dealer_id" id="filter_dealer_id"
                            class="form-select form-select-sm border-start-0 px-1 fw-medium filter-select2"
                            style="font-size: 0.8rem;">

                            <option value="">All Dealers</option>

                            @foreach ($dealers as $dealer)
                                <option value="{{ $dealer->id }}"
                                    {{ request('dealer_id') == $dealer->id ? 'selected' : '' }}>

                                    {{ $dealer->name }}

                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>



                <!-- Sales Order No -->

                <div class="col-12 col-lg">

                    <label for="sales_order_no" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-hash me-1 text-secondary"></i> Sales Order No

                    </label>

                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">

                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-hash"></i></span>

                        <select name="sales_order_no" id="sales_order_no"
                            class="form-select form-select-sm border-start-0 px-1 fw-medium filter-select2"
                            style="font-size: 0.8rem;">

                            <option value="">All Sales Order Nos</option>

                            @foreach ($salesOrders as $s)
                                <option value="{{ $s->sales_order_number }}" data-dealer="{{ $s->dealer_id }}"
                                    data-quoteno="{{ $s->quotation->quotation_no ?? '' }}"
                                    {{ request('sales_order_no') == $s->sales_order_number ? 'selected' : '' }}>

                                    {{ $s->sales_order_number }}

                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>



                <!-- Quote No -->

                <div class="col-12 col-lg">

                    <label for="quotation_no" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-file-text me-1 text-warning"></i> Quote No

                    </label>

                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">

                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-file-text"></i></span>

                        <select name="quotation_no" id="quotation_no"
                            class="form-select form-select-sm border-start-0 px-1 fw-medium filter-select2"
                            style="font-size: 0.8rem;">

                            <option value="">All Quote Nos</option>

                            @foreach ($salesOrders->unique('quotation_id') as $s)
                                @if (!empty($s->quotation))
                                    <option value="{{ $s->quotation->quotation_no }}" data-dealer="{{ $s->dealer_id }}"
                                        data-enqno="{{ $s->enquiry->enq_no ?? '' }}"
                                        {{ request('quotation_no') == $s->quotation->quotation_no ? 'selected' : '' }}>

                                        {{ $s->quotation->quotation_no }}

                                    </option>
                                @endif
                            @endforeach

                        </select>

                    </div>

                </div>



                <!-- Status -->

                <div class="col-12 col-lg">

                    <label for="status" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-info-circle me-1 text-info"></i> Status

                    </label>

                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">

                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-info-circle"></i></span>

                        <select name="status" id="status"
                            class="form-select form-select-sm border-start-0 ps-1 fw-semibold no-select2"
                            style="font-size: 0.8rem;">

                            <option value="">All Status</option>

                            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending

                            </option>

                            <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved

                            </option>

                            <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected

                            </option>

                            {{-- <option value="Converted" {{ request('status') == 'Converted' ? 'selected' : '' }}>Converted</option> --}}

                            <option value="Ready For Dispatch"
                                {{ request('status') == 'Ready For Dispatch' ? 'selected' : '' }}>Ready For Dispatch

                            </option>

                            {{-- <option value="Revised" {{ request('status') == 'Revised' ? 'selected' : '' }}>Revised</option> --}}

                        </select>

                    </div>

                </div>



                <!-- Buttons -->

                <div class="col-12 col-lg-auto d-flex align-items-end gap-1">

                    <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm d-flex align-items-center gap-1"
                        style="border-radius: 6px; height: 31px; font-weight: 600;">

                        <i class="bi bi-filter-right fs-6"></i> Filter

                    </button>

                    @if (request()->has('time_span') ||
                            request()->has('from_date') ||
                            request()->has('to_date') ||
                            request()->has('dealer_id') ||
                            request()->has('sales_order_no') ||
                            request()->has('quotation_no') ||
                            request()->has('status'))
                        <a href="{{ route('sales-order.index') }}"
                            class="btn btn-outline-danger btn-sm px-2 shadow-sm d-flex align-items-center gap-1"
                            style="border-radius: 6px; height: 31px; font-weight: 600;">

                            <i class="bi bi-arrow-clockwise" style="font-size: 1rem;"></i> Reset

                        </a>
                    @endif

                </div>

            </form>

        </div>



        <section class="section">

            <div class="row">

                <div class="col-lg-12">

                    <div class="border-0 shadow-sm card">

                        <div class="card-body">



                            {{-- Header Section --}}

                            <div class="pt-3 mb-4 d-flex justify-content-between align-items-center">

                                <h5 class="mb-0 card-title">

                                    <i class="bi bi-file-earmark-text me-2 fs-3 text-primary"></i>Sales Order List

                                </h5>

                                @can('Sales-Order-Create')
                                    <a class="px-4 shadow-sm btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#salesOrderModal">

                                        Add New Sales Order

                                    </a>
                                @endcan

                            </div>



                            {{-- LEFT --}}

                            <div class="gap-2 d-flex">

                                {{-- <input type="text" class="form-control" style="width:220px;" placeholder="Search...">



                            <button class="btn btn-outline-success btn-sm" onclick="exportTableToExcel()">

                                <i class="bi bi-file-earmark-excel"></i> Excel

                            </button>



                            <button class="btn btn-outline-dark btn-sm" onclick="printTable()">

                                <i class="bi bi-printer"></i> Print

                            </button> --}}

                            </div>



                            {{-- RIGHT --}}

                            {{-- <a class="px-4 shadow-sm btn btn-primary" href="{{ route('quotation.create') }}"> --}}

                            {{-- <i class="bi bi-plus-circle me-1"></i> --}}

                            {{-- Add New Quote

                            </a> --}}



                        </div>



                        {{-- Table --}}

                        <div class="table-responsive">

                            <table class="table text-center align-middle table-bordered" id="sales_order_table">

                                <thead class="bg-light">

                                    <tr>

                                        <th>#</th>

                                        <th>Sales Order No</th>

                                        <th>Sales Order Date</th>

                                        <th>Quotation No</th>

                                        <th>Dealer Name</th>

                                        <th>GST (₹)</th>

                                        <th>Total Amount (₹)</th>

                                        <th>Order Items</th>

                                        <th>Status</th>

                                        <th>Actions</th>

                                    </tr>

                                </thead>



                                <tbody>

                                    <!-- Loaded dynamically via Yajra AJAX -->

                                </tbody>



                            </table>

                        </div>



                    </div>

                </div>

            </div>

            </div>

        </section>

    </main>

    <!-- MODAL -->

    <div class="modal fade" id="dispatchModal" tabindex="-1" aria-hidden="true">



        <div class="modal-dialog modal-dialog-centered">



            <div class="modal-content border-0 shadow">



                <!-- HEADER -->

                <div class="modal-header" st>



                    <h5 class="modal-title">

                        Ready For Dispatch

                    </h5>



                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>



                </div>



                <form action="{{ route('dealer.packing-lists.store') }}" method="POST">



                    @csrf



                    <div class="modal-body">



                        <!-- HIDDEN ID -->

                        <input type="hidden" name="sales_id" id="sales_id">



                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Start Date <span class="text-danger">*</span>

                            </label>



                            <input type="date" name="statr_date" id="dispatch_start_date"
                                value="{{ date('Y-m-d') }}" class="form-control" required>

                        </div>



                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                End Date <span class="text-danger">*</span>

                            </label>



                            <input type="date" name="end_date" id="dispatch_end_date" value="{{ date('Y-m-d') }}"
                                class="form-control" required>

                        </div>







                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Remark

                            </label>



                            <textarea name="remark" class="form-control" rows="3"></textarea>

                        </div>



                    </div>



                    <div class="modal-footer">



                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                            Cancel

                        </button>



                        <button type="submit" class="btn btn-primary">

                            Submit

                        </button>



                    </div>



                </form>



            </div>



        </div>



    </div>

    <div class="modal fade" id="salesItemsModal" tabindex="-1">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">



                <div class="modal-header">

                    <h5 class="modal-title">Sales Order Items</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>



                <div class="modal-body">



                    <table class="table table-bordered">

                        <thead>

                            <tr>

                                <th>#</th>

                                <th>Type</th>

                                <th>Item / Kit</th>

                                <th>HSN</th>

                                <th>Qty</th>

                                <th>Unit</th>

                                <th>Rate</th>

                                <th>Taxable</th>

                                <th>GST %</th>

                                <th>Total</th>

                                <th>Remarks</th>

                            </tr>

                        </thead>

                        <tbody id="salesItemsBody">

                            {{-- Data will come here --}}

                        </tbody>

                    </table>



                </div>



            </div>

        </div>

    </div>



    <div class="modal fade" id="orderItemsModal" tabindex="-1">

        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

            <div class="modal-content">



                <div class="modal-header">

                    <h5 class="modal-title">🧾 Order Items</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>



                <div class="modal-body">

                    <div id="order-items-content" class="text-center py-4">

                        <div class="spinner-border text-primary"></div>

                    </div>

                </div>



            </div>

        </div>

    </div>

    <div class="modal fade" id="salesOrderModal" tabindex="-1">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">



                <div class="modal-header">

                    <h5 class="modal-title">Create Sales Order</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>



                <div class="modal-body">



                    {{-- DEALER --}}

                    <div class="mb-3">

                        <label class="form-label fw-bold">Select Dealer</label>

                        <select id="dealer_id" class="form-control select2">

                            <option value="">-- Select Dealer --</option>

                            @foreach ($dealers as $dealer)
                                <option value="{{ $dealer->id }}">

                                    {{ $dealer->name }}

                                </option>
                            @endforeach

                        </select>

                    </div>



                    {{-- QUOTATION --}}

                    <div class="mb-3">

                        <label class="form-label fw-bold">Select Quotation</label>

                        <select id="quotation_id" class="form-control select2">

                            <option value="">-- Select Quotation --</option>

                        </select>

                    </div>



                </div>



                <div class="modal-footer">

                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>



                    <button id="createSO" class="btn btn-primary">

                        Create Sales Order

                    </button>

                </div>



            </div>

        </div>

    </div>



    {{-- No Available Items / Error Modal --}}

    <div class="modal fade" id="noAvailableItemsModal" tabindex="-1" data-bs-backdrop="static"
        data-bs-keyboard="false">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0 shadow-lg">

                <div class="modal-header" id="modalHeader">

                    <h5 class="modal-title fw-bold" id="modalTitle">

                        <i class="bi bi-exclamation-triangle me-2"></i>No Items Available

                    </h5>

                </div>

                <div class="modal-body py-4 text-center">

                    <p class="mb-0" id="modalMessage">

                        <i class="bi bi-info-circle fs-5 me-2 text-info"></i>

                        All items from this Sales Order have already been added to BOMs.

                        <br><small class="text-secondary">No remaining items available for BOM creation.</small>

                    </p>

                </div>

                <div class="modal-footer border-top bg-light">

                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">

                        <i class="bi bi-check-circle me-1"></i> OK

                    </button>

                </div>

            </div>

        </div>

    </div>



    <!-- Change Status Modal -->

    <div class="modal fade" id="changeStatusModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0 shadow">

                <div class="modal-header bg-primary text-white">

                    <h5 class="modal-title">Select Status Type</h5>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>

                </div>

                <form action="{{ route('sales-order.change-status') }}" method="POST">

                    @csrf

                    <div class="modal-body">

                        <!-- HIDDEN SALES ORDER ID -->

                        <input type="hidden" name="sales_order_id" id="change_status_sales_id">



                        <div class="mb-3">

                            <label class="form-label fw-bold">Select Type <span class="text-danger">*</span></label>

                            <select name="status" class="form-select" required>

                                <option value="Completed">Completed</option>

                            </select>

                        </div>



                        <div class="mb-3">

                            <label class="form-label fw-bold">Date</label>

                            <input type="date" name="status_date" id="status_change_date"
                                value="{{ date('Y-m-d') }}" class="form-control">

                        </div>



                        <div class="mb-3">

                            <label class="form-label fw-bold">Remarks</label>

                            <textarea name="remarks" class="form-control" rows="3" placeholder="Enter remarks..."></textarea>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                        <button type="submit" class="btn btn-primary">Submit</button>

                    </div>

                </form>

            </div>

        </div>

    </div>
    <div class="modal fade" id="quotationWhatsappModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">

                <form id="sendQuotationWhatsappForm" method="POST" action="{{ route('sales-order.send_whatsapp') }}">

                    @csrf

                    <input type="hidden" id="quotation_id_whatsapp" name="dealer_sales_id">

                    <div class="modal-header">

                        <h5 class="modal-title">

                            <i class="bi bi-whatsapp text-success me-2"></i>

                            Send Sales Order via WhatsApp

                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Dealer Name

                                </label>

                                <input type="text" id="customer_name" class="form-control" readonly>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Mobile

                                </label>

                                <input type="text" id="mobile_no" class="form-control" readonly>

                            </div>

                            <div class="col-md-12 mb-3">

                                <label class="form-label">

                                    Sales Order PDF

                                </label>



                            </div>

                            <div class="col-md-12">

                                <label class="form-label">

                                    Message

                                </label>

                                <textarea id="whatsapp_message" name="message" rows="12" class="form-control"></textarea>

                            </div>

                            <div class="input-group">

                                <br>
                                <a id="pdf_preview_btn" href="#" target="_blank" class="btn btn-outline-danger">

                                    <i class="bi bi-file-earmark-pdf"></i>

                                    PDF Preview

                                </a>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                            <i class="bi bi-x-circle me-1"></i>

                            Cancel

                        </button>

                        <button type="submit" class="btn btn-success">

                            <i class="bi bi-send me-1"></i>

                            Send WhatsApp

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
@endsection



@push('scripts')
    <script>
        $(document).on(
            'click',
            '.whatsappQuotationBtn',
            function() {

                let id = $(this).data('id');

                $.ajax({

                    url: '/sales-order/' + id + '/whatsapp-details',

                    type: 'GET',
                    success: function(response) {

                        $('#quotation_id_whatsapp').val(response.id);

                        $('#customer_name')
                            .val(response.customer_name);

                        $('#mobile_no')
                            .val(response.mobile);

                        $('#whatsapp_message')
                            .val(response.message);

                        $('#pdf_url')
                            .val(response.pdf_url);

                        $('#pdf_preview_btn')
                            .attr('href', response.pdf_url);

                        const modal = new bootstrap.Modal(
                            document.getElementById('quotationWhatsappModal'), {
                                backdrop: 'static',
                                keyboard: false
                            }
                        );

                        modal.show();
                    }
                });
            }
        );
    </script>
    <script>
        $(document).ready(function() {

            function toggleDateFilters() {

                let span = $('#time_span').val();

                if (span === 'custom') {

                    $('.date-filter-group').show();

                } else {

                    $('.date-filter-group').hide();

                }

            }



            // Auto date setup

            $('#time_span').on('change', function() {

                let span = $(this).val();

                let today = new Date();

                let todayStr = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') +
                    '-' + String(today.getDate()).padStart(2, '0');



                if (span === 'today') {

                    $('#from_date').val(todayStr);

                    $('#to_date').val(todayStr);

                } else if (span === 'yesterday') {

                    let yesterday = new Date();

                    yesterday.setDate(yesterday.getDate() - 1);

                    let yesterdayStr = yesterday.getFullYear() + '-' + String(yesterday.getMonth() + 1)
                        .padStart(2, '0') + '-' + String(yesterday.getDate()).padStart(2, '0');

                    $('#from_date').val(yesterdayStr);

                    $('#to_date').val(yesterdayStr);

                } else if (span === 'week') {

                    let curr = new Date();

                    let first = curr.getDate() - curr.getDay() + (curr.getDay() === 0 ? -6 : 1);

                    let start = new Date(curr.setDate(first));

                    let startStr = start.getFullYear() + '-' + String(start.getMonth() + 1).padStart(2,
                        '0') + '-' + String(start.getDate()).padStart(2, '0');

                    $('#from_date').val(startStr);

                    $('#to_date').val(todayStr);

                } else if (span === 'month') {

                    let date = new Date();

                    let startStr = date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0') +
                        '-01';

                    $('#from_date').val(startStr);

                    $('#to_date').val(todayStr);

                } else if (span === 'custom') {

                    $('#from_date').val('');

                    $('#to_date').val('');

                }



                if (typeof toggleDateFilters === 'function') {

                    toggleDateFilters();

                }



                $('#from_date').trigger('change');

                $('#to_date').trigger('change');

            });



            // Apply visibility on page load

            toggleDateFilters();



            $('#from_date, #to_date').on('change', function() {

                if (document.activeElement === this) {

                    $('#time_span').val('custom');

                    toggleDateFilters();

                }

                if ($('#from_date').val()) {

                    $('#to_date').attr('min', $('#from_date').val());

                }

                if ($('#to_date').val()) {

                    $('#from_date').attr('max', $('#to_date').val());

                }

            });



            let allSONos = $('#sales_order_no option').clone();

            let allQuoteNos = $('#quotation_no option').clone();



            function filterDropdowns(source) {

                let dealerId = $('#filter_dealer_id').val();

                let salesOrderNo = $('#sales_order_no').val();

                let quoteNo = $('#quotation_no').val();



                if (source === 'dealer') {

                    // Re-populate Sales Order No

                    if ($('#sales_order_no').hasClass('select2-hidden-accessible')) {

                        $('#sales_order_no').select2('destroy');

                    }

                    $('#sales_order_no').empty();

                    allSONos.each(function() {

                        if (!dealerId || $(this).attr('data-dealer') == dealerId || $(this).val() === '') {

                            $('#sales_order_no').append($(this).clone());

                        }

                    });

                    if (salesOrderNo && $('#sales_order_no option[value="' + salesOrderNo + '"]').length) {

                        $('#sales_order_no').val(salesOrderNo);

                    } else {

                        $('#sales_order_no').val('');

                    }

                    if (typeof $.fn.select2 !== 'undefined') {

                        $('#sales_order_no').select2({

                            width: '100%'

                        });

                    }



                    // Re-populate Quote No

                    if ($('#quotation_no').hasClass('select2-hidden-accessible')) {

                        $('#quotation_no').select2('destroy');

                    }

                    $('#quotation_no').empty();

                    allQuoteNos.each(function() {

                        if (!dealerId || $(this).attr('data-dealer') == dealerId || $(this).val() === '') {

                            $('#quotation_no').append($(this).clone());

                        }

                    });

                    if (quoteNo && $('#quotation_no option[value="' + quoteNo + '"]').length) {

                        $('#quotation_no').val(quoteNo);

                    } else {

                        $('#quotation_no').val('');

                    }

                    if (typeof $.fn.select2 !== 'undefined') {

                        $('#quotation_no').select2({

                            width: '100%'

                        });

                    }

                } else if (source === 'sales_order_no') {

                    // Filter Quote No based on dealerId and salesOrderNo

                    if ($('#quotation_no').hasClass('select2-hidden-accessible')) {

                        $('#quotation_no').select2('destroy');

                    }

                    $('#quotation_no').empty();



                    let targetQuoteNo = '';

                    if (salesOrderNo) {

                        allSONos.each(function() {

                            if ($(this).val() == salesOrderNo) {

                                targetQuoteNo = $(this).attr('data-quoteno');

                            }

                        });

                    }



                    allQuoteNos.each(function() {

                        let matchDealer = !dealerId || $(this).attr('data-dealer') == dealerId;

                        let matchQuoteNo = !salesOrderNo || $(this).val() == targetQuoteNo;

                        if ((matchDealer && matchQuoteNo) || $(this).val() === '') {

                            $('#quotation_no').append($(this).clone());

                        }

                    });

                    if (quoteNo && $('#quotation_no option[value="' + quoteNo + '"]').length) {

                        $('#quotation_no').val(quoteNo);

                    } else {

                        $('#quotation_no').val('');

                    }

                    if (typeof $.fn.select2 !== 'undefined') {

                        $('#quotation_no').select2({

                            width: '100%'

                        });

                    }

                } else if (source === 'quote_no') {

                    // Filter Sales Order No based on dealerId and quoteNo

                    if ($('#sales_order_no').hasClass('select2-hidden-accessible')) {

                        $('#sales_order_no').select2('destroy');

                    }

                    $('#sales_order_no').empty();



                    allSONos.each(function() {

                        let matchDealer = !dealerId || $(this).attr('data-dealer') == dealerId;

                        let matchQuoteNo = !quoteNo || $(this).attr('data-quoteno') == quoteNo;

                        if ((matchDealer && matchQuoteNo) || $(this).val() === '') {

                            $('#sales_order_no').append($(this).clone());

                        }

                    });

                    if (salesOrderNo && $('#sales_order_no option[value="' + salesOrderNo + '"]').length) {

                        $('#sales_order_no').val(salesOrderNo);

                    } else {

                        $('#sales_order_no').val('');

                    }

                    if (typeof $.fn.select2 !== 'undefined') {

                        $('#sales_order_no').select2({

                            width: '100%'

                        });

                    }

                }

            }



            $('#filter_dealer_id').on('change', function() {

                if ($(this).val()) {

                    $('#time_span').val('custom');

                    $('#from_date').val('').trigger('change');

                    $('#to_date').val('').trigger('change');

                }

                filterDropdowns('dealer');

            });



            $('#sales_order_no').on('change', function() {

                if ($(this).val()) {

                    $('#time_span').val('custom');

                    $('#from_date').val('').trigger('change');

                    $('#to_date').val('').trigger('change');

                }

                filterDropdowns('sales_order_no');

            });



            $('#quotation_no').on('change', function() {

                if ($(this).val()) {

                    $('#time_span').val('custom');

                    $('#from_date').val('').trigger('change');

                    $('#to_date').val('').trigger('change');

                }

                filterDropdowns('quote_no');

            });



            if (typeof $.fn.select2 !== 'undefined') {

                $('.filter-select2').select2({

                    width: '100%'

                });



                // Initialize Select2 for Modal dropdowns

                $('#salesOrderModal .select2').select2({

                    dropdownParent: $('#salesOrderModal'),

                    width: '100%'

                });

            }



            if ($('#filter_dealer_id').val()) {

                filterDropdowns('dealer');

            }

            if ($('#sales_order_no').val()) {

                filterDropdowns('sales_order_no');

            }

            if ($('#quotation_no').val()) {

                filterDropdowns('quote_no');

            }



            let isMobile = window.matchMedia("(max-width: 768px)").matches;



            let options = {

                processing: true,

                serverSide: true,

                destroy: true,

                ajax: {

                    url: "{{ route('sales-order.index') }}",

                    data: function(d) {

                        d.time_span = "{{ request('time_span', 'today') }}";

                        d.from_date = "{{ request('from_date') }}";

                        d.to_date = "{{ request('to_date') }}";

                        d.dealer_id = "{{ request('dealer_id') }}";

                        d.sales_order_no = "{{ request('sales_order_no') }}";

                        d.quotation_no = "{{ request('quotation_no') }}";

                        d.status = "{{ request('status') }}";

                    }

                },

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

                columns: [{

                        data: 'DT_RowIndex',

                        name: 'DT_RowIndex',

                        orderable: false,

                        searchable: false

                    },

                    {

                        data: 'sales_order_number',

                        name: 'sales_order_number'

                    },

                    {

                        data: 'sales_order_date',

                        name: 'sales_order_date'

                    },

                    {

                        data: 'quotation_no',

                        name: 'quotation_no'

                    },

                    {

                        data: 'dealer_name',

                        name: 'dealer_name'

                    },

                    {

                        data: 'gst_tax_amount',

                        name: 'gst_tax_amount'

                    },

                    {

                        data: 'grand_total_amount',

                        name: 'grand_total_amount'

                    },

                    {

                        data: 'order_items',

                        name: 'order_items',

                        orderable: false,

                        searchable: false,

                        class: 'text-center'

                    },

                    {

                        data: 'status',

                        name: 'status',

                        orderable: false,

                        searchable: false,

                        class: 'text-center'

                    },

                    {

                        data: 'action',

                        name: 'action',

                        orderable: false,

                        searchable: false

                    }

                ],

                layout: {

                    topStart: {

                        buttons: [{

                                extend: "pageLength",

                            },

                            {

                                extend: "excel",

                                text: '<i class="bi bi-file-earmark-excel"></i> Excel',

                                className: "btn btn-success btn-sm",

                                title: "Sales Orders Details",

                                exportOptions: {

                                    columns: [0, 1, 2, 3, 4, 5, 6],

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



            // Initialize DataTable

            $('#sales_order_table').DataTable(options);



            // Robust fix: move dropdown to body to avoid ANY clipping by table containers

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

    <script>
        function showsalesitem(salesId) {



            $('#order-items-content').html(

                '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>'

            );



            $('#orderItemsModal').modal('show');



            $.ajax({

                url: `/sales-order-items/${salesId}`, // ✅ FIXED

                type: "GET",

                success: function(response) {

                    $('#order-items-content').html(response);

                },

                error: function() {

                    $('#order-items-content').html(

                        '<p class="text-danger text-center">Failed to load order items</p>'

                    );

                }

            });

        }
    </script>

    <script>
        $('#dealer_id').on('change', function() {

            let dealerId = $(this).val();



            fetch(`/get-quotations/${dealerId}`)

                .then(res => res.json())

                .then(data => {

                    let quotationSelect = $('#quotation_id');

                    quotationSelect.html('<option value="">-- Select Quotation --</option>');



                    data.forEach(q => {

                        quotationSelect.append(`<option value="${q.id}">${q.quotation_no}</option>`);

                    });



                    // Trigger change for Select2 update

                    quotationSelect.trigger('change');

                });

        });
    </script>

    <script>
        document.getElementById('createSO').addEventListener('click', function() {



            let quotationId = document.getElementById('quotation_id').value;



            if (!quotationId) {

                alert('Please select quotation');

                return;

            }



            window.location.href = `/sales-order/direct/create/${quotationId}`;

        });
    </script>

    <script>
        // Apply date constraints for Ready For Dispatch modal

        function applyDispatchDateConstraints() {

            let startDate = $('#dispatch_start_date').val();

            let endDate = $('#dispatch_end_date').val();



            if (startDate) {

                $('#dispatch_end_date').attr('min', startDate);

            } else {

                $('#dispatch_end_date').removeAttr('min');

            }



            if (endDate) {

                $('#dispatch_start_date').attr('max', endDate);

            } else {

                $('#dispatch_start_date').removeAttr('max');

            }

        }



        $('#dispatch_start_date').on('change', function() {

            let startDate = $(this).val();

            let endDate = $('#dispatch_end_date').val();

            if (startDate && endDate && startDate > endDate) {

                alert('Start Date cannot be after End Date.');

                $(this).val(endDate);

            }

            applyDispatchDateConstraints();

        });



        $('#dispatch_end_date').on('change', function() {

            let startDate = $('#dispatch_start_date').val();

            let endDate = $(this).val();

            if (startDate && endDate && endDate < startDate) {

                alert('End Date cannot be before Start Date.');

                $(this).val(startDate);

            }

            applyDispatchDateConstraints();

        });



        $(document).on('click', '.ready-dispatch-btn', function() {

            let salesId = $(this).data('id');

            $('#sales_id').val(salesId);



            // Set default date as today

            let now = new Date();

            let today = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now
                .getDate()).padStart(2, '0');

            $('#dispatch_start_date').val(today);

            $('#dispatch_end_date').val(today);



            applyDispatchDateConstraints();

        });



        $(document).on('click', '.change-status-btn', function() {

            let salesId = $(this).data('id');

            $('#change_status_sales_id').val(salesId);



            // Set default date as today

            let now = new Date();

            let today = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now
                .getDate()).padStart(2, '0');

            $('#status_change_date').val(today);

        });
    </script>
@endpush
