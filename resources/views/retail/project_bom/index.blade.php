@extends('layouts.main')
@section('title', 'Project BOMs')

@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>Project BOMs</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('retail.dashboard') }}">Retail</a></li>
                    <li class="breadcrumb-item active">Project BOMs</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4 pt-3 flex-wrap gap-2">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-stack me-2 text-primary"></i> Project BOM Index
                        </h5>
                        <form method="GET" class="d-flex align-items-center gap-2">
                            <select name="engagement" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">All Projects</option>
                                @foreach ($engagements as $e)
                                    <option value="{{ $e->id }}"
                                        {{ (int) $engagementId === $e->id ? 'selected' : '' }}>
                                        {{ $e->name }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($engagementId)
                                <a href="{{ route('retail.project-boms.index') }}"
                                    class="btn btn-sm btn-outline-secondary">Clear</a>
                            @endif
                        </form>
                    </div>

                    @include('partials.alert.index')

                    <div class="table-responsive">
                        <table id="Retail_Project_BOM_table" class="table table-bordered table-hover align-middle" style="width:100%">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center" width="6%">S.No</th>
                                    <th>Project</th>
                                    <th>BOM Task</th>
                                    <th>From Template</th>
                                    <th class="text-center" width="10%">Lines</th>
                                    <th class="text-center" width="14%">Updated</th>
                                    <th class="text-center" width="8%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($selections as $s)
                                    @php $eng = optional(optional($s->task)->phase)->engagement; @endphp
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ optional($eng)->name ?? '—' }}</div>
                                            <div class="small text-muted">
                                                {{ optional(optional($eng)->contact)->full_name ?? '' }}</div>
                                        </td>
                                        <td class="small">
                                            {{ optional(optional($s->task)->taskMaster)->name ?? 'BOM Task' }}</td>
                                        <td class="small text-muted">
                                            {{ optional($s->bomMaster)->name ?? 'Built from scratch' }}</td>
                                        <td class="text-center">
                                            <span
                                                class="badge bg-info-light text-info border border-info">{{ $s->items_count }}</span>
                                        </td>
                                        <td class="text-center">{{ optional($s->updated_at)->format('d M Y') ?? '—' }}</td>
                                        @can('Retail-Project-BOM-View')
                                            <td class="text-center">
                                                <a class="btn btn-sm btn-outline-info"
                                                    href="{{ route('retail.project-boms.show', $s->id) }}">
                                                    <i class="bi bi-eye"></i> View
                                                </a>
                                            </td>
                                        @endcan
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
                                title: "Retail Project BOMs",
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

            $('#Retail_Project_BOM_table').DataTable(options);
        });
    </script>
@endpush
