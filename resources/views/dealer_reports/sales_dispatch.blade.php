@extends('layouts.main')

@section('title', 'Sales Dispatch Report')



@section('content')

    <main id="main" class="main">

        <style>
            @media print {

                body * {

                    visibility: hidden;

                }

                #main,
                #main * {

                    visibility: visible;

                }

                #main {

                    position: absolute;

                    left: 0;

                    top: 0;

                    width: 100%;

                    padding: 0 !important;

                    margin: 0 !important;

                }

                header,
                .sidebar,
                .pagetitle nav,
                .card-body p-3>div:first-child,
                .btn,
                .custom-dt-button,
                .custom-dt-select,
                form,
                .dataTables_length,
                .dataTables_filter,
                .dataTables_info,
                .dataTables_paginate {

                    display: none !important;

                }

            }



            td {

                white-space: nowrap;

                text-align: center;

                vertical-align: middle !important;

                border-top: none !important;

                border-left: none !important;

                border-right: none !important;

                border-bottom: 1px solid #dee2e6 !important;

                background-color: #ffffff !important;

            }



            .table a {

                transition: opacity 0.15s ease-in-out;

            }



            .table a:hover {

                text-decoration: underline !important;

                opacity: 0.8;

            }



            th {

                white-space: nowrap;

                text-align: center !important;

                vertical-align: middle !important;

                background-color: #ffffff !important;

                color: #212529 !important;

                font-weight: 600 !important;

                border-top: 1px solid #111 !important;

                border-left: none !important;

                border-right: none !important;

                border-bottom: 1px solid #111 !important;

            }



            /* Select2 Input Group Styling */

            .input-group-sm .select2-container {

                flex: 1 1 auto !important;

                width: 1% !important;

            }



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



            .select2-dropdown {

                font-size: 0.8rem !important;

                border-radius: 6px !important;

                border-color: #ced4da !important;

                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;

            }



            /* Print Media Styling */

            @media print {

                body * {

                    visibility: hidden;

                }



                #main,

                #main * {

                    visibility: visible;

                }



                #main {

                    position: absolute;

                    left: 0;

                    top: 0;

                    width: 100%;

                    padding: 0 !important;

                    margin: 0 !important;

                }



                .pagetitle,

                .card.shadow-sm.border-0,

                .d-flex.justify-content-between,

                .pagination {

                    display: none !important;

                }



                .table-responsive {

                    overflow: visible !important;

                }



                table {

                    width: 100% !important;

                    border-collapse: collapse !important;

                }



                th,

                td {

                    font-size: 8px !important;

                    padding: 4px !important;

                    border: 1px solid #000 !important;

                }

            }



            tfoot td,

            .subtotal-row td {

                background-color: #f8f9fa !important;

                font-weight: bold !important;

            }



            .grandtotal-row td {

                background-color: #e9ecef !important;

                font-weight: bold !important;

            }



            .custom-dt-button {

                background: linear-gradient(to bottom, #ffffff 0%, #f0f0f0 100%) !important;

                border: 1px solid #ccc !important;

                border-radius: 4px !important;

                color: #333 !important;

                font-size: 13px !important;

                padding: 5px 12px !important;

                font-weight: 500 !important;

                display: inline-flex !important;

                align-items: center !important;

                gap: 6px !important;

                cursor: pointer !important;

                height: 32px !important;

                box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;

            }



            .custom-dt-button:hover {

                background: linear-gradient(to bottom, #f0f0f0 0%, #e0e0e0 100%) !important;

                border-color: #adadad !important;

                color: #333 !important;

            }



            .custom-dt-select {

                background: linear-gradient(to bottom, #ffffff 0%, #f0f0f0 100%) !important;

                border: 1px solid #ccc !important;

                border-radius: 4px !important;

                color: #333 !important;

                font-size: 13px !important;

                padding: 5px 24px 5px 12px !important;

                font-weight: 500 !important;

                height: 32px !important;

                cursor: pointer !important;

                box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;

                -webkit-appearance: none;

                -moz-appearance: none;

                appearance: none;

                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='%23666' d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E") !important;

                background-repeat: no-repeat !important;

                background-position: right 8px center !important;

                background-size: 10px 10px !important;

            }



            .custom-dt-select:hover {

                background: linear-gradient(to bottom, #f0f0f0 0%, #e0e0e0 100%) !important;

                border-color: #adadad !important;

                color: #333 !important;

            }
        </style>



        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-center">

            <div>

                <h1>Sales Dispatch Report</h1>

                <nav>

                    <ol class="breadcrumb">

                        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>

                        <li class="breadcrumb-item active">Sales Dispatch Report</li>

                    </ol>

                </nav>

            </div>

            {{-- <div>

                <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-primary shadow-sm fw-semibold">

                    <i class="bi bi-printer me-1"></i> Print Report

                </button> --}}

        </div>

        </div>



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



        <!-- Premium Filter Card -->

        <div class="card p-3 mb-4 shadow-sm border-0"
            style="background: linear-gradient(145deg, #ffffff, #f8fafc); border-radius: 12px;">

            <form method="GET" action="{{ route('dealer.reports.sales-dispatch') }}" class="row g-2 align-items-end">

                <!-- Time Span -->

                <div class="col-12 col-md">

                    <label for="time_span" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-clock-history me-1 text-info"></i> Time Span

                    </label>

                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">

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

                <div class="col-12 col-md date-filter-group" style="display: none;">

                    <label for="from_date" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-calendar-event me-1 text-primary"></i> From SO Date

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

                <div class="col-12 col-md date-filter-group" style="display: none;">

                    <label for="to_date" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-calendar-check me-1 text-success"></i> To SO Date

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

                <div class="col-12 col-md">

                    <label for="dealer_id" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-person-badge me-1 text-primary"></i> Dealer Name

                    </label>

                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">

                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-person-badge"></i></span>

                        <select name="dealer_id" id="dealer_id"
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



                <!-- Sales Order Number -->

                <div class="col-12 col-md">

                    <label for="so_number" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-receipt me-1 text-secondary"></i> SO Number

                    </label>

                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">

                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-receipt"></i></span>

                        <select name="so_number" id="so_number"
                            class="form-select form-select-sm border-start-0 px-1 fw-medium filter-select2"
                            style="font-size: 0.8rem;">

                            <option value="">All SO Numbers</option>

                            @foreach ($salesOrdersList as $soObj)
                                <option value="{{ $soObj->sales_order_number }}"
                                    {{ request('so_number') == $soObj->sales_order_number ? 'selected' : '' }}>

                                    {{ $soObj->sales_order_number }}

                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>



                <!-- Quotation Number -->

                <div class="col-12 col-md">

                    <label for="quotation_no" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-file-earmark-text me-1 text-info"></i> Quotation No

                    </label>

                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">

                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-file-earmark-text"></i></span>

                        <select name="quotation_no" id="quotation_no"
                            class="form-select form-select-sm border-start-0 px-1 fw-medium filter-select2"
                            style="font-size: 0.8rem;">

                            <option value="">All Quotations</option>

                            @foreach ($quotationsList as $quotObj)
                                <option value="{{ $quotObj->quotation_no }}"
                                    {{ request('quotation_no') == $quotObj->quotation_no ? 'selected' : '' }}>

                                    {{ $quotObj->quotation_no }}

                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>



                <!-- BOM Number -->

                <div class="col-12 col-md">

                    <label for="bom_number" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-box me-1 text-warning"></i> BOM Number

                    </label>

                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">

                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-box"></i></span>

                        <select name="bom_number" id="bom_number"
                            class="form-select form-select-sm border-start-0 px-1 fw-medium filter-select2"
                            style="font-size: 0.8rem;">

                            <option value="">All BOMs</option>

                            @foreach ($bomsList as $bomObj)
                                <option value="{{ $bomObj->bom_number }}"
                                    {{ request('bom_number') == $bomObj->bom_number ? 'selected' : '' }}>

                                    {{ $bomObj->bom_number }}

                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>



                <!-- Dispatch Number -->

                <div class="col-12 col-md">

                    <label for="dispatch_number" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">

                        <i class="bi bi-truck me-1 text-danger"></i> Dispatch Number

                    </label>

                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">

                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-truck"></i></span>

                        <select name="dispatch_number" id="dispatch_number"
                            class="form-select form-select-sm border-start-0 px-1 fw-medium filter-select2"
                            style="font-size: 0.8rem;">

                            <option value="">All Dispatches</option>

                            @foreach ($dispatchesList as $dispObj)
                                <option value="{{ $dispObj->dispatch_number }}"
                                    {{ request('dispatch_number') == $dispObj->dispatch_number ? 'selected' : '' }}>

                                    {{ $dispObj->dispatch_number }}

                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>



                <!-- Buttons -->

                <div class="col-12 col-md-auto d-flex align-items-end gap-1">

                    <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm d-flex align-items-center gap-1"
                        style="border-radius: 6px; height: 38px; font-weight: 600;">

                        <i class="bi bi-filter-right fs-6"></i> Filter

                    </button>

                    @if (request()->has('time_span') ||
                            request()->has('from_date') ||
                            request()->has('to_date') ||
                            request()->has('dealer_id') ||
                            request()->has('so_number') ||
                            request()->has('quotation_no') ||
                            request()->has('bom_number') ||
                            request()->has('dispatch_number') ||
                            request()->has('search') ||
                            request()->has('limit'))
                        <a href="{{ route('dealer.reports.sales-dispatch') }}"
                            class="btn btn-outline-danger btn-sm px-2 shadow-sm d-flex align-items-center gap-1"
                            style="border-radius: 6px; height: 38px; font-weight: 600;">

                            <i class="bi bi-arrow-clockwise" style="font-size: 1rem;"></i> Reset

                        </a>
                    @endif

                </div>

            </form>

        </div>



        <!-- Report Table -->

        <div class="card shadow-sm border-0" style="border-radius: 12px;">

            <div class="card-body p-3">





                <div class="table-responsive">

                    <table class="table table-hover mb-0 align-middle" style="width: 100% !important;"
                        id="sales_dispatch_table">

                        <thead class="table-light">

                            <tr>

                                <th>Sales Order</th>

                                <th>Sales Order Date</th>

                                <th>Quotation No.</th>

                                <th>Dealer Name</th>

                                <th>BOM</th>

                                <th>BOM DATE</th>

                                <th>BOM ITEM</th>

                                <th>BOM QTY</th>

                                <th>Dispatch No.</th>

                                <th>Dispatch Date</th>

                                <th>Dispatch Qty</th>

                            </tr>

                        </thead>

                        <tbody>

                            @php

                                $soBomQty = 0;

                                $soDispatchQty = 0;

                                $grandBomQty = 0;

                                $grandDispatchQty = 0;

                            @endphp

                            @foreach ($rows as $index => $row)

                                @php

                                    if ($row['is_first_item'] && $row['item']) {
                                        $soBomQty += $row['item']->qty;

                                        $grandBomQty += $row['item']->qty;
                                    }

                                    if ($row['dispatch']) {
                                        $soDispatchQty += $row['dispatch']->dispatch_qty;

                                        $grandDispatchQty += $row['dispatch']->dispatch_qty;
                                    }

                                @endphp

                                <tr>

                                    @if ($row['is_first_so'])
                                        <td class="fw-semibold">

                                            <a href="{{ route('sales-order.show', $row['so']->id) }}"
                                                class="text-primary text-decoration-none">

                                                {{ $row['so']->sales_order_number }}

                                            </a>

                                        </td>

                                        <td>

                                            {{ $row['so']->sales_order_date ? \Carbon\Carbon::parse($row['so']->sales_order_date)->format('d-m-Y') : '-' }}

                                        </td>

                                        <td>

                                            @if ($row['so']->quotation)
                                                <a href="{{ route('quotation.show', $row['so']->quotation->id) }}"
                                                    class="text-primary text-decoration-none fw-semibold">

                                                    {{ $row['so']->quotation->quotation_no }}

                                                </a>
                                            @else
                                                -
                                            @endif

                                        </td>

                                        <td class="text-wrap" style="max-width: 150px;">

                                            {{ $row['so']->dealer->name ?? '-' }}

                                        </td>
                                    @else
                                        <td></td>

                                        <td></td>

                                        <td></td>

                                        <td></td>
                                    @endif



                                    @if ($row['is_first_bom'])
                                        <td class="fw-semibold">

                                            @if ($row['bom'])
                                                <a href="{{ route('dealer.bom.show', $row['bom']->id) }}"
                                                    class="text-warning text-decoration-none">

                                                    {{ $row['bom']->bom_number }}

                                                </a>
                                            @else
                                                -
                                            @endif

                                        </td>

                                        <td>

                                            {{ $row['bom'] ? \Carbon\Carbon::parse($row['bom']->created_at)->format('d-m-Y') : '-' }}

                                        </td>
                                    @else
                                        <td></td>

                                        <td></td>
                                    @endif



                                    @if ($row['is_first_item'])
                                        <td class="text-wrap text-start" style="max-width: 200px;">

                                            {{ $row['item'] ? $row['item']->item_name ?? $row['item']->kit_name : '-' }}

                                        </td>

                                        <td>

                                            {{ $row['item'] ? $row['item']->qty : '-' }}

                                        </td>
                                    @else
                                        <td></td>

                                        <td></td>
                                    @endif



                                    <td class="fw-semibold">

                                        @if ($row['dispatch'] && $row['dispatch']->dispatch)
                                            <a href="{{ route('dispatch.show', $row['dispatch']->dispatch->id) }}"
                                                class="text-danger text-decoration-none">

                                                {{ $row['dispatch']->dispatch->dispatch_number }}

                                            </a>
                                        @else
                                            -
                                        @endif

                                    </td>

                                    <td>

                                        {{ $row['dispatch'] && $row['dispatch']->dispatch ? \Carbon\Carbon::parse($row['dispatch']->dispatch->dispatch_date)->format('d-m-Y') : '-' }}

                                    </td>

                                    <td>

                                        {{ $row['dispatch'] ? $row['dispatch']->dispatch_qty : '-' }}

                                    </td>

                                </tr>



                                @php

                                    $nextRow = isset($rows[$index + 1]) ? $rows[$index + 1] : null;

                                    $isLastRowForSo = !$nextRow || $nextRow['so']->id !== $row['so']->id;

                                @endphp



                                @if ($isLastRowForSo)
                                    <tr class="fw-bold text-danger subtotal-row">

                                        <td class="text-start ps-3" style="color: #dc3545 !important;">

                                            Total :

                                        </td>

                                        <td></td>

                                        <td></td>

                                        <td></td>

                                        <td></td>

                                        <td></td>

                                        <td></td>

                                        <td style="color: #dc3545 !important;">{{ $soBomQty }}</td>

                                        <td></td>

                                        <td></td>

                                        <td style="color: #dc3545 !important;">{{ number_format($soDispatchQty, 2) }}</td>

                                    </tr>

                                    @php

                                        $soBomQty = 0;

                                        $soDispatchQty = 0;

                                    @endphp
                                @endif

                            @endforeach

                        </tbody>



                    </table>

                </div>

            </div>

        </div>



    </main>



    <!-- Script for Filters & Date Restriction -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Initialize Select2 if present

            if (typeof $.fn.select2 !== 'undefined') {

                $('.filter-select2').select2({

                    placeholder: 'Select option',

                    allowClear: true,

                    width: '100%'

                });

            }



            // Initialize DataTable for sales_dispatch_table

            if (typeof $.fn.DataTable !== 'undefined') {

                $('#sales_dispatch_table').DataTable({

                    paging: true,

                    ordering: false,

                    searching: true,

                    info: true,

                    lengthChange: true,

                    pageLength: 10,

                    lengthMenu: [

                        [10, 25, 50, -1],

                        [10, 25, 50, "All"],

                    ],

                    layout: {

                        topStart: {

                            buttons: [

                                {

                                    extend: "pageLength",

                                },

                                {

                                    extend: "excel",

                                    text: '<i class="bi bi-file-earmark-excel"></i> Excel',

                                    className: "custom-dt-button",

                                    title: "Sales Dispatch Report",

                                    exportOptions: {

                                        format: {

                                            body: function (data, row, column, node) {

                                                var text = $("<div>").html(data).text();

                                                return text.replace(/\s+/g, " ").trim();

                                            },

                                        },

                                    },

                                }



                            ],

                        },

                    },

                    language: {

                        paginate: {

                            previous: "<i class='bi bi-chevron-left'></i>",

                            next: "<i class='bi bi-chevron-right'></i>"

                        }

                    }

                });

            }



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

                let todayStr = today.toISOString().split('T')[0];



                if (span === 'today') {

                    $('#from_date').val(todayStr);

                    $('#to_date').val(todayStr);

                } else if (span === 'yesterday') {

                    let yesterday = new Date();

                    yesterday.setDate(yesterday.getDate() - 1);

                    let yesterdayStr = yesterday.toISOString().split('T')[0];

                    $('#from_date').val(yesterdayStr);

                    $('#to_date').val(yesterdayStr);

                } else if (span === 'week') {

                    let curr = new Date();

                    let first = curr.getDate() - curr.getDay() + (curr.getDay() === 0 ? -6 : 1);

                    let startDate = new Date(curr.setDate(first)).toISOString().split('T')[0];

                    $('#from_date').val(startDate);

                    $('#to_date').val(todayStr);

                } else if (span === 'month') {

                    let date = new Date();

                    let firstDay = new Date(date.getFullYear(), date.getMonth(), 1).toISOString().split(

                        'T')[0];

                    $('#from_date').val(firstDay);

                    $('#to_date').val(todayStr);

                }



                toggleDateFilters();

                // Trigger constraints update

                updateDateConstraints();

            });



            function updateDateConstraints() {

                let fromVal = $('#from_date').val();

                let toVal = $('#to_date').val();



                if (fromVal) {

                    $('#to_date').attr('min', fromVal);

                } else {

                    $('#to_date').removeAttr('min');

                }



                if (toVal) {

                    $('#from_date').attr('max', toVal);

                } else {

                    $('#from_date').removeAttr('max');

                }

            }



            // Apply constraints on page load

            updateDateConstraints();

            toggleDateFilters();



            $('#from_date, #to_date').on('change', function() {

                // If the user manually changes the dates, switch Time Span to Custom

                if ($(this).attr('id') === 'from_date') {

                    let fromVal = $(this).val();

                    let toVal = $('#to_date').val();

                    if (fromVal && toVal && fromVal > toVal) {

                        alert('From Date cannot be after To Date.');

                        $(this).val(toVal);

                    }

                } else {

                    let toVal = $(this).val();

                    let fromVal = $('#from_date').val();

                    if (fromVal && toVal && toVal < fromVal) {

                        alert('To Date cannot be before From Date.');

                        $(this).val(fromVal);

                    }

                }



                if (document.activeElement === this) {

                    $('#time_span').val('custom');

                    toggleDateFilters();

                }

                updateDateConstraints();

            });



            // Cascading dropdown options update

            let isUpdatingDropdowns = false;



            function updateDropdownOptions(triggerField) {

                if (isUpdatingDropdowns) return;

                isUpdatingDropdowns = true;



                let dealerId = $('#dealer_id').val();

                let soNumber = $('#so_number').val();

                let quotationNo = $('#quotation_no').val();

                let bomNumber = $('#bom_number').val();



                // If dealer changed, clear downstream values for API

                if (triggerField === 'dealer') {

                    soNumber = '';

                    quotationNo = '';

                    bomNumber = '';

                }

                // If Quotation changed, clear downstream values for API

                else if (triggerField === 'quotation') {

                    soNumber = '';

                    bomNumber = '';

                }

                // If SO changed, clear downstream values for API

                else if (triggerField === 'so') {

                    bomNumber = '';

                }



                $.ajax({

                    url: "{{ route('dealer.reports.sales-dispatch.get-options') }}",

                    type: 'GET',

                    data: {

                        dealer_id: dealerId,

                        so_number: soNumber,

                        quotation_no: quotationNo,

                        bom_number: bomNumber

                    },

                    success: function(response) {

                        // 1. Update SO Number dropdown (if dealer or quotation changed)

                        if (triggerField === 'dealer' || triggerField === 'quotation') {

                            let soSelect = $('#so_number');

                            let currentVal = soSelect.val();

                            soSelect.empty().append('<option value="">All SO Numbers</option>');

                            response.sales_orders.forEach(function(soObj) {

                                soSelect.append('<option value="' + soObj.sales_order_number +

                                    '">' + soObj.sales_order_number + '</option>');

                            });

                            if (currentVal && soSelect.find('option[value="'+currentVal+'"]').length) {

                                soSelect.val(currentVal).trigger('change');

                            } else {

                                soSelect.val('').trigger('change');

                            }

                        }



                        // 1.5 Update Quotation Number dropdown (if dealer or SO changed)

                        if (triggerField === 'dealer' || triggerField === 'so') {

                            let quotSelect = $('#quotation_no');

                            let currentVal = quotSelect.val();

                            quotSelect.empty().append('<option value="">All Quotations</option>');

                            response.quotations.forEach(function(quotObj) {

                                quotSelect.append('<option value="' + quotObj.quotation_no +

                                    '">' + quotObj.quotation_no + '</option>');

                            });

                            if (currentVal && quotSelect.find('option[value="'+currentVal+'"]').length) {

                                quotSelect.val(currentVal).trigger('change');

                            } else {

                                quotSelect.val('').trigger('change');

                            }

                        }



                        // 2. Update BOM Number dropdown (if dealer or SO or quotation changed)

                        if (triggerField === 'dealer' || triggerField === 'so' || triggerField === 'quotation') {

                            let bomSelect = $('#bom_number');

                            let currentVal = bomSelect.val();

                            bomSelect.empty().append('<option value="">All BOMs</option>');

                            response.boms.forEach(function(bomObj) {

                                bomSelect.append('<option value="' + bomObj.bom_number + '">' +

                                    bomObj.bom_number + '</option>');

                            });

                            if (currentVal && bomSelect.find('option[value="'+currentVal+'"]').length) {

                                bomSelect.val(currentVal).trigger('change');

                            } else {

                                bomSelect.val('').trigger('change');

                            }

                        }



                        // 3. Update Dispatch Number dropdown

                        let dispSelect = $('#dispatch_number');

                        let currentVal = dispSelect.val();

                        dispSelect.empty().append('<option value="">All Dispatches</option>');

                        response.dispatches.forEach(function(dispObj) {

                            dispSelect.append('<option value="' + dispObj.dispatch_number +

                                '">' + dispObj.dispatch_number + '</option>');

                        });

                        if (currentVal && dispSelect.find('option[value="'+currentVal+'"]').length) {

                            dispSelect.val(currentVal).trigger('change');

                        } else {

                            dispSelect.val('').trigger('change');

                        }



                        isUpdatingDropdowns = false;

                    },

                    error: function(xhr) {

                        console.error('Failed to fetch cascading filter options', xhr);

                        isUpdatingDropdowns = false;

                    }

                });

            }



            $('#dealer_id').on('change', function() {

                updateDropdownOptions('dealer');

            });



            $('#so_number').on('change', function() {

                updateDropdownOptions('so');

            });



            $('#quotation_no').on('change', function() {

                updateDropdownOptions('quotation');

            });



            $('#bom_number').on('change', function() {

                updateDropdownOptions('bom');

            });

        });

    </script>

@endsection
