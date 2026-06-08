@extends('layouts.main')

@section('title', 'Quotation')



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

    <style>
        .bg-orange {

            background-color: #fd7e14 !important;

            /* Bootstrap orange */

        }



        .text-orange {

            color: #fd7e14 !important;

        }



        .border-orange {

            border-color: #fd7e14 !important;

        }



        .bg-orange-light {

            background-color: #fd7e1433 !important;

            /* light version */

        }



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

    <main id="main" class="main">



        <div class="dashboard-header pagetitle">

            <h1>Quotation</h1>

            <nav>

                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active">Quotation</li>

                </ol>

            </nav>

        </div>

        @include('partials.alert.index')



        <!-- Premium Date Filter Card -->

        <div class="card p-3 mb-4 shadow-sm border-0"
            style="background: linear-gradient(145deg, #ffffff, #f8fafc); border-radius: 12px;">

            <form method="GET" action="{{ route('quotation.index') }}" class="row g-2 align-items-end">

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

                            @foreach ($quotations->unique('enquiry_id') as $q)
                                @if (!empty($q->enquiry))
                                    <option value="{{ $q->enquiry->enq_no }}" data-dealer="{{ $q->dealer_id }}"
                                        data-quoteno="{{ $q->quotation_no }}"
                                        {{ request('enq_no') == $q->enquiry->enq_no ? 'selected' : '' }}>

                                        {{ $q->enquiry->enq_no }}

                                    </option>
                                @endif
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
                                <option value="{{ $q->quotation_no }}" data-dealer="{{ $q->dealer_id }}"
                                    data-enqno="{{ $q->enquiry->enq_no ?? '' }}"
                                    {{ request('quotation_no') == $q->quotation_no ? 'selected' : '' }}>

                                    {{ $q->quotation_no }}

                                </option>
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

                            <option value="Won" {{ request('status') == 'Won' ? 'selected' : '' }}>Won</option>

                            <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected

                            </option>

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
                            request()->has('enq_no') ||
                            request()->has('quotation_no') ||
                            request()->has('status'))
                        <a href="{{ route('quotation.index') }}"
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

                                    <i class="bi bi-file-earmark-text me-2 fs-3 text-primary"></i>Quotation List

                                </h5>



                                @can('Quotation-Create')
                                    <a class="px-4 shadow-sm btn btn-primary" href="{{ route('quotation.create') }}">

                                        {{-- <i class="bi bi-plus-circle me-1"></i> --}}

                                        Add New Quotation

                                    </a>
                                @endcan

                            </div>



                            {{-- LEFT --}}

                            <div class="gap-2 d-flex">

                            </div>



                        </div>



                        {{-- Table --}}

                        <div class="table-responsive">

                            <table class="table table-bordered" id="quotation_table">

                                <thead class="bg-light">

                                    <tr>

                                        <th>S No.</th>

                                        <th>Quote No</th>

                                        <th>Quote Date</th>

                                        <th>Enquiry No</th>

                                        <th>Dealer Name</th>

                                        <th>GST (₹)</th>

                                        <th>Total Amount (₹)</th>

                                        <th>Revisions</th>

                                        <th>Status</th>

                                        <th>Actions</th>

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





    <div class="modal fade bd-example-modal-xl" id="revisionModal" tabindex="-1">

        <div class="modal-dialog modal-xl">

            <div class="modal-content">



                <div class="modal-header">

                    <h5 class="modal-title">Revision List</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>



                <div class="modal-body table-responsive" style="overflow-x: scroll;">

                    <table class="table text-center table-bordered">

                        <thead>

                            <tr>

                                <th>S No.</th>

                                <th>Quote No</th>

                                <th>Quote Date</th>

                                <th>Enquiry No</th>

                                <th>Dealer Name</th>

                                <th>GST (₹)</th>

                                <th>Total Amount (₹)</th>

                                <th>Revisions</th>

                                <th>Status</th>

                                <th>Action</th>

                            </tr>

                        </thead>

                        <tbody id="revisionTableBody">

                        </tbody>

                    </table>

                </div>



            </div>

        </div>

    </div>
    <div class="modal fade" id="quotationWhatsappModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">

                <form id="sendQuotationWhatsappForm" method="POST" action="{{ route('quotation.send_whatsapp') }}">

                    @csrf

                    <input type="hidden" id="quotation_id_whatsapp" name="quotation_id">

                    <div class="modal-header">

                        <h5 class="modal-title">

                            <i class="bi bi-whatsapp text-success me-2"></i>

                            Send Quotation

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

                                    Quotation PDF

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

                    url: '/quotation/' + id + '/whatsapp-details',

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



            let allEnqNos = $('#enq_no option').clone();

            let allQuoteNos = $('#quotation_no option').clone();



            function filterDropdowns(source) {

                let dealerId = $('#dealer_id').val();

                let enqNo = $('#enq_no').val();

                let quoteNo = $('#quotation_no').val();



                if (source === 'dealer') {

                    // Re-populate Enquiry No

                    if ($('#enq_no').hasClass('select2-hidden-accessible')) {

                        $('#enq_no').select2('destroy');

                    }

                    $('#enq_no').empty();

                    allEnqNos.each(function() {

                        if (!dealerId || $(this).attr('data-dealer') == dealerId || $(this).val() === '') {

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

                } else if (source === 'enq_no') {

                    // Filter Quote No based on dealerId and enqNo

                    if ($('#quotation_no').hasClass('select2-hidden-accessible')) {

                        $('#quotation_no').select2('destroy');

                    }

                    $('#quotation_no').empty();

                    allQuoteNos.each(function() {

                        let matchDealer = !dealerId || $(this).attr('data-dealer') == dealerId;

                        let matchEnqNo = !enqNo || $(this).attr('data-enqno') == enqNo;

                        if ((matchDealer && matchEnqNo) || $(this).val() === '') {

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

                    // Filter Enquiry No based on dealerId and quoteNo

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

                        let matchDealer = !dealerId || $(this).attr('data-dealer') == dealerId;

                        let matchQuoteNo = !quoteNo || $(this).val() == targetEnqNo;

                        if ((matchDealer && matchQuoteNo) || $(this).val() === '') {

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



            $('#dealer_id').on('change', function() {

                if ($(this).val()) {

                    $('#time_span').val('custom');

                    $('#from_date').val('').trigger('change');

                    $('#to_date').val('').trigger('change');

                }

                filterDropdowns('dealer');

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



            if ($('#dealer_id').val()) {

                filterDropdowns('dealer');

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

                    url: "{{ route('quotation.index') }}",

                    data: function(d) {

                        d.time_span = "{{ request('time_span', 'today') }}";

                        d.from_date = "{{ request('from_date') }}";

                        d.to_date = "{{ request('to_date') }}";

                        d.dealer_id = "{{ request('dealer_id') }}";

                        d.enq_no = "{{ request('enq_no') }}";

                        d.quotation_no = "{{ request('quotation_no') }}";

                        d.status = "{{ request('status') }}";

                    }

                },

                columns: [{

                        data: 'DT_RowIndex',

                        name: 'DT_RowIndex',

                        orderable: false,

                        searchable: false

                    },

                    {

                        data: 'quotation_no',

                        name: 'quotation_no'

                    },

                    {

                        data: 'quotation_date',

                        name: 'quotation_date'

                    },

                    {

                        data: 'enq_no',

                        name: 'enq_no'

                    },

                    {

                        data: 'dealer',

                        name: 'dealer'

                    },

                    {

                        data: 'gst_tax_amount',

                        name: 'gst_tax_amount'

                    },

                    {

                        data: 'amount',

                        name: 'grand_total_amount'

                    },

                    {

                        data: 'revisions',

                        name: 'revisions',

                        orderable: false,

                        searchable: false,

                        class: 'text-center'

                    },

                    {

                        data: 'status',

                        name: 'status',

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

                                text: "<i class='bi bi-file-earmark-excel'></i> Excel",

                                title: "Quotation Management Details ",

                                exportOptions: {

                                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8],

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



            let dt = new DataTable("#quotation_table", options);

        });



        function showRevisions(enquiry_id) {



            fetch(`/quotation/revisions/${enquiry_id}`)

                .then(res => res.json())

                .then(data => {



                    let html = '';



                    // ✅ 🔥 IMPORTANT: check once

                    let hasWon = data.some(q => q.status === 'Won');



                    const statusColors = {

                        'New': 'primary',

                        'Quoted': 'warning',

                        'Follow-up': 'info',

                        'Won': 'success',

                        'Lost': 'danger',

                        'Pending': 'warning',

                        'Deferred': 'secondary',

                        'Rejected': 'danger'

                    };

                    data.forEach(q => {



                        let color = statusColors[q.status] || 'secondary';



                        let statusBadge = `

    <span class="badge rounded-pill bg-${color}-light text-${color} border border-${color}">

        ${q.status}

    </span>

`;

                        if (q.status === 'Revised') {

                            statusBadge = `

        <span class="badge rounded-pill bg-orange-light text-orange border border-orange">

            Revised

        </span>

    `;

                        }

                        let convertBtn = '';



                        if (hasWon) {

                            // ❌ if ANY is Won → disable ALL

                            convertBtn = `

                        

                    `;

                        } else {

                            // ✅ otherwise allow

                            convertBtn = `

                        <a href="/sales-order/quotation/${q.id}/create" 

                           class="btn btn-sm btn-success">

                           Convert to Sales Order

                        </a>

                    `;

                        }



                        html += `

                    <tr>

                        <td>${q.quotation_date}</td>

                        <td><a href="/quotation/${q.id}" target="_blank">${q.quotation_no}</a></td>

                        <td>${q.quotation_date}</td>

                        <td>${q.enquiry ? q.enquiry.enq_no : '-'}</td>

                        <td>${q.dealer ? q.dealer.name : '-'}</td>

                        <td>₹ ${q.gst_tax_amount}</td>

                        <td>₹ ${q.grand_total_amount}</td>

                        <td>R${q.revision_no}</td>

                        <td>${statusBadge}</td>

                        <td>${convertBtn}</td>

                    </tr>

                `;

                    });



                    document.getElementById('revisionTableBody').innerHTML = html;



                    let modal = new bootstrap.Modal(document.getElementById('revisionModal'));

                    modal.show();

                });

        }
    </script>





    <script>
        function exportTableToExcel() {

            let table = document.querySelector("table").outerHTML;

            let url = 'data:application/vnd.ms-excel,' + encodeURIComponent(table);



            let link = document.createElement("a");

            link.href = url;

            link.download = "quotation.xls";

            link.click();

        }



        function printTable() {

            let content = document.querySelector(".table-responsive").innerHTML;

            let win = window.open('', '', 'width=900,height=600');



            win.document.write('<html><head><title>Print</title>');

            win.document.write('</head><body>');

            win.document.write(content);

            win.document.write('</body></html>');



            win.document.close();

            win.print();

        }
    </script>
@endpush
