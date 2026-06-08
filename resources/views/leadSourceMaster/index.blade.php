@extends('layouts.main')
@section('title', 'Lead Source Master')

@push('styles')
    <style>
        #LeadSource_table th.text-start,
        #LeadSource_table td.text-start {
            text-align: left !important;
        }
        #LeadSource_table th.text-center,
        #LeadSource_table td.text-center {
            text-align: center !important;
        }
    </style>
@endpush

@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>Lead Source Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Settings</li>
                    <li class="breadcrumb-item active">Lead Source Master</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            {{-- Header Section --}}
                            <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
                                <h5 class="card-title mb-0 text-primary fw-bold">
                                    <i class="bi bi-box-arrow-in-right me-2 fs-3"></i>Lead Source Master
                                </h5>
                                @can('LeadSource-Create')
                                    <a class="btn btn-primary px-4 shadow-sm" href="{{ route('lead-source-master.create') }}">
                                        <i class="bi bi-plus-circle me-1"></i> Add New Lead Source
                                    </a>
                                @endcan
                            </div>

                            @include('partials.alert.index')

                            <div class="table-responsive">
                                <table id="LeadSource_table" class="table table-bordered table-hover align-middle w-100">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%" class="text-center">S.No</th>
                                            <th width="30%" class="text-start">Source Name</th>
                                            <th width="30%" class="text-start">Remark</th>
                                            <th width="12%" class="text-center">Created On</th>
                                            <th width="13%" class="text-center">Status</th>
                                            <th width="10%" class="text-center">Action</th>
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
    </main>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let table = $('#LeadSource_table').DataTable({
                processing: true,
                serverSide: true,
                destroy: true,
                ajax: "{{ route('lead-source-master.index') }}",
                responsive: true,
                fixedHeader: true,
                paging: true,
                scrollX: true,
                scrollY: 450,
                scrollCollapse: false,
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
                drawCallback: function (settings) {
                    let api = this.api();
                    let pageLength = api.page.len();
                    let $scrollBody = $(api.table().container()).find('.dataTables_scrollBody, .dt-scroll-body');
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
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, class: 'text-center' },
                    { data: 'source_name', name: 'source_name', class: 'text-start' },
                    { data: 'remark', name: 'remark', class: 'text-start' },
                    { data: 'created_date', name: 'created_at', class: 'text-center' },
                    { data: 'status', name: 'status', class: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, class: 'text-center' }
                ],
                layout: {
                    topStart: {
                        buttons: [
                            { extend: 'pageLength' },
                            {
                                extend: 'excel',
                                text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                                className: 'btn btn-success btn-sm',
                                title: 'Lead Source Master Details (Yasham Solar Erp)',
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4],
                                    format: {
                                        body: function (data, row, column, node) {
                                            var text = $("<div>").html(data).text();
                                            return text.replace(/\s+/g, " ").trim();
                                        }
                                    }
                                }
                            }
                        ]
                    }
                }
            });

            $(document).on('click', '.inactive-button', function(e) {
                e.preventDefault();
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this Lead Source to Inactive?",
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

            $(document).on('click', '.activate-button', function(e) {
                e.preventDefault();
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to set this Lead Source to Active?",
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

            // Move dropdown to body to avoid table clipping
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
