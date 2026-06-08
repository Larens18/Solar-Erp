@extends('layouts.main')
@section('title', 'Dealer WhatsApp Log Report -')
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
            <h1> Dealer WhatsApp Log Report</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"> Dealer WhatsApp Log Report</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->


        <div class="dashboard-header pagetitle">
            <h1> Dealer WhatsApp Log Report </h1>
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
                                <strong>Dealer Name</strong>
                            </label>

                          <select class="form-control" name="filterDealers" id="filterDealers">

                                <option value="all">All</option>

                                @foreach ($dealers as $group)
                                    <option value="{{ $group->id }}">
                                        {{ $group->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Template -->
                        <div class="col-md-2 col-sm-6">
                            <label for="filterCompany" class="form-label">
                                <strong>Quotation Number</strong>
                            </label>

                            <select class="form-control" name="filterQuatations" id="filterQuatations">

                                <option value="all">All</option>

                                @foreach ($quatations as $quatation)
                                    <option value="{{ $quatation->id }}">
                                        {{ $quatation->quotation_no }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Contact -->
                        <div class="col-md-2 col-sm-6">
                            <label for="filterCustomer" class="form-label">
                                <strong>Sales Order Number</strong>
                            </label>

                           <select class="form-control" name="filterSalesOrder" id="filterSalesOrder">

                                <option value="all">All</option>

                                @foreach ($salesOrders as $salesOrder)
                                    <option value="{{ $salesOrder->id }}">
                                        {{ $salesOrder->sales_order_number }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <label for="filterStatus" class="form-label">
                                <strong>Dispatch Number</strong>
                            </label>

                            <select id="filterDispatch" class="form-control">
                                <option value="all">All</option>
                                @foreach ($dispatches as $dispatch)
                                    <option value="{{ $dispatch->id }}">
                                        {{ $dispatch->dispatch_number }}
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
                                        <h4 class="text-blue h4 mt-3"> Dealer WhatsApp Log Report</h4>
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
                                                <th>Send/Schedule Date & Time</th>
                                                <th>Reference No</th>
                                                <th>Dealer Name</th>
                                                <th>Template</th>
                                                <th>Message</th>
                                                <th> Status</th>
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
        <div class="modal fade" id="messageModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Full Message</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <p id="fullMessage" style="white-space: pre-wrap;"></p>
                    </div>

                </div>
            </div>
        </div>
    </main><!-- End #main -->





    <script>
        $(document).on('click', '.view-message', function() {

            $('#fullMessage').text($(this).data('message'));

            $('#messageModal').modal('show');
        });
        $(document).ready(function() {

            var table = $('#po_report').DataTable({

                processing: true,
                responsive: true,
                autoWidth: false,

                columns: [{
                        data: 'DT_RowIndex'
                    },
                    {
                        data: 'schedule_date'
                    },
                    {
                        data: 'reference'
                    },
                    {
                        data: 'dealer_name'
                    },
                    {
                        data: 'template'
                    },
                    {
                        data: 'message',
                        render: function(data) {
                            return data;
                        }
                    },
                    {
                        data: 'status'
                    },
                    {
                        data: 'created_by'
                    },
                    {
                        data: 'created_at'
                    }
                ]
            });

            loadReport();

            $('#filterTodate, #filterFromdate, #filterDealers, #filterQuatations, #filterSalesOrder, #filterDispatch, #filterStatus')
                .on('change', function() {
                    loadReport();
                });

            function loadReport() {

                $.ajax({

                    type: "POST",

                    url: "{{ route('dealer-whatsapp-log.report.filter') }}",

                    data: {

                        filterTodate: $('#filterTodate').val(),
                        filterFromdate: $('#filterFromdate').val(),

                        filterDealers: $('#filterDealers').val(),
                        filterQuatations: $('#filterQuatations').val(),
                        filterSalesOrder: $('#filterSalesOrder').val(),
                        filterDispatch: $('#filterDispatch').val(),
                        filterStatus: $('#filterStatus').val(),
                        _token: "{{ csrf_token() }}"
                    },

                    success: function(response) {

                        table.clear();

                        $.each(response, function(index, item) {

                            table.row.add({
                                DT_RowIndex: index + 1,
                                schedule_date: item.schedule_date,
                                reference: item.reference,
                                dealer_name: item.dealer_name,
                                template: item.template,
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
