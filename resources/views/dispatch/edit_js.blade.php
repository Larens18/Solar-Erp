<script>
    $(document).on('click', '.removeAttachment', function() {

        let btn = $(this);

        let id = btn.data('id');

        // NEW ROW ONLY
        if (!id) {

            btn.closest('.attachment-row').remove();

            return;
        }

        Swal.fire({

            title: 'Delete Attachment?',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonText: 'Yes Delete',

        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({

                    url: '/dispatch-attachment/' + id,

                    type: 'DELETE',

                    data: {
                        _token: '{{ csrf_token() }}'
                    },

                    success: function() {

                        btn.closest('.attachment-row').fadeOut(300, function() {

                            $(this).remove();

                        });

                        Swal.fire({

                            icon: 'success',

                            title: 'Deleted',

                            timer: 1200,

                            showConfirmButton: false

                        });

                    }

                });

            }

        });

    });
</script>
<script>
    let attachIndex = {{ isset($dispatch->attachments) ? count($dispatch->attachments) : 1 }};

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

    $(document).on('click', '.removeAttachment_1', function() {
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

                let oldDispatch = parseFloat($(this).data('old-dispatch')) || 0;

                // EDIT MODE REAL LIMIT
                let allowedPending = pending + oldDispatch;

                let allowedStock = stock + oldDispatch;

                totalDispatchQty += qty;

                let errorBox = $(this)
                    .closest('td')
                    .find('.qty-error');


                // ====================================
                // INVALID QTY
                // ====================================

                if (qty > allowedPending || qty > allowedStock) {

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

                    let oldDispatch = parseFloat($(this).data('old-dispatch')) || 0;

                    // EDIT MODE ALLOWED
                    let allowedQty = Math.min(
                        pending + oldDispatch,
                        stock + oldDispatch
                    );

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

                // DIRECT ITEMS ONLY
                if (!rowKitId || rowKitId == 0) {

                    let pending = parseFloat($(this).data('pending')) || 0;

                    let stock = parseFloat($(this).data('stock')) || 0;

                    let oldDispatch = parseFloat($(this).data('old-dispatch')) || 0;

                    // EDIT MODE ALLOWED
                    let allowedQty = Math.min(
                        pending + oldDispatch,
                        stock + oldDispatch
                    );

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
