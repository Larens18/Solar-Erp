@extends('layouts.main')
@section('title', 'BOM')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Bill of Materials (BOM) Management',
            'breadcrumbs' => [
                'BOM' => null,
            ],
            'back_url' => null,
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="border-0 shadow-sm card">
                        <div class="card-body p-4">
                            {{-- Header Section --}}
                            <div class="pt-3 mb-4 d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 card-title">
                                    <i class="bi bi-boxes me-2 fs-3 text-primary"></i>BOM List
                                </h5>
                            </div>

                            {{-- Warning Note - Only if there are dispatched items --}}
                            @php
                                $hasAnyDispatched = $boms->some(function($bom) {
                                    return $bom->items->where('dispatched_qty', '>', 0)->count() > 0;
                                });
                            @endphp
                            @if($hasAnyDispatched)
                                <div class="alert alert-danger alert-dismissible fade show mb-3 py-2" role="alert">
                                    <i class="bi bi-exclamation-circle me-2"></i>
                                    If any BOM item is dispatched, the delete button will be disabled.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            {{-- Table --}}
                            <div class="table-responsive">
                                <table class="table align-middle table-bordered" id="bomTable">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>#</th>
                                            <th>BOM No</th>
                                            <th>Sales Order No</th>
                                            <th>Dealer Name</th>
                                            <th>Items</th>
                                            <th>Created By</th>
                                            <th>Created Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($boms as $bom)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $bom->bom_number }}</td>
                                                <td>{{ $bom->salesOrder->sales_order_number ?? 'N/A' }}</td>
                                                <td>{{ $bom->salesOrder->dealer->name ?? 'N/A' }}</td>
                                                <td>
                                                    <button type="button" class="badge bg-info border-0"
                                                        style="cursor: pointer;"
                                                        onclick="showBomItems({{ $bom->id }}, '{{ $bom->bom_number }}')">
                                                        {{ $bom->items->count() }} Items
                                                    </button>
                                                </td>
                                                <td>{{ $bom->creator->first_name ?? 'Admin' }}</td>
                                                <td>{{ $bom->created_at->format('d-M-Y') }}</td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                            type="button" data-bs-toggle="dropdown">
                                                            <i class="bi bi-three-dots-vertical"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            @can('Dealer-BOM-View')
                                                                <li><a class="dropdown-item"
                                                                        href="{{ route('dealer.bom.show', $bom->id) }}">
                                                                        <i class="bi bi-eye me-2"></i>View
                                                                    </a></li>
                                                            @endcan
                                                            @can('Dealer-BOM-Edit')
                                                                <li><a class="dropdown-item"
                                                                        href="{{ route('dealer.bom.edit', $bom->id) }}">
                                                                        <i class="bi bi-pencil me-2"></i>Edit
                                                                    </a></li>
                                                            @endcan
                                                            @can('Dispatch-Create')
                                                                <li>
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('dispatch.create', ['bom_id' => $bom->id]) }}">
                                                                        <i class="bi bi-truck me-2"></i> Dispatch
                                                                    </a>
                                                                </li>
                                                            @endcan
                                                            @php
                                                                $hasDispatched = $bom->items->where('dispatched_qty', '>', 0)->count() > 0;
                                                            @endphp
                                                            @can('Dealer-BOM-Delete')
                                                                <li>
                                                                    <hr class="dropdown-divider">
                                                                </li>
                                                                @if($hasDispatched)
                                                                    <li><span class="dropdown-item text-muted" title="Cannot delete - items already dispatched" style="cursor: not-allowed; opacity: 0.6;">
                                                                            <i class="bi bi-trash me-2"></i>Delete
                                                                        </span></li>
                                                                @else
                                                                    <li><a class="dropdown-item text-danger" href="#"
                                                                            onclick="deleteBom({{ $bom->id }}, '{{ $bom->bom_number }}'); return false;">
                                                                            <i class="bi bi-trash me-2"></i>Delete
                                                                        </a></li>
                                                                @endif
                                                            @endcan
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center text-muted py-4">No BOM records found
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <form id="deleteForm" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

    {{-- BOM Items Details Modal --}}
    <div class="modal fade" id="bomItemsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary bg-opacity-10 border-bottom">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-boxes me-2 text-primary"></i>BOM Items - <span id="bomModalTitle"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-0">
                            <thead class="bg-light sticky-top">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th style="width: 25%;">Item Name</th>
                                    <th style="width: 20%;">From Kit</th>
                                    <th style="width: 12%;">HSN Code</th>
                                    <th style="width: 8%;">Type</th>
                                    <th style="width: 10%;">Qty</th>
                                    <th style="width: 20%;">Remarks</th>
                                </tr>
                            </thead>
                            <tbody id="bomItemsTableBody">
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteBomModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-danger bg-opacity-10 border-bottom">
                    <h5 class="modal-title fw-bold text-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>Delete BOM
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-4">
                    <p class="mb-0">
                        <i class="bi bi-info-circle text-warning me-2"></i>
                        Are you sure you want to delete this BOM? <strong id="bomNumber"></strong>
                        <br><small class="text-muted">This action cannot be undone.</small>
                    </p>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> Cancel
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                        <i class="bi bi-trash me-1"></i> Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let deleteFormAction = null;

        function deleteBom(bomId, bomNumber) {
            deleteFormAction = '{{ route('dealer.bom.destroy', '') }}/' + bomId;
            document.getElementById('bomNumber').textContent = bomNumber;
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteBomModal'));
            deleteModal.show();
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (deleteFormAction) {
                const form = document.getElementById('deleteForm');
                form.action = deleteFormAction;
                form.submit();
            }
        });

        function showBomItems(bomId, bomNumber) {
            document.getElementById('bomModalTitle').textContent = bomNumber;
            const tableBody = document.getElementById('bomItemsTableBody');

            // Show loading state
            tableBody.innerHTML =
                '<tr><td colspan="7" class="text-center py-4"><div class="spinner-border spinner-border-sm text-primary"></div></td></tr>';

            $.ajax({
                url: '/new-dealer/bom/' + bomId + '/items',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    let html = '';

                    if (response.items && response.items.length > 0) {
                        response.items.forEach(function(item, index) {
                            html += `
                                <tr>
                                    <td class="text-center">${index + 1}</td>
                                    <td>
                                        <strong>${item.item_name}</strong>
                                    </td>
                                    <td>
                                        ${item.kit_name ? `<span class="badge bg-light text-dark">${item.kit_name}</span>` : '<span class="text-muted">-</span>'}
                                    </td>
                                    <td class="text-center"><code>${item.hsn_code || 'N/A'}</code></td>
                                    <td class="text-center"><span class="badge bg-info">${item.item_type}</span></td>
                                    <td class="text-center fw-bold">${item.qty}</td>
                                    <td><small>${item.remark || '-'}</small></td>
                                </tr>
                            `;
                        });
                    } else {
                        html =
                            '<tr><td colspan="7" class="text-center text-muted py-4">No items in this BOM</td></tr>';
                    }

                    tableBody.innerHTML = html;
                    const bomItemsModal = new bootstrap.Modal(document.getElementById('bomItemsModal'));
                    bomItemsModal.show();
                },
                error: function(xhr, status, error) {
                    tableBody.innerHTML =
                        '<tr><td colspan="7" class="text-center text-danger py-4">Error loading items</td></tr>';
                    const bomItemsModal = new bootstrap.Modal(document.getElementById('bomItemsModal'));
                    bomItemsModal.show();
                    console.error('Error:', error);
                }
            });
        }

        $(document).ready(function() {
            // Only initialize DataTable if there are actual data rows (not the empty state)
            if ($('#bomTable tbody tr').length > 0 && !$('#bomTable tbody tr').first().find('td').attr('colspan')) {
                $('#bomTable').DataTable({
                    destroy: true,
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
                                    text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                                    className: "btn btn-success btn-sm",
                                    title: "BOM List",
                                    exportOptions: {
                                        columns: [0, 1, 2, 3, 4, 5, 6]
                                    },
                                }
                            ],
                        },
                    },
                    ordering: true,
                    searching: true,
                    info: true,
                    order: [
                        [6, 'desc']
                    ]
                });
            }
        });
    </script>
@endsection
