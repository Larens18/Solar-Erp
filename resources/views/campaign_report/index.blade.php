@extends('layouts.main')
@section('title', 'Campaign Report -')
@section('content')
    <style>
        table thead th {
            text-align: left !important;
        }
    </style>
    <main id="main" class="main">
        @if ($message = Session::get('success'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-check check"></i>
                    <div class="message">
                        <span class="text text-1">Success</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif
        @if ($message = Session::get('update'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-check check"></i>
                    <div class="message">
                        <span class="text text-1">Update</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif
        @if ($message = Session::get('approve'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-check check"></i>
                    <div class="message">
                        <span class="text text-1">Approve</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif

        @if ($message = Session::get('delete'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-exclamation exclamation update"></i>
                    <div class="message">
                        <span class="text text-1">Delete</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif
        <div class="dashboard-header pagetitle">
            <h1> Campaign Report</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"> Campaign Report</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->


        <div class="dashboard-header pagetitle">
            <h1> Campaign Report </h1>
            <div class="row" style="align-items: flex-end;">
                <div class="col-md-12 col-sm-12 d-flex justify-content-end">


                    <div class="row mt-3">

                        <div class="col-md-12 d-flex gap-2">

                            <button type="button" class="btn btn-primary LoaderButton" id="applyFilter">

                                <i class="fa fa-search"></i> Apply
                            </button>

                            <button type="button" class="btn btn-secondary" id="resetButton">

                                <i class="fa fa-refresh"></i> Reset
                            </button>

                        </div>

                    </div>
                </div>
            </div>





            <div class="">

                <div class="card-body">

                    <div class="row g-3 align-items-end">

                        <!-- From Date -->
                        <div class="col-md-2 col-sm-6">
                            <label for="filterFromdate" class="form-label">
                                <strong>From Date</strong>
                            </label>

                            <input type="date" class="form-control" value="{{ now()->startOfMonth()->toDateString() }}"
                                name="from_date" id="filterFromdate">
                        </div>

                        <!-- To Date -->
                        <div class="col-md-2 col-sm-6">
                            <label for="filterTodate" class="form-label">
                                <strong>To Date</strong>
                            </label>

                            <input type="date" class="form-control" value="{{ now()->endOfMonth()->toDateString() }}"
                                name="to_date" id="filterTodate">
                        </div>

                        <!-- Group -->
                        <div class="col-md-2 col-sm-6">
                            <label for="filterpo" class="form-label">
                                <strong>Group Contacts</strong>
                            </label>

                            <select class="form-control" name="filterpo" id="filterpo">

                                <option value="all">All</option>

                                @foreach ($contact_groups as $group)
                                    <option value="{{ $group->id }}">
                                        {{ $group->group_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Template -->
                        <div class="col-md-2 col-sm-6">
                            <label for="filterCompany" class="form-label">
                                <strong>WhatsApp Templates</strong>
                            </label>

                            <select class="form-control" name="filterCompany" id="filterCompany">

                                <option value="all">All</option>

                                @foreach ($whatsapp_templates as $templates)
                                    <option value="{{ $templates->id }}">
                                        {{ $templates->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Contact -->
                        <div class="col-md-2 col-sm-6">
                            <label for="filterCustomer" class="form-label">
                                <strong>Contact Person</strong>
                            </label>

                            <select class="form-control" name="filterCustomer" id="filterCustomer">

                                <option value="all">All</option>

                                @foreach ($contacts as $contact)
                                    <option value="{{ $contact->id }}">
                                        {{ $contact->first_name }} {{ $contact->last_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Status -->
                        <div class="col-md-2 col-sm-6">
                            <label for="filterStatus" class="form-label">
                                <strong>Status</strong>
                            </label>

                            <select class="form-control" name="filterStatus" id="filterStatus">
                                <option value="all">All</option>
                                <option value="pending">Pending</option>
                                <option value="delivered">Delivered</option>
                                <option value="failed">Failed</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>

                    </div>

                    <!-- Buttons -->


                </div>

            </div>
        </div>


        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 col-sm-12">
                                    <div class="pd-20">
                                        <h4 class="text-blue h4 mt-3"> Campaign Report</h4>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end"></div>
                            </div>
                            <!-- Table with stripped rows -->
                            <div class="card-body">

                                <div class="table-responsive">

                                    <table class="table" id="po_report">

                                        <thead class="table-light">

                                            <tr>
                                                <th>S.No</th>
                                                <th>Campaign Name</th>
                                                <th>Campaign Type</th>
                                                <th>Group Name</th>
                                                <th>Template</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Status</th>
                                                <th>Message</th>
                                                <th>Created By</th>
                                                <th>Created At</th>
                                            </tr>

                                        </thead>

                                        <tbody>
                                        </tbody>

                                    </table>

                                </div>

                            </div>
                            <!-- End Table with stripped rows -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main><!-- End #main -->





    <script>
        $(document).ready(function() {

            var table = $('#po_report').DataTable({

                processing: true,
                responsive: true,
                autoWidth: false,

                columns: [{
                        data: 'sr_no'
                    },
                    {
                        data: 'campaign_name'
                    },
                    {
                        data: 'campaign_type'
                    },
                    {
                        data: 'group_name'
                    },
                    {
                        data: 'template'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'email'
                    },
                    {
                        data: 'phone'
                    },
                    {
                        data: 'status'
                    },
                    {
                        data: 'message'
                    },
                    {
                        data: 'created_by'
                    },
                    {
                        data: 'created_at'
                    },
                ]
            });

            loadReport();

            $('#filterTodate, #filterFromdate, #filterCompany, #filterCustomer, #filterStatus, #filterpo')
                .on('change', function() {

                    loadReport();
                });

            function loadReport() {

                $.ajax({

                    type: "POST",

                    url: "{{ route('campaign.report.filter') }}",

                    data: {

                        filterTodate: $('#filterTodate').val(),
                        filterFromdate: $('#filterFromdate').val(),
                        filterCompany: $('#filterCompany').val(),
                        filterCustomer: $('#filterCustomer').val(),
                        filterStatus: $('#filterStatus').val(),
                        filterpo: $('#filterpo').val(),

                        _token: "{{ csrf_token() }}"
                    },

                    success: function(response) {

                        table.clear();

                        $.each(response, function(index, item) {

                            table.row.add({

                                sr_no: index + 1,
                                campaign_name: item.campaign_name,
                                campaign_type: item.campaign_type,
                                group_name: item.group_name,
                                template: item.template,
                                name: item.name,
                                email: item.email,
                                phone: item.phone,
                                message: item.message,
                                status: item.status,
                                created_by: item.created_by,
                                created_at: item.created_at,
                            });
                        });

                        table.draw();
                    }
                });
            }
        });
        document.getElementById('resetButton').onclick = function() {
            window.location.reload();
        };
    </script>






@endsection
