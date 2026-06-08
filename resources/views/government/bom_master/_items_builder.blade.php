{{-- Govt BOM master items builder. Expects $initial (array of item rows). --}}
@php $initial = $initial ?? []; @endphp

<div class="card border">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <strong><i class="bi bi-list-ul me-1"></i> Items / Kits</strong>
        <button type="button" class="btn btn-sm btn-outline-primary" id="bomAddRow"><i class="bi bi-plus-lg"></i> Add Item / Kit</button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-2">
                <thead class="bg-light">
                    <tr>
                        <th style="width:34px;" class="text-center">#</th>
                        <th style="width:90px;">Type</th>
                        <th>Item / Kit</th>
                        <th style="width:110px;">Qty</th>
                        <th>Remark</th>
                        <th style="width:40px;"></th>
                    </tr>
                </thead>
                <tbody id="bomRows"></tbody>
            </table>
        </div>
        <div class="text-muted small" id="bomEmpty" style="display:none;">No items yet — click “Add Item / Kit”. Kits are dismantled into their items on save.</div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const SOURCE = {
        item: '{{ url('retail/form-data-sources/item_masters') }}',
        kit:  '{{ url('retail/form-data-sources/kit_masters') }}',
    };
    const initial = @json($initial);
    let idx = 0;
    function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

    function addRow(row) {
        row = row || { ref_type: 'item', ref_id: null, label: '', qty: 1, remark: '' };
        const i = idx++;
        const $tr = $(`
            <tr data-row="${i}">
                <td class="text-center small text-muted row-no"></td>
                <td><select class="form-select form-select-sm bom-type" name="items[${i}][ref_type]">
                    <option value="item" ${row.ref_type === 'item' ? 'selected' : ''}>Item</option>
                    <option value="kit" ${row.ref_type === 'kit' ? 'selected' : ''}>Kit</option></select></td>
                <td><select class="form-select form-select-sm bom-ref" name="items[${i}][ref_id]" style="width:100%"></select></td>
                <td><input type="number" min="0" step="0.01" class="form-control form-control-sm" name="items[${i}][qty]" value="${row.qty != null ? row.qty : 1}"></td>
                <td><input type="text" class="form-control form-control-sm" name="items[${i}][remark]" value="${esc(row.remark || '')}"></td>
                <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger bom-del"><i class="bi bi-trash"></i></button></td>
            </tr>`);
        $('#bomRows').append($tr);
        buildRef($tr.find('.bom-ref'), $tr.find('.bom-type').val(), row.ref_id ? { id: row.ref_id, text: row.label || ('#' + row.ref_id) } : null);
        renumber();
    }

    function buildRef($sel, type, prefill) {
        if ($sel.data('select2')) $sel.select2('destroy');
        $sel.empty();
        if (prefill && prefill.id) $sel.append(new Option(prefill.text, prefill.id, true, true));
        $sel.select2({
            width: '100%', placeholder: 'Search ' + (type === 'kit' ? 'kits' : 'items') + '…', allowClear: true,
            ajax: { url: SOURCE[type], dataType: 'json', delay: 200,
                data: (p) => ({ q: p.term || '' }),
                processResults: (resp) => ({ results: (resp.data || []).map(o => ({ id: o.value, text: o.label })) }) },
        });
    }

    function renumber() { $('#bomRows tr').each(function (n) { $(this).find('.row-no').text(n + 1); }); $('#bomEmpty').toggle($('#bomRows tr').length === 0); }

    $('#bomAddRow').on('click', function () { addRow(); });
    $(document).on('click', '.bom-del', function () { $(this).closest('tr').remove(); renumber(); });
    $(document).on('change', '.bom-type', function () { buildRef($(this).closest('tr').find('.bom-ref'), $(this).val(), null); });

    (initial || []).forEach(addRow);
    renumber();
})();
</script>
@endpush
