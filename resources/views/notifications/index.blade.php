@extends('layouts.main')
@section('title', 'Notifications- E-Kisanzone')
@section('content')


    <style>
        .notification-card {
            border-radius: 14px;
        }

        .notification-item {
            padding: 18px 20px;
            transition: 0.2s ease-in-out;
            border-bottom: 1px solid #f1f1f1;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-item:hover {
            background: #f8faff;
        }

        .notification-unread {
            background: #eef4ff;
            border-left: 4px solid #0d6efd;
        }

        .notification-read {
            background: #ffffff;
            opacity: 0.85;
        }

        .notification-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0d6efd, #4e73df);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .notification-title {
            font-weight: 600;
            font-size: 15px;
        }

        .notification-text {
            font-size: 13px;
            color: #6c757d;
        }

        .notification-time {
            font-size: 12px;
            color: #adb5bd;
        }

        .single-delete {
            padding: 3px 8px;
            font-size: 12px;
        }

        .card-header {
            padding: 15px 20px;
        }
    </style>
    @include('partials.alert.index')

    <main id="main" class="main">
        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Notifications</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Notifications</a></li>
                        <li class="breadcrumb-item active">Notifications</li>
                    </ol>
                </nav>
            </div><!-- End Page Title -->
            <div>
                {{-- <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a> --}}
            </div>
        </div><!-- End Page Title -->
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">


                            {{-- <div class="row">
                                <div class="container-fluid mt-4">
                                    <div class="card shadow-sm border-0 notification-card">
                                        <div
                                            class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">

                                            <h5 class="mb-0 fw-bold">🔔 Notifications</h5>

                                            <div class="d-flex gap-2 flex-wrap">

                                                <input type="text" id="notificationSearch"
                                                    class="form-control form-control-sm p-0"
                                                    placeholder="Search notifications..." style="width:200px;">

                                                <a href="{{ route('notifications.mark-as-read-all') }}"
                                                    class="btn btn-success btn-sm">
                                                    <i class="fa-solid fa-check-double me-1"></i> Mark All
                                                </a>

                                                <a class="btn btn-danger btn-sm delete-button"
                                                    data-url="{{ route('notifications.clearAll') }}">
                                                    <i class="fa-solid fa-trash me-1"></i> Clear All
                                                </a>

                                            </div>
                                        </div>

                                        <div class="list-group list-group-flush">

                                            <!-- UNREAD: New Order -->
                                            @foreach ($notifications as $notification)
                                                <div class="list-group-item notification-item {{ $notification->row_class }}"
                                                    data-id="{{ $notification->id }}">

                                                    <div class="d-flex align-items-start gap-3">

                                                        <div class="notification-icon">
                                                            <i class="{{ $notification->icon }}"></i>
                                                        </div>

                                                        <div class="flex-grow-1">

                                                            <div class="d-flex justify-content-between">
                                                                <div>
                                                                    <div class="notification-title">
                                                                        {{ $notification->title }}
                                                                    </div>

                                                                  
                                                                    <a href="javascript:void(0)"
                                                                        class="view-link mt-1 d-inline-block mark-read"
                                                                        data-bs-toggle="collapse"
                                                                        data-bs-target="#order{{ $notification->id }}">
                                                                        View details
                                                                    </a>

                                                                    <div class="collapse mt-2"
                                                                        id="order{{ $notification->id }}">
                                                                        <div class="alert alert-light border mb-0 small">

                                                                            <a href="{{ $notification->url }}"
                                                                                class="text-decoration-none d-block">

                                                                                @foreach ($notification->details ?? [] as $label => $value)
                                                                                    <p class="mb-1">
                                                                                        <strong>{{ $label }}:</strong>
                                                                                        {{ $value }}
                                                                                    </p>
                                                                                @endforeach

                                                                            </a>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="text-end">

                                                                    <div class="notification-time">
                                                                        {{ $notification->created_at->diffForHumans() }}
                                                                    </div>

                                                                    <button
                                                                        class="btn btn-outline-danger btn-sm single-delete mt-2"
                                                                        data-id="{{ $notification->id }}">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>
                                            @endforeach


                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mt-3 px-3 pb-3">
                                            <div id="paginationInfo" class="small text-muted"></div>
                                            <div class="btn-group">
                                                <button type="button" id="prevPage"
                                                    class="btn btn-sm btn-outline-primary">Prev</button>
                                                <button type="button" id="nextPage"
                                                    class="btn btn-sm btn-outline-primary">Next</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}



                            <div class="row">
                                <div class="container-fluid mt-4">
                                    <div class="card shadow-sm border-0 notification-card">
                                        <div
                                            class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                                            <h5 class="mb-0 fw-bold">🔔 Notifications</h5>
                                            <div class="d-flex gap-2 flex-wrap">
                                                <input type="text" id="notificationSearch"
                                                    class="form-control form-control-sm" placeholder="Search..."
                                                    style="width:200px;">
                                                <a href="{{ route('notifications.mark-as-read-all') }}"
                                                    class="btn btn-success btn-sm">
                                                    <i class="fa-solid fa-check-double me-1"></i> Mark All
                                                </a>
                                                <a class="btn btn-danger btn-sm delete-button"
                                                    data-url="{{ route('notifications.clearAll') }}">
                                                    <i class="fa-solid fa-trash me-1"></i> Clear All
                                                </a>
                                            </div>
                                        </div>

                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0" id="notificationTable">
                                                    <tbody id="notificationBody">
                                                        @foreach ($notifications as $notification)
                                                            <tr class="notification-item {{ $notification->row_class }}"
                                                                data-id="{{ $notification->id }}">
                                                                <td style="width: 70px;" class="ps-4">
                                                                    <div class="notification-icon-wrapper rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                                        style="width: 45px; height: 45px;">
                                                                        <i
                                                                            class="{{ $notification->icon }} text-primary fs-5"></i>
                                                                    </div>
                                                                </td>

                                                                <td class="py-3">
                                                                    <div class="fw-bold text-dark notification-title mb-0">
                                                                        {{ $notification->title }}
                                                                    </div>
                                                                    <a href="javascript:void(0)"
                                                                        class="small text-decoration-none mark-read text-muted"
                                                                        data-bs-toggle="collapse"
                                                                        data-bs-target="#details{{ $notification->id }}">
                                                                        View details
                                                                    </a>

                                                                    <div class="collapse mt-2 w-50"
                                                                        id="details{{ $notification->id }}">
                                                                        <div
                                                                            class="alert alert-light border p-2 small mb-0 shadow-sm">
                                                                            @foreach ($notification->details ?? [] as $label => $value)
                                                                                <strong>{{ $label }}:</strong>
                                                                                {{ $value }}<br>
                                                                            @endforeach
                                                                            <a href="{{ $notification->url }}"
                                                                                class="btn btn-link btn-sm p-0 mt-1">Go to
                                                                                Link</a>
                                                                        </div>
                                                                    </div>
                                                                </td>

                                                                <td class="text-end pe-4 py-3" style="width: 180px;">
                                                                    <div class="text-muted small mb-1">
                                                                        {{ $notification->created_at->diffForHumans() }}
                                                                    </div>
                                                                    <button
                                                                        class="btn btn-link text-danger btn-sm single-delete p-0"
                                                                        data-id="{{ $notification->id }}" title="Delete">
                                                                        <i class="fa-solid fa-trash-can"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div
                                            class="card-footer bg-white d-flex justify-content-between align-items-center border-top-0 py-3">
                                            <div id="paginationInfo" class="small text-muted"></div>
                                            <div class="btn-group">
                                                <button type="button" id="prevPage"
                                                    class="btn btn-sm btn-outline-primary px-3">Prev</button>
                                                <button type="button" id="nextPage"
                                                    class="btn btn-sm btn-outline-primary px-3">Next</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main><!-- End #main -->
    <script>
        // document.addEventListener("DOMContentLoaded", function() {

        //     const rowsPerPage = 50;
        //     let currentPage = 1;

        //     const searchInput = document.getElementById("notificationSearch");
        //     const items = Array.from(document.querySelectorAll(".notification-item"));
        //     const info = document.getElementById("paginationInfo");
        //     const prevBtn = document.getElementById("prevPage");
        //     const nextBtn = document.getElementById("nextPage");

        //     let filteredItems = [...items];

        //     function showPage(page) {

        //         currentPage = page;

        //         const start = (page - 1) * rowsPerPage;
        //         const end = start + rowsPerPage;

        //         items.forEach(item => item.style.display = "none");

        //         filteredItems.slice(start, end).forEach(item => {
        //             item.style.display = "block";
        //         });

        //         if (filteredItems.length === 0) {
        //             info.innerText = "No notifications found";
        //         } else {
        //             info.innerText =
        //                 `Showing ${start + 1} to ${Math.min(end, filteredItems.length)} of ${filteredItems.length}`;
        //         }

        //         prevBtn.disabled = page === 1;
        //         nextBtn.disabled = end >= filteredItems.length;
        //     }

        //     prevBtn.addEventListener("click", function() {
        //         if (currentPage > 1) {
        //             showPage(currentPage - 1);
        //         }
        //     });

        //     nextBtn.addEventListener("click", function() {
        //         if ((currentPage * rowsPerPage) < filteredItems.length) {
        //             showPage(currentPage + 1);
        //         }
        //     });

        //     searchInput.addEventListener("input", function() {

        //         const keyword = this.value.toLowerCase().trim();

        //         filteredItems = items.filter(item => {
        //             return item.innerText.toLowerCase().includes(keyword);
        //         });

        //         currentPage = 1;
        //         showPage(currentPage);
        //     });

        //     showPage(currentPage);

        // });


        document.addEventListener("DOMContentLoaded", function() {
            const rowsPerPage = 10; // Ek page par 10 rows
            let currentPage = 1;

            const searchInput = document.getElementById("notificationSearch");
            const info = document.getElementById("paginationInfo");
            const prevBtn = document.getElementById("prevPage");
            const nextBtn = document.getElementById("nextPage");

            function updateTable() {
                const allRows = Array.from(document.querySelectorAll("#notificationBody .notification-item"));
                const keyword = searchInput.value.toLowerCase().trim();

                // 1. Filter Rows
                const filteredRows = allRows.filter(row => {
                    return row.innerText.toLowerCase().includes(keyword);
                });

                const totalItems = filteredRows.length;
                const totalPages = Math.ceil(totalItems / rowsPerPage) || 1;

                if (currentPage > totalPages) currentPage = totalPages;

                // 2. Hide all first
                allRows.forEach(row => row.style.display = "none");

                // 3. Show current page rows
                const start = (currentPage - 1) * rowsPerPage;
                const end = start + rowsPerPage;

                filteredRows.slice(start, end).forEach(row => {
                    row.style.display = "table-row"; // Table row display property
                });

                // 4. Update Info & Buttons
                info.innerText =
                    `Showing ${totalItems > 0 ? start + 1 : 0} to ${Math.min(end, totalItems)} of ${totalItems}`;

                prevBtn.disabled = (currentPage === 1);
                nextBtn.disabled = (currentPage >= totalPages);

                // Visual indicator
                prevBtn.classList.toggle('disabled', currentPage === 1);
                nextBtn.classList.toggle('disabled', currentPage >= totalPages);
            }

            // Button Events
            prevBtn.addEventListener("click", () => {
                if (currentPage > 1) {
                    currentPage--;
                    updateTable();
                }
            });
            nextBtn.addEventListener("click", () => {
                if (currentPage < Math.ceil(document.querySelectorAll(
                        "#notificationBody .notification-item").length / rowsPerPage)) {
                    currentPage++;
                    updateTable();
                }
            });

            // Search Event
            searchInput.addEventListener("input", () => {
                currentPage = 1;
                updateTable();
            });

            // Initial Run
            updateTable();
        });

        $(document).on('click', '.single-delete', function() {
            let id = $(this).data('id');
            let item = $(this).closest('.notification-item');

            Swal.fire({
                title: 'Delete this notification?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes Delete'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('notifications.delete') }}",
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}",
                            id: id
                        },
                        success: function(res) {
                            if (res.success) {
                                // Success message ke baad reload karein
                                Swal.fire('Deleted!', res.message, 'success').then(() => {
                                    location.reload(); // <--- Page reload yahan hoga
                                });
                            }
                        }
                    });
                }
            });
        });

        $(document).on('click', '.mark-read', function() {
            let item = $(this).closest('.notification-item');
            let id = item.data('id');

            if (item.hasClass('notification-unread')) {
                $.post("{{ route('notification.read') }}", {
                    _token: "{{ csrf_token() }}",
                    id: id
                }, function() {
                    item.removeClass('notification-unread')
                        .addClass('notification-read');
                });
            }
        });

        // "Clear All" button ke liye reload logic
        document.addEventListener('click', function(event) {
            if (event.target.closest('.delete-button')) {
                let button = event.target.closest('.delete-button');
                let url = button.getAttribute('data-url');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "All notifications will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete all!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(url, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    Swal.fire('Deleted!', data.message, 'success').then(() => {
                                        location.reload(); // <--- Clear all ke baad bhi reload
                                    });
                                }
                            });
                    }
                });
            }
        });
    </script>

@endsection
