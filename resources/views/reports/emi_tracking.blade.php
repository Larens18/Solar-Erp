@extends('layouts.main')
@section('title', 'EMI Tracking Report')
@section('content')

    <main id="main" class="main">
        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-start flex-wrap">
            <div>
                <h1>EMI Tracking Report</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">Reports</li>
                        <li class="breadcrumb-item active">EMI Tracking</li>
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
                                <label for="studentDropdown"><strong>Student Name</strong></label>
                                <select class="form-select select2" name="student_id" id="studentDropdown">
                                    <option value="all">All Students</option>
                                    @foreach ($students as $student)
                                        <option value="{{ $student->id }}">{{ $student->first_name }}
                                            {{ $student->last_name ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 col-sm-12 mt-3">
                                <label for="hostelDropdown"><strong>Hostel</strong></label>
                                <select class="form-select select2" name="hostel_id" id="hostelDropdown">
                                    <option value="all">All Hostels</option>
                                    @foreach ($hostels as $hostel)
                                        <option value="{{ $hostel->id }}">{{ $hostel->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 col-sm-12 mt-3">
                                <label for="roomDropdown"><strong>Room</strong></label>
                                <select class="form-select select2" name="room_id" id="roomDropdown">
                                    <option value="all">All Rooms</option>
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
                        <div class="card-body  p-0">
                            <table id="emi_tracking_table" class="display stripe row-border order-column"
                                style="width:100%">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Student Id</th>
                                        <th>Student Name</th>
                                        <th>Mobile No</th>
                                        <th>Email ID</th>
                                        <th>Hostel</th>
                                        <th>Room No.</th>
                                        <th>Bed No.</th>
                                        <th>EMI Date</th>
                                        <th>Total EMI</th>
                                        <th>Paid</th>
                                        <th>Pending</th>
                                        <th>Next Due Date</th>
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
        $(document).ready(function() {
            $('#hostelDropdown').on('change', function() {
                let hostelId = $(this).val();
                let roomSelect = $('#roomDropdown'); // Isme aap bed/room detail dikhayenge

                roomSelect.empty().append('<option value="">Loading Details...</option>');

                if (hostelId !== 'all') {
                    $.ajax({
                        url: '/get-rooms/' + hostelId,
                        type: 'GET',
                        success: function(rooms) {
                            roomSelect.empty();
                            roomSelect.append('<option value="all">Select Allocation</option>');

                            $.each(rooms, function(i, room) {
                                // Har room ke beds par loop chalayenge
                                $.each(room.beds, function(j, bed) {
                                    let hostelName = room.hostel.name;
                                    let roomNum = room.room_number;
                                    let bedNum = bed.bed_number;
                                    let typeName = room.room_type ? room
                                        .room_type.name : 'Unknown Type';

                                    // Aapka bataya hua format
                                    let optionText =
                                        `${hostelName} → Room ${roomNum} → Bed ${bedNum} (${typeName})`;

                                    roomSelect.append(
                                        `<option value="${bed.id}">${optionText}</option>`
                                    );
                                });
                            });
                            if (window.reinitSelect2) window.reinitSelect2(roomSelect[0]);
                        }
                    });
                } else {
                    roomSelect.empty().append('<option value="all">All Rooms</option>');
                }
            });
        });


        // Function to get values and call filter
        function handleFilter() {
            filterButton(
                $('#filterYear').val(),
                $('#filterMonth').val(),
                $('#hostelDropdown').val(),
                $('#studentDropdown').val(), // Student filter add kiya
                $('#roomDropdown').val() // Bed/Room filter add kiya
            );
        }

        $(document).ready(function() {
            let table = $('#emi_tracking_table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                scrollX: true,
                scrollY: 450,
                ajax: {
                    url: "{{ route('get-emi-tracking-report') }}",
                    type: 'POST',
                    data: function(d) {
                        d.filterYear = $('#filterYear').val();
                        d.filterMonth = $('#filterMonth').val();
                        d.hostel_id = $('#hostelDropdown').val();
                        d.student_id = $('#studentDropdown').val();
                        d.bed_id = $('#roomDropdown').val();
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
                        data: 'student_uid',
                        name: 'users.user_id'
                    },
                    {
                        data: 'student_name',
                        name: 'users.first_name'
                    },
                    {
                        data: 'mobile',
                        name: 'users.mobile'
                    },
                    {
                        data: 'email',
                        name: 'users.email'
                    },
                    {
                        data: 'hostel',
                        name: 'hostels.name'
                    },
                    {
                        data: 'room_no',
                        name: 'rooms.room_number'
                    },
                    {
                        data: 'bed_no',
                        name: 'beds.bed_number'
                    },
                    {
                        data: 'emi_date',
                        name: 'payments.due_date'
                    },
                    {
                        data: 'total_emi',
                        name: 'total_emi'
                    }, // Yahan 'amount' tha, ab 'total_emi' hai
                    {
                        data: 'paid',
                        name: 'paid'
                    },
                    {
                        data: 'pending',
                        name: 'pending'
                    },
                    {
                        data: 'next_due_date',
                        name: 'next_due_date'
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

            // Filter button par reload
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
