@extends('layouts.main')
@section('title', 'Hostel Revenue Report')
@section('content')

    <main id="main" class="main">
        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-start flex-wrap">
            <div>
                <h1>Hostel Revenue Report</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">Reports</li>
                        <li class="breadcrumb-item active">Hostel Revenue</li>
                    </ol>
                </nav>
            </div>
        </div>

        <section class="section">
            <div class="card pt-4">
                <div class="card-body">

                    <div class="page-header">
                        <div class="row">
                            {{-- Include your Year/Month partial --}}
                            @include('partials.heading_cards.month_year')

                            <div class="col-md-3 col-sm-12 mt-3">
                                <label for="hostelDropdown"><strong>Hostel</strong></label>
                                <select class="form-select " name="hostel_id" id="hostelDropdown">
                                    <option value="all">All Hostels</option>
                                    @foreach ($hostels as $hostel)
                                        <option value="{{ $hostel->id }}">{{ $hostel->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 d-flex justify-content-end mt-3 gap-2">
                        <button class="btn btn-primary" type="button" onclick="handleFilter()">Filter</button>
                        <button class="btn btn-secondary" type="button" id="resetButton">Reset</button>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card p-4">
                        <div class="card-body p-0">
                            <table id="hostel_revenue_table" class="display stripe row-border order-column"
                                style="width:100%">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Month Name</th>
                                        <th>Hostel</th>
                                        <th>Total Student</th>
                                        <th>Total Revenue</th>
                                        <th>Payment Collection</th>
                                        <th>EMI Revenue</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        // Separate function to get values and call filter
        function handleFilter() {
            filterButton(
                $('#filterYear').val(),
                $('#filterMonth').val(),
                $('#hostelDropdown').val()
            );
        }

        $(document).ready(function() {
            let table = $('#hostel_revenue_table').DataTable({
                processing: true,
                serverSide: true, // Server-side on kar diya
                responsive: true,
                scrollX: true,
                scrollY: 450,
                ajax: {
                    url: "{{ route('get-hostel-revenue-report') }}",
                    type: 'POST',
                    data: function(d) {
                        // Ye filters har draw par automatic jayenge
                        d.filterYear = $('#filterYear').val();
                        d.filterMonth = $('#filterMonth').val();
                        d.hostel_id = $('#hostelDropdown').val();
                        d._token = "{{ csrf_token() }}";
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'month',
                        name: 'month_num'
                    },
                    {
                        data: 'hostel',
                        name: 'hostel.name'
                    },
                    {
                        data: 'total_students_count',
                        name: 'total_students_count'
                    },
                    {
                        data: 'total_revenue',
                        name: 'total_revenue',
                        searchable: false
                    },
                    {
                        data: 'collected',
                        name: 'collected',
                        searchable: false
                    },
                    {
                        data: 'emi_revenue',
                        name: 'emi_revenue',
                        searchable: false
                    }
                ],
                dom: "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-6 d-flex justify-content-end'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 d-flex justify-content-end 'p>>",
                 buttons: [{
                        extend: 'pageLength',
                        className: 'btn btn-outline-primary btn-sm rounded-pill'
                    },
                    {
                        extend: 'excel',
                        className: 'btn btn-success btn-sm rounded-pill',
                        text: 'Excel'
                    }
                ],
            });

            // Filter Button function
            window.handleFilter = function() {
                table.draw();
            };
            // Reset Button
            $('#resetButton').click(function() {
                location.reload();
            });
        });
    </script>
@endsection
