@extends('layouts.main')

@section('title', 'Edit Stock Adjustment #' . $adjustment->id)

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Edit Stock Adjustment #' . $adjustment->id,
            'breadcrumbs' => [
                'Dashboard' => route('dashboard'),
                'Adjustments' => route('stock-adjustment.index'),
                'Edit' => null,
            ],
            'back_url' => route('stock-adjustment.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form id="adjustmentForm" action="{{ route('stock-adjustment.update', $adjustment->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0" style="color: #012970;">
                                    <i class="bi bi-box-seam me-2 text-primary"></i>Adjustment Items
                                </h5>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-sm mb-0" id="adjustmentTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 12%;">Adjustment Date <span class="text-danger">*</span></th>
                                            <th style="width: 12%;">Created By</th>
                                            <th style="width: 18%;">Item Name <span class="text-danger">*</span></th>
                                            <th style="width: 15%;">Type <span class="text-danger">*</span></th>
                                            <th style="width: 10%;">Qty <span class="text-danger">*</span></th>
                                            <th style="width: 25%;">Remark</th>
                                            <th style="width: 8%;"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsTableBody">
                                        <!-- Rows added dynamically -->
                                    </tbody>
                                </table>
                            </div>

                            @if ($errors->has('items'))
                                <div class="alert alert-danger m-3 mb-0">
                                    {{ $errors->first('items') }}
                                </div>
                            @endif

                            <div class="card-footer d-flex justify-content-end gap-2">
                                <a href="{{ route('stock-adjustment.show', $adjustment->id) }}"
                                    class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-1"></i>Update Adjustment
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const items = @json($items);
            const existingItems = @json($adjustment->items);
            const createdBy = "{{ $adjustment->creator->name ?? 'N/A' }}";
            const adjDate = "{{ $adjustment->adjustment_date?->format('Y-m-d') ?? '' }}";
            let lastItemId = 1;

            function createItemSelect(selectedId = null) {
                let options = '<option value="">Select Item</option>';
                items.forEach(item => {
                    const selected = selectedId === item.id ? 'selected' : '';
                    options += `<option value="${item.id}" ${selected}>${item.name}</option>`;
                });
                return options;
            }

            function addRow(data = null) {
                const tbody = document.getElementById('itemsTableBody');
                const rowIndex = lastItemId;
                lastItemId++;

                const row = document.createElement('tr');
                row.setAttribute('data-row-id', rowIndex);

                const date = data ? new Date(data.created_at).toISOString().split('T')[0] : adjDate;
                const qty = data ? data.qty : '';
                const type = data ? data.adjustment_type : 'add';
                const remark = data ? data.remark : '';

                row.innerHTML = `
                    <td>
                        <input type="date" class="form-control form-control-sm adj-date"
                            value="${date}" required>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm" value="${createdBy}" readonly>
                    </td>
                    <td>
                        <select name="items[${rowIndex}][item_id]" class="form-select form-control-sm item-select" required>
                            ${createItemSelect(data ? data.item_id : null)}
                        </select>
                    </td>
                    <td>
                        <select name="items[${rowIndex}][adjustment_type]" class="form-select form-control-sm" required>
                            <option value="add" ${type === 'add' ? 'selected' : ''}>Add Stock (+)</option>
                            <option value="remove" ${type === 'remove' ? 'selected' : ''}>Remove Stock (-)</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" name="items[${rowIndex}][qty]" class="form-control form-control-sm"
                            value="${qty}" placeholder="0" min="1" required>
                    </td>
                    <td>
                        <input type="text" name="items[${rowIndex}][remark]" class="form-control form-control-sm"
                            value="${remark}" placeholder="Enter remark...">
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-2 justify-content-center">
                            <button type="button" class="btn btn-success add-row" title="Add Row" style="padding: 8px 12px; font-size: 18px;">
                                <i class="bi bi-plus-circle"></i>
                            </button>
                            ${rowIndex === 1 ?
                                `<button type="button" class="btn btn-secondary reset-row" title="Reset" style="padding: 8px 12px; font-size: 18px;">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>` :
                                `<button type="button" class="btn btn-danger delete-row" title="Delete" style="padding: 8px 12px; font-size: 18px;">
                                    <i class="bi bi-dash-circle"></i>
                                </button>`
                            }
                        </div>
                    </td>
                `;

                // Get the adjustment date from first row if exists
                const dateInput = row.querySelector('.adj-date');
                const firstDateInput = tbody.querySelector('.adj-date');
                if (firstDateInput) {
                    dateInput.value = firstDateInput.value;
                }

                // When first row date changes, update all other rows
                dateInput.addEventListener('change', function() {
                    const allDateInputs = tbody.querySelectorAll('.adj-date');
                    allDateInputs.forEach(input => {
                        input.value = this.value;
                    });
                });

                // Initialize Select2 for item dropdown
                $(row.querySelector('.item-select')).select2({
                    width: '100%',
                    allowClear: true,
                    placeholder: 'Search Item...'
                });

                // Add Row button
                row.querySelector('.add-row').addEventListener('click', function(e) {
                    e.preventDefault();
                    addRow();
                });

                // Reset or Delete button
                const resetBtn = row.querySelector('.reset-row');
                const deleteBtn = row.querySelector('.delete-row');

                if (resetBtn) {
                    resetBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        dateInput.value = adjDate;
                        row.querySelector('select[name*="item_id"]').value = '';
                        $(row.querySelector('.item-select')).val(null).trigger('change');
                        row.querySelector('input[name*="qty"]').value = '';
                        row.querySelector('select[name*="adjustment_type"]').value = 'add';
                        row.querySelector('input[name*="remark"]').value = '';
                    });
                }

                if (deleteBtn) {
                    deleteBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        row.remove();
                    });
                }

                tbody.appendChild(row);
            }

            document.getElementById('adjustmentForm').addEventListener('submit', function(e) {
                const tbody = document.getElementById('itemsTableBody');

                if (tbody.children.length === 0) {
                    e.preventDefault();
                    alert('Please add at least one item.');
                    return false;
                }

                // Set adjustment_date from first row date
                const firstDate = tbody.querySelector('.adj-date')?.value;
                if (firstDate) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'adjustment_date';
                    input.value = firstDate;
                    this.appendChild(input);
                }

                const selectedItems = [];
                let hasDuplicate = false;

                tbody.querySelectorAll('tr').forEach(row => {
                    const itemId = row.querySelector('select[name*="item_id"]').value;
                    if (itemId) {
                        if (selectedItems.includes(itemId)) {
                            hasDuplicate = true;
                            return;
                        }
                        selectedItems.push(itemId);
                    }
                });

                if (hasDuplicate) {
                    e.preventDefault();
                    alert('Same item cannot be added multiple times.');
                }
            });

            // Load existing items
            if (existingItems.length > 0) {
                existingItems.forEach(item => addRow(item));
            } else {
                addRow();
            }
        });
    </script>
@endsection
