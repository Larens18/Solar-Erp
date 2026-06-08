@extends('layouts.main')

@section('title', 'Opening Stock ')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Opening Stock',
            'breadcrumbs' => [
                'Dashboard' => route('dashboard'),
                'Inventory' => null,
                'Opening Stock' => null,
            ],
            'back_url' => route('item-store.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Create Form -->
                    <form id="adjustmentForm" action="{{ route('item-store.store') }}" method="POST">
                        @csrf
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0" style="color: #012970;">
                                    <i class="bi bi-box-seam me-2 text-primary"></i>Opening Stock
                                </h5>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-sm mb-0" id="adjustmentTable">
                                    <thead class="table-light">
                                        <tr>
                                            {{-- <th style="width: 12%;" style="display:none;">Adjustment Date <span class="text-danger">*</span></th> --}}
                                            <th style="width: 12%;">Created By</th>
                                            <th style="width: 18%;">Item Name <span class="text-danger">*</span></th>
                                            <th style="width: 10%;">Qty <span class="text-danger">*</span></th>
                                            <th style="width: 25%;">Remark</th>
                                            <th style="width: 8%;">Action</th>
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
                                <a href="{{ route('item-store.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-1"></i>Save 
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const items = @json($items);
            const currentUser = "{{ Auth::user()->name }}";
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

                let date, qty, type, remark, itemId;

                if (data) {
                    // Handle both database data and form old() data
                    date = data.created_at ? new Date(data.created_at).toISOString().split('T')[0] : data.date || new Date().toISOString().split('T')[0];
                    qty = data.qty || '';
                    type = data.adjustment_type || data.type || 'add';
                    remark = data.remark || '';
                    itemId = data.item_id || null;
                } else {
                    date = new Date().toISOString().split('T')[0];
                    qty = '';
                    type = 'add';
                    remark = '';
                    itemId = null;
                }

                row.innerHTML = `
                    <td style="display:none;">
                        <input type="date" class="form-control form-control-sm adj-date"
                            value="${date}" required>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm" value="${currentUser}" readonly>
                    </td>
                    <td>
                        <select name="items[${rowIndex}][item_id]" class="form-select form-control-sm item-select" required>
                            ${createItemSelect(itemId)}
                        </select>
                    </td>
                    <td style="display:none;">
                        <select name="items[${rowIndex}][adjustment_type]" class="form-select form-control-sm" required>
                            <option value="add" ${type === 'add' ? 'selected' : ''}>Add Stock (+)</option>
                         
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

                // Real-time duplicate item validation
                row.querySelector('.item-select').addEventListener('change', function() {
                    validateDuplicateItems();
                });

                // Add Row button
                row.querySelector('.add-row').addEventListener('click', function(e) {
                    e.preventDefault();
                    addRow();
                    validateDuplicateItems();
                });

                // Reset or Delete button
                const resetBtn = row.querySelector('.reset-row');
                const deleteBtn = row.querySelector('.delete-row');

                if (resetBtn) {
                    resetBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        dateInput.value = new Date().toISOString().split('T')[0];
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
                        validateDuplicateItems();
                    });
                }

                tbody.appendChild(row);
            }

            document.getElementById('adjustmentForm').addEventListener('submit', function(e) {
                const tbody = document.getElementById('itemsTableBody');

                // Check for empty rows FIRST
                if (tbody.children.length === 0) {
                    e.preventDefault();
                    alert('Please add at least one item.');
                    return false;
                }

                // Check for duplicates BEFORE doing anything else
                const selectedItems = [];
                let hasDuplicate = false;
                let duplicateItem = '';

                tbody.querySelectorAll('tr').forEach(row => {
                    const itemId = row.querySelector('select[name*="item_id"]').value;
                    if (itemId) {
                        if (selectedItems.includes(itemId)) {
                            hasDuplicate = true;
                            duplicateItem = row.querySelector('select[name*="item_id"]').options[row.querySelector('select[name*="item_id"]').selectedIndex].text;
                            return;
                        }
                        selectedItems.push(itemId);
                    }
                });

                if (hasDuplicate) {
                    e.preventDefault();
                    alert('Cannot add same item multiple times!\n\nDuplicate: ' + duplicateItem);
                    return false;
                }

                // All validations passed, now add the hidden date field
                const firstDate = tbody.querySelector('.adj-date')?.value;
                if (firstDate) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'adjustment_date';
                    input.value = firstDate;
                    this.appendChild(input);
                }

                // Form will submit normally
            });

            // Real-time duplicate item validation function
            function validateDuplicateItems() {
                const tbody = document.getElementById('itemsTableBody');
                const selectedItems = {};
                let hasDuplicate = false;

                // Check all rows for duplicates
                tbody.querySelectorAll('tr').forEach((row, index) => {
                    const itemId = row.querySelector('select[name*="item_id"]').value;
                    const itemName = row.querySelector('select[name*="item_id"]').options[row.querySelector('select[name*="item_id"]').selectedIndex]?.text || '';

                    // Remove previous error message if exists
                    const prevError = row.querySelector('.duplicate-error');
                    if (prevError) {
                        prevError.remove();
                    }

                    if (itemId) {
                        if (selectedItems[itemId]) {
                            // Duplicate found
                            hasDuplicate = true;
                            const errorMsg = document.createElement('div');
                            errorMsg.className = 'duplicate-error';
                            errorMsg.style.color = '#dc3545';
                            errorMsg.style.fontSize = '12px';
                            errorMsg.style.marginTop = '3px';
                            errorMsg.innerHTML = `⚠️ <strong>${itemName}</strong> already selected in another row!`;
                            row.querySelector('select[name*="item_id"]').parentElement.appendChild(errorMsg);

                            row.classList.add('table-danger');
                        } else {
                            selectedItems[itemId] = itemName;
                            row.classList.remove('table-danger');
                        }
                    } else {
                        row.classList.remove('table-danger');
                    }
                });

                // Disable/enable save button based on duplicates
                const saveBtn = document.querySelector('button[type="submit"]');
                if (hasDuplicate) {
                    saveBtn.disabled = true;
                    saveBtn.style.opacity = '0.6';
                    saveBtn.style.cursor = 'not-allowed';
                } else {
                    saveBtn.disabled = false;
                    saveBtn.style.opacity = '1';
                    saveBtn.style.cursor = 'pointer';
                }
            }

            // Restore old form data if there's validation error
            const oldItems = @json(old('items', []));
            const oldDate = "{{ old('adjustment_date', '') }}";

            if (oldItems && oldItems.length > 0) {
                oldItems.forEach(itemData => {
                    addRow(itemData);
                });
            } else {
                // Add first row by default
                addRow();
            }

            // Run validation after form is loaded
            setTimeout(() => {
                validateDuplicateItems();
            }, 100);
        });
    </script>
@endsection
