@extends('layouts.main')
@section('title', 'HSN Master')
@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>HSN Code Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">HSN Code Master</li>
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
                                    <i class="bi bi-hash me-2 fs-3 text-primary"></i>HSN Code Master
                                </h5>

                                </div>

                                <div class="col-md-6 col-sm-12 d-flex justify-content-end">
                                    <a class="btn btn-primary" href="{{ route('hsn-masters.create') }}">
                                        <i class="bi bi-plus-circle"></i> Add New HSN
                                    </a>
                                </div>
                            </div>

                            @include('partials.alert.index')
                            <div class="alert alert-warning py-2">
                                <i class="fa-solid fa-circle-info"></i>
                                Note: </b>  <b>If HSN Code is already
                                mapped/used in any other module</b> , then the system will not allow Edit, Delete, or Inactive
                                actions for that HSN Code.

                            </div>
                            <div class="table-responsive">
                                <table id="Hsn_Master_table" class="table table-bordered table-hover align-middle"
                                    style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width: 5%;">#</th>
                                            <th class="text-center" style="width: 20%;">HSN Code</th>
                                            <th class="text-center" style="width: 15%;">GST (%)</th>
                                            <th class="text-center" style="width: 15%;">Effective Date</th>
                                            <th class="text-center" style="width: 15%;">Status</th>
                                            <th class="text-center" style="width: 10%;">Actions</th>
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

    </main><!-- End #main -->
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let isMobile = window.matchMedia("(max-width: 768px)").matches;
            
            let options = {
                processing: true,
                serverSide: true,
                 destroy: true,
                ajax: "{{ route('hsn-masters.index') }}",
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
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, },
                    { data: 'hsn_code', name: 'hsn_code', },
                    { data: 'gst', name: 'gst', },
                    { data: 'effective_date', name: 'effective_date', },
                    { data: 'status', name: 'status', orderable: false, searchable: false, class: 'text-center', },
                    { data: 'action', name: 'action', orderable: false, searchable: false, class: 'text-center', }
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
                                title: "HSN Master Details",
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4], // Exclude Action Column from export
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
            $('#Hsn_Master_table').DataTable(options);

            // Inactive sweetalert button
            $(document).on('click', '.inactive-button', function(e) {
                e.preventDefault();
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this HSN Code to Inactive?",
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

            // Activate sweetalert button
            $(document).on('click', '.activate-button', function(e) {
                e.preventDefault();
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this HSN Code to Active?",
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

            // Delete permanent sweetalert button
            $(document).on('click', '.delete-permanent-button', function(e) {
                e.preventDefault();
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This will permanently delete the HSN Code! This action Cannot be undone.",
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

            // Action dropdown overflow fix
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
@endpush
