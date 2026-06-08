@extends('layouts.main')
@section('title', 'Govt Project Master')

@section('content')
    <main id="main" class="main">
        <div class="dashboard-header pagetitle">
            <h1>Government — Project Master (Templates)</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('government.project-master.index') }}">Government</a></li>
                    <li class="breadcrumb-item active">Project Master</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
                        <h5 class="card-title mb-0"><i class="bi bi-collection me-2 text-primary"></i>Project Templates</h5>
                        <a class="btn btn-primary px-4 shadow-sm" href="{{ route('government.project-master.create') }}">
                            <i class="bi bi-plus-circle me-1"></i> Add Template
                        </a>
                    </div>

                    @include('partials.alert.index')

                    <div class="table-responsive">
                        <table id="templates_table" class="table table-bordered table-hover align-middle" style="width:100%">
                            <thead class="bg-light">
                                <tr>
                                    <th width="5%" class="text-center">S.No</th>
                                    <th>Template Name</th>
                                    <th width="12%" class="text-center">Phases</th>
                                    <th width="15%" class="text-center">Created On</th>
                                    <th width="12%" class="text-center">Status</th>
                                    <th width="20%" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($templates as $template)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $template->name }}</div>
                                            @if ($template->description)
                                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($template->description, 70) }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info-light text-info border border-info">{{ $template->phases_count }}</span>
                                        </td>
                                        <td class="text-center">{{ $template->created_at ? $template->created_at->format('d M Y') : '-' }}</td>
                                        <td class="text-center">
                                            @if ($template->status === 'Active')
                                                <span class="badge rounded-pill bg-success-light text-success border border-success px-3">Active</span>
                                            @else
                                                <span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('government.project-master.show', $template->id) }}" class="btn btn-sm btn-outline-info" title="View"><i class="bi bi-eye"></i></a>
                                            <a href="{{ route('government.project-master.edit', $template->id) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                            <form action="{{ route('government.project-master.status', $template->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-{{ $template->status === 'Active' ? 'danger' : 'success' }}"
                                                    title="{{ $template->status === 'Active' ? 'Set Inactive' : 'Set Active' }}">
                                                    <i class="bi bi-{{ $template->status === 'Active' ? 'slash-circle' : 'check-circle' }}"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('government.project-master.destroy', $template->id) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-outline-danger js-delete-btn" title="Delete"><i class="bi bi-trash"></i></button>
                                            </form>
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
                                title: "Project Templates",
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

            $('#templates_table').DataTable(options);
        });

        $(document).on('click', '.js-delete-btn', function () {
            var form = $(this).closest('form');
            Swal.fire({
                title: 'Delete this template?', text: 'This cannot be undone.', icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Yes, delete'
            }).then((r) => { if (r.isConfirmed) form.submit(); });
        });
    </script>
@endpush
