@extends('layouts.main')
@section('title', 'Warehouse Master')
@section('content')
    <main id="main" class="main">
        @include('partials.alert.index')

        <div class="dashboard-header pagetitle">
            <h1>Warehouse Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Warehouse Management</li>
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
                                    <i class="bi bi-building me-2 fs-3 text-primary"></i>Warehouse List
                                </h5>
                                @can('Warehouse-Create')
                                    <a class="btn btn-primary px-4 shadow-sm" href="{{ route('warehouse.create') }}">
                                        <i class="bi bi-plus-circle me-1"></i> Add New Warehouse
                                    </a>
                                @endcan
                            </div>

                            <div class="table-responsive">
                                <table id="Warehouse_Management_table"
                                    class="table table-bordered table-hover align-middle w-100">
                                    <thead class="table-light">
                                        <tr>
                                            <th  class="text-center">S.No</th>
                                            <th  class="text-center">Warehouse Name</th>
                                            <th  class="text-center">Incharge Name</th>
                                            <th  class="text-center">Mobile No</th>
                                            <th  class="text-center">GST No</th>
                                            <th  class="text-center">PAN No</th>
                                            <th  class="text-center">City</th>
                                            <th  class="text-center">State</th>
                                            <th  class="text-center">Status</th>
                                            <th  class="text-center">Action</th>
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
    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            let table = $('#Warehouse_Management_table').DataTable({
                processing: true,
                serverSide: true,
                 destroy: true,
                ajax: "{{ route('warehouse.index') }}",
                responsive: true,
                fixedHeader: true,
                paging: true,
                scrollX: true,
                scrollY: 450,
                scrollCollapse: false,
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
                drawCallback: function (settings) {
                    let api = this.api();
                    let pageLength = api.page.len();
                    let $scrollBody = $(api.table().container()).find('.dataTables_scrollBody, .dt-scroll-body');
                    if (pageLength === -1) {
                        $scrollBody.css({
                            'height': 'auto',
                            'max-height': 'none'
                        });
                    } else {
                        $scrollBody.css({
                            'height': '450px',
                            'max-height': '450px'
                        });
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'incharge_name', name: 'incharge_name' },
                    { data: 'incharge_mobile_no', name: 'incharge_mobile_no' },
                    { data: 'gst_no', name: 'gst_no' },
                    { data: 'pan', name: 'pan' },
                    { data: 'city', name: 'city' },
                    { data: 'state', name: 'state' },
                    { data: 'status', name: 'status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                layout: {
                    topStart: {
                        buttons: [
                            { extend: 'pageLength' },
                            {
                                extend: 'excel',
                                text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                                className: 'btn btn-success btn-sm',
                                title: 'Warehouse Master Details (Yasham Solar Erp)',
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5, 6, 7],
                                    format: {
                                        body: function (data, row, column, node) {
                                            var text = $("<div>").html(data).text();
                                            return text.replace(/\s+/g, " ").trim();
                                        }
                                    }
                                }
                            }
                        ]
                    }
                }
            });

            // Use delegation to support pagination in DataTables
            $(document).on('click', '.inactive-button', function () {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this warehouse to Inactive?",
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

            $(document).on('click', '.activate-button', function () {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this warehouse to Active?",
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

            // Robust fix: move dropdown to body to avoid ANY clipping by table containers
            var $dropdownMenu;
            $(document).on('show.bs.dropdown', '.table-responsive', function (e) {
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

            $(document).on('hide.bs.dropdown', '.table-responsive', function (e) {
                if ($dropdownMenu) {
                    $(e.target).closest('.dropdown').append($dropdownMenu.detach());
                    $dropdownMenu.hide();
                }
            });

            $(window).on('resize', function () {
                $('.dropdown-menu.show').removeClass('show').hide();
            });
        });
    </script>
@endpush