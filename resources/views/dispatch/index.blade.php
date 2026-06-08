@extends('layouts.main')
@section('title', 'Dispatch')

@section('content')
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
        </style>
        <div class="dashboard-header pagetitle">
            <h1>Dispatch</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Dispatch</li>
                </ol>
            </nav>
        </div>
        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="border-0 shadow-sm card">
                        <div class="card-body">
                            {{-- Header Section --}}
                            <div class="pt-3 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <h5 class="mb-0 card-title">
                                    <i class="bi bi-journal-text me-2 fs-3 text-primary"></i>Dispatch
                                </h5>
                                <div class="col-md-12 col-sm-12 d-flex justify-content-end">
                                    @can('Dispatch-Create')
                                        <a class="btn btn-primary" href="{{ route('dispatch.create') }}">
                                            <i class="bi bi-plus-circle"></i> Add New Dispatch
                                        </a>
                                    @endcan

                                </div>
                            </div>
                            <!-- TABLE -->
                            <div class="table-responsive">
                                <table id="InwardTable" class="table table-bordered table-hover align-middle">

                                    <thead class="table-light">

                                        <tr>
                                            <th>#</th>
                                            <th>Dispatch No</th>
                                            <th>Dispatch Date</th>
                                            <th>SO Number</th>
                                            <th>BOM Number</th>
                                            <th>Total Items</th>
                                            <th>Vehicle Number</th>
                                            <th>Driver Name</th>
                                            <th>Driver Phone</th>
                                            <th>LR / Docket No</th>
                                            <th>Expected Delivery</th>
                                            <th>Dispatched By</th>
                                            <th>Action</th>
                                        </tr>

                                    </thead>

                                </table>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </section>
        <div class="modal fade" id="itemsModal" tabindex="-1">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">

                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            Dispatch Items
                        </h5>

                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped">

                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Item</th>
                                        <th>Dispatch Qty</th>
                                        <th>Remark</th>
                                    </tr>
                                </thead>

                                <tbody id="itemsTableBody">

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>
            </div>
        </div>
        <script>
            $(document).on('click', '.view-items-btn', function() {

                let id = $(this).data('id');

                $.ajax({
                    url: "/dispatch/" + id + "/items",
                    type: "GET",

                    success: function(res) {

                        let rows = '';

                        if (res.items.length > 0) {

                            $.each(res.items, function(index, item) {

                                rows += `
                            <tr>
                                <td>${index + 1}</td>

                                <td>
                                    ${item.item_name ?? '-'}
                                </td>

                               

                                <td>
                                    <span class="badge bg-primary">
                                        ${item.dispatch_qty}
                                    </span>
                                </td>

                                <td>
                                    ${item.remark ?? '-'}
                                </td>
                            </tr>
                        `;
                            });

                        } else {

                            rows = `
                        <tr>
                            <td colspan="5" class="text-center">
                                No Items Found
                            </td>
                        </tr>
                    `;
                        }

                        $('#itemsTableBody').html(rows);

                        $('#itemsModal').modal('show');
                    }
                });

            });
        </script>
    </main>
    <script>
        $(document).ready(function() {

            $('#InwardTable').DataTable({

                processing: true,
                serverSide: true,

                ajax: "{{ route('dispatch.index') }}",

                columns: [

                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },

                    {
                        data: 'dispatch_number',
                        name: 'dispatch_number'
                    },

                    {
                        data: 'dispatch_date',
                        name: 'dispatch_date'
                    },

                    // SO NUMBER FIRST
                    {
                        data: 'so_number',
                        name: 'so_number'
                    },

                    // BOM NUMBER SECOND
                    {
                        data: 'bom_number',
                        name: 'bom_number'
                    },

                    {
                        data: 'total_items',
                        name: 'total_items',
                        orderable: false,
                        searchable: false
                    },

                    {
                        data: 'vehicle_number',
                        name: 'vehicle_number'
                    },

                    {
                        data: 'driver_name',
                        name: 'driver_name'
                    },

                    {
                        data: 'driver_phone',
                        name: 'driver_phone'
                    },

                    {
                        data: 'lr_docket_number',
                        name: 'lr_docket_number'
                    },

                    {
                        data: 'expected_delivery_date',
                        name: 'expected_delivery_date'
                    },

                    {
                        data: 'dispatch_by',
                        name: 'dispatch_by'
                    },

                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }

                ]

            });

        });
    </script>
    <!-- Items Modal -->
    <div class="modal fade" id="itemsModal" tabindex="-1">

        <div class="modal-dialog modal-xl">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Inward Item Details
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="table-responsive">

                        <table class="table table-bordered">

                            <thead class="table-light">

                                <tr>

                                    <th>#</th>
                                    <th>Item Name</th>
                                    <th>Category</th>
                                    <th>Brand</th>
                                    <th>Unit</th>
                                    <th>HSN</th>
                                    <th>Purchase Price</th>
                                    <th>Qty</th>
                                    <th>Total</th>

                                </tr>

                            </thead>

                            <tbody id="itemsTableBody">

                            </tbody>

                            <tfoot>

                                <tr>

                                    <th colspan="7" class="text-end">
                                        Grand Total
                                    </th>

                                    <th id="totalQty"></th>

                                    <th id="grandTotal"></th>

                                </tr>

                            </tfoot>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="modal fade" id="quotationWhatsappModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">

                <form id="sendQuotationWhatsappForm" method="POST" action="{{ route('dispatch.send_whatsapp') }}">

                    @csrf

                    <input type="hidden" id="quotation_id_whatsapp" name="dealer_dispatch_id">

                    <div class="modal-header">

                        <h5 class="modal-title">

                            <i class="bi bi-whatsapp text-success me-2"></i>

                            Send Dispatch Details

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

                                    {{-- Dispatch PDF --}}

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
    <script>
        $(document).on(
            'click',
            '.whatsappQuotationBtn',
            function() {

                let id = $(this).data('id');

                $.ajax({

                    url: '/dispatch/' + id + '/whatsapp-details',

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

@endsection
