@extends('layouts.main')
@section('title', 'Unit Master ')
@section('content')
    <main id="main" class="main">
        @include('partials.alert.index')

        <div class="dashboard-header pagetitle">
            <h1>Unit Master Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Unit Master </li>
                </ol>
            </nav>
        </div>
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="row pt-2 mb-3">
                                <div class="col-md-6 col-sm-12">
                                    <h5 class="card-title mb-0">
                                        <i class="bi bi-card-list me-2 fs-3 text-primary"></i>Unit Master List
                                    </h5>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end">
                                    {{-- @can('Unit-Create') --}}
                                    <a class="btn btn-primary" href="{{ route('units.create') }}">
                                        <i class="bi bi-plus-circle"></i> Add New Unit
                                    </a>
                                    {{-- @endcan --}}
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="Unit_Management_table" class="table table-bordered table-hover align-middle"
                                    style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">S.No</th>
                                            <th class="text-center">Unit Name</th>
                                            <th class="text-center">Code</th>
                                            <th class="text-center">Type</th>
                                            <th class="text-center">Decimal Allowed</th>
                                            <th class="text-center">Decimal</th>
                                            <th class="text-center">Status</th>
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
                ajax: "{{ route('units.index') }}",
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
                    let $scrollBody = $(api.table().container()).find(
                        '.dataTables_scrollBody, .dt-scroll-body');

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
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'code',
                        name: 'code'
                    },
                    {
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'decimal_allowed',
                        name: 'decimal_allowed',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'decimal',
                        name: 'decimal',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false,
                        class: 'text-center'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        class: 'text-center'
                    }
                ],
                layout: {
                    topStart: {
                        buttons: [{
                                extend: "pageLength",
                            },
                            {
                                extend: "excel",
                                text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                                className: "btn btn-success btn-sm",
                                title: "Unit Details",
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5, 6], // Exclude Action Column from export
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
            };

            if (!isMobile) {
                options.fixedColumns = {
                    right: 1, // Action column sticky on desktop
                };
            }

            // Initialize DataTable
            $('#Unit_Management_table').DataTable(options);

            // Inactive button handler
            $(document).on('click', '.inactive-button', function() {
                var form = $(this).closest('form');
                var activeUsage = parseInt($(this).data('active-usage')) || 0;

                if (activeUsage > 0) {
                    Swal.fire({
                        title: 'Cannot Inactivate',
                        text: "This Unit is actively used in " + activeUsage +
                            " record(s). Please remove references first.",
                        icon: 'error',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this unit to Inactive?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Inactivate it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // Activate button handler
            $(document).on('click', '.activate-button', function() {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this unit to Active?",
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

            // Delete button handler
            $(document).on('click', '.delete-permanent-button', function() {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This will permanently delete the unit! This action CANNOT be undone.",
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
