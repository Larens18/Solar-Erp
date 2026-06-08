@extends('layouts.main')
@section('title', 'Item Price Master')
@section('content')
    <main id="main" class="main">
        @include('partials.alert.index')
        <div class="dashboard-header pagetitle">
            <h1>Item Price Master Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Item Price Master</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="row pt-2 mb-3">
                                <div class="col-md-6 col-sm-12">
                                    <h5 class="card-title mb-0">
                                    <i class="bi bi-currency-rupee me-2 fs-3 text-primary"></i>Item Price List
                                </h5>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end">
                                    <a class="btn btn-primary" href="{{ route('item_kit_price_master.create') }}">
                                        <i class="bi bi-plus-circle"></i> Add New Item Price
                                    </a>
                                </div>
                            </div>
                            {{-- @dd(''); --}}
                            <div class="table-responsive">
                                <table id="Price_Management_table" class="table table-bordered table-hover align-middle"
                                    style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">S.No</th>
                                            <th class="text-center">Item Name</th>
                                            <th class="text-center">Purchase Price</th>
                                            <th class="text-center">Selling Price</th>
                                            <th class="text-center">Created By</th>
                                            <th class="text-center">Created Date</th>
                                            <th class="text-center">Action</th>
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
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let isMobile = window.matchMedia("(max-width: 768px)").matches;
            
            let options = {
                processing: true,
                serverSide: true,
                 destroy: true,
                ajax: "{{ route('item_kit_price_master.index') }}",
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
                    { data: 'item_name', name: 'item_name' },
                    { data: 'purchase_price', name: 'purchase_price' },
                    { data: 'selling_price', name: 'selling_price' },
                    { data: 'creator', name: 'creator' },
                    { data: 'created_date', name: 'created_date' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, class: 'text-center'}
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
                                title: "Item Price Details",
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5], // Exclude Action Column from export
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
                    right: 1, // Action column sticky on desktop
                };
            }

            // Initialize DataTable
            $('#Price_Management_table').DataTable(options);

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
@endpush
