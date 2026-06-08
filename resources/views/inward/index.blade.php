@extends('layouts.main')
@section('title', 'Inward')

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
            <h1>Inward</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Inward</li>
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
                                    <i class="bi bi-journal-text me-2 fs-3 text-primary"></i>Inward
                                </h5>
                                <div class="col-md-12 col-sm-12 d-flex justify-content-end">
                                    @can('Inward-Create')
                                        <a class="btn btn-primary" href="{{ route('inward.create') }}">
                                            <i class="bi bi-plus-circle"></i> Add New Inward
                                        </a>
                                    @endcan

                                </div>
                            </div>
                            <!-- TABLE -->
                            <div class="table-responsive">
                                <table id="InwardTable" class="table table-bordered table-hover align-middle">

                                    <thead class="table-light">

                                        <tr>
                                            <th>S.No</th>
                                            <th>Inward No</th>
                                            <th>Inward Date</th>
                                            <th>Supplier Name</th>
                                            <th>Bill Number</th>
                                            <th>Total Items</th>
                                            <th>Total Qty</th>
                                            <th>Vehicle No</th>
                                            <th>Unloading Supervisor</th>
                                            <th>Created By</th>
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
    </main>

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



@endsection

@push('scripts')
    <script>
        $(document).on('click', '.view-items', function() {

            let items = $(this).data('items');

            let html = '';

            let grandTotal = 0;
            let totalQty = 0;

            $.each(items, function(index, item) {

                grandTotal += parseFloat(item.total_amount);
                totalQty += parseFloat(item.qty);

                html += `
            <tr>

                <td>${index + 1}</td>

                <td>
                    <strong>${item.item_name ?? ''}</strong>
                </td>

                <td>${item.category ?? ''}</td>

                <td>${item.brand ?? ''}</td>

                <td>${item.unit ?? ''}</td>

                <td>${item.hsn_code ?? ''}</td>

                <td>
                    ₹ ${parseFloat(item.purchase_price).toFixed(2)}
                </td>

               

                <td>
                    ${parseFloat(item.qty).toFixed(2)}
                </td>

                <td class="fw-bold text-primary">
                    ₹ ${parseFloat(item.total_amount).toFixed(2)}
                </td>

            </tr>
        `;
            });

            $('#itemsTableBody').html(html);

            $('#totalQty').html(totalQty.toFixed(2));

            $('#grandTotal').html(
                '₹ ' + grandTotal.toFixed(2)
            );

            $('#itemsModal').modal('show');

        });
    </script>
    <script>
        $(document).ready(function() {

            $('#inwardTable').DataTable({

                processing: true,

                responsive: true,

                pageLength: 10,

                ordering: true,

                searching: true,

                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],

                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search Inward..."
                }

            });

        });
    </script>
    <script>
        $(document).ready(function() {

            $('#InwardTable').DataTable({

                processing: true,

                serverSide: true,

                ajax: "{{ route('inward.data') }}",

                columns: [

                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        searchable: false,
                        orderable: false
                    },

                    {
                        data: 'inward_number',
                        name: 'inward_number'
                    },

                    {
                        data: 'inward_date',
                        name: 'inward_date'
                    },

                    {
                        data: 'supplier_name',
                        name: 'supplier.name'
                    },

                    {
                        data: 'bill_no',
                        name: 'bill_no'
                    },

                    {
                        data: 'total_items',
                        name: 'total_items',
                        searchable: false,
                        orderable: false
                    },

                    {
                        data: 'total_qty',
                        name: 'total_qty',
                        searchable: false
                    },

                    {
                        data: 'vehicle_number',
                        name: 'vehicle_number'
                    },

                    {
                        data: 'supervisor',
                        name: 'unloadingSupervisor.first_name'
                    },

                    {
                        data: 'created_by',
                        name: 'createdBy.first_name'
                    },

                    {
                        data: 'action',
                        name: 'action',
                        searchable: false,
                        orderable: false
                    }
                ]

            });

        });
    </script>
@endpush
