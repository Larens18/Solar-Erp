@extends('layouts.main')
@section('title', 'Contractor Master')
@section('content')
    <main id="main" class="main">
        @include('partials.alert.index')
        <div class="dashboard-header pagetitle">
            <h1>Contractor Master Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Contractor Master</li>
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
                                        <i class="bi bi-people-fill me-2 fs-3 "></i>Contractor Management
                                    </h4>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end">
                                    @can('Contractor-Create')
                                        <a class="btn btn-primary px-4 shadow-sm" href="{{ route('contractor.create') }}">
                                            <i class="bi bi-plus-circle me-1"></i> Add New Contractor
                                        </a>
                                    @endcan
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="Contractor_Management_table"
                                    class="table table-bordered table-hover align-middle" style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">S.No</th>
                                            <th class="text-center">Contractor Name</th>
                                            <th class="text-center">Mobile</th>
                                            <th class="text-center">Email</th>
                                            <th class="text-center">Specialization</th>
                                            <th class="text-center">Area of Operation</th>
                                            <th class="text-center">City</th>
                                            <th class="text-center">State</th>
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

        <!-- Details Modal -->
        <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-lg border-0">
                    <div class="modal-header bg-light border-bottom-0 py-3">
                        <h5 class="modal-title fw-bold text-primary" id="detailsModalLabel">Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4 pb-4">
                        <div class="mb-3 text-muted" id="detailsModalContractor">Contractor: </div>
                        <div class="list-group list-group-flush" id="detailsModalList">
                            <!-- Dynamic Items -->
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top-0 py-2">
                        <button type="button" class="btn btn-secondary btn-sm fw-bold px-4"
                            data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let table = $('#Contractor_Management_table').DataTable({
                processing: true,
                serverSide: true,
                destroy: true,
                ajax: "{{ route('contractor.index') }}",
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
                        class: 'text-center'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'mobile',
                        name: 'mobile',
                        render: function(data) {
                            return data ? data : 'N/A';
                        }
                    },
                    {
                        data: 'email',
                        name: 'email',
                        render: function(data) {
                            return data ? data : 'N/A';
                        }
                    },
                    {
                        data: 'specialization_count',
                        name: 'specialization_count',
                        orderable: false,
                        searchable: false,
                        class: 'text-center'
                    },
                    {
                        data: 'area_of_operation_count',
                        name: 'area_of_operation_count',
                        orderable: false,
                        searchable: false,
                        class: 'text-center'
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
                        data: 'status',
                        name: 'status',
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
                                extend: 'pageLength'
                            },
                            {
                                extend: 'excel',
                                text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                                className: 'btn btn-success btn-sm',
                                title: 'Contractor Master Details (Yasham Solar Erp)',
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8],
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

            // Handle clicking count badge to open details modal
            $(document).on('click', '.show-details-modal', function() {
                let title = $(this).data('title');
                let contractor = $(this).data('contractor');
                let items = $(this).data('items');

                $('#detailsModalLabel').text(title);
                $('#detailsModalContractor').html('Contractor: <strong class="text-dark">' + contractor +
                    '</strong>');

                let listHtml = '';
                if (Array.isArray(items) && items.length > 0) {
                    items.forEach(function(item) {
                        listHtml +=
                            '<div class="list-group-item d-flex align-items-center fw-bold py-2 border-0 ps-0"><i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>' +
                            item + '</div>';
                    });
                } else {
                    listHtml =
                        '<div class="list-group-item text-muted text-center py-3 border-0">No items found.</div>';
                }

                $('#detailsModalList').html(listHtml);
                $('#detailsModal').modal('show');
            });

            // Lifecycle Handlers
            $(document).on('click', '.inactive-button', function() {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this contractor to Inactive?",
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
                    text: "You want to set this contractor to Active?",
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
