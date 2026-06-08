 <script>
     // ADD NEW ROW


     let rowIndex = {{ isset($inward->items) ? count($inward->items) : 1 }};

     $('#add-row').click(function() {

         let newRow = `

        <tr>

            <td>
                <select name="items[${rowIndex}][item_id]"
                    class="form-select select2 name-select"
                    required>

                    <option value="">Select Item</option>

                    @foreach ($items as $item)

                        <option value="{{ $item['id'] }}"
                            data-name="{{ $item['name'] }}"
                            data-category="{{ $item['category_name'] }}"
                            data-brand="{{ $item['brand_name'] }}"
                            data-unit="{{ $item['unit'] }}"
                            data-hsn="{{ $item['hsn_code'] }}"
                            data-gst="{{ $item['gst_percent'] }}"
                            data-purchase_price="{{ $item['purchase_price'] }}"
                            data-selling_price="{{ $item['selling_price'] }}">

                            {{ $item['name'] }}

                        </option>

                    @endforeach

                </select>
            </td>

            <td>
                <input type="text"
                    name="items[${rowIndex}][category]"
                    class="form-control item-category" readonly
                    required>
            </td>

            <td>
                <input type="text"
                    name="items[${rowIndex}][brand]"
                    class="form-control item-brand" readonly
                    required> 
            </td>

            <td>
                <input type="text"
                    name="items[${rowIndex}][unit]"
                    class="form-control item-unit" readonly
                    required>
            </td>

            <td>
                <input type="text"
                    name="items[${rowIndex}][hsn_code]"
                    class="form-control item-hsn" readonly
                    required>
            </td>

            <td>
                <input type="number"
                    step="0.01"
                    name="items[${rowIndex}][purchase_price]"
                    class="form-control purchase-price" 
                    required>
            </td>
           

            <td>
                <input type="number"
                    step="0.01"
                    name="items[${rowIndex}][qty]"
                    class="form-control qty"
                    required>
            </td>

            <td>
                <input type="number"
                    step="0.01"
                    name="items[${rowIndex}][total_amount]"
                    class="form-control total-amount"
                    readonly>
            </td>

            <td>
                <button type="button"
                    class="btn btn-danger btn-sm"
                    onclick="removeItem(this)">

                    <i class="bi bi-trash"></i>
                </button>
            </td>

        </tr>
    `;

         $('#items-table-body').append(newRow);
         $('#items-table-body tr:last .select2').select2({
             width: '100%',
             placeholder: 'Select Item'
         });
         rowIndex++;
     });


     // ITEM AUTO FILL

     $(document).on('change', '.name-select', function() {

         let selected = this.options[this.selectedIndex];

         let row = $(this).closest('tr');

         row.find('.item-category').val(selected.dataset.category || '');

         row.find('.item-brand').val(selected.dataset.brand || '');

         row.find('.item-unit').val(selected.dataset.unit || '');

         row.find('.item-hsn').val(selected.dataset.hsn || '');

         row.find('.purchase-price').val(selected.dataset.purchase_price || 0);

         calculateRow(row);
     });


     // QTY OR PRICE CHANGE

     $(document).on('keyup change', '.qty, .purchase-price', function() {

         let row = $(this).closest('tr');

         calculateRow(row);
     });


     // ROW CALCULATION

     function calculateRow(row) {

         let qty = parseFloat(row.find('.qty').val()) || 0;

         let price = parseFloat(row.find('.purchase-price').val()) || 0;

         let total = qty * price;

         row.find('.total-amount').val(total.toFixed(2));

         calculateFooterTotals();
     }


     // FOOTER TOTALS

     function calculateFooterTotals() {

         let totalSelling = 0;
         let totalPurchase = 0;
         let totalQty = 0;
         let grandTotal = 0;

         $('#items-table-body tr').each(function() {

             totalPurchase += parseFloat($(this).find('.purchase-price').val()) || 0;

             totalQty += parseFloat($(this).find('.qty').val()) || 0;

             grandTotal += parseFloat($(this).find('.total-amount').val()) || 0;
         });
         totalPurchase += parseFloat($(this).find('.purchase-price').val()) || 0;
         $('#footer-selling-price').val(totalSelling.toFixed(2));

         $('#footer-qty').val(totalQty.toFixed(2));
         $('#footer-purchase-price').val(totalPurchase.toFixed(2));
         $('#footer-grand-total').val(grandTotal.toFixed(2));
     }


     // REMOVE ROW

     function removeItem(button) {

         $(button).closest('tr').remove();

         calculateFooterTotals();
     }
 </script>

 <script>
     function removeItem(button) {
         $(button).closest('tr').remove();
     }
 </script>
