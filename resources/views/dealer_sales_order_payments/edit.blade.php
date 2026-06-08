@extends('layouts.main')
@section('title', 'Payment Create')

@section('content')

    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Payment Create',
            'breadcrumbs' => [
                'Payment' => route('dealer.sales-payment.index'),
                'Create' => null,
            ],
            'back_url' => route('dealer.sales-payment.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            {{-- @dd($payment->id) --}}
            <form action="{{ route('dealer.sales-payment.update', $payment->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold">
                            <i class="bi bi-plus-circle me-1"></i> Payment Create
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        {{-- ================= KIT DETAILS ================= --}}
                        <h5 class="fw-bold border-bottom pb-2 mb-3 text-secondary" style="font-size: 1rem;">Payment Create
                        </h5>

                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label fw-bold">
                                    Dealer
                                    <span class="text-danger">*</span>
                                </label>

                                {{-- <select name="dealer_id" id="dealer_id" class="form-select select2" required>

                                    <option value="">Select Dealer</option>

                                    @foreach ($dealers as $dealer)
                                        <option value="{{ $dealer->id }}">
                                            {{ $dealer->name }}
                                        </option>
                                    @endforeach

                                </select> --}}
                                <input type="text" value=" {{ $payment->dealer->name ?? 'N/A' }}" class="form-control" name="" id="" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Payment Date <span class="text-danger">*</span></label>
                                <input type="date" name="payment_date" value="{{ $payment->payment_date }}"
                                    class="form-control" required>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label fw-bold">Remark</label>
                                <textarea name="remark" class="form-control" rows="2" placeholder="Enter remark">{{ old('remark',$payment->remark_item) }}</textarea>
                            </div>


                        </div>


                        {{-- ================= KIT ITEM DETAILS ================= --}}
                        <h5 class="fw-bold border-bottom pb-2 mt-4 mb-3 text-primary"></h5>

                        <div id="item-wrapper">

                            {{-- @foreach ($payments as $key => $pay) --}}
                            @php
                            $pay = $payment;
                            $key = 0;
                            @endphp
                                <div class="row g-3 item-row mb-3 p-3 border rounded">

                                    <!-- Sales Order -->
                                    <div class="col-md-2">
                                        <label class="form-label fw-bold">
                                            Sales Order
                                            <span class="text-danger">*</span>
                                        </label>

                                        <select name="payment[{{ $key }}][sales_order_id]"
                                            class="form-select select2 sales-order" required>

                                            <option value="">Select Sales Order</option>

                                            @foreach ($sales_order as $so)
                                                <option value="{{ $so->id }}"
                                                    {{ $pay->sales_order_id == $so->id ? 'selected' : '' }}>

                                                    {{ $so->sales_order_number }}

                                                </option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <!-- Total Amount -->
                                    <div class="col-md-2">
                                        <label class="form-label fw-bold">
                                            Total Amount
                                        </label>

                                        <input type="text" name="payment[{{ $key }}][total_amount]"
                                            class="form-control total-amount" value="{{ $pay->total_amount }}" readonly>
                                    </div>

                                    <!-- Paid Till Date -->
                                    <div class="col-md-2">
                                        <label class="form-label fw-bold text-success">
                                            Paid Till Date
                                        </label>

                                        @php

                                            $paidTillDate = \App\Models\DealerSalesOrderPayment::where(
                                                'sales_order_id',
                                                $pay->sales_order_id,
                                            )
                                                ->where('payment_number', '!=', $pay->payment_number)
                                                ->sum('payment_amount');

                                        @endphp

                                        <input type="text" class="form-control paid-till-date bg-light"
                                            value="{{ $paidTillDate }}" readonly>
                                    </div>

                                    <!-- Balance -->
                                    <div class="col-md-2">
                                        <label class="form-label fw-bold text-danger">
                                            Balance
                                        </label>

                                        @php

                                            $balance = $pay->total_amount - $paidTillDate;

                                        @endphp

                                        <input type="text" class="form-control balance bg-light"
                                            value="{{ $balance }}" readonly>
                                    </div>

                                    <!-- Payment Amount -->
                                    <div class="col-md-1">
                                        <label class="form-label fw-bold">
                                            Payment Amount
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="number" name="payment[{{ $key }}][payment_amount]"
                                            class="form-control payment-amount" value="{{ $pay->payment_amount }}"
                                            required>
                                    </div>

                                    <!-- Payment Mode -->
                                    <div class="col-md-1">
                                        <label class="form-label fw-bold">
                                            Payment Mode
                                        </label>

                                        <select name="payment[{{ $key }}][payment_mode]"
                                            class="form-select select2" required>

                                            <option value="">Select</option>

                                            <option value="Cash" {{ $pay->payment_mode == 'Cash' ? 'selected' : '' }}>
                                                Cash
                                            </option>

                                            <option value="UPI" {{ $pay->payment_mode == 'UPI' ? 'selected' : '' }}>
                                                UPI
                                            </option>

                                            <option value="Cheque" {{ $pay->payment_mode == 'Cheque' ? 'selected' : '' }}>
                                                Cheque
                                            </option>

                                            <option value="Bank Transfer"
                                                {{ $pay->payment_mode == 'Bank Transfer' ? 'selected' : '' }}>
                                                Bank Transfer
                                            </option>

                                        </select>
                                    </div>

                                    <!-- Remark -->
                                    <div class="col-md-1">
                                        <label class="form-label fw-bold">
                                            Remark
                                        </label>

                                        <input type="text" name="payment[{{ $key }}][remark]"
                                            class="form-control" value="{{ $pay->remark_item }}">
                                    </div>

                                    <!-- Buttons -->
                                    {{-- <div class="col-md-1 d-flex gap-1">

                                        <button type="button" class="btn btn-success add-row">
                                            +
                                        </button>

                                        <button type="button" class="btn btn-danger remove-row">
                                            -
                                        </button>

                                    </div> --}}

                                </div>
                            {{-- @endforeach --}}

                        </div>


                        {{-- ================= BUTTONS ================= --}}
                        <div class="text-center mt-5 mb-3">
                            <a href="{{ route('dealer.sales-payment.index') }}"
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


        // ================= DEALER CHANGE =================

        $(document).on('change', '#dealer_id', function() {

            let dealerId = $(this).val();

            if (dealerId != '') {

                $.ajax({

                    url: "/get-dealer-sales-orders/" + dealerId,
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

    <div class="row g-3 align-items-end item-row mb-3 p-3 border rounded">

        <div class="col-md-2">

            <select name="payment[${index}][sales_order_id]"
                class="form-select select2 sales-order"
                required>

                ${salesOrderOptions}

            </select>

        </div>

        <div class="col-md-2">

            <input type="text"
                name="payment[${index}][total_amount]"
                class="form-control total-amount"
                readonly>

        </div>

        <div class="col-md-2">

            <input type="text"
                class="form-control paid-till-date bg-light"
                readonly>

        </div>

        <div class="col-md-2">

            <input type="text"
                class="form-control balance bg-light"
                readonly>

        </div>

        <div class="col-md-1">

            <input type="number"
                name="payment[${index}][payment_amount]"
                class="form-control payment-amount"
                required>

        </div>

        <div class="col-md-1">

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

            <input type="text"
                name="payment[${index}][remark]"
                class="form-control">

        </div>

        <div class="col-md-1 d-flex gap-1">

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

                    url: "/get-sales-order-payment-details/" + salesOrderId,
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
