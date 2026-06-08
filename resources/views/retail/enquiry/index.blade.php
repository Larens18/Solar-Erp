@extends('layouts.main')
@section('title', 'Enquiry')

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
        <div class="dashboard-header pagetitle">
            <h1>Enquiry Management</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Enquiry</li>
                </ol>
            </nav>
        </div>

        <!-- Premium Date Filter Card -->
        <!-- Premium Date Filter Card -->
        <style>
            /* Styling Select2 inside input-group-sm to match perfectly without breaking layout */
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
        <div class="card p-3 mb-4 shadow-sm border-0"
            style="background: linear-gradient(145deg, #ffffff, #f8fafc); border-radius: 12px;">
            <form method="GET" action="{{ route('retail.enquiry.index') }}" class="row g-2 align-items-end">
                <!-- Time Span Select -->
                <div class="col-12 col-lg">
                    <label for="time_span" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="bi bi-clock-history me-1 text-info"></i> Time Span
                    </label>
                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">
                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-clock-history"></i></span>
                        <select name="time_span" id="time_span"
                            class="form-select form-select-sm border-start-0 px-1 fw-semibold no-select2"
                            style="font-size: 0.8rem;">
                            <option value="today" {{ request('time_span', 'today') == 'today' ? 'selected' : '' }}>Today</option>
                            <option value="yesterday" {{ request('time_span') == 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                            <option value="week" {{ request('time_span') == 'week' ? 'selected' : '' }}>This Week</option>
                            <option value="month" {{ request('time_span') == 'month' ? 'selected' : '' }}>This Month</option>
                            <option value="custom" {{ request('time_span') == 'custom' ? 'selected' : '' }}>Custom</option>
</select>
                    </div>
                </div>

                <div class="col-12 col-lg date-filter-group" style="display: none;">
                    <label for="from_date" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="bi bi-calendar-event me-1 text-primary"></i> From Date
                    </label>
                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">
                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-calendar-event"></i></span>
                        <input type="date" name="from_date" id="from_date"
                            class="form-control form-control-sm border-start-0 px-0 fw-medium" style="font-size: 0.8rem;"
                            value="{{ request('from_date', $defaultFrom) }}">
                    </div>
                </div>

                <div class="col-12 col-lg date-filter-group" style="display: none;">
                    <label for="to_date" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="bi bi-calendar-check me-1 text-success"></i> To Date
                    </label>
                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">
                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-calendar-check"></i></span>
                        <input type="date" name="to_date" id="to_date"
                            class="form-control form-control-sm border-start-0 px-0 fw-medium" style="font-size: 0.8rem;"
                            value="{{ request('to_date', $defaultTo) }}">
                    </div>
                </div>
                <!-- Contact Name -->
                <div class="col-12 col-lg">
                    <label for="contact_id" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="bi bi-person-badge me-1 text-primary"></i> Contact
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
                                    {{ $contact->first_name }} {{ $contact->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Enquiry No -->
                <div class="col-12 col-lg">
                   <label for="enq_no" class="form-label fw-bold text-dark mb-1"
    style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
    <i class="bi bi-file-earmark-text me-1 text-primary"></i> Enquiry No
</label>
                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">
                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-hash"></i></span>
                        <select name="enq_no" id="enq_no"
                            class="form-select form-select-sm border-start-0 px-1 fw-medium filter-select2"
                            style="font-size: 0.8rem;">
                            <option value="">All Enquiry Nos</option>
                            @foreach ($enquiries as $enq)
                                <option value="{{ $enq->enq_no }}" data-contact="{{ $enq->contact_id }}" data-enqname="{{ $enq->enquiry_name }}"
                                    {{ request('enq_no') == $enq->enq_no ? 'selected' : '' }}>
                                    {{ $enq->enq_no }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Enquiry Name -->
                <div class="col-12 col-lg">
                    <label for="enquiry_name" class="form-label fw-bold text-dark mb-1"
                        style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="bi bi-journal-text me-1 text-warning"></i> Enquiry Name
                    </label>
                    <div class="input-group input-group-sm shadow-sm" style="border-radius: 6px; overflow: hidden;">
                        <span class="input-group-text bg-white border-end-0 text-muted px-2"><i
                                class="bi bi-journal-text"></i></span>
                        <select name="enquiry_name" id="enquiry_name"
                            class="form-select form-select-sm border-start-0 px-1 fw-medium filter-select2"
                            style="font-size: 0.8rem;">
                            <option value="">All Enquiry Names</option>
                            @foreach ($enquiries as $enq)
                                @if (!empty($enq->enquiry_name))
                                    <option value="{{ $enq->enquiry_name }}" data-contact="{{ $enq->contact_id }}" data-enqno="{{ $enq->enq_no }}"
                                        {{ request('enquiry_name') == $enq->enquiry_name ? 'selected' : '' }}>
                                        {{ $enq->enquiry_name }}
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
                            <option value="">All Statuses</option>
                            <option value="New" {{ request('status') == 'New' ? 'selected' : '' }}>New</option>
                            {{-- <option value="Follow-up" {{ request('status') == 'Follow-up' ? 'selected' : '' }}>Follow-up</option> --}}
                            <option value="Quoted" {{ request('status') == 'Quoted' ? 'selected' : '' }}>Quoted</option>
                            <option value="Won" {{ request('status') == 'Won' ? 'selected' : '' }}>Won</option>
                            <option value="Lost" {{ request('status') == 'Lost' ? 'selected' : '' }}>Lost</option>
                            {{-- <option value="Deferred" {{ request('status') == 'Deferred' ? 'selected' : '' }}>Deferred</option> --}}
                        </select>
                    </div>
                </div>

               <div class="col-12 col-lg-auto d-flex align-items-end gap-1">
                    <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm d-flex align-items-center gap-1"
                        style="border-radius: 6px; height: 31px; font-weight: 600;">
                        <i class="bi bi-filter-right fs-6"></i> Filter
                    </button>
                    @if (request()->has('time_span') ||
                            request()->has('from_date') ||
                            request()->has('to_date') ||
                            request()->has('enq_no') ||
                            request()->has('enquiry_name') ||
                            request()->has('contact_id') ||
                            request()->has('status'))
                        <a href="{{ route('retail.enquiry.index') }}"
                            class="btn btn-outline-danger btn-sm px-2 shadow-sm d-flex align-items-center justify-content-center gap-1"
                            style="border-radius: 6px; height: 31px; font-size: 0.8rem; font-weight: 600; transition: all 0.2s;">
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
                                    <i class="bi bi-file-earmark-text me-2 fs-3 text-primary"></i>Retail Enquiry List
                                </h5>

                                @can('Enquiry-Create')
                                <a class=" shadow-sm btn btn-primary" href="{{ route('retail.enquiry.create') }}"
                                    style="margin-right: 30px;">
                                    <i class="bi bi-plus-circle"></i> New Enquiry
                                </a>
                                @endcan
                            </div>

                            <div class="table-responsive">
                                <table id="retail_enquiry_dt" class="table  align-middle table-bordered  ">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Enquiry Number</th>
                                            <th>Enquiry Name</th>
                                            <th>Enquiry Date</th>
                                            <th>Contact Name</th>
                                            <th class="text-center">Items</th>
                                            <th class="text-end">Amount (₹)</th>
                                            <th class="">Status</th>
                                            {{-- <th class="">Priority</th> --}}
                                            {{-- <th>Last Follow-up</th>
                                            <th>Next Follow-up</th> --}}
                                            <th>Created By</th>
                                            <th class="">Action</th>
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
    </main>

    <div class="modal fade" id="itemsModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Enquiry Items</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" style="overflow-x: scroll;">
                    <div id="itemsLoader" class="text-center">Loading...</div>
                    <div id="itemsContent" style="display:none;"></div>
                </div>

            </div>
        </div>
    </div>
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

            function formatDateLocal(date) {
                let year = date.getFullYear();
                let month = String(date.getMonth() + 1).padStart(2, '0');
                let day = String(date.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }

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

            $('#from_date').on('change', function() {
                $('#to_date').attr('min', $(this).val());
                if ($('#time_span').val() !== 'custom' && $(this).is(':focus')) {
                    $('#time_span').val('custom');
                    toggleDateFilters();
                }
            });

            $('#to_date').on('change', function() {
                $('#from_date').attr('max', $(this).val());
                if ($('#time_span').val() !== 'custom' && $(this).is(':focus')) {
                    $('#time_span').val('custom');
                    toggleDateFilters();
                }
            });

            // Initialize on page load
            toggleDateFilters();
            if ($('#from_date').val()) {
                $('#to_date').attr('min', $('#from_date').val());
            }
            if ($('#to_date').val()) {
                $('#from_date').attr('max', $('#to_date').val());
            }

            let allEnqNos = $('#enq_no option').clone();
            let allEnqNames = $('#enquiry_name option').clone();

            function filterDropdowns(source) {
                let contactId = $('#contact_id').val();
                let enqNo = $('#enq_no').val();
                let enqName = $('#enquiry_name').val();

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
                        $('#enq_no').select2({ width: '100%' });
                    }

                    // Re-populate Enquiry Name
                    if ($('#enquiry_name').hasClass('select2-hidden-accessible')) {
                        $('#enquiry_name').select2('destroy');
                    }
                    $('#enquiry_name').empty();
                    allEnqNames.each(function() {
                        if (!contactId || $(this).attr('data-contact') == contactId || $(this).val() === '') {
                            $('#enquiry_name').append($(this).clone());
                        }
                    });
                    if (enqName && $('#enquiry_name option[value="' + enqName + '"]').length) {
                        $('#enquiry_name').val(enqName);
                    } else {
                        $('#enquiry_name').val('');
                    }
                    if (typeof $.fn.select2 !== 'undefined') {
                        $('#enquiry_name').select2({ width: '100%' });
                    }
                } else if (source === 'enq_no') {
                    // Filter Enquiry Name based on contactId and enqNo
                    if ($('#enquiry_name').hasClass('select2-hidden-accessible')) {
                        $('#enquiry_name').select2('destroy');
                    }
                    $('#enquiry_name').empty();
                    allEnqNames.each(function() {
                        let matchContact = !contactId || $(this).attr('data-contact') == contactId;
                        let matchEnqNo = !enqNo || $(this).attr('data-enqno') == enqNo;
                        if ((matchContact && matchEnqNo) || $(this).val() === '') {
                            $('#enquiry_name').append($(this).clone());
                        }
                    });
                    if (enqName && $('#enquiry_name option[value="' + enqName + '"]').length) {
                        $('#enquiry_name').val(enqName);
                    } else {
                        $('#enquiry_name').val('');
                    }
                    if (typeof $.fn.select2 !== 'undefined') {
                        $('#enquiry_name').select2({ width: '100%' });
                    }
                } else if (source === 'enq_name') {
                    // Filter Enquiry No based on contactId and enqName
                    if ($('#enq_no').hasClass('select2-hidden-accessible')) {
                        $('#enq_no').select2('destroy');
                    }
                    $('#enq_no').empty();
                    allEnqNos.each(function() {
                        let matchContact = !contactId || $(this).attr('data-contact') == contactId;
                        let matchEnqName = !enqName || $(this).attr('data-enqname') == enqName;
                        if ((matchContact && matchEnqName) || $(this).val() === '') {
                            $('#enq_no').append($(this).clone());
                        }
                    });
                    if (enqNo && $('#enq_no option[value="' + enqNo + '"]').length) {
                        $('#enq_no').val(enqNo);
                    } else {
                        $('#enq_no').val('');
                    }
                    if (typeof $.fn.select2 !== 'undefined') {
                        $('#enq_no').select2({ width: '100%' });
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

            $('#enquiry_name').on('change', function() {
                if ($(this).val()) {
                    $('#time_span').val('custom');
                    $('#from_date').val('').trigger('change');
                    $('#to_date').val('').trigger('change');
                }
                filterDropdowns('enq_name');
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
            if ($('#enquiry_name').val()) {
                filterDropdowns('enq_name');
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
                    url: "{{ route('retail.enquiry.index') }}",
                    data: function(d) {
                        d.time_span = $('#time_span').val();
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                        d.enq_no = $('#enq_no').val();
                        d.enquiry_name = $('#enquiry_name').val();
                        d.contact_id = $('#contact_id').val();
                        d.status = $('#status').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'enq_no',
                        name: 'enq_no',
                        
                    },
                    {
                        data: 'enquiry_name',
                        name: 'enquiry_name'
                    },
                    {
                        data: 'enq_date',
                        name: 'enq_date'
                    },
                    {
                        data: 'contact',
                        name: 'contact'
                    },
                    {
                        data: 'total_items',
                        name: 'total_items',
                        orderable: false,
                        searchable: false,
                        class: 'text-center'
                    },
                    {
                        data: 'amount',
                        name: 'grand_total_amount'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        class: 'text-center'
                    },
                    {
                        data: 'created_by',
                        name: 'rm.first_name'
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
                                text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                                className: "btn btn-success btn-sm",
                                action: function (e, dt, node, config) {
                                    let params = new URLSearchParams(window.location.search);
                                    window.location.href = "{{ route('retail.enquiry.export') }}?" + params.toString();
                                }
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

            // Handle Reset button inside Blade
            $('.btn-outline-danger').on('click', function(e) {
            });

            if (!isMobileLocal) {
                options.scrollX = true;
                options.fixedColumns = {
                    end: 1,
                };
            }

            let dt = new DataTable("#retail_enquiry_dt", options);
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
        $(document).on('click', '.open-items-modal', function() {

            let enquiryId = $(this).data('id');

            $('#itemsModal').modal('show');
            $('#itemsLoader').show();
            $('#itemsContent').hide().html('');

            $.ajax({
                url: '/retail/enquiry/' + enquiryId + '/items',
                type: 'GET',
                success: function(data) {

                    let html = '';
                    let items = data.items;
                    let total = 0;
                    items.forEach(function(item) {
                        total += parseFloat(item.total_amount || 0);
                    });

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
                            <th>Enquiry Price</th>
                            <th>Total Amount</th>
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
                        <td>${parseFloat(item.quote_price || 0).toFixed(2)}</td>
                        <td>${parseFloat(item.total_amount || 0).toFixed(2)}</td>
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
    <div class="modal fade" id="closeEnquiryModal" tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <form id="closeEnquiryForm" method="POST">

                    @csrf
                    @method('DELETE')

                    <div class="modal-header">

                        <h5 class="modal-title">
                            Close Enquiry
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                    </div>

                    <div class="modal-body">

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Status
                            </label>

                            <input type="text" class="form-control" value="Lost" required
                                readonly>

                        </div>
                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Close Date
                            </label>

                            <input type="date" name="close_date" class="form-control" value="{{ date('Y-m-d') }}"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Remarks
                            </label>

                            <textarea name="close_remarks" class="form-control" rows="4" required></textarea>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                            Cancel

                        </button>

                        <button type="submit" class="btn btn-danger">

                            Close Enquiry

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
    <script>
         $(document).on('click', '.open-close-modal', function() {

            let id = $(this).data('id');

            $('#closeEnquiryForm').attr(
                'action',
                '/retail/enquiry/' + id
            );

            $('#closeEnquiryModal').modal('show');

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
                    <button type="button" class="top-0 mt-3 btn-close position-absolute end-0 me-3"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- Body --}}
                <form id="followUpForm" method="POST">
                    @csrf
                    <div class="px-4 py-3 modal-body">

                        {{-- Contact Name --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Contact Name</label>
                            <input type="text" id="fu_contact_name"
                                class="text-center form-control bg-light fw-semibold" readonly
                                style="cursor:default; border: 1px solid #dee2e6;">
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
        function openFollowUpModal(enquiryId, enqNo, contactName) {
            document.getElementById('fu_enq_no').textContent = enqNo;
            document.getElementById('fu_contact_name').value = contactName;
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
