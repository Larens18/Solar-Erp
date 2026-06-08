@extends('layouts.main')
@section('title', 'Payment Create')

@section('content')

    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Payment Create',
            'breadcrumbs' => [
                'Payment' => route('retail.sales-payment.index'),
                'Create' => null,
            ],
            'back_url' => route('retail.sales-payment.index'),
        ])

        @include('partials.alert.index')

        <section class="section">

            <form action="{{ route('retail.sales-payment.store') }}" method="POST">
                @csrf

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold">
                            <i class="bi bi-plus-circle me-1"></i> Payment Create
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        {{-- ================= PAYMENT DETAILS ================= --}}
                        <h5 class="fw-bold border-bottom pb-2 mb-3 text-secondary" style="font-size: 1rem;">Payment Details
                        </h5>

                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label fw-bold">
                                    Contact
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="contact_id" id="contact_id" class="form-select select2" required>

                                    <option value="">Select Contact</option>

                                    @foreach ($contacts as $contact)
                                        <option value="{{ $contact->id }}">
                                            {{ $contact->full_name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>



                            <div class="col-md-8">
                                <label class="form-label fw-bold">Remark</label>
                                <textarea name="remark" class="form-control" rows="2" placeholder="Enter remark">{{ old('remark') }}</textarea>
                            </div>


                        </div>


                        {{-- ================= PAYMENT ITEMS ================= --}}
                        <h5 class="fw-bold border-bottom pb-2 mt-4 mb-3 text-primary"></h5>

                        <div id="item-wrapper">

                            <div class="row g-3 item-row mb-3 p-3 border rounded">

                                <!-- Sales Order -->
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">
                                        Sales Order
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select name="payment[0][sales_order_id]" class="form-select select2 sales-order"
                                        required>

                                        <option value="">Select Sales Order</option>

                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">Payment Date <span
                                            class="text-danger">*</span></label>
                                    <input type="date" name="payment[0][payment_date]"
                                        value="{{ old('payment_date', date('Y-m-d')) }}" class="form-control" required>
                                </div>
                                <!-- Total Amount -->
                                <div class="col-md-1">
                                    <label class="form-label fw-bold">
                                        Total Amount
                                    </label>

                                    <input type="text" oninput="two_decimal(this)" name="payment[0][total_amount]"
                                        class="form-control total-amount" readonly>
                                </div>

                                <!-- Paid Till Date -->
                                <div class="col-md-2">
                                    <label class="form-label fw-bold text-success">
                                        Paid Till Date
                                    </label>

                                    <input type="text" oninput="two_decimal(this)"
                                        class="form-control paid-till-date bg-light" readonly>
                                </div>

                                <!-- Balance -->
                                <div class="col-md-1">
                                    <label class="form-label fw-bold text-danger">
                                        Balance
                                    </label>

                                    <input type="text" oninput="two_decimal(this)" class="form-control balance bg-light"
                                        readonly>
                                </div>

                                <!-- Payment Amount -->
                                <div class="col-md-1">
                                    <label class="form-label fw-bold">
                                        Payment Amount
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text" name="payment[0][payment_amount]" oninput="two_decimal(this)"
                                        class="form-control payment-amount" required>
                                </div>

                                <!-- Payment Mode -->
                                <div class="col-md-1">
                                    <label class="form-label fw-bold">
                                        Payment Mode <span class="text-danger">*</span>
                                    </label>

                                    <select name="payment[0][payment_mode]" class="form-select select2" required>

                                        <option value="">Select</option>
                                        <option value="Cash">Cash</option>
                                        <option value="UPI">UPI</option>
                                        <option value="Cheque">Cheque</option>
                                        <option value="Bank Transfer">Bank Transfer</option>

                                    </select>
                                </div>

                                <!-- Remark -->
                                <div class="col-md-1">
                                    <label class="form-label fw-bold">
                                        Remark
                                    </label>

                                    <input type="text" name="payment[0][remark]" class="form-control">
                                </div>

                                <!-- Buttons -->
                                <div class="col-md-1">
                                    <label class="form-label d-block">&nbsp;</label>
                                    <div class="d-flex gap-1">
                                        <button type="button" class="btn btn-success add-row">
                                            +
                                        </button>

                                        <button type="button" class="btn btn-danger remove-row">
                                            -
                                        </button>
                                    </div>
                                </div>

                            </div>

                        </div>


                        {{-- ================= BUTTONS ================= --}}
                        <div class="text-center mt-5 mb-3">
                            <a href="{{ route('retail.sales-payment.index') }}"
                                class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                SAVE
                            </button>
                        </div>

                    </div>
                </div>

            </form>

        </section>

    </main>
    <script>
        let salesOrderOptions = '';


        // ================= CONTACT CHANGE =================

        $(document).on('change', '#contact_id', function() {

            let contactId = $(this).val();

            if (contactId != '') {

                $.ajax({

                    url: "/retail/retail-sales-orders/" + contactId,
                    type: "GET",

                    success: function(response) {

                        salesOrderOptions =
                            `<option value="">Select Sales Order</option>`;

                        $.each(response, function(key, value) {

                            salesOrderOptions += `
                        <option value="${value.id}">
                            ${value.sales_order_number}
                        </option>
                    `;

                        });

                        $('.sales-order').html(salesOrderOptions);

                    }

                });

            } else {

                $('.sales-order').html(
                    `<option value="">Select Sales Order</option>`
                );

            }

        });


        // ================= ADD ROW =================

        let index = 1;

        $(document).on('click', '.add-row', function() {

            let row = `

    <div class="row g-3 item-row mb-3 p-3 border rounded">

        <div class="col-md-2">
            <label class="form-label fw-bold">
                Sales Order
                <span class="text-danger">*</span>
            </label>

            <select name="payment[${index}][sales_order_id]"
                class="form-select sales-order select2"
                required>

                ${salesOrderOptions}

            </select>

        </div>

        <div class="col-md-2">
            <label class="form-label fw-bold">Payment Date <span
                    class="text-danger">*</span></label>
              <input type="date" name="payment[${index}][payment_date]"
                                        value="{{ old('payment_date', date('Y-m-d')) }}" class="form-control" required>

        </div>
        <div class="col-md-1">
            <label class="form-label fw-bold">
                Total Amount
            </label>

            <input type="text"
                name="payment[${index}][total_amount]"
                class="form-control total-amount"
                readonly>

        </div>

        <div class="col-md-2">
            <label class="form-label fw-bold text-success">
                Paid Till Date
            </label>

            <input type="text"
                class="form-control paid-till-date bg-light"
                readonly>

        </div>

        <div class="col-md-1">
            <label class="form-label fw-bold text-danger">
                Balance
            </label>

            <input type="text"
                class="form-control balance bg-light"
                readonly>

        </div>

        <div class="col-md-1">
            <label class="form-label fw-bold">
                Payment Amount
                <span class="text-danger">*</span>
            </label>

            <input type="number"
                name="payment[${index}][payment_amount]"
                class="form-control payment-amount"
                required>

        </div>

        <div class="col-md-1">
            <label class="form-label fw-bold">
                Payment Mode <span class="text-danger">*</span>
            </label>

            <select name="payment[${index}][payment_mode]"
                class="form-select"
                required>

                <option value="">Select</option>
                <option value="Cash">Cash</option>
                <option value="UPI">UPI</option>
                <option value="Cheque">Cheque</option>
                <option value="Bank Transfer">Bank Transfer</option>

            </select>

        </div>

        <div class="col-md-1">
            <label class="form-label fw-bold">
                Remark
            </label>

            <input type="text"
                name="payment[${index}][remark]"
                class="form-control">

        </div>

        <div class="col-md-1">
            <label class="form-label d-block">&nbsp;</label>
            <div class="d-flex gap-1">
                <button type="button"
                    class="btn btn-success add-row">
                    +
                </button>

                <button type="button"
                    class="btn btn-danger remove-row">
                    -
                </button>
            </div>

        </div>

    </div>

    `;

            $('#item-wrapper').append(row);

            $('.select2').select2({
                width: '100%'
            });

            index++;

        });


        // ================= REMOVE ROW =================

        $(document).on('click', '.remove-row', function() {

            if ($('.item-row').length > 1) {

                $(this).closest('.item-row').remove();

            }

        });
    </script>
    <script>
        // ================= SALES ORDER CHANGE =================

        $(document).on('change', '.sales-order', function() {

            let salesOrderId = $(this).val();

            let row = $(this).closest('.item-row');

            if (salesOrderId != '') {

                $.ajax({

                    url: "/retail/sales-payment-details/" + salesOrderId,
                    type: "GET",

                    success: function(response) {

                        if (response.status) {

                            row.find('.total-amount')
                                .val(response.total_amount);

                            row.find('.paid-till-date')
                                .val(response.paid_till_date);

                            row.find('.balance')
                                .val(response.balance);

                        }

                    }

                });

            } else {

                row.find('.total-amount').val('');
                row.find('.paid-till-date').val('');
                row.find('.balance').val('');

            }

        });

        // ================= PAYMENT VALIDATION =================

        $(document).on('keyup change', '.payment-amount', function() {

            let row = $(this).closest('.item-row');

            let balance = parseFloat(
                row.find('.balance').val()
            ) || 0;

            let paymentAmount = parseFloat(
                $(this).val()
            ) || 0;

            if (paymentAmount > balance) {

                alert('Payment amount exceeds balance amount');

                $(this).val('');

            }

        });
    </script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Search Item...",
                allowClear: true,
                width: '100%'
            });
        });
    </script>

    {{-- ================= JS ================= --}}

@endsection
