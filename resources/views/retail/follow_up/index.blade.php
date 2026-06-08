@extends('layouts.main')
@section('title', 'Follow Ups - ')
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

        @if ($message = Session::get('update'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-check check"></i>
                    <div class="message">
                        <span class="text text-1">Update</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif

        @if ($message = Session::get('delete'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-exclamation exclamation update"></i>
                    <div class="message">
                        <span class="text text-1">Delete</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif

        <div class="dashboard-header pagetitle">
            <h1>Follow Up</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Follow Ups</li>
                    <li class="breadcrumb-item active">Index</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <style>
            tbody,
            td,
            tfoot,
            th,
            thead,
            tr {
                border-color: rgb(223, 222, 221);
                border-style: solid;
                border-width: 0;
            }

            td,
            th {
                text-transform: none;
            }

            .pending-followup {
                background-color: #fff3cd !important;
            }

            .urgent-followup {
                background-color: #f8d7da !important;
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

        <!-- Premium Date Filter Card -->
        <div class="card p-3 mb-4 shadow-sm border-0"
            style="background: linear-gradient(145deg, #ffffff, #f8fafc); border-radius: 12px;">
            <form method="GET" action="{{ route('retail.follow-up.index') }}" class="row g-2 align-items-end">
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
                            <option value="today" {{ request('time_span', 'today') == 'today' ? 'selected' : '' }}>Today</option>
                            <option value="yesterday" {{ request('time_span') == 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                            <option value="week" {{ request('time_span') == 'week' ? 'selected' : '' }}>This Week</option>
                            <option value="month" {{ request('time_span') == 'month' ? 'selected' : '' }}>This Month</option>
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

                <!-- Contact Name -->
                <div class="col-12 col-lg">
                    <label for="contact_id" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="bi bi-person-badge me-1 text-primary"></i> Contact Name
                    </label>
                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">
                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-person-badge"></i></span>
                        <select name="contact_id" id="contact_id"
                            class="form-select form-select-sm border-start-0 px-1 fw-medium filter-select2"
                            style="font-size: 0.8rem;">
                            <option value="">All Contacts</option>
                            @foreach ($contacts as $contact)
                                <option value="{{ $contact->id }}"
                                    {{ request('contact_id') == $contact->id ? 'selected' : '' }}>
                                    {{ $contact->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Enquiry No -->
                <div class="col-12 col-lg">
                    <label for="enq_no" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="bi bi-hash me-1 text-secondary"></i> Enquiry No
                    </label>
                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">
                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-hash"></i></span>
                        <select name="enq_no" id="enq_no"
                            class="form-select form-select-sm border-start-0 px-1 fw-medium filter-select2"
                            style="font-size: 0.8rem;">
                            <option value="">All Enquiry Nos</option>
                            @foreach ($enquiries as $enq)
                                <option value="{{ $enq->enq_no }}" data-contact="{{ $enq->contact_id }}"
                                    {{ request('enq_no') == $enq->enq_no ? 'selected' : '' }}>
                                    {{ $enq->enq_no }}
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
                            @foreach ($quotations as $q)
                                <option value="{{ $q->quotation_no }}" data-contact="{{ $q->contact_id }}"
                                    data-enqno="{{ $q->enquiry->enq_no ?? '' }}"
                                    {{ request('quotation_no') == $q->quotation_no ? 'selected' : '' }}>
                                    {{ $q->quotation_no }}
                                </option>
                            @endforeach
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
                            request()->has('contact_id') ||
                            request()->has('enq_no') ||
                            request()->has('quotation_no'))
                        <a href="{{ route('retail.follow-up.index') }}"
                            class="btn btn-outline-danger btn-sm px-2 shadow-sm d-flex align-items-center gap-1"
                            style="border-radius: 6px; height: 31px; font-weight: 600;">
                            <i class="bi bi-arrow-counterclockwise fs-6"></i> Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="row pt-2 mb-3">
                                <div class="col-md-6 col-sm-12">
                                    <h4 class="mb-0 card-title">
                                        <i class="bi bi-bell-fill me-2 fs-3 text-primary"></i>

                                        Follow Up List
                                    </h4>

                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end">
                                    @can('Follow-up-Create')
                                    <a class="btn btn-primary" href="{{ route('retail.follow-up.create') }}">
                                        <i class="bi bi-plus-circle"></i> Add Follow Up
                                    </a>
                                    @endcan
                                </div>
                            </div>


                            <!-- Follow Up Table -->
                            <div class="table-responsive" style="overflow:visible;">
                                <table class="table  align-middle table-bordered  " id="followup_table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">#</th>


                                            <th class="text-center">Date</th>
                                            <th class="text-center">Contact Name</th>
                                            <th class="text-center">Followed By</th>
                                            <th class="text-center">Followed Type</th>
                                            {{-- <th>Remarks</th> --}}
                                            <th class="text-center">Enquiry Number</th>
                                            <th class="text-center">Quotation Number</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main><!-- End #main -->
    @push('scripts')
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

                let allEnqNos = $('#enq_no option').clone();
                let allQuoteNos = $('#quotation_no option').clone();

                function filterDropdowns(source) {
                    let contactId = $('#contact_id').val();
                    let enqNo = $('#enq_no').val();
                    let quoteNo = $('#quotation_no').val();

                    if (source === 'contact') {
                        // Re-populate Enquiry No
                        if ($('#enq_no').hasClass('select2-hidden-accessible')) {
                            $('#enq_no').select2('destroy');
                        }
                        $('#enq_no').empty();
                        allEnqNos.each(function() {
                            if (!contactId || $(this).attr('data-contact') == contactId || $(this).val() === '') {
                                $('#enq_no').append($(this).clone());
                            }
                        });
                        if (enqNo && $('#enq_no option[value="' + enqNo + '"]').length) {
                            $('#enq_no').val(enqNo);
                        } else {
                            $('#enq_no').val('');
                        }
                        if (typeof $.fn.select2 !== 'undefined') {
                            $('#enq_no').select2({
                                width: '100%'
                            });
                        }

                        // Re-populate Quote No
                        if ($('#quotation_no').hasClass('select2-hidden-accessible')) {
                            $('#quotation_no').select2('destroy');
                        }
                        $('#quotation_no').empty();
                        allQuoteNos.each(function() {
                            if (!contactId || $(this).attr('data-contact') == contactId || $(this).val() === '') {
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
                    } else if (source === 'enq_no') {
                        // Filter Quote No based on contactId and enqNo
                        if ($('#quotation_no').hasClass('select2-hidden-accessible')) {
                            $('#quotation_no').select2('destroy');
                        }
                        $('#quotation_no').empty();
                        allQuoteNos.each(function() {
                            let matchContact = !contactId || $(this).attr('data-contact') == contactId;
                            let matchEnqNo = !enqNo || $(this).attr('data-enqno') == enqNo;
                            if ((matchContact && matchEnqNo) || $(this).val() === '') {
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
                        // Filter Enquiry No based on contactId and quoteNo
                        if ($('#enq_no').hasClass('select2-hidden-accessible')) {
                            $('#enq_no').select2('destroy');
                        }
                        $('#enq_no').empty();
                        let targetEnqNo = '';
                        if (quoteNo) {
                            allQuoteNos.each(function() {
                                if ($(this).val() == quoteNo) {
                                    targetEnqNo = $(this).attr('data-enqno');
                                }
                            });
                        }
                        allEnqNos.each(function() {
                            let matchContact = !contactId || $(this).attr('data-contact') == contactId;
                            let matchQuoteNo = !quoteNo || $(this).val() == targetEnqNo;
                            if ((matchContact && matchQuoteNo) || $(this).val() === '') {
                                $('#enq_no').append($(this).clone());
                            }
                        });
                        if (enqNo && $('#enq_no option[value="' + enqNo + '"]').length) {
                            $('#enq_no').val(enqNo);
                        } else {
                            $('#enq_no').val('');
                        }
                        if (typeof $.fn.select2 !== 'undefined') {
                            $('#enq_no').select2({
                                width: '100%'
                            });
                        }
                    }
                }

                $('#contact_id').on('change', function() {
                    if ($(this).val()) {
                        $('#time_span').val('custom');
                        $('#from_date').val('').trigger('change');
                        $('#to_date').val('').trigger('change');
                    }
                    filterDropdowns('contact');
                });

                $('#enq_no').on('change', function() {
                    if ($(this).val()) {
                        $('#time_span').val('custom');
                        $('#from_date').val('').trigger('change');
                        $('#to_date').val('').trigger('change');
                    }
                    filterDropdowns('enq_no');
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
                }

                if ($('#contact_id').val()) {
                    filterDropdowns('contact');
                }
                if ($('#enq_no').val()) {
                    filterDropdowns('enq_no');
                }
                if ($('#quotation_no').val()) {
                    filterDropdowns('quote_no');
                }

                let isMobileLocal = window.matchMedia("(max-width: 768px)").matches;
                let options = {
                    processing: true,
                    serverSide: true,
                    destroy: true,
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
                    ajax: {
                        url: "{{ route('retail.follow-up.index') }}",
                        data: function(d) {
                            d.time_span = "{{ request('time_span', 'today') }}";
                            d.from_date = "{{ request('from_date') }}";
                            d.to_date = "{{ request('to_date') }}";
                            d.contact_id = "{{ request('contact_id') }}";
                            d.enq_no = "{{ request('enq_no') }}";
                            d.quotation_no = "{{ request('quotation_no') }}";
                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'date',
                            name: 'follow_date'
                        },
                        {
                            data: 'contact',
                            name: 'contact.full_name'
                        },
                        {
                            data: 'followed_by',
                            name: 'followedBy.name'
                        },
                        {
                            data: 'follow_type',
                            name: 'follow_type'
                        },
                        {
                            data: 'enq_no',
                            name: 'FollowUpEnquiry.enq_no'
                        },
                        {
                            data: 'quot_no',
                            name: 'FollowUpQuotation.quotation_no'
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
                                    text: "<i class='bi bi-file-earmark-excel'></i> Excel",
                                    title: "Follow-up Details ",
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
                    drawCallback: function(settings) {
                        var api = this.api();
                        var pageLen = api.page.len();
                        var $container = $(api.table().container()).find(
                            '.dt-scroll-body, .dataTables_scrollBody');
                        if (pageLen === -1) {
                            $container.css({
                                'max-height': 'none',
                                'height': 'auto'
                            });
                        } else {
                            $container.css({
                                'max-height': '450px',
                                'height': '450px'
                            });
                        }
                    }
                };

                if (!isMobileLocal) {
                    options.scrollX = true;
                    options.fixedColumns = {
                        end: 1,
                    };
                }

                let dt = new DataTable("#followup_table", options);
            });
        </script>
    @endpush

@endsection
