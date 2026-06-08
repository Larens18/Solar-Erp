@extends('layouts.main')
@section('title', 'Stock Transactions')

@push('styles')
    <style>
        #stockTransactionTable {
            width: 100% !important;
            border-collapse: collapse;
        }

        #stockTransactionTable thead th {
            background: #f8fafc;
            color: #111827;
            font-weight: 600;
            font-size: 14px;
            border-bottom: 1px solid #dbe2ea;
            white-space: nowrap;
        }

        #stockTransactionTable tbody td {
            vertical-align: middle;
            font-size: 14px;
            white-space: nowrap;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #ced4da;
            border-radius: 6px;
            padding: 5px 10px;
        }

        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #ced4da;
            border-radius: 6px;
            padding: 4px 8px;
        }

        .dt-buttons .btn {
            margin-right: 5px;
        }

        .badge {
            font-size: 12px;
            padding: 6px 10px;
            border-radius: 30px;
        }
    </style>
@endpush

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

            .select2-container--default .select2-selection--single {
                height: 38px;
                display: flex;
                align-items: center;
            }

            .select2-container--default .select2-selection--single .select2-selection__rendered {
                line-height: 38px;
            }
        </style>
        <div class="dashboard-header pagetitle">
            <h1>Stock Transactions</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Stock Transactions</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="border-0 shadow-sm card">
                        <div class="card-body">
                            {{-- Header Section --}}
                            <div class="pt-3 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <h5 class="mb-0 card-title">
                                    <i class="bi bi-journal-text me-2 fs-3 text-primary"></i>Stock Transactions
                                </h5>
                            </div>

                            <!-- FILTER FORM -->
                            <div class="row mb-4">
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">From Date</label>
                                    <input type="date" id="from_date" class="form-control" placeholder="dd-mm-yyyy">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label fw-bold">To Date</label>
                                    <input type="date" id="to_date" class="form-control" placeholder="dd-mm-yyyy">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Item Name</label>
                                    <select id="filter_item_id" class="form-select form-control">
                                        <option value="">-- All Items --</option>
                                        @foreach ($items as $itemId => $itemName)
                                            <option value="{{ $itemId }}">{{ $itemName }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label fw-bold">Transaction Type</label>
                                    <select id="filter_transaction_type" class="form-select">
                                        <option value="">All Types</option>
                                        @foreach ($transactionTypes as $type)
                                            <option value="{{ $type }}">{{ $type }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 d-flex align-items-end gap-2">
                                    <button type="button" id="filterBtn" class="btn btn-primary">
                                        <i class="bi bi-search"></i> Apply Filter
                                    </button>

                                    <button type="button" id="resetBtn" class="btn btn-secondary">
                                        <i class="bi bi-arrow-clockwise"></i> Reset
                                    </button>
                                </div>
                            </div>


                            <!-- TABLE -->
                            <div class="table-responsive">

                                <table id="stockTransactionTable" class="table table-bordered table-hover align-middle">

                                    <thead class="table-light">

                                        <tr>
                                            <th>S.No</th>
                                            <th>Transaction No</th>
                                            <th>Transaction Date</th>
                                            <th>Reference No</th>
                                            <th>Item Name</th>
                                            <th>Transaction Type</th>
                                            <th>Qty</th>
                                            <th>Before Stock</th>
                                            <th>After Stock</th>
                                            <th>Operation</th>
                                            <th>Created By</th>
                                            <th>Remarks</th>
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
    <script>
        $(document).ready(function() {

            // =========================================
            // DEFAULT DATE
            // =========================================

            const today = new Date();

            const year = today.getFullYear();

            const month = String(today.getMonth() + 1)
                .padStart(2, '0');

            const day = String(today.getDate())
                .padStart(2, '0');

            const formattedDate = `${year}-${month}-${day}`;

            $('#from_date').val(formattedDate);

            $('#to_date').val(formattedDate);

            // =========================================
            // SELECT 2
            // =========================================

            $('#filter_item_id').select2({

                width: '100%',

                placeholder: 'Search item...',

                allowClear: true
            });

            $('#filter_transaction_type').select2({

                width: '100%',

                placeholder: 'Search transaction type...',

                allowClear: true
            });

            // =========================================
            // DATATABLE
            // =========================================

            let table = $('#stockTransactionTable').DataTable({

                processing: true,

                serverSide: true,

                responsive: true,

                autoWidth: false,

                pageLength: 25,

                order: [
                    [1, 'desc']
                ],

                ajax: {

                    url: "{{ route('stock-transactions.index') }}",

                    data: function(d) {

                        d.item_id = $('#filter_item_id').val();

                        d.transaction_type = $('#filter_transaction_type').val();

                        d.from_date = $('#from_date').val();

                        d.to_date = $('#to_date').val();
                    }
                },

                dom: "<'row align-items-center mb-3'" +
                    "<'col-md-6 d-flex gap-2'B l>" +
                    "<'col-md-6 text-end'f>" +
                    ">" +
                    "rt" +
                    "<'row mt-3'" +
                    "<'col-md-6'i>" +
                    "<'col-md-6 text-end'p>" +
                    ">",

                buttons: [

                    {
                        extend: 'excelHtml5',

                        text: '<i class="bi bi-file-earmark-excel"></i> Excel',

                        className: 'btn btn-success btn-sm',

                        title: 'Stock Transactions',

                        exportOptions: {
                            columns: ':visible'
                        }
                    },

                    {
                        extend: 'print',

                        text: '<i class="bi bi-printer"></i> Print',

                        className: 'btn btn-dark btn-sm',

                        title: 'Stock Transactions',

                        exportOptions: {
                            columns: ':visible'
                        }
                    }

                ],

                columns: [

                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },

                    {
                        data: 'transaction_no',
                        name: 'transaction_no'
                    },

                    {
                        data: 'transaction_date',
                        name: 'transaction_date',
                        className: 'text-center'
                    },

                    {
                        data: 'reference',
                        name: 'reference',
                        orderable: false,
                        searchable: false
                    },

                    {
                        data: 'item_name',
                        name: 'item_name'
                    },

                    {
                        data: 'transaction_type_badge',
                        name: 'transaction_type',
                        className: 'text-center'
                    },

                    {
                        data: 'qty',
                        name: 'qty',
                        className: 'text-end'
                    },

                    {
                        data: 'before_stock',
                        name: 'before_stock',
                        className: 'text-end'
                    },

                    {
                        data: 'after_stock',
                        name: 'after_stock',
                        className: 'text-end'
                    },

                    {
                        data: 'operation',
                        name: 'operation',
                        className: 'text-center'
                    },

                    {
                        data: 'created_by_name',
                        name: 'created_by'
                    },

                    {
                        data: 'remarks',
                        name: 'remarks'
                    }

                ],

                language: {

                    search: "_INPUT_",

                    searchPlaceholder: "Search transactions...",

                    lengthMenu: "Show _MENU_ rows",

                    processing: `
                    <div class="py-3">
                        <div class="spinner-border text-primary"></div>
                    </div>
                `
                }

            });

            // =========================================
            // APPLY FILTER
            // =========================================

            $('#filterBtn').on('click', function(e) {

                e.preventDefault();

                table.ajax.reload();
            });

            // =========================================
            // RESET FILTER
            // =========================================

            $('#resetBtn').on('click', function(e) {

                e.preventDefault();

                $('#filter_item_id')
                    .val('')
                    .trigger('change');

                $('#filter_transaction_type')
                    .val('')
                    .trigger('change');

                $('#from_date').val(formattedDate);

                $('#to_date').val(formattedDate);

                table.ajax.reload();
            });

        });
    </script>



@endsection

@push('scripts')
@endpush
