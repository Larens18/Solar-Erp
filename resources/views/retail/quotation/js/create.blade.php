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
                url: '/retail/quotation/attachment/' + attachmentId,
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

            function populateBuyerStateCode() {
                let selected = $('#buyer_state').find(':selected');
                let code = selected.attr('data-code') || '';
                $('#buyer_state_code').val(code);
                if (typeof updateSummary === 'function') {
                    updateSummary();
                }
            }

            function populateConsigneeStateCode() {
                let selected = $('#consignee_state').find(':selected');
                let code = selected.attr('data-code') || '';
                $('#consignee_state_code').val(code);
            }

            // Populate on page load
            setTimeout(function() {
                populateBuyerStateCode();
                populateConsigneeStateCode();
            }, 300);

            // On state change
            $(document).on('select2:select change', '#buyer_state', function() {
                populateBuyerStateCode();
            });

            $(document).on('select2:select change', '#consignee_state', function() {
                populateConsigneeStateCode();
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

                    document.querySelector('[name=consignee_state_code]').value =
                        document.querySelector('[name=buyer_state_code]').value;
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
                    url: '/retail/get-enquiry/' + enquiryId,
                    type: 'GET',
                    success: function(res) {

                        // Contact Person
                        $('#contact_name').text(res.contact?.full_name || '');
                        $('#contact_email').text(res.contact?.email || '');
                        $('#contact_mobile').text(res.contact?.phone || '');
                        $('#contact_state').text(res.contact?.state || '');

                        // Enquiry
                        $('#enq_no').text(res.enquiry?.enq_no || '');
                        $('#enq_date').text(res.enquiry?.enq_date || '');
                        $('#enq_name').text(res.enquiry?.enquiry_name || '');
                        $('#enq_amount').text(res.enquiry?.grand_total_amount ||'');



                        $('#contact_id').val(res.contact?.id || '');
                        $('#buyer_name').val(res.contact?.full_name || '');
                        $('#buyer_mobile').val(res.contact?.phone || '');
                        $('#buyer_gst').val(res.contact?.gst_no || '');
                        $('#buyer_address').val(res.contact?.full_address || '');
                        $('#buyer_pincode').val(res.contact?.pincode || '');
                        $('#buyer_city').val(res.contact?.district || '');
                        $('#buyer_state').val(res.contact?.state || '');
                        $('#buyer_state_code').val(res.contact?.state_code || '');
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

            // Ensure totals are calculated and saved to hidden fields before form submission
            $(document).on('submit', 'form', function(e) {
                if (typeof updateSummary === 'function') {
                    updateSummary();
                    // Wait for updateSummary to complete
                    e.preventDefault();
                    var form = this;
                    setTimeout(function() {
                        form.submit();
                    }, 100);
                }
            });

        });
    </script>
@endpush
