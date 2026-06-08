@extends('layouts.main')
@section('title', 'Group Contacts')
@section('content')
    <main id="main" class="main">
        @include('partials.alert.index')

        <div class="dashboard-header pagetitle">
            <h1>Group Contacts Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Group Contacts </li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm pt-4">
                        <div class="card-body">
                            <div class="row pt-2 mb-4 align-items-center">
                                <div class="col-md-6 col-sm-12">
                                    <h4 class="mb-0 card-title">
                                        <i class="bi bi-people-fill me-2 fs-3 text-primary"></i>Group Contacts
                                    </h4>

                                </div>

                                @can('DealerMaster-Create')
                                    <div class="col-md-6 col-sm-12 d-flex justify-content-end">
                                        <a class="btn btn-primary px-4 shadow-sm"
                                            href="{{ route('campaign-group-contacts.create') }}">
                                            <i class="bi bi-plus-circle me-1"></i> Add New Group Contacts
                                        </a>
                                    </div>
                                @endcan
                            </div>

                            <div class="table-responsive">
                                <table id="CampaignGroupContact_table" class="table table-bordered table-hover align-middle"
                                    style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">S.No</th>
                                            <th class="text-center">Group Name</th>
                                            <th class="text-center">Total Contacts</th>
                                            <th class="text-center">Created By</th>
                                            <th class="text-center">Status </th>
                                            <th class="text-center">Created At</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Loaded dynamically via Yajra AJAX -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <div class="modal fade" id="contactsModal" tabindex="-1">

        <div class="modal-dialog modal-xl modal-dialog-scrollable">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Group Contacts
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div id="contactsData">

                        <div class="text-center py-5">

                            <div class="spinner-border text-primary"></div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    @endsection

    @push('scripts')
        <script>
            $(document).ready(function() {
                let isMobile = window.matchMedia("(max-width: 768px)").matches;

                let options = {
                    processing: true,
                    serverSide: true,
                    destroy: true,
                    ajax: "{{ route('campaign-group-contacts.index') }}",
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
                            });
                        } else {
                            $scrollBody.css({
                                'height': '450px',
                                'max-height': '450px'
                            });
                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'group_name',
                            name: 'group_name'
                        },
                        {
                            data: 'total_contacts',
                            name: 'total_contacts',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        },
                        {
                            data: 'user',
                            name: 'user'
                        },
                        {
                            data: 'status',
                            name: 'status',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        },
                        {
                            data: 'created_at',
                            name: 'created_at'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        }
                    ],
                    layout: {
                        topStart: {
                            buttons: [{
                                    extend: "pageLength",
                                },
                                {
                                    extend: "excel",
                                    text: '<i class="bi bi-file-earmark-excel"></i>Excel',
                                    className: "btn btn-success btn-sm",
                                    title: "Group Contacts",
                                    exportOptions: {
                                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8],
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
                        right: 1,
                    };
                }

                // Initialize DataTable
                $('#CampaignGroupContact_table').DataTable(options);

                // Use delegation to support pagination in DataTables
                $(document).on('click', '.inactive-button', function() {
                    var form = $(this).closest('form');
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You want to set this Group Contacts to Inactive?",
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

                $(document).on('click', '.activate-button', function() {
                    var form = $(this).closest('form');
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You want to set this Group Contacts to Active?",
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
        <script>
            $(document).on('click', '.viewContactsBtn', function() {

                let id = $(this).data('id');

                $('#contactsModal').modal('show');

                $('#contactsData').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-primary"></div>
        </div>
    `);

                $.ajax({

                    url: '/campaign-group-contacts/' + id + '/contacts',

                    type: 'GET',

                    success: function(response) {

                        $('#contactsData').html(response);
                    }
                });
            });
        </script>
    @endpush
