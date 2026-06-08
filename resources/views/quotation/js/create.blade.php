@push('scripts')
    <script>
        $(document).on('click', '.removeAttachment', function() {

            let row = $(this).closest('.attachment-row');

            let attachmentId = row.data('id');
  let attachIndex = 1;
            if (!confirm('Are you sure you want to delete this attachment?')) {
                return;
            }

            $.ajax({
                url: '/quotation/attachment/' + attachmentId,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },

                success: function(response) {

                    row.remove();

                    // ADD NEW EMPTY FILE INPUT
                    $('#attachment-wrapper').append(`
                <div class="row g-2 attachment-row mb-2">
        <div class="col-md-6">
            <input type="file" name="attachments[${attachIndex}][file]" class="form-control">
        </div>

        <div class="col-md-5">
            <textarea name="attachments[${attachIndex}][remark]" class="form-control" rows="1" style="height: 38px; min-height: 38px; resize: vertical;" placeholder="Remark"></textarea>
        </div>

        <div class="col-md-1 d-flex gap-2">
            <button type="button" class="btn btn-success addAttachment">+</button>
            <button type="button" class="btn btn-danger removeAttachment">-</button>
        </div>
    </div>
            `);

                },

                error: function() {
                    alert('Delete failed');
                }
            });

        });
    </script>
    <script>
        $(document).ready(function() {

            $('#buyer_state').on('change select2:select', function() {

                let selected = $(this).find(':selected');
                let code = selected.data('code') || '';

                $('#buyer_state_code').val(code);

                updateSummary(); // 🔥 MUST
            });

        });
        let paymentIndex = 1;

        // ADD ROW
        $(document).on('click', '.addPayment', function() {

            if (getTotalPercent() >= 100) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Percentage',
                    text: 'Total percentage cannot exceed 100%',
                    confirmButtonColor: '#d33',
                });
                return;
            }

            let row = `
    <div class="row g-2 payment-row mb-2">
        <div class="col-md-4">
            <select name="payments[${paymentIndex}][type]" class="form-control payment-type select2" required>
                <option value="">Select</option>
               @foreach ($terms_of_payments as $termspayments)
                                            <option value="{{ $termspayments->name }}" @selected(old('type') == $termspayments->name)>{{ $termspayments->name }}</option>
                                           @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <input type="text" oninput="gst_value(this)" name="payments[${paymentIndex}][percent]"
                   class="form-control payment-percent" placeholder="%" required>
        </div>

        <div class="col-md-3">
            <textarea name="payments[${paymentIndex}][remark]" class="form-control" rows="1" style="height: 38px; min-height: 38px; resize: vertical;" placeholder="Payment Remark"></textarea>
        </div>

        <div class="col-md-1 d-flex gap-2">
            <button type="button" class="btn btn-success addPayment">+</button>
            <button type="button" class="btn btn-danger removePayment">-</button>
        </div>
    </div>`;

            $('#paymentContainer').append(row);
            paymentIndex++;
        });

        // REMOVE
        $(document).on('click', '.removePayment', function() {
            $(this).closest('.payment-row').remove();
            updatePercentUI();
        });

        // CALCULATE TOTAL %
        $(document).on('input', '.payment-percent', function() {
            updatePercentUI();
        });

        function getTotalPercent() {
            let total = 0;
            $('.payment-percent').each(function() {
                total += parseFloat($(this).val()) || 0;
            });
            if (total > 100) {

                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Percentage',
                    text: 'Total percentage cannot exceed 100%',
                    confirmButtonColor: '#d33',
                });

                $(this).val(''); // reset current input

                total = 0;

                $('.payment-percent').each(function() {
                    total += parseFloat($(this).val()) || 0;
                });
            }
            return total;
        }

        function updatePercentUI() {
            let total = getTotalPercent();

            $('#total_percent').text(total);

            // ADD BUTTON CONTROL
            if (total >= 100) {
                $('.addPayment').prop('disabled', true);
            } else {
                $('.addPayment').prop('disabled', false);
            }

            // 🔥 SUBMIT BUTTON CONTROL
            if (total === 100) {
                $('#submitBtn').prop('disabled', false);
            } else {
                $('#submitBtn').prop('disabled', true);
            }
        }
    </script>
    <script>
        let attachIndex = 1;

        $(document).on('click', '.addAttachment', function() {

            let row = `
    <div class="row g-2 attachment-row mb-2">
        <div class="col-md-6">
            <input type="file" name="attachments[${attachIndex}][file]" class="form-control">
        </div>

        <div class="col-md-5">
            <textarea name="attachments[${attachIndex}][remark]" class="form-control" rows="1" style="height: 38px; min-height: 38px; resize: vertical;" placeholder="Remark"></textarea>
        </div>

        <div class="col-md-1 d-flex gap-2">
            <button type="button" class="btn btn-success addAttachment">+</button>
            <button type="button" class="btn btn-danger removeAttachment">-</button>
        </div>
    </div>`;

            $('#attachmentContainer').append(row);
            attachIndex++;
        });

        $(document).on('click', '.removeNewAttachment', function() {
            $(this).closest('.attachment-row').remove();
        });
    </script>
    <script>
        document.addEventListener('change', function(e) {

            if (e.target && e.target.id === 'sameAsBuyer') {

                if (e.target.checked) {

                    document.querySelector('[name=consignee_name]').value =
                        document.querySelector('[name=buyer_name]').value;

                    document.querySelector('[name=consignee_mobile]').value =
                        document.querySelector('[name=buyer_mobile]').value;

                    document.querySelector('[name=consignee_gst]').value =
                        document.querySelector('[name=buyer_gst]').value;

                    document.querySelector('[name=consignee_address]').value =
                        document.querySelector('[name=buyer_address]').value;

                    document.querySelector('[name=consignee_pincode]').value =
                        document.querySelector('[name=buyer_pincode]').value;

                    document.querySelector('[name=consignee_city]').value =
                        document.querySelector('[name=buyer_city]').value;

                    document.querySelector('[name=consignee_state]').value =
                        document.querySelector('[name=buyer_state]').value;
                    $('#consignee_state').val($('#buyer_state').val()).trigger('change');
                }

            }

        });
    </script>
    <script>
        $(document).ready(function() {

            $('#enquirySelect').on('change', function() {

                let enquiryId = $(this).val();

                if (!enquiryId) return;

                $.ajax({
                    url: '/get-enquiry/' + enquiryId,
                    type: 'GET',
                    success: function(res) {

                        // Dealer
                        $('#dealer_name').text(res.dealer?.name || '');
                        $('#dealer_email').text(res.dealer?.email || '');
                        $('#dealer_mobile').text(res.dealer?.mobile || '');
                        $('#dealer_address').text(res.dealer?.address || '');

                        // Enquiry
                        $('#enq_no').text(res.enquiry?.enq_no || '');
                        $('#enq_date').text(res.enquiry?.enq_date || '');
                        $('#enq_name').text(res.enquiry?.enquiry_name || '');
                        $('#enq_amount').text(res.enquiry?.grand_total_amount ||'');



                        $('#dealer_id').val(res.dealer?.id || '');
                        $('#buyer_name').val(res.dealer?.name || '');
                        $('#buyer_mobile').val(res.dealer?.mobile || '');
                        $('#buyer_gst').val(res.dealer?.gstin || '');
                        $('#buyer_address').val(res.dealer?.address || '');
                        $('#buyer_pincode').val(res.dealer?.pincode || '');
                        $('#buyer_city').val(res.dealer?.city || '');
                        if (res.dealer?.state) {
                            let dealerState = res.dealer.state.toLowerCase().replace(/[^a-z0-9]/g, '');
                            let matchedStateId = '';
                            $('#buyer_state option').each(function() {
                                let optText = $(this).text().toLowerCase().replace(/[^a-z0-9]/g, '');
                                if (optText.includes(dealerState) || dealerState.includes(optText)) {
                                    matchedStateId = $(this).val();
                                    return false;
                                }
                            });
                            $('#buyer_state').val(matchedStateId).trigger('change');
                        } else {
                            $('#buyer_state').val('').trigger('change');
                        }
                    },
                    error: function() {
                        alert('Failed to fetch enquiry data');
                    }
                });

            });

        });
    </script>
    {{-- ================= JS ================= --}}
@endpush
@push('scripts')
    <script>
        $(document).ready(function() {

            @if (isset($enquiry))
                $('#enquirySelect').val('{{ $enquiry->id }}').trigger('change');
            @endif

        });
    </script>
@endpush
