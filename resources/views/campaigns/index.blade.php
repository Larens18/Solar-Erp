@extends('layouts.main')
@section('title', 'Create Campaign')
@section('content')
    <main id="main" class="main">
        @include('partials.alert.index')

        <div class="dashboard-header pagetitle">
            <h1>Create Campaign Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Create Campaign </li>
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
                                        <i class="bi bi-people-fill me-2 fs-3 text-primary"></i>Create Campaign
                                    </h4>

                                </div>

                                @can('DealerMaster-Create')
                                    <div class="col-md-6 col-sm-12 d-flex justify-content-end">
                                        {{-- <a class="btn btn-primary px-4 shadow-sm" href="{{ route('campaigns.create') }}">
                                            <i class="bi bi-plus-circle me-1"></i> Add New Create Campaign
                                        </a> --}}
                                        <div class="dropdown">

                                            <button class="btn  btn-info dropdown-toggle" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false" id="production_btn">
                                                Create Campaign
                                            </button>

                                            <ul class="dropdown-menu shadow border-0 py-2">
                                                <li>
                                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                                                        id="btn_fabrication_direct"
                                                        href="{{ route('campaigns.create', ['Direct' => 'Direct']) }}">
                                                        <i class="bi bi-person-fill text-primary"></i> <span
                                                            class="text-primary fw-semibold">Direct Campaign</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider my-1 opacity-50">
                                                </li>
                                                <li>
                                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="#"
                                                        data-bs-toggle="modal" data-bs-target="#groupCampaignModal">

                                                        <i class="bi bi-people-fill text-info"></i>

                                                        <span class="text-info fw-semibold">
                                                            Group Campaign
                                                        </span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                @endcan
                            </div>

                            <div class="table-responsive">
                                <table id="Campaign_table" class="table table-bordered table-hover align-middle"
                                    style="width:100%">

                                    <thead class="table-light">

                                        <tr>

                                            <th class="text-center">S.No</th>

                                            <th class="text-center">
                                                Campaign Name
                                            </th>

                                            <th class="text-center">
                                                Campaign Type
                                            </th>

                                            <th class="text-center">
                                                Group Name
                                            </th>

                                            <th class="text-center">
                                                Template
                                            </th>

                                            <th class="text-center">
                                                Total Contacts
                                            </th>

                                            <th class="text-center">
                                                Schedule Time
                                            </th>



                                            <th class="text-center">
                                                Created By
                                            </th>

                                            <th class="text-center">
                                                Status
                                            </th>

                                            <th class="text-center">
                                                Created At
                                            </th>

                                            <th class="text-center">
                                                Action
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody>
                                        {{-- Data loaded by Yajra DataTable --}}
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <div class="modal fade" id="scheduleModal" tabindex="-1">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">

                <form action="{{ route('campaigns.schedule') }}" method="POST">

                    @csrf

                    <input type="hidden" name="campaign_id" id="campaign_id">

                    <div class="modal-header">

                        <h5 class="modal-title">

                            <i class="bi bi-clock-history me-2"></i>

                            Schedule & Reminder

                            <p class="text-muted small">
                                Set schedule and reminder for your campaign
                            </p>

                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                    </div>

                    <div class="modal-body">

                        <div class="row">

                            <div class="col-md-12 mb-3">

                                <label class="form-label">
                                    <strong> Schedule Date & Time</strong>
                                </label>

                                <input type="datetime-local" value="{{ date('Y-m-d\TH:i') }}" name="schedule_at"
                                    class="form-control" required>

                            </div>

                            <div class="col-md-12">

                                <div class="d-flex justify-content-between mb-2">

                                    <label class="form-label mb-0">
                                        Reminder Settings
                                    </label>

                                    <button type="button" class="btn btn-sm btn-primary" id="addReminderRow">

                                        <i class="bi bi-plus-circle"></i>
                                        Add Reminder
                                    </button>

                                </div>

                                <table class="table table-bordered">

                                    <thead>

                                        <tr>

                                            <th width="40%">
                                                Reminder
                                            </th>

                                            <th>
                                                Remarks
                                            </th>

                                            <th width="60">
                                                Action
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody id="reminderTable">

                                        <tr>

                                            <td>

                                                <input type="datetime-local" value="{{ date('Y-m-d\TH:i') }}"
                                                    name="reminder_at[]" class="form-control" required>

                                            </td>

                                            <td>

                                                <input type="text" name="reminder_note[]" class="form-control"
                                                    placeholder="Reminder Note">

                                            </td>

                                            <td class="text-center">

                                                <button type="button" class="btn btn-danger btn-sm removeRow">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </td>

                                        </tr>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                            Close
                        </button>

                        <button type="submit" class="btn btn-primary">

                            <i class="bi bi-save me-2"></i>

                            Save Schedule

                        </button>

                    </div>

                </form>

            </div>

        </div>
        <script>
            $(document).on('click', '.scheduleBtn', function() {

                let campaignId = $(this).data('id');

                $('#campaign_id').val(campaignId);

            });
        </script>
    </div>
    <div class="modal fade" id="groupCampaignModal" tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <form action="{{ route('campaigns.create') }}" method="GET">

                    <div class="modal-header">

                        <h5 class="modal-title">
                            Select Group
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body">

                        <div class="mb-3">

                            <label class="form-label">
                                Campaign Group
                            </label>

                            <select name="group_id" class="form-select" required>

                                <option value="">
                                    Select Group
                                </option>

                                @foreach ($data as $group)
                                    <option value="{{ $group->id }}">

                                        {{ $group->group_name ?? 'Group-' . $group->id }}

                                    </option>
                                @endforeach

                            </select>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                            Close
                        </button>

                        <button type="submit" class="btn btn-primary">

                            Continue
                        </button>

                    </div>

                </form>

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
            $(document).ready(function() {

                let isMobile = window.matchMedia("(max-width: 768px)").matches;

                let options = {

                    processing: true,

                    serverSide: true,

                    destroy: true,

                    ajax: "{{ route('campaigns.index') }}",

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
                            '.dataTables_scrollBody, .dt-scroll-body'
                        );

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
                            data: 'campaign_name',
                            name: 'campaign_name'
                        },

                        {
                            data: 'campaign_type',
                            name: 'campaign_type'
                        },

                        {
                            data: 'group_name',
                            name: 'group_name'
                        },

                        {
                            data: 'template_name',
                            name: 'template_name'
                        },

                        {
                            data: 'total_contacts',
                            name: 'total_contacts',
                            searchable: false,
                            className: 'text-center'
                        },

                        {
                            data: 'schedule_at',
                            name: 'schedule_at'
                        },

                        {
                            data: 'status',
                            name: 'status',
                            className: 'text-center'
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
                            searchable: false,
                            className: 'text-center'
                        }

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

                                    title: "Campaign List",

                                    exportOptions: {

                                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],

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

                $('#Campaign_table').DataTable(options);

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
            $('#addReminderRow').click(function() {

                let row = `
        <tr>

            <td>
                 <input type="datetime-local"  value="{{ date('Y-m-d\TH:i') }}" name="reminder_at[]" class="form-control" required>
            </td>

            <td>
                <input type="text"
                    name="reminder_note[]"
                    class="form-control"
                    placeholder="Reminder Note">
            </td>

            <td class="text-center">
                <button type="button"
                    class="btn btn-danger btn-sm removeRow">

                    <i class="bi bi-trash"></i>

                </button>
            </td>

        </tr>
    `;

                $('#reminderTable').append(row);

            });

            $(document).on('click', '.removeRow', function() {

                $(this).closest('tr').remove();

            });
        </script>
    @endpush
