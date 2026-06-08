@extends('layouts.main')
@section('title', 'Payment Edit')

@section('content')

    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Payment Edit',
            'breadcrumbs' => [
                'Payment' => route('retail.sales-payment.index'),
                'Edit' => null,
            ],
            'back_url' => route('retail.sales-payment.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('retail.sales-payment.update', $payment->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold">
                            <i class="bi bi-pencil-circle me-1"></i> Payment Edit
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
                                        <option value="{{ $contact->id }}" @if($contact->id == $payment->contact_id) selected @endif>
                                            {{ $contact->full_name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Payment Date <span class="text-danger">*</span></label>
                                <input type="date" name="payment_date" value="{{ \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d') }}"
                                    class="form-control" required>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label fw-bold">Remark</label>
                                <textarea name="remark" class="form-control" rows="2" placeholder="Enter remark">{{ old('remark', $payment->remark_item) }}</textarea>
                            </div>


                        </div>


                        {{-- ================= PAYMENT ITEMS ================= --}}
                        <h5 class="fw-bold border-bottom pb-2 mt-4 mb-3 text-primary">Payment Details</h5>

                        <div id="item-wrapper">
                                <div class="row g-3 item-row mb-3 p-3 border rounded">

                                    <!-- Sales Order -->
                                    <div class="col-md-2">
                                        <label class="form-label fw-bold">
                                            Sales Order
                                            <span class="text-danger">*</span>
                                        </label>

                                        <select name="payment[0][sales_order_id]"
                                            class="form-select select2 sales-order" required>

                                            <option value="">Select Sales Order</option>

                                            @foreach ($sales_order as $so)
                                                <option value="{{ $so->id }}"
                                                    @if ($so->id == $payment->sales_order_id) selected @endif>
                                                    {{ $so->sales_order_number }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label fw-bold">Payment Date <span
                                                class="text-danger">*</span></label>
                                        <input type="date" name="payment[0][payment_date]"
                                            value="{{ \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d') }}" class="form-control" required>
                                    </div>

                                    <!-- Total Amount -->
                                    <div class="col-md-1">
                                        <label class="form-label fw-bold">
                                            Total Amount
                                        </label>

                                        <input type="text" oninput="two_decimal(this)"
                                            name="payment[0][total_amount]"
                                            class="form-control total-amount" value="{{ number_format($payment->total_amount, 2) }}" readonly>
                                    </div>

                                    <!-- Valid Till Date -->
                                    <div class="col-md-2">
                                        <label class="form-label fw-bold text-success">
                                            Valid Till Date
                                        </label>

                                        <input type="date"
                                            name="payment[0][valid_till_date]"
                                            class="form-control valid-till-date" value="">
                                    </div>

                                    <!-- Balance -->
                                    <div class="col-md-1">
                                        <label class="form-label fw-bold text-danger">
                                            Balance
                                        </label>

                                        <input type="text" oninput="two_decimal(this)" class="form-control balance bg-light"
                                            readonly value="{{ number_format($payment->balance_amount, 2) }}">
                                    </div>

                                    <!-- Payment Amount -->
                                    <div class="col-md-1">
                                        <label class="form-label fw-bold">
                                            Payment Amount
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="text" name="payment[0][payment_amount]"
                                            oninput="two_decimal(this)" class="form-control payment-amount"
                                            value="{{ number_format($payment->payment_amount, 2) }}" required>
                                    </div>

                                    <!-- Payment Mode -->
                                    <div class="col-md-1">
                                        <label class="form-label fw-bold">
                                            Payment Mode <span class="text-danger">*</span>
                                        </label>

                                        <select name="payment[0][payment_mode]" class="form-select select2" required>

                                            <option value="">Select</option>
                                            <option value="Cash" @if ($payment->payment_mode == 'Cash') selected @endif>Cash</option>
                                            <option value="UPI" @if ($payment->payment_mode == 'UPI') selected @endif>UPI</option>
                                            <option value="Cheque" @if ($payment->payment_mode == 'Cheque') selected @endif>Cheque</option>
                                            <option value="Bank Transfer" @if ($payment->payment_mode == 'Bank Transfer') selected @endif>Bank Transfer</option>

                                        </select>
                                    </div>

                                    <!-- Remark -->
                                    <div class="col-md-1">
                                        <label class="form-label fw-bold">
                                            Remark
                                        </label>

                                        <input type="text" name="payment[0][remark]" class="form-control" value="{{ $payment->remark }}">
                                    </div>

                                </div>

                        </div>


                        {{-- ================= BUTTONS ================= --}}
                        <div class="text-center mt-5 mb-3">
                            <a href="{{ route('retail.sales-payment.index') }}"
                                class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                UPDATE
                            </button>
                        </div>

                    </div>
                </div>

            </form>

        </section>

    </main>
    <script>
        let salesOrderOptions = '';

        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2({
                placeholder: "Search...",
                allowClear: true,
                width: '100%'
            });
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

    {{-- ================= JS ================= --}}

@endsection
