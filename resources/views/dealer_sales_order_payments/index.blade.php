@extends('layouts.main')
@section('title', 'Payment')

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

            /* Force standard inputs, selects, and icons inside .input-group-sm to be exactly 38px high */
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
            <h1>Payment Management</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Payment</li>
                </ol>
            </nav>
        </div>

        <!-- Premium Filter Card -->
        <div class="card p-3 mb-4 shadow-sm border-0"
            style="background: linear-gradient(145deg, #ffffff, #f8fafc); border-radius: 12px;">
            <form method="GET" action="{{ route('dealer.sales-payment.index') }}" class="row g-2 align-items-end">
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
                            <option value="today" {{ request('time_span', 'today') == 'today' ? 'selected' : '' }}>Today</option>
                            <option value="yesterday" {{ request('time_span') == 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                            <option value="week" {{ request('time_span') == 'week' ? 'selected' : '' }}>This Week</option>
                            <option value="month" {{ request('time_span') == 'month' ? 'selected' : '' }}>This Month</option>
                            <option value="custom" {{ request('time_span') == 'custom' ? 'selected' : '' }}>Custom</option>
</select>
                    </div>
                </div>

                <!-- From Date -->
                <div class="col-12 col-md date-filter-group" style="display: none;">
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
                <div class="col-12 col-md date-filter-group" style="display: none;">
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

                <!-- Sales Order No -->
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
                            @foreach ($sales_orders as $so)
                                <option value="{{ $so->sales_order_number }}"
                                    {{ request('so_number') == $so->sales_order_number ? 'selected' : '' }}>
                                    {{ $so->sales_order_number }}
                                </option>
                            @endforeach
                        </select>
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

                <!-- Mode -->
                <div class="col-12 col-md">
                    <label for="payment_mode" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="bi bi-credit-card me-1 text-info"></i> Mode
                    </label>
                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">
                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-credit-card"></i></span>
                        <select name="payment_mode" id="payment_mode"
                            class="form-select form-select-sm border-start-0 ps-1 fw-semibold"
                            style="font-size: 0.8rem;">
                            <option value="">All Modes</option>
                            <option value="Cash" {{ request('payment_mode') == 'Cash' ? 'selected' : '' }}>Cash</option>
                            <option value="UPI" {{ request('payment_mode') == 'UPI' ? 'selected' : '' }}>UPI</option>
                            <option value="Cheque" {{ request('payment_mode') == 'Cheque' ? 'selected' : '' }}>Cheque</option>
                            <option value="Bank Transfer" {{ request('payment_mode') == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        </select>
                    </div>
                </div>

                <!-- Status -->
                <div class="col-12 col-md">
                    <label for="status" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="bi bi-info-circle me-1 text-warning"></i> Status
                    </label>
                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">
                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-info-circle"></i></span>
                        <select name="status" id="status"
                            class="form-select form-select-sm border-start-0 ps-1 fw-semibold"
                            style="font-size: 0.8rem;">
                            <option value="">All Status</option>
                            <option value="Paid" {{ request('status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                            <option value="Partial" {{ request('status') == 'Partial' ? 'selected' : '' }}>Partial</option>
                        </select>
                    </div>
                </div>

                <!-- Created By -->
                <div class="col-12 col-md">
                    <label for="user_id" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="bi bi-person me-1 text-secondary"></i> Created By
                    </label>
                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">
                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-person"></i></span>
                        <select name="user_id" id="user_id"
                            class="form-select form-select-sm border-start-0 px-1 fw-medium filter-select2"
                            style="font-size: 0.8rem;">
                            <option value="">All Users</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} {{ $user->roles->first() ? '(' . $user->roles->first()->name . ')' : '' }}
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
                            request()->has('so_number') ||
                            request()->has('dealer_id') ||
                            request()->has('payment_mode') ||
                            request()->has('status') ||
                            request()->has('user_id'))
                        <a href="{{ route('dealer.sales-payment.index') }}"
                            class="btn btn-outline-danger btn-sm px-2 shadow-sm d-flex align-items-center gap-1"
                            style="border-radius: 6px; height: 38px; font-weight: 600;">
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
                                    <i class="bi bi-file-earmark-text me-2 fs-3 text-primary"></i>Payment List
                                </h5>
                                @can('Payment-Create')
                                <a class="shadow-sm  btn btn-primary" href="{{ route('dealer.sales-payment.create') }}"
                                    style="margin-right: 30px;">
                                    <i class="bi bi-plus-circle"></i> New Payment
                                </a>
                                @endcan
                            </div>

                             <div class="table-responsive">
                                 <table id="payment_sales_order_table" class="table align-middle table-bordered ">
                                     <thead class="bg-light">
                                         <tr>
                                             <th>#</th>
                                             <th>Payment ID</th>
                                             <th>Date</th>
                                             <th>Dealer</th>
                                             <th>SO Number</th>
                                             <th>SO Total Amount</th>
                                             <th>Prev. Paid Amount (₹)</th>
                                             <th>Payment Amount (₹)</th>
                                             <th>Balance Amount (₹)</th>
                                             <th>Mode</th>
                                             <th>Status</th>
                                             <th>Created By</th>
                                             <th>Action</th>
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

    <div class="modal fade" id="itemsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Enquiry Items</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="itemsLoader" class="text-center">Loading...</div>
                    <div id="itemsContent" style="display:none;"></div>
                </div>

            </div>
        </div>
    </div>
    <script>
        $(document).on('click', '.open-items-modal', function() {

            let enquiryId = $(this).data('id');

            $('#itemsModal').modal('show');
            $('#itemsLoader').show();
            $('#itemsContent').hide().html('');

            $.ajax({
                url: '/enquiry/' + enquiryId + '/items',
                type: 'GET',
                success: function(data) {

                    let html = '';
                    let items = data.items;
                    let total = data.total ?? 0;

                    if (items.length > 0) {

                        html += `<table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Kit / Item</th>
                            <th>Category / Capacity</th>
                            <th>HSN Code</th>
                            <th>Qty</th>
                            <th>Unit</th>
                            <th>Approx Rate</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>`;

                        items.forEach(function(item) {
                            html += `<tr>
                        <td>${item.type}</td>
                        <td>${item.item_name}</td>
                        <td>${item.category_capacity ?? ''}</td>
                        <td>${item.hsn_code ?? ''}</td>
                        <td>${item.qty}</td>
                        <td>${item.unit}</td>
                        <td>${item.rate}</td>
                        <td>${item.amount}</td>
                    </tr>`;
                        });

                        // ✅ FOOTER TOTAL
                        html += `<tr>
                    <td colspan="7" class="text-end fw-bold">Total</td>
                    <td class="fw-bold">₹ ${parseFloat(total).toFixed(2)}</td>
                </tr>`;

                        html += `</tbody></table>`;
                    } else {
                        html = `<p class="text-center text-muted">No items found</p>`;
                    }

                    $('#itemsLoader').hide();
                    $('#itemsContent').html(html).show();
                },
                error: function() {
                    $('#itemsLoader').hide();
                    $('#itemsContent').html('<p class="text-danger">Failed to load data</p>').show();
                }
            });
        });
    </script>
    {{-- ===== FOLLOW UP MODAL ===== --}}
    <div class="modal fade" id="followUpModal" tabindex="-1" aria-labelledby="followUpModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 560px;">
            <div class="overflow-hidden border-0 shadow-lg modal-content rounded-4">

                {{-- Header --}}
                <div class="px-4 pt-4 pb-0 border-0 modal-header">
                    <div class="w-100">
                        <h5 class="modal-title fw-bold fs-5" id="followUpModalLabel">
                            Follow Up [<span id="fu_enq_no" class="text-primary"></span>]
                        </h5>
                        <hr class="mt-2 mb-0">
                    </div>
                    <button type="button" class="top-0 mt-3 btn-close position-absolute end-0 me-3" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                {{-- Body --}}
                <form id="followUpForm" method="POST">
                    @csrf
                    <div class="px-4 py-3 modal-body">

                        {{-- Dealer Name --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Dealer Name</label>
                            <input type="text" id="fu_dealer_name" class="text-center form-control bg-light fw-semibold"
                                readonly style="cursor:default; border: 1px solid #dee2e6;">
                        </div>

                        {{-- Follow-Up Date --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">
                                Follow-Up Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="followup_date" id="fu_date" class="form-control" required>
                        </div>

                        {{-- Next Follow-Up Date --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Next Follow-Up Date</label>
                            <input type="date" name="next_followup_date" id="fu_next_date" class="form-control">
                        </div>

                        {{-- Remarks --}}
                        <div class="mb-2">
                            <label class="form-label fw-semibold text-dark">Remarks</label>
                            <textarea name="remarks" id="fu_remarks" class="form-control" rows="4" placeholder="Enter remarks..."
                                style="resize:none;"></textarea>
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="gap-2 px-4 pb-4 border-0 modal-footer">
                        <button type="button" class="px-5 btn btn-outline-secondary fw-semibold"
                            data-bs-dismiss="modal">CLOSE</button>
                        <button type="submit" class="px-5 text-white btn fw-semibold"
                            style="background:#1a1a2e;">SUBMIT</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let isMobile = window.matchMedia("(max-width: 768px)").matches;
            
            let options = {
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('dealer.sales-payment.index') }}",
                    data: function(d) {
                        d.time_span = "{{ request('time_span', 'today') }}";
                        d.from_date = "{{ request('from_date') }}";
                        d.to_date = "{{ request('to_date') }}";
                        d.so_number = "{{ request('so_number') }}";
                        d.dealer_id = "{{ request('dealer_id') }}";
                        d.payment_mode = "{{ request('payment_mode') }}";
                        d.status = "{{ request('status') }}";
                        d.user_id = "{{ request('user_id') }}";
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
                    { data: 'payment_number', name: 'payment_number'},
                    { data: 'payment_date', name: 'payment_date' },
                    { data: 'dealer_name', name: 'dealer_name' },
                    { data: 'sales_order_number', name: 'sales_order_number'},
                    { data: 'sales_order_total', name: 'sales_order_total' },
                    { data: 'previous_paid_amount', name: 'previous_paid_amount', className: 'fw-bold text-info' },
                    { data: 'payment_amount', name: 'payment_amount', className: 'fw-bold text-success' },
                    { data: 'balance_amount', name: 'balance_amount', className: 'fw-bold text-danger' },
                    { data: 'payment_mode', name: 'payment_mode', className: 'text-center' },
                    { data: 'status', name: 'status', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'created_by', name: 'created_by' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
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
                                className: "btn btn-success btn-sm",
                                title: "Payment Details",
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                                    format: {
                                        body: function (data, row, column, node) {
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
            $('#payment_sales_order_table').DataTable(options);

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
                let todayStr = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(today.getDate()).padStart(2, '0');

                if (span === 'today') {
                    $('#from_date').val(todayStr);
                    $('#to_date').val(todayStr);
                } else if (span === 'yesterday') {
                    let yesterday = new Date();
                    yesterday.setDate(yesterday.getDate() - 1);
                    let yesterdayStr = yesterday.getFullYear() + '-' + String(yesterday.getMonth() + 1).padStart(2, '0') + '-' + String(yesterday.getDate()).padStart(2, '0');
                    $('#from_date').val(yesterdayStr);
                    $('#to_date').val(yesterdayStr);
                } else if (span === 'week') {
                    let curr = new Date();
                    let first = curr.getDate() - curr.getDay() + (curr.getDay() === 0 ? -6 : 1);
                    let start = new Date(curr.setDate(first));
                    let startStr = start.getFullYear() + '-' + String(start.getMonth() + 1).padStart(2, '0') + '-' + String(start.getDate()).padStart(2, '0');
                    $('#from_date').val(startStr);
                    $('#to_date').val(todayStr);
                } else if (span === 'month') {
                    let date = new Date();
                    let startStr = date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0') + '-01';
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

            // Apply constraints and visibility on page load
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

            if (typeof $.fn.select2 !== 'undefined') {
                $('.filter-select2').select2({
                    width: '100%'
                });
            }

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
        function openFollowUpModal(enquiryId, enqNo, dealerName) {
            document.getElementById('fu_enq_no').textContent = enqNo;
            document.getElementById('fu_dealer_name').value = dealerName;
            document.getElementById('fu_date').value = '';
            document.getElementById('fu_next_date').value = '';
            document.getElementById('fu_remarks').value = '';

            const form = document.getElementById('followUpForm');
            form.action = '/enquiry/' + enquiryId + '/followup';

            const modal = new bootstrap.Modal(document.getElementById('followUpModal'));
            modal.show();
        }
    </script>
@endpush
