@extends('layouts.main')
@section('title', 'Godown Master')
@section('content')
    <main id="main" class="main">
        @include('partials.alert.index')
        <div class="dashboard-header pagetitle">
            <h1>Godown Master Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Godown Master</li>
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
                                    <h4 class="text-primary h4">Godown List</h4>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end">
                                    <a class="btn btn-primary" href="{{ route('godowns.create') }}">
                                        <i class="bi bi-plus-circle"></i> Add New Godown
                                    </a>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="Godown_Management_table" class="table table-bordered table-hover align-middle"
                                    style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">S.No</th>
                                            <th class="text-center">Godown Name</th>
                                            <th class="text-center">Contractor</th>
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
    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            let table = $('#Godown_Management_table').DataTable({
                processing: true,
                serverSide: true,
                 destroy: true,
                ajax: "{{ route('godowns.index') }}",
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
                    { data: 'contractor_name', name: 'contractor_name' },
                    { data: 'city', name: 'city' },
                    { data: 'state', name: 'state' },
                    { data: 'pincode', name: 'pincode' },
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
                                title: 'Godown Master Details (Yasham Solar Erp)',
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5],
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
                    text: "You want to set this godown to Inactive?",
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
                    text: "You want to set this godown to Active?",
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