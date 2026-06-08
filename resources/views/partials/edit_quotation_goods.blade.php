<script>
    const categoriesAll = @json($categories);
    const brandsAll = @json($brands);
    const itemsMaster = @json($items);
    const kitsMaster = @json($kits);
    const unitsMaster = @json($units);
</script>

<style>
    .select2-container {
        width: 100% !important;
    }

    .btn-color {
        background: linear-gradient(45deg, #1e293b, #334155);
        border: none;
        color: #fff;
        transition: all 0.2s ease-in-out;
    }

    .btn-color:hover {
        background: linear-gradient(45deg, #0f172a, #1e293b);
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .btn-color:active {
        transform: scale(0.98);
    }
</style>



{{-- ================= ITEMS ================= --}}
<div id="section-items">
    <div class="table-responsive">
        <table class="table table-sm table-bordered table-hover">
            <thead>
                <tr>
                    <th width="4%">#</th>
                    <th width="10%">Type<span class="text-danger">*</span></th>
                    <th width="22%">Kit / Item<span class="text-danger">*</span></th>
                    <th width="16%">Category / Capacity</th>
                    <th width="10%">HSN Code</th>
                    <th width="10%">Item / KIT Price</th>
                    <th width="8%">Qty<span class="text-danger">*</span></th>
                    <th width="10%">Unit<span class="text-danger">*</span></th>
                    <th width="12%">Quote Price<span class="text-danger">*</span></th>
                    <th width="13%">Taxable Amount</th>
                    <th width="13%">GST (%)</th>
                    <th width="13%">Total Amount</th>
                    <th width="13%">Remarks</th>
                    <th width="5%">Action</th>
                </tr>
            </thead>

            <tbody id="goodsBody">
                @foreach ($quotation->items as $idx => $item)
                    <tr class="goods-row">
                        <td class="row-num">{{ $idx + 1 }}</td>
                        <td>
                            <input type="hidden" name="rows[{{ $idx }}][quotation_item_id]" value="{{ $item->id }}">
                            <select name="rows[{{ $idx }}][type]" class="form-control type-select select2" required>
                                <option value="">Select</option>
                                <option value="item" @selected($item->type === 'item')>Item</option>
                                <option value="kit" @selected($item->type === 'kit')>Kit</option>
                            </select>
                        </td>

                        <td>
                            <select name="rows[{{ $idx }}][ref_id]" class="form-control name-select select2" required>
                                <option value="">Select</option>
                                @if ($item->type === 'item')
                                    @foreach ($items as $i)
                                        <option value="{{ $i['id'] }}" @selected($item->ref_id == $i['id'])
                                            data-unit="{{ $i['unit'] }}"
                                            data-hsn_code="{{ $i['hsn_code'] }}"
                                            data-gst_percent="{{ $i['gst_percent'] }}"
                                            data-rate="{{ $i['item_price'] ?? 0 }}"
                                            data-category="{{ $i['category_id'] }}">
                                            {{ $i['name'] }}
                                        </option>
                                    @endforeach
                                @else
                                    @foreach ($kits as $k)
                                        <option value="{{ $k['id'] }}" @selected($item->ref_id == $k['id'])
                                            data-capacity="{{ $k['capacity'] }}"
                                            data-hsn_code="{{ $k['hsn_code'] }}"
                                            data-gst_percent="{{ $k['gst_percent'] }}"
                                            data-rate="{{ $k['kit_price'] ?? 0 }}">
                                            {{ $k['kit_name'] }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </td>

                        <td>
                            <input name="rows[{{ $idx }}][category_capacity]" value="{{ $item->category_capacity }}" class="form-control category-capacity" readonly>
                        </td>

                        <td>
                            <input name="rows[{{ $idx }}][hsn_code]" value="{{ $item->hsn_code }}" class="form-control hsn_code" readonly>
                        </td>

                        <td>
                            <input name="rows[{{ $idx }}][price]" type="text" class="form-control rate" value="{{ $item->price ?? 0 }}" oninput="two_decimal(this); calculateRowAmount(this.closest('tr')); updateSummary();" required>
                        </td>

                        <td>
                            <input name="rows[{{ $idx }}][qty]" type="text" class="form-control qty" value="{{ $item->qty }}" oninput="two_decimal(this); calculateRowAmount(this.closest('tr')); updateSummary();" required>
                        </td>

                        <td>
                            <select name="rows[{{ $idx }}][unit]" class="form-control unit select2" required>
                                @if ($item->unit)
                                    <option value="{{ $item->unit }}" selected>{{ $item->unit }}</option>
                                @else
                                    <option value="Nos" selected>Nos</option>
                                @endif
                            </select>
                        </td>

                        <td>
                            <input name="rows[{{ $idx }}][quote_price]" type="text" class="form-control quote_price" value="{{ $item->quote_price }}" readonly required>
                        </td>

                        <td>
                            <input name="rows[{{ $idx }}][sub_total]" value="{{ $item->sub_total }}" class="form-control sub_total" readonly>
                        </td>

                        <td>
                            <input name="rows[{{ $idx }}][gst_percent]" class="form-control gst_percent" value="{{ $item->gst_percent ?? 0 }}" oninput="two_decimal(this); calculateRowAmount(this.closest('tr')); updateSummary();">
                        </td>

                        <td>
                            <input name="rows[{{ $idx }}][total_amount]" value="{{ $item->total_amount }}" class="form-control total_amount text-end" readonly>
                        </td>

                        <td>
                            <textarea name="rows[{{ $idx }}][remarks_item]" class="form-control" rows="1" style="height: 35px; min-height: 35px; resize: none;">{{ $item->remarks_item ?? '' }}</textarea>
                        </td>

                        <td>
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">🗑</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>


        {{-- ================= BUTTONS ================= --}}
        <div class="mt-4 d-flex align-items-center justify-content-between">

            <!-- LEFT (empty for spacing) -->
            <div></div>

            <!-- CENTER BUTTONS -->

            <!-- RIGHT TOTAL -->


        </div>
    </div>
</div>


@push('scripts')
    <script>
        // $(document).ready(function() {
        //     addRow();
        // });


        let rowIndex = {{ count($quotation->items) }};


        function addRow() {

            let row = `
<tr class="goods-row">

<td class="row-num"></td>

<td>
   <select name="rows[${rowIndex}][type]" class="form-control type-select select2" required>
        <option value="">Select</option>
        <option value="item">Item</option>
        <option value="kit">Kit</option>
    </select>
</td>

<td>
    <select name="rows[${rowIndex}][ref_id]" class="form-control name-select select2" required></select>
</td>

<td>
    <input name="rows[${rowIndex}][category_capacity]" class="form-control category-capacity" readonly>
</td>
<td>
    <input name="rows[${rowIndex}][hsn_code]" class="form-control hsn_code" readonly>
</td>
<td>
    <input
        name="rows[${rowIndex}][price]"
        type="text"
        class="form-control rate"
        oninput="two_decimal(this); calculateRowAmount(this.closest('tr')); updateSummary();" required>
</td>

<td>
    <input name="rows[${rowIndex}][qty]" oninput="two_decimal(this)" type="text" class="form-control qty"  required>
</td>

<td>
    <select name="rows[${rowIndex}][unit]" class="form-control unit select2" required>
        <option value="">Select</option>
        </select>
        </td>
        <td>
            <input name="rows[${rowIndex}][quote_price]" oninput="two_decimal(this)" readonly type="text" class="form-control quote_price" required>
        </td>
        <td>
    <input name="rows[${rowIndex}][sub_total]" oninput="two_decimal(this)" readonly class="form-control sub_total" >
</td>
        <td>
    <input name="rows[${rowIndex}][gst_percent]" oninput="gst_value(this)" class="form-control gst_percent" >
</td>



<td>
    <input name="rows[${rowIndex}][total_amount]" oninput="two_decimal(this)" class="form-control total_amount text-end" readonly>
</td>
<td>
    <textarea name="rows[${rowIndex}][remarks_item]" class="form-control text-end" ></textarea>
</td>

<td>
    <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">🗑</button>
</td>

</tr>
`;

            $('#goodsBody').append(row);

            rowIndex++;
            initSelect2();
            renumberRows();
        }


        function removeRow(btn) {
            let row = $(btn).closest('tr');

            row.remove();

            if ($('.goods-row').length === 0) {
                addRow();
            }

            updateSummary();
            renumberRows();
        }


        function renumberRows() {
            $('#goodsBody .row-num').each(function(i) {
                $(this).text(i + 1);
            });
        }


        function initSelect2() {
            $('.select2').select2({
                width: '100%',
                placeholder: 'Search...',
                allowClear: false
            });
        }


        $(document).on('change', '.type-select', function() {

            let row = $(this).closest('tr');
            let type = $(this).val();
            let dropdown = row.find('.name-select');

            dropdown.select2('destroy'); // reset

            if (type === 'item') {

                dropdown.html('<option value="">Select Item</option>' +
                    itemsMaster.map(i =>
                        `<option value="${i.id}"
                    data-unit="${i.unit}"
                    data-hsn_code="${i.hsn_code}"
                    data-gst_percent="${i.gst_percent}"
                      data-rate="${i.item_price ?? 0 }"
                    data-category="${i.category_id}">
                    ${i.name}
                </option>`
                    ).join('')
                );

            } else if (type === 'kit') {

                dropdown.html('<option value="">Select Kit</option>' +
                    kitsMaster.map(k =>
                        `<option value="${k.id}"
                    data-capacity="${k.capacity}"
                    data-hsn_code="${k.hsn_code}"
                       data-gst_percent="${k.gst_percent}"
                    data-rate="${k.kit_price ?? 0}">
                    ${k.kit_name}
                </option>`
                    ).join('')
                );
            }

            dropdown.val(null).trigger('change');

            dropdown.select2({
                width: '100%',
                placeholder: 'Search...',
                allowClear: true
            });
        });


        $(document).on('change', '.name-select', function() {

            let row = $(this).closest('tr');
            let selected = this.options[this.selectedIndex];
            let type = row.find('.type-select').val();
            let unitDropdown = row.find('.unit');

            // 🔥 reset unit dropdown to only show Select
            unitDropdown.html('<option value="">Select</option>');

            if (!selected) {
                unitDropdown.val('').trigger('change');
                return;
            }

            if (type === 'item') {

                // ✅ CATEGORY (dynamic from DB)
                let categoryId = selected.dataset.category;
                let categoryName = getCategoryName(categoryId);
                row.find('.category-capacity').val(categoryName);

                // ✅ UNIT (DB se)
                let unitVal = selected.dataset.unit || 'Nos';

                // Only show this unit option in dropdown
                unitDropdown.html(`<option value="${unitVal}" selected>${unitVal}</option>`);

                unitDropdown.val(unitVal).trigger('change');
                row.find('.rate').val(selected.dataset.rate || 0);
                row.find('.hsn_code').val(selected.dataset.hsn_code || 0);
                row.find('.gst_percent').val(selected.dataset.gst_percent || 0);

            } else if (type === 'kit') {

                // ✅ CAPACITY
                row.find('.category-capacity').val(selected.dataset.capacity || '');

                // ✅ UNIT ALWAYS SETS
                let unitVal = 'Sets';

                // Only show this unit option in dropdown
                unitDropdown.html(`<option value="${unitVal}" selected>${unitVal}</option>`);

                unitDropdown.val(unitVal).trigger('change');

                // ✅ RATE AUTO
                row.find('.rate').val(selected.dataset.rate || 0);
                row.find('.hsn_code').val(selected.dataset.hsn_code || 0);
                row.find('.gst_percent').val(selected.dataset.gst_percent || 0);
            }
        });


        function getCategoryName(id) {
            let cat = categoriesAll.find(c => c.id == id);
            return cat ? cat.name : '';
        }


        function buildUnitOptions() {
            return unitsMaster.map(u =>
                `<option value="${u.id}">${u.name}</option>`
            ).join('');
        }


        function calculateRowAmount(row) {

            let qty = parseFloat($(row).find('.qty').val()) || 0;

            let rate = parseFloat($(row).find('.rate').val()) || 0;

            let gstPercent = parseFloat($(row).find('.gst_percent').val()) || 0;

            let quotePriceInput = $(row).find('.quote_price');

            // 🔥 Default auto price
            let defaultEnquiryPrice = qty * rate;

            // 🔥 ONLY auto fill first time
            if (
                quotePriceInput.val() === '' ||
                parseFloat(quotePriceInput.val()) === 0
            ) {
                quotePriceInput.val(defaultEnquiryPrice.toFixed(2));
            }

            // 🔥 Manual editable value
            let enquiryPrice = parseFloat(quotePriceInput.val()) || 0;

            // 🔥 Taxable Amount
            let taxable = enquiryPrice;

            // 🔥 GST
            let gst = (taxable * gstPercent) / 100;

            // 🔥 Total
            let total = taxable + gst;

            // 🔥 Update fields
            $(row).find('.sub_total').val(taxable.toFixed(2));

            $(row).find('.total_amount').val(total.toFixed(2));

            return {
                taxable,
                gst,
                total
            };
        }

        // 🔁 Recalculate row
        $(document).on('input', '.rate, .qty, .quote_price, .gst_percent', function() {
            let row = this.closest('tr');
            calculateRowAmount(row);
            updateSummary(); // 🔥 important
        });

        function updateSummary() {

            let subtotal = 0;
            let totalTax = 0;
            let grandTotal = 0;

            let totalItemsCount = 0;
            let totalKitsCount = 0;

            $('.goods-row').each(function() {

                let calc = calculateRowAmount(this);

                subtotal += calc.taxable;
                totalTax += calc.gst;
                grandTotal += calc.total;

                let type = $(this).find('.type-select').val();
                let qty = parseFloat($(this).find('.qty').val()) || 0;

                if (type === 'item') totalItemsCount += qty;
                if (type === 'kit') totalKitsCount += qty;
            });

            // ✅ CORRECT GST % FORMULA
            let totalGstPercent = 0;
            if (subtotal > 0) {
                totalGstPercent = (totalTax / subtotal) * 100;
            }

            totalGstPercent = parseFloat(totalGstPercent.toFixed(2));

            // ---------------- ROUND OFF & GRAND TOTAL ----------------
            let roundedGrandTotal = Math.round(grandTotal);
            let roundOff = roundedGrandTotal - grandTotal;
            if (Math.abs(roundOff) < 0.005) {
                roundOff = 0;
            }

            // ---------------- UI ----------------
            $('#subtotal_text').text(subtotal.toFixed(2));
            $('#taxable_amount').text(subtotal.toFixed(2));
            $('#tax_amount').text(totalTax.toFixed(2));
            
            let roundOffStr = '0.00';
            if (roundOff > 0) {
                roundOffStr = '+ ' + roundOff.toFixed(2);
            } else if (roundOff < 0) {
                roundOffStr = '- ' + Math.abs(roundOff).toFixed(2);
            }
            $('#round_off_text').text(roundOffStr);
            $('#total_text').text(roundedGrandTotal.toFixed(2));

            $('#gst_percent_input').val(totalGstPercent);

            $('#total_items').text(totalItemsCount);
            $('#total_kits').text(totalKitsCount);

            // ---------------- SAVE ----------------
            $('#subtotal').val(subtotal.toFixed(2));
            $('#taxable_input').val(subtotal.toFixed(2));
            $('#tax').val(totalTax.toFixed(2));
            $('#total').val(roundedGrandTotal.toFixed(2));
            $('#gst_percent_hidden').val(totalGstPercent);
            $('#total_items_input').val(totalItemsCount);
            $('#total_kits_input').val(totalKitsCount);

            // ---------------- STATE LOGIC ----------------
            let companyState = $('#company_state_code').val();
            let selected = $('#buyer_state').find(':selected');
            let buyerState = selected.data('code') || $('#buyer_state_code').val();

            let cgstPercent = 0,
                sgstPercent = 0,
                igstPercent = 0;
            let cgstAmount = 0,
                sgstAmount = 0,
                igstAmount = 0;

            if (!buyerState || companyState == buyerState) {

                // ✅ SAME STATE
                cgstPercent = totalGstPercent / 2;
                sgstPercent = totalGstPercent / 2;

                cgstAmount = totalTax / 2;
                sgstAmount = totalTax / 2;

                $('#cgst_row').removeClass('d-none');
                $('#sgst_row').removeClass('d-none');
                $('#igst_row').addClass('d-none');

            } else {

                // ✅ DIFFERENT STATE
                igstPercent = totalGstPercent;
                igstAmount = totalTax;

                $('#cgst_row').addClass('d-none');
                $('#sgst_row').addClass('d-none');
                $('#igst_row').removeClass('d-none');
            }

            // ---------------- DISPLAY ----------------
            $('#cgst_rate').text(cgstPercent.toFixed(2));
            $('#sgst_rate').text(sgstPercent.toFixed(2));
            $('#igst_rate').text(igstPercent.toFixed(2));

            // ---------------- SAVE FINAL ----------------
            $('#cgst_cgst_percent_input').val(cgstPercent.toFixed(2));
            $('#sgst_sgst_percent_input').val(sgstPercent.toFixed(2));
            $('#igst_igst_percent_input').val(igstPercent.toFixed(2));

            $('#cgst_amount_input').val(cgstAmount.toFixed(2));
            $('#sgst_amount_input').val(sgstAmount.toFixed(2));
            $('#igst_amount_input').val(igstAmount.toFixed(2));
        }
        $('#buyer_state').on('change', function() {

            let selected = $(this).find(':selected');

            let stateCode = selected.data('code') || '';

            $('#buyer_state_code').val(stateCode);

            // 🔥 Recalculate GST split
            updateSummary();
        });

        // 🔁 Trigger initially
        $(document).ready(function() {
            // addRow();

            setTimeout(() => {
                updateSummary(); // ✅ force UI update after DOM ready
            }, 200);
        });
        $(document).on('input', '.rate, .qty,  .quote_price, .gst_percent', function() {
            let row = this.closest('tr');
            calculateRowAmount(row);
            updateSummary();
        });
        $(document).on('input', ' .rate,.qty, .quote_price, .gst_percent', function() {
            let row = this.closest('tr');
            calculateRowAmount(row);
            updateSummary();
        });
    </script>
@endpush
