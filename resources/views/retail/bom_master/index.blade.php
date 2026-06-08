@extends('layouts.main')
@section('title', 'BOM Master')

@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>BOM Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('retail.dashboard') }}">Retail</a></li>
                    <li class="breadcrumb-item active">BOM Master</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-stack me-2 text-primary"></i>Bill of Materials Master
                        </h5>
                        @can('Retail-BOM-Master-Create')
                            <a class="btn btn-primary px-4 shadow-sm" href="{{ route('retail.bom-master.create') }}">
                                <i class="bi bi-plus-circle me-1"></i> Add New BOM
                            </a>
                        @endcan
                    </div>

                    @include('partials.alert.index')

                            <div class="table-responsive">
                        <table id="bom_master_table" class="table table-bordered table-hover align-middle" style="width:100%">
                            <thead class="bg-light">
                                <tr>
                                    <th width="5%" class="text-center">S.No</th>
                                    <th width="30%">BOM Name</th>
                                    <th width="30%">Description</th>
                                    <th width="10%" class="text-center">Items</th>
                                    <th width="13%" class="text-center">Created On</th>
                                    <th width="10%" class="text-center">Status</th>
                                    <th width="7%" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($boms as $bom)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $bom->name }}</div>
                                        </td>
                                        <td class="small text-muted">
                                            {{ \Illuminate\Support\Str::limit($bom->description, 80) }}</td>
                                        <td class="text-center">
                                            <span
                                                class="badge bg-info-light text-info border border-info">{{ $bom->items_count }}</span>
                                        </td>
                                        <td class="text-center">
                                            {{ $bom->created_at ? $bom->created_at->format('d M Y') : '-' }}
                                        </td>
                                        <td class="text-center">
                                            @if ($bom->status === 'Active')
                                                <span
                                                    class="badge rounded-pill bg-success-light text-success border border-success px-3">Active</span>
                                            @else
                                                <span
                                                    class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <a class="icon" href="#" data-bs-toggle="dropdown">
                                                    <i class="bi bi-three-dots-vertical"></i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                    @can('Retail-BOM-Master-View')
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('retail.bom-master.show', $bom->id) }}">
                                                                <i class="bi bi-eye text-info me-2"></i> View
                                                            </a>
                                                        </li>
                                                    @endcan
                                                    @can('Retail-BOM-Master-Edit')
                                                        @if (!$bom->in_use)
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('retail.bom-master.edit', $bom->id) }}">
                                                                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                                                                </a>
                                                            </li>
                                                        @else
                                                            <li>
                                                                <span class="dropdown-item text-muted"
                                                                    title="Used in a project — locked">
                                                                    <i class="bi bi-lock me-2"></i> Edit (locked)
                                                                </span>
                                                            </li>
                                                        @endif
                                                    @endcan
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('retail.bom-master.status', $bom->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @if ($bom->status === 'Active')
                                                                @can('Retail-BOM-Master-Inactive')
                                                                    <button type="button"
                                                                        class="dropdown-item text-danger inactive-button">
                                                                        <i class="bi bi-slash-circle me-2"></i> Inactive
                                                                    </button>
                                                                @endcan
                                                            @else
                                                                @can('Retail-BOM-Master-Active')
                                                                    <button type="button"
                                                                        class="dropdown-item text-success activate-button">
                                                                        <i class="bi bi-check-circle me-2"></i> Active
                                                                    </button>
                                                                @endcan
                                                            @endif
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let isMobile = window.matchMedia("(max-width: 768px)").matches;

            let options = {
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
                layout: {
                    topStart: {
                        buttons: [{
                                extend: "pageLength",
                            },
                            {
                                extend: "excel",
                                text: '<i class="bi bi-file-earmark-excel"></i>Excel',
                                className: "btn btn-success btn-sm",
                                title: "Retail BOM Masters",
                                exportOptions: {
                                    columns: ':visible:not(:last-child)',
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

            $('#bom_master_table').DataTable(options);

            $(document).on('click', '.inactive-button', function() {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Set this BOM to Inactive?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Inactivate it!'
                }).then((r) => {
                    if (r.isConfirmed) form.submit();
                });
            });
            $(document).on('click', '.activate-button', function() {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Set this BOM to Active?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Activate it!'
                }).then((r) => {
                    if (r.isConfirmed) form.submit();
                });
            });
            $(document).on('click', '.delete-button', function() {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Delete this BOM?',
                    text: "This cannot be undone.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((r) => {
                    if (r.isConfirmed) form.submit();
                });
            });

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
