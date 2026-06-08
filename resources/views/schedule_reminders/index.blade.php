@extends('layouts.main')
@section('title', 'Schedule & Reminder')
@section('content')
    <main id="main" class="main">
        @include('partials.alert.index')

        <div class="dashboard-header pagetitle">
            <h1>Schedule & Reminder Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Schedule & Reminder </li>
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
                                        <i class="bi bi-people-fill me-2 fs-3 text-primary"></i>Schedule & Reminder
                                    </h4>

                                </div>

                                @can('DealerMaster-Create')
                                    {{-- <div class="col-md-6 col-sm-12 d-flex justify-content-end">
                                        <a class="btn btn-primary px-4 shadow-sm"
                                            href="{{ route('campaign-group-contacts.create') }}">
                                            <i class="bi bi-plus-circle me-1"></i> Add New Schedule & Reminder
                                        </a>
                                    </div> --}}
                                @endcan
                            </div>
                            <ul class="nav nav-tabs mb-3" id="reminderTabs" role="tablist">

                                <li class="nav-item">

                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#schedule-tab">

                                        <i class="bi bi-calendar-check me-1"></i>

                                        Schedule & Reminders

                                    </button>

                                </li>

                                <li class="nav-item">

                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#contacts-tab">

                                        <i class="bi bi-people me-1"></i>

                                        Dealer Schedule Message Status

                                    </button>

                                </li>

                            </ul>


                            <div class="tab-content">

                                {{-- Schedule Reminder Tab --}}
                                <div class="tab-pane fade show active" id="schedule-tab">

                                    <div class="table-responsive">

                                        <table id="ReminderTable" class="table table-bordered table-hover align-middle">

                                            <thead class="table-light">

                                                <tr>

                                                    <th>S.No</th>

                                                    <th>Schedule Date & Time</th>

                                                    <th>Campaign Name</th>

                                                    <th>Campaign Type</th>

                                                    <th>Template</th>

                                                    <th>Campaign Contacts</th>

                                                    <th>Schedule Status</th>

                                                    <th>Created By</th>

                                                    <th>Created At</th>

                                                    <th>Action</th>

                                                </tr>

                                            </thead>

                                        </table>

                                    </div>

                                </div>

                                {{-- Campaign Contacts Status Tab --}}
                                <div class="tab-pane fade" id="contacts-tab">

                                    <div class="table-responsive">

                                        <table id="ContactStatusTable"
                                            class="table table-bordered table-hover align-middle">

                                            <thead class="table-light">

                                                <tr>


                                                    <th>S.No</th>
                                                    <th>Schedule Date & Time</th>
                                                    <th>Reference No</th>
                                                    <th>Dealer Name</th>
                                                    <th>Template</th>
                                                    <th>Schedule Status</th>
                                                    <th>Created By</th>
                                                    <th>Created At</th>
                                                    <th>Action</th>


                                                </tr>

                                            </thead>

                                        </table>

                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="modal fade" id="rescheduleModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">

                    <form action="{{ route('campaign-schedule-reminders.reschedule') }}" method="POST">
                        @csrf

                        <input type="hidden" name="campaign_id" id="reschedule_campaign_id">

                        <div class="modal-header">
                            <h5 class="modal-title">Reschedule Campaign</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <label>Schedule Date & Time</label>

                            <input type="datetime-local" name="schedule_date" id="schedule_date" class="form-control"
                                required>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-warning">
                                Reschedule
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
        <div class="modal fade" id="cancelModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">

                    <form action="{{ route('campaign-schedule-reminders.cancel') }}" method="POST">
                        @csrf

                        <input type="hidden" name="campaign_id" id="cancel_campaign_id">

                        <div class="modal-header">
                            <h5 class="modal-title">Cancel Campaign</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <p>Are you sure you want to cancel this campaign?</p>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-danger">
                                Yes, Cancel
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </main>
    <div class="modal fade" id="contactsModal" tabindex="-1">

        <div class="modal-dialog modal-xl modal-dialog-scrollable">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Schedule & Reminder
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



        <div class="modal fade" id="contactsModal" tabindex="-1">

            <div class="modal-dialog modal-xl modal-dialog-scrollable">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">
                            Create Campaign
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
                $(document).on('click', '.reschedule-btn', function() {

                    let now = new Date();
                    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());

                    $('#schedule_date').attr('min', now.toISOString().slice(0, 16));

                    let id = $(this).data('id');
                    let schedule = $(this).data('schedule');

                    $('#reschedule_campaign_id').val(id);

                    if (schedule) {
                        $('#schedule_date').val(schedule.replace(' ', 'T').substring(0, 16));
                    }
                });

                $(document).on('click', '.cancel-btn', function() {
                    let id = $(this).data('id');
                    $('#cancel_campaign_id').val(id);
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

                        url: '/campaigns/' + id + '/contacts',

                        type: 'GET',

                        success: function(response) {

                            $('#contactsData').html(response);
                        }
                    });
                });
            </script>
            <script>
                $(document).ready(function() {
                    let isMobile = window.matchMedia("(max-width: 768px)").matches;

                    let options = {
                        processing: true,
                        serverSide: true,
                        destroy: true,
                        ajax: "{{ route('campaign-schedule-reminders.index') }}",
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
                        columns: [

                            {
                                data: 'DT_RowIndex',
                                name: 'DT_RowIndex',
                                orderable: false,
                                searchable: false
                            },

                            {
                                data: 'schedule_date',
                                name: 'schedule_at'
                            },

                            {
                                data: 'campaign_name',
                                name: 'campaign.campaign_name'
                            },

                            {
                                data: 'campaign_type',
                                name: 'campaign.campaign_type'
                            },
                            {
                                data: 'template_name',
                                name: 'template_name'
                            },


                            {
                                data: 'campaign_contacts',
                                name: 'campaign_contacts',
                                searchable: false
                            },

                            {
                                data: 'status',
                                name: 'status'
                            },

                            {
                                data: 'created_by',
                                name: 'user.name'
                            },

                            {
                                data: 'created_at',
                                name: 'created_at'
                            },

                            {
                                data: 'action',
                                name: 'action',
                                orderable: false,
                                searchable: false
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
                                        title: "Schedule & Reminder",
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
                    $('#ReminderTable').DataTable(options);

                    // Use delegation to support pagination in DataTables
                    $(document).on('click', '.inactive-button', function() {
                        var form = $(this).closest('form');
                        Swal.fire({
                            title: 'Are you sure?',
                            text: "You want to set this Schedule & Reminder to Inactive?",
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
                            text: "You want to set this Schedule & Reminder to Active?",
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
            <script>
                $('#ContactStatusTable').DataTable({
                    processing: true,
                    serverSide: true,

                    ajax: "{{ route('campaign-contact-status') }}",

                    columns: [{
                            data: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'schedule_date',
                            name: 'schedule_at'
                        },

                        {
                            data: 'reference',
                            name: 'reference'
                        },
                        {
                            data: 'dealer_name',
                            name: 'dealer_name'
                        },
                        {
                            data: 'template_name',
                            name: 'template_name'
                        },
                        {
                            data: 'status',
                            name: 'status'
                        },
                        {
                            data: 'created_by',
                            name: 'created_by'
                        },
                        {
                            data: 'created_at',
                            name: 'created_at'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    ]
                });
            </script>
        @endpush
