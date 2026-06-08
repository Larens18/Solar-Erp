@extends('layouts.main')
@section('title', 'Item Master')

@section('content')
    <main id="main" class="main">
        @include('partials.alert.index')

        <div class="dashboard-header pagetitle">
            <h1>Item Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Inventory Management</li>
                </ol>
            </nav>
        </div>
<style>
    .th{
        text-align: center;
    }
</style>
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            {{-- Header Section --}}
                            <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-box-seam me-2 fs-3 text-primary"></i>Item List
                                </h5>
                                @can('ItemMaster-Create')
                                <a class="btn btn-primary px-4 shadow-sm" href="{{ route('item-master.create') }}">
                                    <i class="bi bi-plus-circle me-1"></i> Add New Item
                                </a>
                                @endcan
                            </div>

                            <div class="table-responsive" style="overflow:visible;">
                                <table id="Item_Master_table" class="table table-bordered table-hover align-middle"
                                    style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th  class="text-center">S.No</th>
                                            <th  class="text-center">Item Name</th>
                                            <th  class="text-center">Category</th>
                                            <th  class="text-center">Brand</th>
                                            <th  class="text-center">Unit</th>
                                            <th  class="text-center">HSN Code</th>
                                            <th class="text-center">Purchase Price</th>
                                            <th class="text-center">Selling Price</th>
                                            <th  class="text-center">Status</th>
                                            <th  class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- DataTables will load data dynamically via Ajax -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <!-- Change Price Modal -->
        <div class="modal fade" id="changePriceModal" tabindex="-1" aria-labelledby="changePriceModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="changePriceForm" method="POST" action="">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="changePriceModalLabel">Change Price</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold"> Date & Time</label>
                                <input type="text" class="form-control" id="modal_current_datetime" readonly>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Purchase Price <span class="text-danger">*</span></label>
                                    <input type="text" name="purchase_price" id="modal_purchase_price" class="form-control" required
                                        oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1'); calculateModalSellingPrice();">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Margin % <span class="text-danger">*</span></label>
                                    <input type="text" name="margin_percentage" id="modal_margin_percentage" class="form-control" required
                                        oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1'); calculateModalSellingPrice();">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Selling Price <span class="text-danger">*</span></label>
                                <input type="text" name="selling_price" id="modal_selling_price" class="form-control" required
                                    oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1');">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Remarks</label>
                                <textarea name="remarks" id="modal_remarks" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Yajra DataTable Initialization with identical master styling and layout
            let isMobile = window.matchMedia("(max-width: 768px)").matches;
            
            let options = {
                processing: true,
                serverSide: true,
                 destroy: true,
                ajax: "{{ route('item-master.index') }}",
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
                        }); // बॉक्स की लिमिट पूरी तरह हटा देगा
                    } else {
                        $scrollBody.css({
                            'height': '450px',
                            'max-height': '450px'
                        }); // वापस 450px का बॉक्स बना देगा
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'category', name: 'category' },
                    { data: 'brand', name: 'brand' },
                    { data: 'unit', name: 'unit' },
                    { data: 'hsn_code', name: 'hsn_code', defaultContent: 'N/A' },
                    { data: 'purchase_price', name: 'purchase_price', defaultContent: 'N/A' },
                    { data: 'selling_price', name: 'selling_price', defaultContent: 'N/A' },
                    { data: 'status', name: 'status', orderable: false, searchable: false, class: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, class: 'text-center' }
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
                                title: "Item Master Details",
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8], // Exclude Action Column from export
                                    format: {
                                        body: function (data, row, column, node) {
                                            // HTML tags ko clear karke text clean karein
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
                    right: 1, // End column (Action) sticky on desktop
                };
            }

            $('#Item_Master_table').DataTable(options);

            $(document).on('click', '.inactive-button', function(e) {
                e.preventDefault();
                var form = $(this).closest('form');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this item to Inactive?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Inactive it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            $(document).on('click', '.activate-button', function(e) {
                e.preventDefault();
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this item to Active?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Activate it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            $(document).on('click', '.delete-permanent-button', function(e) {
                e.preventDefault();
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This will permanently delete the item! This action CANNOT be undone.",
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, DELETE it forever!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // Robust fix: move dropdown to body to avoid ANY clipping by table containers
            var $dropdownMenu;
            $('.table-responsive').on('show.bs.dropdown', function(e) {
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
                    'min-width': '150px' // Ensure text is not squished
                });
            });

            $('.table-responsive').on('hide.bs.dropdown', function(e) {
                if ($dropdownMenu) {
                    $(e.target).closest('.dropdown').append($dropdownMenu.detach());
                    $dropdownMenu.hide();
                }
            });

            // Adjust dropdown position on window resize
            $(window).on('resize', function() {
                $('.dropdown-menu.show').removeClass('show').hide();
            });

            // Change Price Modal trigger
            $(document).on('click', '.change-price-btn', function() {
                let id = $(this).data('id');
                let purchase = $(this).data('purchase');
                let margin = $(this).data('margin');
                let selling = $(this).data('selling');
                let remarks = $(this).data('remarks');
                
                // Set form action dynamically
                let url = "{{ route('item-master.update-price', ':id') }}";
                url = url.replace(':id', id);
                $('#changePriceForm').attr('action', url);
                
                // Set current date time
                let now = new Date();
                let datetimeStr = now.toLocaleString();
                $('#modal_current_datetime').val(datetimeStr);

                // Populate fields
                $('#modal_purchase_price').val(purchase);
                $('#modal_margin_percentage').val(margin);
                $('#modal_selling_price').val(selling);
                $('#modal_remarks').val(remarks);
                
                $('#changePriceModal').modal('show');
            });
        });

        function calculateModalSellingPrice() {
            let purchasePrice = parseFloat(document.getElementById('modal_purchase_price').value) || 0;
            let marginPercentage = parseFloat(document.getElementById('modal_margin_percentage').value) || 0;
            let marginAmount = purchasePrice * (marginPercentage / 100);
            let sellingPrice = purchasePrice + marginAmount;
            document.getElementById('modal_selling_price').value = sellingPrice.toFixed(2);
        }
    </script>
@endpush
