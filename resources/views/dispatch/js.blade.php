 <script>
        let attachIndex = 1;

        $(document).on('click', '.addAttachment', function() {

            let row = `
    <div class="row g-2 attachment-row mb-2">
        <div class="col-md-6">
            <input type="file" name="attachments[${attachIndex}][file]" class="form-control">
        </div>

        <div class="col-md-5">
            <textarea name="attachments[${attachIndex}][remark]" class="form-control" rows="1" style="height: 38px; resize: vertical;" placeholder="Remark"></textarea>
        </div>

        <div class="col-md-1 d-flex gap-2">
            <button type="button" class="btn btn-success addAttachment">+</button>
            <button type="button" class="btn btn-danger removeAttachment">-</button>
        </div>
    </div>`;

            $('#attachmentContainer').append(row);
            attachIndex++;
        });

        $(document).on('click', '.removeAttachment', function() {
            $(this).closest('.attachment-row').remove();
        });
    </script>
    <script>
    $(document).ready(function() {

        // ====================================
        // MAIN VALIDATION FUNCTION
        // ====================================

        function validateDispatchQty() {

            let invalid = false;

            let totalDispatchQty = 0;

            $('.dispatch-qty').each(function() {

                // SKIP DISABLED
                if ($(this).is(':disabled')) {
                    return;
                }

                let qty = parseFloat($(this).val()) || 0;

                let pending = parseFloat($(this).data('pending')) || 0;

                let stock = parseFloat($(this).data('stock')) || 0;

                totalDispatchQty += qty;

                let errorBox = $(this).closest('td').find('.qty-error');

                // INVALID QTY
                if (qty > pending || qty > stock) {

                    invalid = true;

                    $(this).addClass('is-invalid');

                    errorBox.removeClass('d-none');

                } else {

                    $(this).removeClass('is-invalid');

                    errorBox.addClass('d-none');
                }

            });


            // ====================================
            // TOTAL DISPATCH QTY CHECK
            // ====================================

            if (totalDispatchQty <= 0) {

                invalid = true;
            }


            // ====================================
            // SAVE BUTTON
            // ====================================

            $('#saveBtn').prop('disabled', invalid);

            if (invalid) {

                $('#saveBtn')
                    .removeClass('bg-primary')
                    .addClass('btn-secondary');

            } else {

                $('#saveBtn')
                    .removeClass('btn-secondary')
                    .addClass('bg-primary');
            }

            return !invalid;
        }



        // ====================================
        // KIT CHECKBOX
        // ====================================

        $('.kit-checkbox').on('change', function() {

            let kitId = $(this).data('kit');

            let checked = $(this).is(':checked');

            $('.dispatch-qty').each(function() {

                if ($(this).is(':disabled')) {
                    return;
                }

                let rowKitId = $(this).data('kit');

                if (rowKitId == kitId) {

                    let pending = parseFloat($(this).data('pending')) || 0;

                    let stock = parseFloat($(this).data('stock')) || 0;

                    let allowedQty = Math.min(pending, stock);

                    if (checked) {

                        $(this).val(allowedQty);

                    } else {

                        $(this).val(0);
                    }

                    $(this).trigger('input');
                }

            });

        });



        // ====================================
        // DIRECT ITEMS CHECKBOX
        // ====================================

        $('.direct-checkbox').on('change', function() {

            let checked = $(this).is(':checked');

            $('.dispatch-qty').each(function() {

                if ($(this).is(':disabled')) {
                    return;
                }

                let rowKitId = $(this).data('kit');

                // DIRECT ITEMS
                if (!rowKitId || rowKitId == 0) {

                    let pending = parseFloat($(this).data('pending')) || 0;

                    let stock = parseFloat($(this).data('stock')) || 0;

                    let allowedQty = Math.min(pending, stock);

                    if (checked) {

                        $(this).val(allowedQty);

                    } else {

                        $(this).val(0);
                    }

                    $(this).trigger('input');
                }

            });

        });



        // ====================================
        // LIVE INPUT VALIDATION
        // ====================================

        $('.dispatch-qty').on('input keyup change', function() {

            validateDispatchQty();

        });



        // ====================================
        // FORM SUBMIT
        // ====================================

        $('form').on('submit', function(e) {

            if (!validateDispatchQty()) {

                e.preventDefault();

                alert('Please enter valid dispatch qty');
            }

        });



        // ====================================
        // INITIAL PAGE LOAD
        // ====================================

        validateDispatchQty();

    });
</script>
