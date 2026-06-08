@extends('layouts.main')
@section('title', 'Payment Details')

@section('content')

    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Payment Details',
            'breadcrumbs' => [
                'Payment' => route('retail.sales-payment.index'),
                'Show' => null,
            ],
            'back_url' => route('retail.sales-payment.index'),
        ])

        <section class="section">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">

                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="bi bi-receipt-cutoff me-2"></i>
                        Payment Information
                    </h5>

                    <span class="badge bg-success px-3 py-2 fs-6">
                        {{ $payment->payment_number }}
                    </span>

                </div>

                <div class="card-body p-4">

                    {{-- PAYMENT DETAILS --}}
                    <div class="row g-4">

                        <div class="col-md-4">
                            <label class="fw-bold text-muted mb-1">Contact Name</label>

                            <div class="form-control bg-light">
                                {{ $payment->contact->full_name ?? 'N/A' }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="fw-bold text-muted mb-1">Sales Order</label>

                            <div class="form-control bg-light">
                                {{ $payment->salesOrder->sales_order_number ?? 'N/A' }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="fw-bold text-muted mb-1">Payment Date</label>

                            <div class="form-control bg-light">
                                {{ \Carbon\Carbon::parse($payment->payment_date)->format('d-M-Y') }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="fw-bold text-muted mb-1">Total Amount</label>

                            <div class="form-control bg-light text-primary fw-bold">
                                ₹ {{ number_format($payment->total_amount ?? 0, 2) }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="fw-bold text-muted mb-1">Payment Amount</label>

                            <div class="form-control bg-light text-success fw-bold">
                                ₹ {{ number_format($payment->payment_amount, 2) }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="fw-bold text-muted mb-1">Previous Paid Amount</label>

                            <div class="form-control bg-light text-info fw-bold">
                                ₹ {{ number_format($payment->previous_paid_amount ?? 0, 2) }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="fw-bold text-muted mb-1">Payment Mode</label>

                            <div>
                                <span class="badge bg-primary px-3 py-2 fs-6">
                                    {{ $payment->payment_mode }}
                                </span>
                            </div>
                        </div>

                        @php

                            $paidTillDate = \App\Models\RetailSalesOrderPaymentRecord::where(
                                'sales_order_id',
                                $payment->sales_order_id,
                            )->sum('payment_amount');

                            $balance = ($payment->total_amount ?? 0) - $paidTillDate;

                        @endphp

                        <div class="col-md-4">
                            <label class="fw-bold text-muted mb-1">Paid Till Date</label>

                            <div class="form-control bg-light text-info fw-bold">
                                ₹ {{ number_format($paidTillDate, 2) }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="fw-bold text-muted mb-1">Balance Amount</label>

                            <div class="form-control bg-light text-danger fw-bold">
                                ₹ {{ number_format($balance, 2) }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="fw-bold text-muted mb-1">Status</label>

                            <div>
                                @if ($balance <= 0)
                                    <span class="badge bg-success px-3 py-2 fs-6">
                                        Paid
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark px-3 py-2 fs-6">
                                        Partial
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold text-muted mb-1">Remark</label>

                            <textarea class="form-control bg-light" rows="3" readonly>{{ $payment->remark ?? '-' }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold text-muted mb-1">Created By</label>

                            <div class="form-control bg-light">
                                {{ $payment->creator->name ?? 'Admin' }}
                            </div>
                        </div>

                    </div>

                    {{-- BUTTONS --}}
                    <div class="text-center mt-5">

                        <a href="{{ route('retail.sales-payment.index') }}"
                            class="btn btn-outline-dark px-5 py-2 fw-bold me-2">
                            Back
                        </a>

                        @can('Retail-SalesOrder-Payment-Edit')
                        <a href="{{ route('retail.sales-payment.edit', $payment->id) }}"
                            class="btn btn-primary px-5 py-2 fw-bold shadow">
                            Edit Payment
                        </a>
                        @endcan

                    </div>

                </div>

            </div>

        </section>

    </main>

@endsection
