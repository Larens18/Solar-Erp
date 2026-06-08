@extends('layouts.main')
@section('title', 'Kit Master')

@section('content')
    <main id="main" class="main">
        @include('partials.alert.index')
        <div class="dashboard-header pagetitle">
            <h1>Kit Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Inventory</a></li>
                    <li class="breadcrumb-item active">Kit Master</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            {{-- Header Section --}}
                            <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-box-seam me-2 fs-3 text-primary"></i>Kit Master
                                </h5>
                                @can('KitMaster-Create')
                                    <div>
                                        <a class="btn btn-primary px-4 shadow-sm" href="{{ route('kit-master.create') }}">
                                            <i class="bi bi-plus-circle me-1"></i> Add New Kit
                                        </a>
                                    </div>
                                @endcan
                            </div>

                            <div class="table-responsive">
                                <table id="Kit_Master_table" class="table table-bordered table-hover align-middle"
                                    style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th  class="text-center" >S.No</th>
                                            <th class="text-center" >Kit</th>
                                            <th class="text-center" >Capacity</th>
                                            <th class="text-center" >Total Item</th>
                                            <th class="text-center" >Purchase Price</th>
                                            <th class="text-center" >Selling Price</th>
                                            <th class="text-center" >Kit Price</th>
                                            <th class="text-center" >status</th>
                                            <th  class="text-center" >Action</th>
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

    {{-- Kit Items Modal --}}
    <div class="modal fade" id="kitItemsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Kit Items: <span id="modalKitName"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Item</th>
                                    <th>Brand</th>
                                    <th>Unit</th>
                                    <th>Qty</th>
                                    <th>Purchase Price</th>
                                    <th>Selling Price</th>
                                    <th>Remark</th>
                                    <th>Item Status</th>
                                </tr>
                            </thead>
                            <tbody id="kitItemsBody">
                                {{-- Loaded via AJAX --}}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Change Price Modal -->
    <div class="modal fade" id="changeKitPriceModal" tabindex="-1" aria-labelledby="changeKitPriceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="changeKitPriceForm" method="POST" action="">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="changeKitPriceModalLabel">Update Kit Price</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold"> Date & Time</label>
                            <input type="text" class="form-control" id="modal_kit_datetime" readonly>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Purchase Price <span class="text-danger">*</span></label>
                                <input type="text" name="purchase_price" id="modal_kit_purchase_price" class="form-control" required
                                    oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1');">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Selling Price <span class="text-danger">*</span></label>
                                <input type="text" name="selling_price" id="modal_kit_selling_price" class="form-control" required
                                    oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1');">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kit Price <span class="text-danger">*</span></label>
                            <input type="text" name="kit_price" id="modal_kit_price" class="form-control" required
                                oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1');">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Remarks</label>
                            <textarea name="remark" id="modal_kit_remark" class="form-control" rows="2"></textarea>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Yajra Ajax DataTable Setup
            let isMobile = window.matchMedia("(max-width: 768px)").matches;
            
            let options = {
                processing: true,
                serverSide: true,
                destroy: true,
                ajax: "{{ route('kit-master.index') }}",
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
                    { data: 'kit_name', name: 'kit_name' },
                    { data: 'capacity', name: 'capacity' },
                    { data: 'total_items', name: 'total_items', orderable: false, searchable: false, class: 'text-center' },
                    { data: 'purchase_price', name: 'purchase_price', orderable: false, searchable: false },
                    { data: 'selling_price', name: 'selling_price', orderable: false, searchable: false },
                    { data: 'kit_price', name: 'kit_price', orderable: false, searchable: false },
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
                                text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                                className: "btn btn-success btn-sm",
                                action: function (e, dt, node, config) {
                                    window.location.href = "{{ route('kit-master.export') }}";
                                }
                            },
                        ],
                    },
                },
            };

            if (!isMobile) {
                options.fixedColumns = {
                    right: 1, // Action column sticky on desktop
                };
            }

            $('#Kit_Master_table').DataTable(options);

            // Kit items modal script
            $(document).on('click', '.view-kit-items', function() {
                let kitId = $(this).data('id');
                let kitName = $(this).data('name');
                $('#modalKitName').text(kitName);
                $('#kitItemsBody').html('<tr><td colspan="7" class="text-center">Loading...</td></tr>');
                $('#kitItemsModal').modal('show');

                $.ajax({
                    url: "{{ url('kit-master') }}/" + kitId,
                    type: 'GET',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function(response) {
                        let rows = '';
                        if (response.items && response.items.length > 0) {
                            response.items.forEach(item => {
                                let childKit = item.child_kit || item.childKit;
                                if (childKit) {
                                    rows += `<tr>
                                        <td><span class="badge bg-info-light text-info border border-info px-2">Sub-Kit</span></td>
                                        <td><strong>${childKit.kit_name}</strong></td>
                                        <td>-</td>
                                        <td>${childKit.unit ? childKit.unit.name : '-'}</td>
                                        <td>${item.qty}</td>
                                        <td>${childKit.purchase_price || '-'}</td>
                                        <td>${childKit.selling_price || '-'}</td>
                                        <td>${item.remark ? item.remark : '-'}</td>
                                        <td>
                                            ${childKit.deleted_at == null 
                                                ? '<span class="badge rounded-pill bg-success-light text-success border border-success px-3">Active</span>' 
                                                : '<span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">Inactive</span>'}
                                        </td>
                                    </tr>`;
                                } else {
                                    rows += `<tr>
                                        <td>${item.category ? item.category.name : '-'}</td>
                                        <td>${item.item ? item.item.name : '-'}</td>
                                        <td>${item.brand ? item.brand.name : '-'}</td>
                                        <td>${item.unit ? item.unit.name : '-'}</td>
                                        <td>${item.qty}</td>
                                        <td>${item.purchaseprice || '-'}</td>
                                        <td>${item.sellingprice || '-'}</td>
                                        <td>${item.remark ? item.remark : '-'}</td>
                                        <td>
                                            ${item.item && item.item.deleted_at == null 
                                                ? '<span class="badge rounded-pill bg-success-light text-success border border-success px-3">Active</span>' 
                                                : '<span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">Inactive</span>'}
                                        </td>
                                    </tr>`;
                                }
                            });
                        } else {
                            rows = '<tr><td colspan="7" class="text-center">No items found</td></tr>';
                        }
                        $('#kitItemsBody').html(rows);
                    },
                    error: function() {
                        $('#kitItemsBody').html('<tr><td colspan="7" class="text-center text-danger">Error loading data</td></tr>');
                    }
                });
            });

            // Smart Delete / Inactive Scripts
            $(document).on('click', '.inactive-button', function(e) {
                e.preventDefault();
                var form = $(this).closest('form');
                var activeUsage = parseInt($(this).data('active-usage')) || 0;

                if (activeUsage > 0) {
                    Swal.fire({
                        title: 'Cannot Inactivate',
                        text: "This Kit is actively used in " + activeUsage + " record(s). Please remove references first.",
                        icon: 'error',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this Kit to Inactive?",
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
                    text: "You want to set this Kit to Active?",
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
                    text: "This will permanently delete the Kit! This action CANNOT be undone.",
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

            // Change Kit Price Modal trigger
            $(document).on('click', '.change-kit-price-btn', function() {
                let id = $(this).data('id');
                let purchase = $(this).data('purchase');
                let selling = $(this).data('selling');
                let kitPrice = $(this).data('kit');
                let remark = $(this).data('remark');
                
                // Set form action dynamically
                let url = "{{ route('kit-master.update-price', ':id') }}";
                url = url.replace(':id', id);
                $('#changeKitPriceForm').attr('action', url);
                
                // Set current date time
                let now = new Date();
                let datetimeStr = now.toLocaleString();
                $('#modal_kit_datetime').val(datetimeStr);

                // Populate fields
                $('#modal_kit_purchase_price').val(purchase);
                $('#modal_kit_selling_price').val(selling);
                $('#modal_kit_price').val(kitPrice);
                $('#modal_kit_remark').val(remark);
                
                $('#changeKitPriceModal').modal('show');
            });
        });
    </script>
@endsection
