@extends('layouts.main')
@section('title', 'Item Store')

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
            <h1>Item Store</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Item Store</li>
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
                                    <i class="bi bi-box-seam me-2 fs-3 text-primary"></i>Item Store
                                </h5>
                                <!-- ACTION BUTTONS -->
                                <div class="d-flex flex-wrap gap-2">
                                    
                                    @can('StockAdjustment-Create')

                                    <a href="{{ route('stock-adjustment.create') }}" class="btn btn-warning px-4 py-2 rounded-3 shadow-sm fw-semibold">
                                        <i class="bi bi-sliders me-1"></i>
                                        Stock Adjustment
                                    </a>
                                    @endcan


                                    @can('StockAdjustment-Add_opening_Stock')
                                        <a href="{{ route('item-store.create') }}"
                                            class="btn btn-success px-4 py-2 rounded-3 shadow-sm fw-semibold">
                                            <i class="bi bi-plus-circle me-1"></i>
                                            Add Opening Stock
                                        </a>
                                    @endcan

                                </div>
                            </div>

                            <!-- TABLE -->
                            <div class="table-responsive">

                                <table id="stock_item_store_table" class="table align-middle table-hover table-bordered">

                                    <thead class="table-light">
                                        <tr>
                                            <th width="60">#</th>
                                            <th>Item Name</th>
                                            <th>Category</th>
                                            <th>Unit</th>
                                            <th>HSN</th>
                                            <th class="text-center">Available Qty</th>
                                            {{-- <th class="text-end">Purchase Value</th>
                                                <th class="text-end">Sell Value</th> --}}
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

    <div class="modal fade" id="itemsModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Item StoreItems</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" style="overflow-x: scroll;">
                    <div id="itemsLoader" class="text-center">Loading...</div>
                    <div id="itemsContent" style="display:none;"></div>
                </div>

            </div>
        </div>
    </div>

    {{-- ===== FOLLOW UP MODAL ===== --}}
    <script>
        $(document).ready(function() {
            let isMobileLocal = window.matchMedia("(max-width: 768px)").matches;
            let options = {
                processing: true,
                serverSide: true,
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
                ajax: "{{ route('item-store.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,

                    },
                    {
                        data: 'item_name',
                        name: 'item_name'
                    },
                    {
                        data: 'category',
                        name: 'category'
                    },
                    {
                        data: 'unit',
                        name: 'unit'
                    },
                    {
                        data: 'hsn',
                        name: 'hsn'
                    },
                    {
                        data: 'available_qty',
                        name: 'available_qty',
                        className: 'text-center'
                    }
                    // {
                    //     data: 'purchase_value',
                    //     name: 'purchase_value',
                    // },
                    // {
                    //     data: 'selling_value',
                    //     name: 'selling_value',
                    // }
                ],
                layout: {
                    topStart: {
                        buttons: [{
                                extend: "pageLength",
                            },
                            {
                                extend: "excel",
                                text: "<i class='bi bi-file-earmark-excel'></i> Excel",
                                title: "Item Store Details ",
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5],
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

            $('#stock_item_store_table').DataTable(options);
        });
    </script>

@endsection

@push('scripts')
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
