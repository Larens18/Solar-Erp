@extends('layouts.main')
@section('title', 'Edit BOM')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Edit BOM',
            'breadcrumbs' => [
                'BOM' => route('dealer.bom.index'),
                'Edit' => null,
            ],
            'back_url' => route('dealer.bom.index'),
        ])

        @include('partials.alert.index')

        <section class="section">

            <div id="bomFormContainer">
                <form id="bomForm" action="{{ route('dealer.bom.update', $bom->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <input type="hidden" id="sales_order_id" name="sales_order_id" value="{{ $salesOrder->id ?? '' }}">

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 text-primary fw-bold">
                                <i class="bi bi-pencil-square me-1"></i>Edit BOM - {{ $bom->bom_number }}
                            </h5>
                        </div>

                        <div class="card-body p-4">

                            {{-- TOP DETAILS --}}
                            <div class="row g-3 mb-4">

                                {{-- BOM DATE --}}
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">BOM Date</label>
                                    <input type="text" class="form-control bg-light"
                                        value="{{ $bom->created_at->format('d-M-Y') }}" readonly>
                                </div>

                                {{-- SALES ORDER --}}
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Sales Order</label>
                                    <input type="text" class="form-control bg-light"
                                        value="{{ $salesOrder->sales_order_number ?? '' }}" readonly>
                                </div>

                                {{-- DEALER --}}
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Dealer</label>
                                    <input type="text" class="form-control bg-light"
                                        value="{{ $salesOrder->dealer->name ?? 'N/A' }}" readonly>
                                </div>

                                {{-- ORDER DATE --}}
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Order Date</label>
                                    <input type="text" class="form-control bg-light"
                                        value="{{ $salesOrder->sales_order_date ?? '' }}" readonly>
                                </div>

                            </div>




                            {{-- NOTES --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold">Notes (Optional)</label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="Site-specific note about this BOM">{{ old('notes', $bom->notes) }}</textarea>
                            </div>

                            {{-- ITEMS TABLE --}}
                            <h6 class="fw-bold border-bottom pb-2 mb-3">BOM Items</h6>

                            {{-- Action Buttons --}}
                            <div class="mb-3 d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-primary" id="addItemBtn">
                                    <i class="bi bi-plus-circle me-1"></i> Add Item / Kit
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" id="clearAllBtn">
                                    <i class="bi bi-trash me-1"></i> Clear
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered" id="bomItemsTable">
                                    <thead class="bg-light">
                                        <tr>
                                            <th style="width: 3%;">#</th>
                                            <th style="width: 8%;">Type</th>
                                            <th style="width: 25%;">Item / Kit</th>
                                            <th style="width: 12%;">Source</th>
                                            <th style="width: 7%;">Qty <span class="text-danger">*</span></th>
                                            <th style="width: 7%;">Rem Qty</th>
                                            <th style="width: 7%;">Disp Qty</th>
                                            <th style="width: 28%;">Remark</th>
                                            <th style="width: 3%; text-align: center;">—</th>
                                        </tr>
                                    </thead>
                                    <tbody id="bomItemsBody">
                                        @php
                                            $itemsByKit = [];
                                            foreach ($bom->items as $item) {
                                                $kitKey = $item->kit_name ? $item->kit_name : '_no_kit';
                                                if (!isset($itemsByKit[$kitKey])) {
                                                    $itemsByKit[$kitKey] = [
                                                        'kit_name' => $item->kit_name ?: 'Direct Items',
                                                        'items' => [],
                                                    ];
                                                }
                                                $itemsByKit[$kitKey]['items'][] = $item;
                                            }
                                            $globalIndex = 0;

                                        @endphp
                                        @forelse($itemsByKit as $kitGroup)
                                            {{-- Kit Header Row --}}
                                            <tr>
                                                <td colspan="9" class="py-2" style="background-color: #f8f9fa;">
                                                    <i class="bi bi-box-seam me-2"></i>
                                                    <strong>
                                                        @if ($kitGroup['kit_name'] === 'Direct Items')
                                                            Direct Items
                                                        @else
                                                            Kit: {{ $kitGroup['kit_name'] }}
                                                        @endif
                                                    </strong>
                                                </td>
                                            </tr>

                                            {{-- Item Rows under Kit --}}
                                            @forelse($kitGroup['items'] as $item)
                                                @php
                                                    $sourceDisplay =
                                                        ($item->source ?? 'manual') === 'sales_order'
                                                            ? 'Sales Order'
                                                            : 'Manual';
                                                @endphp
                                                <tr class="bom-item-row" data-item-id="{{ $item->id }}">
                                                    <td class="text-center" style="padding: 0.5rem 0.25rem;">
                                                        <span class="row-number">{{ $globalIndex + 1 }}</span>
                                                    </td>
                                                    <td style="padding: 0.5rem 0.5rem;">
                                                        <input type="hidden" name="items[{{ $globalIndex }}][type]"
                                                            value="item">
                                                        <select class="form-select form-select-sm" disabled
                                                            style="border: 1px solid #dee2e6;">
                                                            <option value="item" selected>Item</option>
                                                        </select>
                                                    </td>
                                                    <td style="padding: 0.5rem 0.5rem;">
                                                        <input type="hidden" name="items[{{ $globalIndex }}][type]"
                                                            value="item">
                                                        @if ($item->kit_id)
                                                            <input type="hidden"
                                                                name="items[{{ $globalIndex }}][item_id]"
                                                                class="item-id-field" value="{{ $item->item_id }}">
                                                            <input type="hidden" name="items[{{ $globalIndex }}][kit_id]"
                                                                value="{{ $item->kit_id }}">
                                                            <input type="hidden"
                                                                name="items[{{ $globalIndex }}][kit_name]"
                                                                value="{{ $item->kit_name }}">
                                                        @endif
                                                        @if ($item->sales_order_item_id)
                                                            <input type="hidden"
                                                                name="items[{{ $globalIndex }}][sales_order_item_id]"
                                                                class="so-item-id"
                                                                value="{{ $item->sales_order_item_id }}">
                                                        @endif
                                                        <input type="hidden" name="items[{{ $globalIndex }}][source]"
                                                            class="source-field" value="{{ $item->source ?? 'manual' }}">
                                                        <input type="hidden"
                                                            name="items[{{ $globalIndex }}][item_name]"
                                                            class="item-name-input" value="{{ $item->item_name }}">
                                                        <input type="text" class="form-control form-control-sm"
                                                            value="{{ $item->item_name }}" disabled
                                                            style="border: 1px solid #dee2e6;">
                                                    </td>
                                                    <td style="padding: 0.5rem 0.5rem; text-align: center;">
                                                        <span
                                                            class="badge 
        {{ strtolower($sourceDisplay) == 'manual' ? 'bg-warning text-white' : 'bg-success' }}">
                                                            {{ $sourceDisplay }}
                                                        </span>
                                                    </td>
                                                    <td style="padding: 0.5rem 0.5rem;">
                                                        @php
                                                            $isDispatched = $item->dispatched_qty > 0;
                                                        @endphp
                                                        <input type="number" name="items[{{ $globalIndex }}][qty]"
                                                            class="form-control form-control-sm"
                                                            value="{{ old('items.' . $globalIndex . '.qty', $item->qty) }}"
                                                            min="1" required
                                                            @if ($isDispatched) readonly @endif
                                                            style="border: 1px solid #dee2e6; @if ($isDispatched) background-color: #f8f9fa; @endif">
                                                        <input type="hidden"
                                                            name="items[{{ $globalIndex }}][dispatched_qty]"
                                                            value="{{ old('items.' . $globalIndex . '.dispatched_qty', $item->dispatched_qty) }}">
                                                    </td>
                                                    <td style="padding: 0.5rem 0.5rem;">
                                                        <input type="hidden" name="items[{{ $globalIndex }}][rem_qty]"
                                                            value="{{ old('items.' . $globalIndex . '.rem_qty', $item->rem_qty) }}">
                                                        <input type="text" class="form-control form-control-sm"
                                                            value="{{ old('items.' . $globalIndex . '.rem_qty', $item->rem_qty) }}"
                                                            readonly
                                                            style="border: 1px solid #dee2e6; background-color: #f8f9fa;">
                                                    </td>
                                                    <td style="padding: 0.5rem 0.5rem;">
                                                        <input type="text" class="form-control form-control-sm"
                                                            value="{{ $item->dispatched_qty }}" readonly
                                                            style="border: 1px solid #dee2e6; background-color: #f8f9fa; text-align: center;">
                                                    </td>
                                                    <td style="padding: 0.5rem 0.5rem;">
                                                        <input type="text" name="items[{{ $globalIndex }}][remark]"
                                                            class="form-control form-control-sm"
                                                            placeholder="e.g., For Phase 1"
                                                            value="{{ old('items.' . $globalIndex . '.remark', $item->remark) }}"
                                                            @if ($isDispatched) readonly @endif
                                                            style="border: 1px solid #dee2e6; @if ($isDispatched) background-color: #f8f9fa; @endif">
                                                    </td>
                                                    <td class="text-center" style="padding: 0.5rem 0.25rem;">
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-danger delete-row"
                                                            title="Delete">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                @php $globalIndex++; @endphp
                                            @empty
                                                <tr>
                                                    <td colspan="9" class="text-center text-muted py-3">No items in
                                                        this kit</td>
                                                </tr>
                                            @endforelse
                                        @empty
                                            <tr id="emptyRow">
                                                <td colspan="9" class="text-center text-muted py-4">No items in this
                                                    BOM</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- BUTTONS --}}
                            <div class="text-center mt-5">
                                <a href="{{ route('dealer.bom.index') }}"
                                    class="btn btn-outline-secondary px-5 py-2 fw-bold me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow"
                                    id="updateBomBtn">
                                    <i class="bi bi-check-circle me-1"></i> Update BOM
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <style>
        .table-responsive td {
            vertical-align: middle;
        }

        .table input.form-control-sm,
        .table select.form-select-sm {
            height: 32px;
            font-size: 13px;
        }

        .table td[style*="padding"] {
            min-height: 40px;
            display: table-cell;
            vertical-align: middle;
        }
    </style>

    <script>
        let rowCounter = {{ $bom->items->count() ?? 0 }};
        let originalItemIds = [];

        $(document).ready(function() {
            // Store original item IDs on page load
            $('#bomItemsBody').find('.bom-item-row[data-item-id]').each(function() {
                originalItemIds.push(parseInt($(this).data('item-id')));
            });
            console.log('Original Item IDs:', originalItemIds);
            // Add Item button
            $('#addItemBtn').on('click', function() {
                addNewRow();
            });

            // Clear All button
            $('#clearAllBtn').on('click', function() {
                if (confirm('Are you sure you want to clear all items?')) {
                    $('#bomItemsBody').html(
                        '<tr id="emptyRow"><td colspan="6" class="text-center text-muted py-4">No items added</td></tr>'
                        );
                    rowCounter = 0;
                }
            });

            // Delete row button
            $(document).on('click', '.delete-row', function() {
                $(this).closest('tr').remove();
                updateRowNumbers();
                checkEmptyTable();
            });

            // Form submission - track removed items
            $('#bomForm').on('submit', function(e) {
                console.log('=== FORM SUBMITTED ===');
                console.log('Original Item IDs on page load:', originalItemIds);

                // Get all currently visible item IDs (from data attributes)
                const currentVisibleItemIds = [];
                $('#bomItemsBody').find('.bom-item-row[data-item-id]').each(function() {
                    const id = parseInt($(this).data('item-id'));
                    currentVisibleItemIds.push(id);
                });
                console.log('Currently visible items:', currentVisibleItemIds);

                // Find removed items: items that were original but are NOT visible now
                const removedItems = originalItemIds.filter(id => !currentVisibleItemIds.includes(id));
                console.log('Items to be deleted from DB:', removedItems);

                // Remove any existing removed_items input to avoid duplication
                $(this).find('input[name="removed_items"]').remove();

                // Add removed items to form as hidden field
                if (removedItems.length > 0) {
                    const input = $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', 'removed_items')
                        .val(JSON.stringify(removedItems));
                    $(this).append(input);
                    console.log('Added removed_items to form:', removedItems);
                }
            });

            // Item type change - Event delegation
            $(document).on('change', '.item-type', function() {
                const row = $(this).closest('tr');
                const type = $(this).val();
                const searchInput = row.find('.item-search');
                const hiddenIdField = row.find('.so-item-id');

                console.log('=== TYPE CHANGED ===');
                console.log('Type:', type);
                console.log('Row:', row);
                console.log('SearchInput:', searchInput);
                console.log('HiddenIdField:', hiddenIdField);

                if (!type) {
                    searchInput.prop('disabled', true).val('');
                    return;
                }

                // Destroy existing Select2 if any
                if (searchInput.data('select2')) {
                    console.log('Destroying existing Select2');
                    searchInput.select2('destroy');
                }

                searchInput.prop('disabled', false).val('').attr('data-type', type);

                // Initialize Select2
                console.log('Initializing Select2 for type:', type);
                searchInput.select2({
                    placeholder: type === 'item' ? 'Search item...' : 'Search kit...',
                    allowClear: true,
                    width: '100%',
                    minimumInputLength: 0,
                    ajax: {
                        url: '/new-dealer/bom/search/items',
                        type: 'GET',
                        dataType: 'json',
                        delay: 0,
                        data: function(params) {
                            console.log('AJAX data function - term:', params.term, 'type:',
                                type);
                            return {
                                search: params.term || '',
                                type: type
                            };
                        },
                        processResults: function(data) {
                            console.log('AJAX processResults - data received:', data);
                            const results = Array.isArray(data) ? data : [];
                            console.log('Returning results count:', results.length);
                            return {
                                results: results
                            };
                        },
                        error: function(xhr, status, err) {
                            console.error('AJAX Error:', status, err, xhr);
                        }
                    }
                });

                // Remove any previous event listeners
                searchInput.off('select2:select').off('select2:selecting');

                // Handle select2:selecting (fires before select, can be prevented)
                searchInput.on('select2:selecting', function(e) {
                    console.log('=== SELECT2:SELECTING FIRED ===');
                    console.log('Data:', e.params.data);
                });

                // Handle select2:select (fires after selection is complete)
                searchInput.on('select2:select', function(e) {
                    console.log('=== SELECT2:SELECT FIRED ===');
                    console.log('Full event:', e);
                    console.log('Params:', e.params);

                    if (e.params && e.params.data) {
                        const selectedId = e.params.data.id;
                        const selectedText = e.params.data.text;
                        const itemType = searchInput.closest('tr').find('.item-type').val();

                        console.log('Data ID:', selectedId);
                        console.log('Data Text:', selectedText);
                        console.log('Item Type:', itemType);

                        // Get the row
                        const row = searchInput.closest('tr');

                        // Set the item_id and item_name for both item and kit
                        row.find('.item-id-field').val(selectedId);
                        row.find('.item-name-input').val(selectedText);
                        searchInput.val(selectedText).prop('disabled', false);
                        searchInput.data('select2').$container.find('.select2-selection__rendered')
                            .html(selectedText);

                        // Expand kit if it's a kit type
                        if (itemType === 'kit') {
                            expandKitInEdit(selectedId, selectedText, row);
                        }

                        console.log('Item ID set to:', selectedId);
                        console.log('Item Name set to:', selectedText);

                        // Close the dropdown
                        searchInput.select2('close');
                        console.log('Dropdown closed');
                    } else {
                        console.warn('No data in event.params');
                    }
                });

                // Open dropdown
                console.log('Opening dropdown');
                setTimeout(function() {
                    searchInput.select2('open');
                }, 100);
            });
        });

        function addNewRow() {
            const emptyRow = $('#emptyRow');
            if (emptyRow.length) emptyRow.remove();

            // Count only actual item rows (not header rows with kit names)
            const dataRows = $('#bomItemsBody tr').not(':has(td[colspan])').length;
            const newIndex = dataRows;
            const newRow = `
                <tr>
                    <td class="text-center" style="padding: 0.5rem 0.25rem;">
                        <span class="row-number">${dataRows + 1}</span>
                    </td>
                    <td style="padding: 0.5rem 0.5rem;">
                        <select name="items[${newIndex}][type]" class="form-select form-select-sm item-type" required style="border: 1px solid #dee2e6;">
                            <option value="">Select Type</option>
                            <option value="item">Item</option>
                            <option value="kit">Kit</option>
                        </select>
                    </td>
                    <td style="padding: 0.5rem 0.5rem;">
                        <input type="hidden" name="items[${newIndex}][sales_order_item_id]" class="so-item-id" value="">
                        <input type="hidden" name="items[${newIndex}][item_id]" class="item-id-field" value="">
                        <input type="hidden" name="items[${newIndex}][kit_id]" class="kit-id-field" value="">
                        <input type="hidden" name="items[${newIndex}][kit_name]" class="kit-name-field" value="">
                        <input type="hidden" name="items[${newIndex}][source]" class="source-field" value="manual">
                        <input type="hidden" name="items[${newIndex}][item_name]" class="item-name-input" value="">
                        <input type="text" name="items[${newIndex}][item_name]" class="form-control form-control-sm item-search"
                            placeholder="Select type first..." autocomplete="off" required disabled style="border: 1px solid #dee2e6;">
                    </td>
                    <td style="padding: 0.5rem 0.5rem; text-align: center;">
                        <span class="badge bg-warning source-badge">Manual</span>
                    </td>
                    <td style="padding: 0.5rem 0.5rem;">
                        <input type="number" name="items[${newIndex}][qty]" class="form-control form-control-sm" value="1" min="1" required style="border: 1px solid #dee2e6;">
                    </td>
                    <td style="padding: 0.5rem 0.5rem;">
                        <input type="hidden" name="items[${newIndex}][rem_qty]" value="0">
                        <input type="text" class="form-control form-control-sm" value="0" readonly style="border: 1px solid #dee2e6; background-color: #f8f9fa;">
                    </td>
                    <td style="padding: 0.5rem 0.5rem;">
                        <input type="hidden" name="items[${newIndex}][dispatched_qty]" value="0">
                        <input type="text" class="form-control form-control-sm" value="0" readonly style="border: 1px solid #dee2e6; background-color: #f8f9fa; text-align: center;">
                    </td>
                    <td style="padding: 0.5rem 0.5rem;">
                        <input type="text" name="items[${newIndex}][remark]" class="form-control form-control-sm" placeholder="e.g., For Phase 1" style="border: 1px solid #dee2e6;">
                    </td>
                    <td class="text-center" style="padding: 0.5rem 0.25rem;">
                        <button type="button" class="btn btn-sm btn-outline-danger delete-row" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            $('#bomItemsBody').append(newRow);
            updateRowNumbers();
        }

        function updateRowNumbers() {
            let count = 0;
            $('#bomItemsBody tr').not(':has(td[colspan])').each(function() {
                $(this).find('.row-number').text(count + 1);
                count++;
            });
        }

        function checkEmptyTable() {
            const dataRows = $('#bomItemsBody tr').not(':has(td[colspan])').length;
            if (dataRows === 0) {
                $('#bomItemsBody').html(
                    '<tr id="emptyRow"><td colspan="9" class="text-center text-muted py-4">No items added</td></tr>');
            }
        }

        function expandKitInEdit(kitId, kitName, currentRow) {
            const qty = parseFloat(currentRow.find('input[name*="[qty]"]').val()) || 1;

            // Fetch kit details from the server
            $.ajax({
                url: `/new-dealer/bom/expand-kit/${kitId}`,
                type: 'GET',
                dataType: 'json',
                data: {
                    qty: qty
                },
                success: function(response) {
                    console.log('Kit expansion response:', response);

                    if (response.items && response.items.length > 0) {
                        // Remove the current kit row
                        currentRow.remove();

                        // Add expanded items as separate rows
                        response.items.forEach(function(item, idx) {
                            addKitItemRow(item, kitName, kitId);
                        });

                        updateRowNumbers();
                        checkEmptyTable();
                    }
                },
                error: function(xhr, status, err) {
                    console.error('Kit expansion error:', err);
                    alert('Error expanding kit. Please try again.');
                }
            });
        }

        function addKitItemRow(item, kitName, kitId) {
            // Count only actual item rows (not header rows with kit names)
            const dataRows = $('#bomItemsBody tr').not(':has(td[colspan])').length;
            const newIndex = dataRows;

            const newRow = `
                <tr class="kit-item-row" data-kit-id="${kitId}" data-kit-item="true">
                    <td class="text-center"><span class="row-number">${dataRows + 1}</span></td>
                    <td style="padding: 0.5rem 0.5rem;">
                        <input type="hidden" name="items[${newIndex}][type]" value="item">
                        <select class="form-select form-select-sm" disabled style="border: 1px solid #dee2e6;">
                            <option value="item" selected>Item</option>
                        </select>
                    </td>
                    <td style="padding: 0.5rem 0.5rem;">
                        <input type="hidden" name="items[${newIndex}][item_id]" value="${item.ref_id}">
                        <input type="hidden" name="items[${newIndex}][kit_id]" value="${kitId}">
                        <input type="hidden" name="items[${newIndex}][kit_name]" value="${kitName}">
                        <input type="hidden" name="items[${newIndex}][source]" value="manual">
                        <input type="hidden" name="items[${newIndex}][item_name]" value="${item.label}">
                        <input type="text" class="form-control form-control-sm"
                            value="${item.label}" disabled style="border: 1px solid #dee2e6;">
                    </td>
                    <td style="padding: 0.5rem 0.5rem;">
                        <span class="badge bg-warning text-white">Manual Kit</span>
                    </td>
                    <td style="padding: 0.5rem 0.5rem;">
                        <input type="number" name="items[${newIndex}][qty]" class="form-control form-control-sm"
                            value="${item.qty}" min="1" required readonly style="border: 1px solid #dee2e6; background-color: #f8f9fa;">
                        <input type="hidden" name="items[${newIndex}][kit_qty]" value="${item.qty}">
                    </td>
                    <td style="padding: 0.5rem 0.5rem;">
                        <input type="hidden" name="items[${newIndex}][rem_qty]" value="0">
                        <input type="text" class="form-control form-control-sm" value="0" readonly
                            style="border: 1px solid #dee2e6; background-color: #f8f9fa;">
                    </td>
                    <td style="padding: 0.5rem 0.5rem;">
                        <input type="hidden" name="items[${newIndex}][dispatched_qty]" value="0">
                        <input type="text" class="form-control form-control-sm" value="0" readonly
                            style="border: 1px solid #dee2e6; background-color: #f8f9fa; text-align: center;">
                    </td>
                    <td style="padding: 0.5rem 0.5rem;">
                        <input type="text" name="items[${newIndex}][remark]" class="form-control form-control-sm"
                            placeholder="e.g., From Kit" value="From Kit: ${kitName}" readonly style="border: 1px solid #dee2e6; background-color: #f8f9fa;">
                    </td>
                    <td class="text-center" style="padding: 0.5rem 0.25rem;">
                        <button type="button" class="btn btn-sm btn-outline-danger delete-row" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            $('#bomItemsBody').append(newRow);
        }
    </script>
@endsection
