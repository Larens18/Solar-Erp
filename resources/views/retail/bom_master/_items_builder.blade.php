@php
    /**
     * Reusable BOM line-items grid. Used by both the BOM Master CRUD and the
     * engagement-task BOM picker (via partials/bom_items_builder).
     *
     * Args:
     *   - $builderId: unique DOM id wrapper
     *   - $inputPrefix: name prefix posted with the form (e.g. "items" yields items[0][ref_type])
     *   - $initial: array of existing rows: [{ref_type, ref_id, label, qty, remark}]
     *   - $allowEmpty: bool — when true, the grid can be saved with zero rows.
     */
    $builderId   = $builderId ?? 'bomItemsBuilder_' . uniqid();
    $inputPrefix = $inputPrefix ?? 'items';
    $initial     = $initial ?? [];
    $allowEmpty  = $allowEmpty ?? false;
@endphp

<div class="bom-items-builder card border" id="{{ $builderId }}"
     data-input-prefix="{{ $inputPrefix }}"
     data-allow-empty="{{ $allowEmpty ? '1' : '0' }}">
    <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
        <strong class="small text-secondary">
            <i class="bi bi-list-ul me-1"></i> Line Items (Items / Kits)
        </strong>
        <button type="button" class="btn btn-sm btn-outline-primary bom-add-row-btn">
            <i class="bi bi-plus-lg"></i> Add Row
        </button>
    </div>

    <div class="card-body p-3">
        <div class="bom-empty text-center text-muted small py-3" style="display:none;">
            No line items yet. Click <strong>Add Row</strong> to add an item or kit.
        </div>

        <div class="table-responsive">
            <table class="table table-sm mb-0 bom-items-table">
                <thead class="bg-light">
                    <tr>
                        <th style="width:38px;" class="text-center">#</th>
                        <th style="width:130px;">Type</th>
                        <th>Item / Kit</th>
                        <th style="width:130px;">Qty</th>
                        <th>Remark</th>
                        <th style="width:50px;" class="text-center">—</th>
                    </tr>
                </thead>
                <tbody class="bom-rows-wrap"></tbody>
            </table>
        </div>
    </div>

    <template class="bom-row-template">
        <tr class="bom-row">
            <td class="text-center small text-muted bom-row-num"></td>
            <td>
                <select class="form-select form-select-sm bom-ref-type">
                    <option value="item">Item</option>
                    <option value="kit">Kit</option>
                </select>
            </td>
            <td>
                <select class="form-select form-select-sm bom-ref-id" data-placeholder="Search…"></select>
            </td>
            <td>
                <input type="number" min="0" step="0.01" class="form-control form-control-sm bom-qty" value="1">
            </td>
            <td>
                <input type="text" class="form-control form-control-sm bom-remark" placeholder="optional">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger bom-remove-row-btn" title="Remove row">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    </template>
</div>

@once
    @push('scripts')
        <script>
            window.BomItemsBuilder = (function () {
                const sourceUrl = {
                    item: '{{ url('retail/form-data-sources/item_masters') }}',
                    kit:  '{{ url('retail/form-data-sources/kit_masters') }}',
                };

                function init(rootEl, initialRows) {
                    const $root    = $(rootEl);
                    const $tpl     = $root.find('template.bom-row-template');
                    const $wrap    = $root.find('.bom-rows-wrap');
                    const $empty   = $root.find('.bom-empty');
                    const prefix   = $root.data('input-prefix') || 'items';

                    function refreshIndexes() {
                        $wrap.find('.bom-row').each(function (idx) {
                            const $r = $(this);
                            $r.find('.bom-row-num').text(idx + 1);
                            $r.find('.bom-ref-type').attr('name', prefix + '[' + idx + '][ref_type]');
                            $r.find('.bom-ref-id').attr('name',   prefix + '[' + idx + '][ref_id]');
                            $r.find('.bom-qty').attr('name',      prefix + '[' + idx + '][qty]');
                            $r.find('.bom-remark').attr('name',   prefix + '[' + idx + '][remark]');
                        });
                        $empty.toggle($wrap.children('.bom-row').length === 0);
                    }

                    function wireSelect2($row, preselect) {
                        const $type = $row.find('.bom-ref-type');
                        const $sel  = $row.find('.bom-ref-id');

                        function makeSelect(type, prefilled) {
                            // Destroy any previous instance so re-init works.
                            if ($sel.data('select2')) { $sel.select2('destroy'); }
                            $sel.empty();
                            if (prefilled && prefilled.value) {
                                const opt = new Option(prefilled.label, prefilled.value, true, true);
                                $sel.append(opt);
                            }
                            $sel.select2({
                                width: '100%',
                                placeholder: 'Search ' + (type === 'kit' ? 'kits' : 'items') + '…',
                                allowClear: true,
                                ajax: {
                                    url: sourceUrl[type],
                                    dataType: 'json',
                                    delay: 200,
                                    data: function (params) { return { q: params.term || '' }; },
                                    processResults: function (resp) {
                                        return { results: (resp.data || []).map(o => ({ id: o.value, text: o.label })) };
                                    },
                                },
                            });
                        }

                        makeSelect($type.val(), preselect);

                        $type.on('change', function () {
                            makeSelect($(this).val(), null);
                        });
                    }

                    function addRow(row) {
                        const tplHtml = $tpl.html() || $tpl[0].innerHTML;
                        const $row = $(tplHtml.trim()).filter('.bom-row');
                        $wrap.append($row);

                        if (row) {
                            $row.find('.bom-ref-type').val(row.ref_type === 'kit' ? 'kit' : 'item');
                            $row.find('.bom-qty').val(row.qty != null ? row.qty : 1);
                            $row.find('.bom-remark').val(row.remark || '');
                            wireSelect2($row, { value: row.ref_id, label: row.label });
                        } else {
                            wireSelect2($row, null);
                        }

                        refreshIndexes();
                    }

                    function clear() {
                        $wrap.empty();
                        refreshIndexes();
                    }

                    $root.on('click', '.bom-add-row-btn', function () { addRow(); });
                    $root.on('click', '.bom-remove-row-btn', function () {
                        $(this).closest('.bom-row').remove();
                        refreshIndexes();
                    });

                    if (Array.isArray(initialRows) && initialRows.length) {
                        initialRows.forEach(addRow);
                    }
                    refreshIndexes();

                    return { addRow, clear, refreshIndexes };
                }

                return { init };
            })();
        </script>
    @endpush
@endonce

<script>
    (function () {
        $(function () {
            const initial = @json(is_array($initial) ? $initial : []);
            const root = document.getElementById(@json($builderId));
            if (root) { window['_bom_' + @json($builderId)] = window.BomItemsBuilder.init(root, initial); }
        });
    })();
</script>
