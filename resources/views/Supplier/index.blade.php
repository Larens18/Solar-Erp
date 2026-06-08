@extends('layouts.main')
@section('title', ' Supplier Master ')
@section('content')
    <main id="main" class="main">
        @include('partials.alert.index')


        <div class="dashboard-header pagetitle">
            <h1>Supplier Master Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Supplier Master</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="row pt-2 mb-4 align-items-center">
                                <div class="col-md-6 col-sm-12">
                                    <h4 class="text-primary fw-bold mb-0">
                                        <i class="bi bi-people-fill me-2 fs-3"></i>Supplier Management
                                    </h4>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end">
                                    @can('Supplier-Create')
                                        <a class="btn btn-primary px-4 shadow-sm" href="{{ route('supplier.create') }}">
                                            <i class="bi bi-plus-circle me-1"></i> Add New Supplier
                                        </a>
                                    @endcan
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="Supplier_Management_table" class="table table-bordered table-hover align-middle"
                                    style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">S.No</th>
                                            <th class="text-center">Supplier Name</th>
                                            <th class="text-center">Mobile</th>
                                            <th class="text-center">GST No</th>
                                            <th class="text-center">City</th>
                                            <th class="text-center">State</th>
                                            <th class="text-center">Pincode</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Yajra AJAX dynamic data -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <script>
            $(document).ready(function() {
                let table = $('#Supplier_Management_table').DataTable({
                    processing: true,
                    serverSide: true,
                    destroy: true,
                    ajax: "{{ route('supplier.index') }}",
                    responsive: true,
                    fixedHeader: true,
                    paging: true,
                    scrollX: true,
                    scrollY: "450px",
                    scrollCollapse: true,
                    lengthMenu: [
                        [10, 25, 50, -1],
                        [10, 25, 50, "All"]
                    ],
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        },
                        {
                            data: 'name',
                            name: 'name',
                           
                        },
                        {
                            data: 'mobile',
                            name: 'mobile',

                            render: function(data) {
                                return data ? data : 'N/A';
                            }
                        },
                        {
                            data: 'gst_no',
                            name: 'gst_no',

                            render: function(data) {
                                return data ? data : 'N/A';
                            }
                        },
                        {
                            data: 'city',
                            name: 'city',

                            render: function(data) {
                                return data ? data : 'N/A';
                            }
                        },
                        {
                            data: 'state',
                            name: 'state',
                            

                            render: function(data) {
                                return data ? data : 'N/A';
                            }
                        },
                        {
                            data: 'pincode',
                            name: 'pincode',

                            render: function(data) {
                                return data ? data : 'N/A';
                            }
                        },
                        {
                            data: 'status',
                            name: 'status',
                            class:'text-center',
                        },
                        {
                            data: 'action',
                            name: 'action',
                            class:'text-center',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    layout: {
                        topStart: {
                            buttons: [{
                                    extend: 'pageLength'
                                },
                                {
                                    extend: 'excel',
                                    text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                                    className: 'btn btn-success btn-sm',
                                    title: 'Supplier Master Details (Yasham Solar Erp)',
                                    exportOptions: {
                                        columns: [0, 1, 2, 3, 4, 5, 6, 7],
                                        format: {
                                            body: function(data, row, column, node) {
                                                var text = $("<div>").html(data).text();
                                                return text.replace(/\s+/g, " ").trim();
                                            }
                                        }
                                    }
                                }
                            ]
                        }
                    },
                    drawCallback: function(settings) {
                        let api = this.api();
                        let pageLen = api.page.len();
                        let $scrollBody = $(api.table().container()).find('.dataTables_scrollBody');
                        if (pageLen === -1) {
                            $scrollBody.css({
                                'max-height': 'none',
                                'height': 'auto'
                            });
                        } else {
                            $scrollBody.css({
                                'max-height': '450px',
                                'height': 'auto'
                            });
                        }
                    }
                });

                // Lifecycle Handlers
                $(document).on('click', '.inactive-button', function() {
                    var form = $(this).closest('form');
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You want to set this supplier to Inactive?",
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

                $(document).on('click', '.activate-button', function() {
                    var form = $(this).closest('form');
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You want to set this supplier to Active?",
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
                        'min-width': '150px'
                    });
                });

                $('.table-responsive').on('hide.bs.dropdown', function(e) {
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
    </main>
@endsection
