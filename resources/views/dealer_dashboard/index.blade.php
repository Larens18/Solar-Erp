@extends('layouts.main')
@section('title', 'Dealer Dashboard')

@section('content')
    <style>
        /* Modern SaaS Color Palette */
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --surface: #ffffff;
            --background: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --kanban-bg: #f1f5f9;
            --success: #10b981;
        }

        /* Base Setup */
        #main.saas-dashboard {
            background-color: var(--background);
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        /* Typography */
        .text-main {
            color: var(--text-main);
        }

        .text-muted-custom {
            color: var(--text-muted);
        }

        .text-primary-custom {
            color: var(--primary);
        }

        /* SaaS Shadows & Hover Effects */
        .saas-card {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            transition: all 0.2s ease-in-out;
        }

        .saas-card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            border-color: #cbd5e1;
        }

        /* Buttons */
        .btn-primary-saas {
            background-color: var(--primary);
            color: white;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            padding: 0.5rem 1.25rem;
            transition: all 0.2s;
            box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);
        }

        .btn-primary-saas:hover {
            background-color: var(--primary-hover);
            color: white;
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.3);
        }

        /* Segmented Control Tabs */
        .saas-tabs-container {
            background-color: var(--border-color);
            padding: 4px;
            border-radius: 10px;
            display: inline-flex;
            width: 100%;
            overflow-x: auto;
        }

        .saas-tabs-container .nav-link {
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.875rem;
            border-radius: 8px;
            padding: 0.6rem 1.5rem;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .saas-tabs-container .nav-link:hover {
            color: var(--text-main);
        }

        .saas-tabs-container .nav-link.active {
            background-color: var(--surface);
            color: var(--primary);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        /* Kanban Board Styles */
        .kanban-board {
            display: flex;
            gap: 1.5rem;
            overflow-x: auto;
            padding-bottom: 1rem;
        }

        .kanban-column {
            background-color: var(--kanban-bg);
            border-radius: 12px;
            min-width: 340px;
            width: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid var(--border-color);
        }

        .kanban-header {
            padding: 1.25rem 1rem 0.75rem 1rem;
            border-bottom: 2px solid transparent;
        }

        .kanban-header.new-enquiry {
            border-bottom-color: var(--primary);
        }

        .kanban-header.quoted {
            border-bottom-color: #f59e0b;
        }

        .kanban-header.won {
            border-bottom-color: var(--success);
        }

        .kanban-body {
            padding: 0.75rem;
            flex-grow: 1;
            /* Pushes the footer to the bottom */
        }

        /* Kanban Footer for View All */
        .kanban-footer {
            padding: 1rem;
            text-align: center;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            margin-top: auto;
            background-color: rgba(255, 255, 255, 0.4);
            border-radius: 0 0 12px 12px;
            transition: background-color 0.2s;
        }

        .kanban-footer:hover {
            background-color: rgba(255, 255, 255, 0.8);
        }

        .kanban-footer a {
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            transition: gap 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .kanban-footer a:hover {
            gap: 8px;
            /* Slight arrow animation on hover */
        }

        /* Kanban Items */
        .kanban-item {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 1.25rem;
            margin-bottom: 0.75rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
            cursor: grab;
        }

        .kanban-item:hover {
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            border-color: #cbd5e1;
        }

        .status-badge {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.35em 0.8em;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .bg-soft-primary {
            background-color: #dbeafe;
            color: #1e40af;
        }

        /* Stats Gradients */
        .stat-icon-wrapper {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .bg-icon-blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .bg-icon-green {
            background: #ecfdf5;
            color: #10b981;
        }

        .bg-icon-purple {
            background: #f3e8ff;
            color: #9333ea;
        }

        .bg-icon-orange {
            background: #fffbeb;
            color: #f59e0b;
        }

        .bg-icon-teal {
            background: #f0fdfa;
            color: #0d9488;
        }

        .bg-icon-indigo {
            background: #e0e7ff;
            color: #4f46e5;
        }

        .bg-icon-pink {
            background: #fdf2f8;
            color: #db2777;
        }

        /* Base Setup */
        #main.saas-dashboard {
            background-color: var(--background);
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            padding-bottom: 50px !important;
            /* Prevents fixed footer from overlapping content */
        }
    </style>

    <main id="main" class="main saas-dashboard px-4 py-4">

        @include('partials.alert.index')

        <!-- Header Section -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <h2 class="fw-bolder text-main mb-1 tracking-tight">Dealer Dashboard</h2>
                <div class="text-muted-custom fw-medium" style="font-size: 0.9rem;">
                    {{ $company_setting->name ?? '' }} <span class="mx-2">•</span> {{ now()->format('l, d M Y') }}
                </div>
            </div>
        </div>

        <!-- Premium Date Filter Card -->
        <div class="saas-card p-4 mb-4 shadow-sm" style="background: linear-gradient(145deg, #ffffff, #f8fafc);">
            <form method="GET" action="{{ route('dealer.dashboard.dealer') }}" class="row g-3 align-items-end">
                <!-- Time Span Select -->
                <div class="col-12 col-md-3">
                    <label for="time_span" class="form-label fw-bold text-main"
                        style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="bi bi-clock-history me-1 text-info"></i> Time Span
                    </label>
                    <div class="input-group shadow-sm"
                        style="border-radius: 8px; overflow: hidden; flex-wrap: nowrap !important;">
                        <span class="input-group-text bg-white border-end-0 text-muted-custom"
                            style="border-color: var(--border-color);"><i class="bi bi-clock-history"></i></span>
                        <select name="time_span" id="time_span" class="form-select border-start-0 ps-1 fw-semibold no-select2"
                            style="border-color: var(--border-color); color: var(--text-main); font-size: 0.9rem; flex: 1; min-width: 0;">
                            <option value="today" {{ (isset($time_span) && $time_span == 'today') ? 'selected' : '' }}>Today
                            </option>
                            <option value="week" {{ (isset($time_span) && $time_span == 'week') ? 'selected' : '' }}>This Week
                            </option>
                            <option value="month" {{ (isset($time_span) && $time_span == 'month') ? 'selected' : '' }}>This
                                Month</option>
                            <option value="custom" {{ (isset($time_span) && $time_span == 'custom') ? 'selected' : '' }}>
                                Custom</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <label for="from_date" class="form-label fw-bold text-main"
                        style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="bi bi-calendar-event me-1 text-primary"></i> From Date
                    </label>
                    <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <span class="input-group-text bg-white border-end-0 text-muted-custom"
                            style="border-color: var(--border-color);"><i class="bi bi-calendar-event"></i></span>
                        <input type="date" name="from_date" id="from_date"
                            class="form-control border-start-0 ps-0 fw-medium"
                            style="border-color: var(--border-color); color: var(--text-main); font-size: 0.9rem;"
                            value="{{ $from_date ?? '' }}">
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <label for="to_date" class="form-label fw-bold text-main"
                        style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="bi bi-calendar-check me-1 text-success"></i> To Date
                    </label>
                    <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <span class="input-group-text bg-white border-end-0 text-muted-custom"
                            style="border-color: var(--border-color);"><i class="bi bi-calendar-check"></i></span>
                        <input type="date" name="to_date" id="to_date" class="form-control border-start-0 ps-0 fw-medium"
                            style="border-color: var(--border-color); color: var(--text-main); font-size: 0.9rem;"
                            value="{{ $to_date ?? '' }}">
                    </div>
                </div>

                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit"
                        class="btn btn-primary-saas flex-grow-1 py-2 shadow-sm d-flex align-items-center justify-content-center gap-2"
                        style="border-radius: 8px; height: 38px;">
                        <i class="bi bi-filter-right fs-5"></i> Apply Filter
                    </button>
                    @if(request()->has('time_span') || request()->has('from_date') || request()->has('to_date'))
                        <a href="{{ route('dealer.dashboard.dealer') }}"
                            class="btn btn-outline-danger py-2 px-3 shadow-sm d-flex align-items-center justify-content-center gap-1"
                            style="border-radius: 8px; height: 38px; font-weight: 600; transition: all 0.2s;">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Summary Statistics Cards -->
        <div class="row g-4 mb-4">
            <!-- Stat 1 -->
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('enquiry.index', ['time_span' => $time_span ?? 'today', 'from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}">
                    <div class="saas-card saas-card-hover h-100 p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted-custom fw-semibold mb-1"
                                    style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Total
                                    Enquiries</p>
                                <h2 class="fw-bolder text-main mb-0">{{ $total_enquiries }}</h2>
                            </div>
                            <div class="stat-icon-wrapper bg-icon-blue">
                                <i class="bi bi-inbox"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Stat 2 -->
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('quotation.index', ['time_span' => $time_span ?? 'today', 'from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}">
                    <div class="saas-card saas-card-hover h-100 p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted-custom fw-semibold mb-1"
                                    style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Total
                                    Quotations</p>
                                <h2 class="fw-bolder text-main mb-0">{{ $total_quotations }}</h2>
                            </div>
                            <div class="stat-icon-wrapper bg-icon-orange">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Stat 3 -->
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('sales-order.index', ['time_span' => $time_span ?? 'today', 'from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}">
                    <div class="saas-card saas-card-hover h-100 p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted-custom fw-semibold mb-1"
                                    style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Total
                                    Sales
                                    Orders</p>
                                <h2 class="fw-bolder text-main mb-0">{{ $total_sales_order }}</h2>
                            </div>
                            <div class="stat-icon-wrapper bg-icon-purple">
                                <i class="bi bi-cart-check"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Stat 4 -->
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('dealer.sales-payment.index', ['time_span' => $time_span ?? 'today', 'from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}">
                    <div class="saas-card saas-card-hover h-100 p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted-custom fw-semibold mb-1"
                                    style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Payment
                                    Collected</p>
                                <h2 class="fw-bolder text-main mb-0">₹{{ number_format($payment_collected ?? 0, 2) }}</h2>
                            </div>
                            <div class="stat-icon-wrapper bg-icon-green">
                                <i class="bi bi-currency-rupee"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Additional Statistics Cards -->
        <div class="row g-4 mb-4">
            <!-- Stat 5 -->
            {{-- <div class="col-sm-6 col-xl-4">
                <a href="{{ route('item-store.index') }}">
                    <div class="saas-card saas-card-hover h-100 p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted-custom fw-semibold mb-1"
                                    style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Total Stock</p>
                                <h2 class="fw-bolder text-main mb-0">{{ $total_stock ?? 0 }}</h2>
                            </div>
                            <div class="stat-icon-wrapper bg-icon-teal">
                                <i class="bi bi-boxes"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div> --}}
            <!-- Stat 6 -->
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('dispatch.index', ['time_span' => $time_span ?? 'today', 'from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}">
                    <div class="saas-card saas-card-hover h-100 p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted-custom fw-semibold mb-1"
                                    style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Total Dispatch</p>
                                <h2 class="fw-bolder text-main mb-0">{{ $total_dispatch ?? 0 }}</h2>
                            </div>
                            <div class="stat-icon-wrapper bg-icon-indigo">
                                <i class="bi bi-truck"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Stat 7 -->
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('dealer.bom.index', ['time_span' => $time_span ?? 'today', 'from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}">
                    <div class="saas-card saas-card-hover h-100 p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted-custom fw-semibold mb-1"
                                    style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Total BOMs</p>
                                <h2 class="fw-bolder text-main mb-0">{{ $total_boms ?? 0 }}</h2>
                            </div>
                            <div class="stat-icon-wrapper bg-icon-pink">
                                <i class="bi bi-journal-text"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="mb-4">
            <div class="saas-tabs-container">
                <ul class="nav nav-pills flex-nowrap w-100" id="dashboardTabs" role="tablist">
                    <li class="nav-item flex-fill text-center" role="presentation">
                        <button class="nav-link w-100 active" id="enquiry-tab" data-bs-toggle="tab"
                            data-bs-target="#enquiry" type="button" role="tab">Enquiry</button>
                    </li>
                    <li class="nav-item flex-fill text-center" role="presentation">
                        <button class="nav-link w-100" id="quotation-tab" data-bs-toggle="tab" data-bs-target="#quotation"
                            type="button" role="tab">Quotation</button>
                    </li>
                    <li class="nav-item flex-fill text-center" role="presentation">
                        <button class="nav-link w-100" id="sales-order-tab" data-bs-toggle="tab"
                            data-bs-target="#sales-order" type="button" role="tab">Sales Order</button>
                    </li>
                    <li class="nav-item flex-fill text-center" role="presentation">
                        <button class="nav-link w-100" id="bom-tab" data-bs-toggle="tab" data-bs-target="#bom"
                            type="button" role="tab">BOM</button>
                    </li>
                    <li class="nav-item flex-fill text-center" role="presentation">
                        <button class="nav-link w-100" id="dispatch-tab" data-bs-toggle="tab" data-bs-target="#dispatch"
                            type="button" role="tab">Dispatch</button>
                    </li>
                    <li class="nav-item flex-fill text-center" role="presentation">
                        <button class="nav-link w-100" id="payments-tab" data-bs-toggle="tab" data-bs-target="#payments"
                            type="button" role="tab">Payments</button>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Tab Content (Kanban Board) -->
        <div class="tab-content" id="dashboardTabsContent">
            <div class="tab-pane fade show active" id="enquiry" role="tabpanel" aria-labelledby="enquiry-tab">

                <div class="kanban-board">

                    <!-- Column 1: NEW ENQUIRY -->
                    <div class="kanban-column">
                        <div class="kanban-header new-enquiry d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold text-main mb-0">New Enquiry</h6>
                            <span
                                class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">{{ $enquiries_new_count }}</span>
                        </div>

                        <div class="kanban-body">
                            @foreach ($enquiries_new as $enquiry)
                                <!-- Card Item -->
                                <div class="kanban-item">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="text-primary-custom fw-bold mb-0" style="font-size: 0.95rem;">
                                            {{ $enquiry->enq_no }}
                                        </h6>
                                        <span class="badge bg-soft-primary status-badge">{{ $enquiry->status }}</span>
                                    </div>
                                    <div class="text-muted-custom fw-medium mb-3" style="font-size: 0.8rem;">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($enquiry->enq_date)->format('d M Y') }}
                                    </div>

                                    <div class="p-2 rounded bg-light mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-muted-custom" style="font-size: 0.8rem;">Dealer</span>
                                            <span class="text-main fw-semibold"
                                                style="font-size: 0.85rem;">{{ $enquiry->dealer->name ?? 'N/A' }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted-custom" style="font-size: 0.8rem;">Amount</span>
                                            <span class="text-main fw-bold"
                                                style="font-size: 0.85rem;">₹{{ number_format($enquiry->grand_total_amount, 2) }}</span>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                        <a href="{{ route('enquiry.follow_up', $enquiry->id) }}"
                                            class="text-primary-custom text-decoration-none fw-semibold"
                                            style="font-size: 0.8rem;">
                                            <i class="bi bi-reply-all me-1"></i> Follow up
                                        </a>
                                        <a href="{{ route('enquiry.show', $enquiry->id) }}"
                                            class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold"
                                            style="font-size: 0.75rem;">
                                            Details
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- VIEW ALL FOOTER -->
                        <div class="kanban-footer">
                            <a href="{{ route('enquiry.index', ['from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}"
                                class="text-primary-custom text-decoration-none fw-bold text-uppercase">
                                View All <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Column 2: QUOTED -->
                    {{-- @if($enquiries_quoted->count() > 0) --}}
                    <div class="kanban-column">
                        <div class="kanban-header quoted d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold text-main mb-0">Quoted</h6>
                            <span
                                class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">{{ $enquiries_quoted_count }}</span>
                        </div>
                        {{-- @endif --}}

                        <div class="kanban-body">
                            @foreach ($enquiries_quoted as $enquiry)
                                <!-- Card Item -->
                                <div class="kanban-item">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="text-primary-custom fw-bold mb-0" style="font-size: 0.95rem;">
                                            {{ $enquiry->enq_no }}
                                        </h6>
                                        <span class="badge bg-soft-primary status-badge"
                                            style="background:#fef3c7; color:#b45309;">{{ $enquiry->status }}</span>
                                    </div>
                                    <div class="text-muted-custom fw-medium mb-3" style="font-size: 0.8rem;">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($enquiry->enq_date)->format('d M Y') }}
                                    </div>

                                    <div class="p-2 rounded bg-light mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-muted-custom" style="font-size: 0.8rem;">Dealer</span>
                                            <span class="text-main fw-semibold"
                                                style="font-size: 0.85rem;">{{ $enquiry->dealer->name ?? 'N/A' }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted-custom" style="font-size: 0.8rem;">Amount</span>
                                            <span class="text-main fw-bold"
                                                style="font-size: 0.85rem;">₹{{ number_format($enquiry->grand_total_amount, 2) }}</span>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                        <a href="{{ route('enquiry.follow_up', $enquiry->id) }}"
                                            class="text-primary-custom text-decoration-none fw-semibold"
                                            style="font-size: 0.8rem;">
                                            <i class="bi bi-reply-all me-1"></i> Follow up
                                        </a>
                                        <a href="{{ route('enquiry.show', $enquiry->id) }}"
                                            class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold"
                                            style="font-size: 0.75rem;">
                                            Details
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- VIEW ALL FOOTER -->
                        <div class="kanban-footer">
                            <a href="{{ route('enquiry.index', ['from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}"
                                class="text-primary-custom text-decoration-none fw-bold text-uppercase">
                                View All <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Column 3: WON -->
                    <div class="kanban-column">
                        <div class="kanban-header won d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold text-main mb-0">Won</h6>
                            <span
                                class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">{{ $enquiries_won_count }}</span>
                        </div>

                        <div class="kanban-body">
                            @foreach ($enquiries_won as $enquiry)
                                <!-- Card Item -->
                                <div class="kanban-item">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="text-primary-custom fw-bold mb-0" style="font-size: 0.95rem;">
                                            {{ $enquiry->enq_no }}
                                        </h6>
                                        <span class="badge status-badge"
                                            style="background:#d1fae5; color:#047857;">{{ $enquiry->status }}</span>
                                    </div>
                                    <div class="text-muted-custom fw-medium mb-3" style="font-size: 0.8rem;">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($enquiry->enq_date)->format('d M Y') }}
                                    </div>

                                    <div class="p-2 rounded bg-light mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-muted-custom" style="font-size: 0.8rem;">Dealer</span>
                                            <span class="text-main fw-semibold"
                                                style="font-size: 0.85rem;">{{ $enquiry->dealer->name ?? 'N/A' }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted-custom" style="font-size: 0.8rem;">Amount</span>
                                            <span class="text-main fw-bold"
                                                style="font-size: 0.85rem;">₹{{ number_format($enquiry->grand_total_amount, 2) }}</span>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                        <span class="text-success fw-semibold" style="font-size: 0.8rem;">
                                            <i class="bi bi-check-circle me-1"></i> Finalize
                                        </span>
                                        <a href="{{ route('enquiry.show', $enquiry->id) }}"
                                            class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold"
                                            style="font-size: 0.75rem;">
                                            Details
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- VIEW ALL FOOTER -->
                        <div class="kanban-footer">
                            <a href="{{ route('enquiry.index', ['from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}"
                                class="text-primary-custom text-decoration-none fw-bold text-uppercase">
                                View All <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Empty Tab Panes mapped for Bootstrap -->
            <div class="tab-pane fade" id="quotation" role="tabpanel" aria-labelledby="quotation-tab">

                <div class="kanban-board">

                    <!-- PENDING QUOTATION -->
                    <div class="kanban-column">

                        <div class="kanban-header quoted d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold text-main mb-0">Pending Quotation</h6>
                            <span class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">
                                {{ $quotations_pending_count }}
                            </span>
                        </div>

                        <div class="kanban-body">

                            @foreach ($quotations_pending as $quotation)
                                <!-- CARD -->
                                <div class="kanban-item">

                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="text-primary-custom fw-bold mb-0">
                                            {{ $quotation->quotation_no }}
                                        </h6>

                                        <span class="badge status-badge" style="background:#fef3c7; color:#b45309;">
                                            {{ $quotation->status }}
                                        </span>
                                    </div>

                                    <div class="text-muted-custom fw-medium mb-3" style="font-size:0.8rem;">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($quotation->quotation_date)->format('d M Y') }}
                                    </div>

                                    <div class="p-2 rounded bg-light mb-3">

                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-muted-custom" style="font-size:0.8rem;">Dealer</span>

                                            <span class="text-main fw-semibold" style="font-size:0.85rem;">
                                                {{ $quotation->dealer->name ?? 'N/A' }}
                                            </span>
                                        </div>

                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted-custom" style="font-size:0.8rem;">Amount</span>

                                            <span class="text-main fw-bold" style="font-size:0.85rem;">
                                                ₹{{ number_format($quotation->grand_total_amount, 2) }}
                                            </span>
                                        </div>

                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">

                                        <a href="{{ route('quotation.revise', $quotation->id) }}"
                                            class="text-warning text-decoration-none fw-semibold" style="font-size:0.8rem;">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Revise
                                        </a>

                                        <a href="{{ route('quotation.show', $quotation->id) }}"
                                            class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold"
                                            style="font-size:0.75rem;">
                                            Details
                                        </a>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                        <div class="kanban-footer">
                            <a href="{{ route('quotation.index', ['from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}"
                                class="text-primary-custom text-decoration-none fw-bold text-uppercase">
                                View All <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                    </div>

                    <!-- APPROVED QUOTATION -->
                    <div class="kanban-column">

                        <div class="kanban-header won d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold text-main mb-0">Won</h6>

                            <span class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">
                                {{ $quotations_approved_count }}
                            </span>
                        </div>

                        <div class="kanban-body">

                            @foreach ($quotations_approved as $quotation)
                                <div class="kanban-item">

                                    <div class="d-flex justify-content-between align-items-start mb-2">

                                        <h6 class="text-primary-custom fw-bold mb-0">
                                            {{ $quotation->quotation_no }}
                                        </h6>

                                        <span class="badge status-badge" style="background:#d1fae5; color:#047857;">
                                            Won
                                        </span>

                                    </div>

                                    <div class="text-muted-custom fw-medium mb-3" style="font-size:0.8rem;">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($quotation->quotation_date)->format('d M Y') }}
                                    </div>

                                    <div class="p-2 rounded bg-light mb-3">

                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-muted-custom" style="font-size:0.8rem;">Dealer</span>

                                            <span class="text-main fw-semibold" style="font-size:0.85rem;">
                                                {{ $quotation->dealer->name ?? 'N/A' }}
                                            </span>
                                        </div>

                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted-custom" style="font-size:0.8rem;">Amount</span>

                                            <span class="text-main fw-bold" style="font-size:0.85rem;">
                                                ₹{{ number_format($quotation->grand_total_amount, 2) }}
                                            </span>
                                        </div>

                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">

                                        <span class="text-success fw-semibold" style="font-size:0.8rem;">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Won
                                        </span>

                                        <a href="{{ route('quotation.show', $quotation->id) }}"
                                            class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold"
                                            style="font-size:0.75rem;">
                                            Details
                                        </a>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                        <div class="kanban-footer">
                            <a href="{{ route('quotation.index', ['from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}"
                                class="text-primary-custom text-decoration-none fw-bold text-uppercase">
                                View All <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                    </div>

                    <!-- REJECTED -->
                    <div class="kanban-column">

                        <div class="kanban-header d-flex justify-content-between align-items-center"
                            style="border-bottom-color:#ef4444;">

                            <h6 class="fw-bold text-main mb-0">
                                Rejected
                            </h6>

                            <span class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">
                                {{ $quotations_rejected_count }}
                            </span>

                        </div>

                        <div class="kanban-body">

                            @foreach ($quotations_rejected as $quotation)
                                <div class="kanban-item">

                                    <div class="d-flex justify-content-between align-items-start mb-2">

                                        <h6 class="text-primary-custom fw-bold mb-0">
                                            {{ $quotation->quotation_no }}
                                        </h6>

                                        <span class="badge status-badge" style="background:#fee2e2; color:#b91c1c;">
                                            {{ $quotation->status }}
                                        </span>

                                    </div>

                                    <div class="text-muted-custom fw-medium mb-3" style="font-size:0.8rem;">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($quotation->quotation_date)->format('d M Y') }}
                                    </div>

                                    <div class="p-2 rounded bg-light mb-3">

                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-muted-custom" style="font-size:0.8rem;">Dealer</span>

                                            <span class="text-main fw-semibold" style="font-size:0.85rem;">
                                                {{ $quotation->dealer->name ?? 'N/A' }}
                                            </span>
                                        </div>

                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted-custom" style="font-size:0.8rem;">Amount</span>

                                            <span class="text-main fw-bold" style="font-size:0.85rem;">
                                                ₹{{ number_format($quotation->grand_total_amount, 2) }}
                                            </span>
                                        </div>

                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">

                                        <span class="text-danger fw-semibold" style="font-size:0.8rem;">
                                            <i class="bi bi-x-circle me-1"></i>
                                            Rejected
                                        </span>

                                        <a href="{{ route('quotation.show', $quotation->id) }}"
                                            class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold"
                                            style="font-size:0.75rem;">
                                            Details
                                        </a>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                        <div class="kanban-footer">
                            <a href="{{ route('quotation.index', ['from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}"
                                class="text-primary-custom text-decoration-none fw-bold text-uppercase">
                                View All <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                    </div>

                </div>

            </div>
            <div class="tab-pane fade" id="sales-order" role="tabpanel" aria-labelledby="sales-order-tab">

                <div class="kanban-board">

                    <!-- NEW SALES ORDER -->
                    <div class="kanban-column">

                        <div class="kanban-header new-enquiry d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold text-main mb-0">
                                New Orders
                            </h6>

                            <span class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">
                                {{ $orders_new_count }}
                            </span>
                        </div>

                        <div class="kanban-body">

                            @foreach ($orders_new as $order)
                                <div class="kanban-item">

                                    <div class="d-flex justify-content-between align-items-start mb-2">

                                        <h6 class="text-primary-custom fw-bold mb-0">
                                            {{ $order->sales_order_number }}
                                        </h6>

                                        <span class="badge status-badge" style="background:#dbeafe; color:#1d4ed8;">
                                            {{ $order->status }}
                                        </span>

                                    </div>

                                    <div class="text-muted-custom fw-medium mb-3" style="font-size:0.8rem;">

                                        <i class="bi bi-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($order->sales_order_date)->format('d M Y') }}

                                    </div>

                                    <div class="p-2 rounded bg-light mb-3">

                                        <div class="d-flex justify-content-between mb-1">

                                            <span class="text-muted-custom" style="font-size:0.8rem;">
                                                Dealer
                                            </span>

                                            <span class="text-main fw-semibold" style="font-size:0.85rem;">
                                                {{ $order->quotation->dealer->name ?? ($order->buyer_name ?? 'N/A') }}
                                            </span>

                                        </div>

                                        <div class="d-flex justify-content-between">

                                            <span class="text-muted-custom" style="font-size:0.8rem;">
                                                Amount
                                            </span>

                                            <span class="text-main fw-bold" style="font-size:0.85rem;">
                                                ₹{{ number_format($order->grand_total_amount, 2) }}
                                            </span>

                                        </div>

                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">

                                        <a href="{{ route('sales-order.show', $order->id) }}"
                                            class="text-primary text-decoration-none fw-semibold" style="font-size:0.8rem;">

                                            <i class="bi bi-eye me-1"></i>
                                            Track Order

                                        </a>

                                        <a href="{{ route('sales-order.show', $order->id) }}"
                                            class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold"
                                            style="font-size:0.75rem;">

                                            Details

                                        </a>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                        <div class="kanban-footer">
                            <a href="{{ route('sales-order.index', ['from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}"
                                class="text-primary-custom text-decoration-none fw-bold text-uppercase">
                                View All <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                    </div>

                    <!-- APPROVED SALES ORDER -->
                    <div class="kanban-column">

                        <div class="kanban-header won d-flex justify-content-between align-items-center">

                            <h6 class="fw-bold text-main mb-0">
                                Approved
                            </h6>

                            <span class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">
                                {{ $orders_approved_count }}
                            </span>

                        </div>

                        <div class="kanban-body">

                            @foreach ($orders_approved as $order)
                                <div class="kanban-item">

                                    <div class="d-flex justify-content-between align-items-start mb-2">

                                        <h6 class="text-primary-custom fw-bold mb-0">
                                            {{ $order->sales_order_number }}
                                        </h6>

                                        <span class="badge status-badge" style="background:#d1fae5; color:#047857;">

                                            Approved

                                        </span>

                                    </div>

                                    <div class="text-muted-custom fw-medium mb-3" style="font-size:0.8rem;">

                                        <i class="bi bi-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($order->sales_order_date)->format('d M Y') }}

                                    </div>

                                    <div class="p-2 rounded bg-light mb-3">

                                        <div class="d-flex justify-content-between mb-1">

                                            <span class="text-muted-custom" style="font-size:0.8rem;">
                                                Dealer
                                            </span>

                                            <span class="text-main fw-semibold" style="font-size:0.85rem;">
                                                {{ $order->quotation->dealer->name ?? ($order->buyer_name ?? 'N/A') }}
                                            </span>

                                        </div>

                                        <div class="d-flex justify-content-between">

                                            <span class="text-muted-custom" style="font-size:0.8rem;">
                                                Amount
                                            </span>

                                            <span class="text-main fw-bold" style="font-size:0.85rem;">
                                                ₹{{ number_format($order->grand_total_amount, 2) }}
                                            </span>

                                        </div>

                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">

                                        <span class="text-success fw-semibold" style="font-size:0.8rem;">

                                            <i class="bi bi-check-circle me-1"></i>
                                            Approved

                                        </span>

                                        <a href="{{ route('sales-order.show', $order->id) }}"
                                            class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold"
                                            style="font-size:0.75rem;">

                                            Details

                                        </a>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                        <div class="kanban-footer">
                            <a href="{{ route('sales-order.index', ['from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}"
                                class="text-primary-custom text-decoration-none fw-bold text-uppercase">
                                View All <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                    </div>

                    <!-- DISPATCH READY -->
                    <div class="kanban-column">

                        <div class="kanban-header d-flex justify-content-between align-items-center"
                            style="border-bottom-color:#f59e0b;">

                            <h6 class="fw-bold text-main mb-0">
                                Dispatch Ready
                            </h6>

                            <span class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">
                                {{ $orders_ready_count }}
                            </span>

                        </div>

                        <div class="kanban-body">

                            @foreach ($orders_ready as $order)
                                <div class="kanban-item">

                                    <div class="d-flex justify-content-between align-items-start mb-2">

                                        <h6 class="text-primary-custom fw-bold mb-0">
                                            {{ $order->sales_order_number }}
                                        </h6>

                                        <span class="badge status-badge" style="background:#fef3c7; color:#b45309;">

                                            {{ $order->status }}

                                        </span>

                                    </div>

                                    <div class="text-muted-custom fw-medium mb-3" style="font-size:0.8rem;">

                                        <i class="bi bi-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($order->sales_order_date)->format('d M Y') }}

                                    </div>

                                    <div class="p-2 rounded bg-light mb-3">

                                        <div class="d-flex justify-content-between mb-1">

                                            <span class="text-muted-custom" style="font-size:0.8rem;">
                                                Dealer
                                            </span>

                                            <span class="text-main fw-semibold" style="font-size:0.85rem;">
                                                {{ $order->quotation->dealer->name ?? ($order->buyer_name ?? 'N/A') }}
                                            </span>

                                        </div>

                                        <div class="d-flex justify-content-between">

                                            <span class="text-muted-custom" style="font-size:0.8rem;">
                                                Amount
                                            </span>

                                            <span class="text-main fw-bold" style="font-size:0.85rem;">
                                                ₹{{ number_format($order->grand_total_amount, 2) }}
                                            </span>

                                        </div>

                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">

                                        <span class="text-warning fw-semibold" style="font-size:0.8rem;">

                                            <i class="bi bi-truck me-1"></i>
                                            Dispatch

                                        </span>

                                        <a href="{{ route('sales-order.show', $order->id) }}"
                                            class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold"
                                            style="font-size:0.75rem;">

                                            Details

                                        </a>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                        <div class="kanban-footer">
                            <a href="{{ route('sales-order.index', ['from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}"
                                class="text-primary-custom text-decoration-none fw-bold text-uppercase">
                                View All <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                    </div>

                </div>

            </div>
            <div class="tab-pane fade" id="bom" role="tabpanel" aria-labelledby="bom-tab">
                <div class="kanban-board">

                    @php
                        $chunks = $boms_list->chunk(3);
                    @endphp

                    @forelse ($chunks as $index => $chunk)
                        <!-- Column {{ $index + 1 }}: Bill of Materials (BOM) -->
                        <div class="kanban-column" style="max-width: 380px;">
                            <div class="kanban-header won d-flex justify-content-between align-items-center" style="border-bottom-color: #db2777;">
                                <h6 class="fw-bold text-main mb-0">BOM List {{ $index > 0 ? ' ' : '' }}</h6>
                                <span class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">
                                    {{ $chunk->count() }}
                                </span>
                            </div>

                            <div class="kanban-body">
                                @foreach ($chunk as $bom)
                                    <!-- Card Item -->
                                    <div class="kanban-item">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="text-primary-custom fw-bold mb-0" style="font-size: 0.95rem;">
                                                {{ $bom->bom_number }}
                                            </h6>
                                            <span class="badge status-badge" style="background: #fdf2f8; color: #db2777;">BOM</span>
                                        </div>
                                        <div class="text-muted-custom fw-medium mb-3" style="font-size: 0.8rem;">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ \Carbon\Carbon::parse($bom->created_at)->format('d M Y') }}
                                        </div>

                                        <div class="p-2 rounded bg-light mb-3">
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted-custom" style="font-size: 0.8rem;">SO No</span>
                                                <span class="text-main fw-semibold" style="font-size: 0.85rem;">
                                                    {{ $bom->salesOrder->sales_order_number ?? 'N/A' }}
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted-custom" style="font-size: 0.8rem;">Dealer</span>
                                                <span class="text-main fw-semibold" style="font-size: 0.85rem;">
                                                    {{ $bom->salesOrder->dealer->name ?? 'N/A' }}
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-muted-custom" style="font-size: 0.8rem;">Total Items</span>
                                                <span class="text-main fw-bold" style="font-size: 0.85rem;">
                                                    {{ $bom->items->count() }} Items
                                                </span>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                            <span class="text-muted-custom" style="font-size: 0.75rem;">
                                                By: {{ $bom->creator->first_name ?? 'Admin' }}
                                            </span>
                                            <a href="{{ route('dealer.bom.show', $bom->id) }}"
                                                class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold"
                                                style="font-size: 0.75rem;">
                                                Details
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- VIEW ALL FOOTER -->
                            <div class="kanban-footer">
                                <a href="{{ route('dealer.bom.index', ['from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}"
                                    class="text-primary-custom text-decoration-none fw-bold text-uppercase">
                                    View All <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="kanban-column" style="max-width: 380px;">
                            <div class="kanban-header won d-flex justify-content-between align-items-center" style="border-bottom-color: #db2777;">
                                <h6 class="fw-bold text-main mb-0">BOM List</h6>
                                <span class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">
                                    0
                                </span>
                            </div>
                            <div class="kanban-body">
                                <div class="text-center text-muted py-4">No BOM records found</div>
                            </div>
                        </div>
                    @endforelse

                </div>
            </div>
            <div class="tab-pane fade" id="dispatch" role="tabpanel" aria-labelledby="dispatch-tab">
                <div class="kanban-board">

                    @php
                        $dispatch_chunks = $dispatches_list->chunk(3);
                    @endphp

                    @forelse ($dispatch_chunks as $index => $chunk)
                        <!-- Column {{ $index + 1 }}: DISPATCHED -->
                        <div class="kanban-column" style="max-width: 380px;">
                            <div class="kanban-header won d-flex justify-content-between align-items-center">
                                <h6 class="fw-bold text-main mb-0">Dispatched {{ $index > 0 ? ' ' : '' }}</h6>
                                <span class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">
                                    {{ $chunk->count() }}
                                </span>
                            </div>

                            <div class="kanban-body">
                                @foreach ($chunk as $dispatch)
                                    <!-- Card Item -->
                                    <div class="kanban-item">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="text-primary-custom fw-bold mb-0" style="font-size: 0.95rem;">
                                                {{ $dispatch->dispatch_number }}
                                            </h6>
                                            <span class="badge bg-soft-success status-badge" style="background:#d1fae5; color:#047857;">Dispatched</span>
                                        </div>
                                        <div class="text-muted-custom fw-medium mb-3" style="font-size: 0.8rem;">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ \Carbon\Carbon::parse($dispatch->dispatch_date)->format('d M Y') }}
                                        </div>

                                        <div class="p-2 rounded bg-light mb-3">
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted-custom" style="font-size: 0.8rem;">SO No</span>
                                                <span class="text-main fw-semibold" style="font-size: 0.85rem;">
                                                    {{ $dispatch->sale_order->sales_order_number ?? 'N/A' }}
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted-custom" style="font-size: 0.8rem;">Vehicle</span>
                                                <span class="text-main fw-semibold" style="font-size: 0.85rem;">
                                                    {{ $dispatch->vehicle_number ?? 'N/A' }}
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-muted-custom" style="font-size: 0.8rem;">Driver</span>
                                                <span class="text-main fw-semibold" style="font-size: 0.85rem;">
                                                    {{ $dispatch->driver_name ?? 'N/A' }}
                                                </span>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                            <a href="{{ route('dispatch.pdf', $dispatch->id) }}" target="_blank"
                                                class="text-success text-decoration-none fw-semibold"
                                                style="font-size: 0.8rem;">
                                                <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                                            </a>
                                            <a href="{{ route('dispatch.show', $dispatch->id) }}"
                                                class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold"
                                                style="font-size: 0.75rem;">
                                                Details
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- VIEW ALL FOOTER -->
                            <div class="kanban-footer">
                                <a href="{{ route('dispatch.index', ['from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}"
                                    class="text-primary-custom text-decoration-none fw-bold text-uppercase">
                                    View All <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="kanban-column" style="max-width: 380px;">
                            <div class="kanban-header won d-flex justify-content-between align-items-center">
                                <h6 class="fw-bold text-main mb-0">Dispatched</h6>
                                <span class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">
                                    0
                                </span>
                            </div>
                            <div class="kanban-body">
                                <div class="text-center text-muted py-4">No dispatch records found</div>
                            </div>
                        </div>
                    @endforelse

                </div>
            </div>
            <div class="tab-pane fade" id="payments" role="tabpanel" aria-labelledby="payments-tab">

                <div class="kanban-board">

                    <!-- UNPAID / PARTIAL PAYMENTS -->
                    <div class="kanban-column">

                        <div class="kanban-header new-enquiry d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold text-main mb-0">
                                Unpaid / Partial
                            </h6>

                            <span class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">
                                {{ $payments_unpaid_count }}
                            </span>
                        </div>

                        <div class="kanban-body">

                            @foreach ($payments_unpaid as $order)
                                <div class="kanban-item">

                                    <div class="d-flex justify-content-between align-items-start mb-2">

                                        <h6 class="text-primary-custom fw-bold mb-0">
                                            {{ $order->sales_order_number }}
                                        </h6>

                                        <span class="badge status-badge" style="background:#fef3c7; color:#d97706;">
                                            @if($order->paid_amount > 0)
                                                Partial
                                            @else
                                                Unpaid
                                            @endif
                                        </span>

                                    </div>

                                    <div class="text-muted-custom fw-medium mb-3" style="font-size:0.8rem;">

                                        <i class="bi bi-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($order->sales_order_date)->format('d M Y') }}

                                    </div>

                                    <div class="p-2 rounded bg-light mb-3">

                                        <div class="d-flex justify-content-between mb-1">

                                            <span class="text-muted-custom" style="font-size:0.8rem;">
                                                Total Amount
                                            </span>

                                            <span class="text-main fw-semibold" style="font-size:0.85rem;">
                                                ₹{{ number_format($order->grand_total_amount, 2) }}
                                            </span>

                                        </div>

                                        <div class="d-flex justify-content-between mb-1">

                                            <span class="text-muted-custom" style="font-size:0.8rem;">
                                                Paid Till Date
                                            </span>

                                            <span class="text-success fw-semibold" style="font-size:0.85rem;">
                                                ₹{{ number_format($order->paid_amount, 2) }}
                                            </span>

                                        </div>

                                        <div class="d-flex justify-content-between pt-1 border-top">

                                            <span class="text-muted-custom" style="font-size:0.8rem;">
                                                Balance Due
                                            </span>

                                            <span class="text-danger fw-bold" style="font-size:0.85rem;">
                                                ₹{{ number_format($order->grand_total_amount - $order->paid_amount, 2) }}
                                            </span>

                                        </div>

                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">

                                        <span class="text-muted-custom" style="font-size:0.8rem;">
                                            Dealer: {{ $order->quotation->dealer->name ?? ($order->buyer_name ?? 'N/A') }}
                                        </span>

                                        <a href="{{ route('sales-order.show', $order->id) }}"
                                            class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold"
                                            style="font-size:0.75rem;">
                                            Details
                                        </a>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                        <div class="kanban-footer">

                            <a href="{{ route('dealer.sales-payment.index', ['from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}"
                                class="text-primary-custom text-decoration-none fw-bold text-uppercase">

                                View All <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                    </div>

                    <!-- FULLY PAID PAYMENTS -->
                    <div class="kanban-column">

                        <div class="kanban-header won d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold text-main mb-0">
                                Paid
                            </h6>

                            <span class="badge bg-white text-muted-custom border shadow-sm rounded-pill px-3 py-2">
                                {{ $payments_paid_count }}
                            </span>
                        </div>

                        <div class="kanban-body">

                            @foreach ($payments_paid as $order)
                                <div class="kanban-item">

                                    <div class="d-flex justify-content-between align-items-start mb-2">

                                        <h6 class="text-primary-custom fw-bold mb-0">
                                            {{ $order->sales_order_number }}
                                        </h6>

                                        <span class="badge status-badge" style="background:#d1fae5; color:#059669;">
                                            Fully Paid
                                        </span>

                                    </div>

                                    <div class="text-muted-custom fw-medium mb-3" style="font-size:0.8rem;">

                                        <i class="bi bi-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($order->sales_order_date)->format('d M Y') }}

                                    </div>

                                    <div class="p-2 rounded bg-light mb-3">

                                        <div class="d-flex justify-content-between mb-1">

                                            <span class="text-muted-custom" style="font-size:0.8rem;">
                                                Total Amount
                                            </span>

                                            <span class="text-main fw-semibold" style="font-size:0.85rem;">
                                                ₹{{ number_format($order->grand_total_amount, 2) }}
                                            </span>

                                        </div>

                                        <div class="d-flex justify-content-between">

                                            <span class="text-muted-custom" style="font-size:0.8rem;">
                                                Paid Amount
                                            </span>

                                            <span class="text-success fw-bold" style="font-size:0.85rem;">
                                                ₹{{ number_format($order->paid_amount, 2) }}
                                            </span>

                                        </div>

                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">

                                        <span class="text-muted-custom" style="font-size:0.8rem;">
                                            Dealer: {{ $order->quotation->dealer->name ?? ($order->buyer_name ?? 'N/A') }}
                                        </span>

                                        <a href="{{ route('sales-order.show', $order->id) }}"
                                            class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold"
                                            style="font-size:0.75rem;">
                                            Details
                                        </a>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                        <div class="kanban-footer">

                            <a href="{{ route('dealer.sales-payment.index', ['from_date' => $from_date ?? '', 'to_date' => $to_date ?? '']) }}"
                                class="text-primary-custom text-decoration-none fw-bold text-uppercase">

                                View All <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const timeSpanSelect = document.getElementById('time_span');
            const fromDateInput = document.getElementById('from_date');
            const toDateInput = document.getElementById('to_date');

            if (timeSpanSelect && fromDateInput && toDateInput) {
                const todayStr = "{{ now()->toDateString() }}";

                // Prevent future date selection in inputs right from the start
                fromDateInput.max = todayStr;
                toDateInput.max = todayStr;

                // Server-calculated dates synchronized with current application date setting
                const dates = {
                    today: {
                        start: todayStr,
                        end: todayStr
                    },
                    week: {
                        start: "{{ now()->startOfWeek(\Carbon\Carbon::MONDAY)->toDateString() }}",
                        end: "{{ now()->endOfWeek(\Carbon\Carbon::SUNDAY)->toDateString() }}"
                    },
                    month: {
                        start: "{{ now()->startOfMonth()->toDateString() }}",
                        end: "{{ now()->endOfMonth()->toDateString() }}"
                    }
                };

                // Function to enforce min/max constraints
                const enforceDateConstraints = function () {
                    if (fromDateInput.value) {
                        toDateInput.min = fromDateInput.value;
                    } else {
                        toDateInput.removeAttribute('min');
                    }

                    // Enforce that fromDate max cannot exceed toDate, and neither can exceed todayStr
                    if (toDateInput.value) {
                        fromDateInput.max = toDateInput.value;
                    } else {
                        fromDateInput.max = todayStr;
                    }
                    toDateInput.max = todayStr;
                };

                // Run once on load to lock initial dates
                enforceDateConstraints();

                timeSpanSelect.addEventListener('change', function () {
                    const val = this.value;
                    if (val && val !== 'custom' && dates[val]) {
                        fromDateInput.value = dates[val].start;
                        
                        // Cap the end date so it never exceeds today's date
                        const calculatedEnd = dates[val].end;
                        if (calculatedEnd > todayStr) {
                            toDateInput.value = todayStr;
                        } else {
                            toDateInput.value = calculatedEnd;
                        }

                        enforceDateConstraints();
                    }
                });

                // If user manually changes From Date or To Date, automatically switch dropdown to "Custom" and enforce constraints
                const handleManualChange = function () {
                    timeSpanSelect.value = 'custom';
                    enforceDateConstraints();
                };

                fromDateInput.addEventListener('change', handleManualChange);
                toDateInput.addEventListener('change', handleManualChange);
                fromDateInput.addEventListener('input', handleManualChange);
                toDateInput.addEventListener('input', handleManualChange);
            }

            // Tab Persistence using localStorage
            const activeTabKey = 'dealer_dashboard_active_tab';
            const tabButtons = document.querySelectorAll('#dashboardTabs button[data-bs-toggle="tab"]');
            
            tabButtons.forEach(button => {
                button.addEventListener('shown.bs.tab', function (event) {
                    localStorage.setItem(activeTabKey, event.target.id);
                });
            });

            // Retrieve and activate stored tab on load
            const storedTabId = localStorage.getItem(activeTabKey);
            if (storedTabId) {
                const activeTabButton = document.getElementById(storedTabId);
                if (activeTabButton) {
                    const tabTrigger = new bootstrap.Tab(activeTabButton);
                    tabTrigger.show();
                }
            }
        });
    </script>
@endsection