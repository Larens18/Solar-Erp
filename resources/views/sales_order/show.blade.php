@extends('layouts.main')
@section('title', 'Sales Order Details')

@section('content')
    <main id="main" class="main bg-light min-vh-100">

        @include('partials.card_header', [
            'title' => 'Sales Order Details',
            'breadcrumbs' => [
                'Sales Orders' => route('sales-order.index'),
                'Details' => null,
            ],
            'back_url' => route('sales-order.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            {{-- TOP BADGES & INFO --}}
            <div class="row mb-3">
                <div class="col-12">
                    <div
                        class="card p-3 mb-0 d-flex flex-row justify-content-between align-items-center border-0 shadow-sm rounded-4">
                        <div>
                            <h4 class="mb-0 fw-black text-primary d-flex align-items-center gap-3">
                                <i class="bi bi-file-earmark-text"></i>
                                #{{ $salesOrder->sales_order_number }}

                                @php
                                    $statusColors = [
                                        'Pending' => 'warning',
                                        'Approved' => 'success',
                                        'Rejected' => 'danger',
                                        'Converted' => 'primary',
                                        'Revised' => 'secondary',
                                    ];
                                    $color = $statusColors[$salesOrder->status ?? 'Pending'] ?? 'secondary';
                                @endphp
                                <span
                                    class="badge rounded-pill bg-{{ $color }}-light text-{{ $color }} border border-{{ $color }}">{{ strtoupper($salesOrder->status ?? 'Pending') }}</span>
                            </h4>
                        </div>
                        <div class="d-flex align-items-center gap-4 text-end ps-3">
                            <div class="border-end pe-4">
                                <div class="small text-muted text-uppercase fw-bold" style="letter-spacing: 0.5px;">Source</div>
                                <h6 class="fw-bold text-dark mb-0">{{ $salesOrder->source ?? 'N/A' }}</h6>
                            </div>
                            <div>
                                <div class="small text-muted text-uppercase fw-bold" style="letter-spacing: 0.5px;">Created On</div>
                                <h6 class="fw-bold text-dark mb-0">{{ \Carbon\Carbon::parse($salesOrder->sales_order_date)->format('d M, Y') }}</h6>
                            </div>
                            <div>
                                <div class="small text-muted text-uppercase fw-bold" style="letter-spacing: 0.5px;">Created by</div>
                                <h6 class="fw-bold text-dark mb-0">{{ $salesOrder->creator->name ?? 'N/A' }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <!-- Dealer -->
                <div class="col-md-6">
                    <div class="card h-100 mb-0 border-0 shadow-sm rounded-4 border-start border-primary border-4">
                        <div class="card-body p-3">
                            <h6 class="fw-bold text-dark mb-2 border-bottom pb-2"><i
                                    class="bi bi-person-badge me-2 text-primary"></i>Dealer Details</h6>
                            <table class="table table-sm table-borderless mb-0 small">
                                <tr>
                                    <th style="width: 30%" class="text-muted text-uppercase">Name</th>
                                    <td class="fw-bold text-dark">{{ $dealer->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted text-uppercase">Email</th>
                                    <td><a href="mailto:{{ $dealer->email ?? 'N/A' }}"
                                            class="text-decoration-none">{{ $dealer->email ?? 'N/A' }}</a></td>
                                </tr>
                                <tr>
                                    <th class="text-muted text-uppercase">Mobile</th>
                                    <td class="fw-semibold">{{ $dealer->mobile ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted text-uppercase">Address</th>
                                    <td class="text-muted">{{ $dealer->address ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Quotation -->
                <div class="col-md-6">
                    <div class="card h-100 mb-0 border-0 shadow-sm rounded-4 border-start border-success border-4">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-2">
                                <h6 class="fw-bold text-dark mb-0"><i
                                        class="bi bi-file-earmark-text me-2 text-success"></i>Quotation Details</h6>
                                <span
                                    class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill">{{ $quotation->quotation_no ?? '-' }}</span>
                            </div>
                            <table class="table table-sm table-borderless mb-0 small">
                                <tr>
                                    <th style="width: 30%" class="text-muted text-uppercase">Date</th>
                                    <td class="fw-semibold">{{ $quotation->quotation_date ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted text-uppercase">Total Goods</th>
                                    <td class="fw-bold text-dark">{{ $quotation->items->count() ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted text-uppercase">Amount</th>
                                    <td class="text-success fw-bold">₹
                                        {{ number_format((float) ($quotation->grand_total_amount ?? 0), 2) }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted text-uppercase">Enquiry No</th>
                                    <td class="text-muted">{{ $quotation->enquiry->enq_no ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="card h-100 mb-0 border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-2 border-light">
                            <h6 class="fw-bold text-primary mb-0 small"><i class="bi bi-building me-2"></i>Buyer Profile</h6>
                        </div>
                        <div class="card-body p-3 bg-light rounded-bottom-4">
                            <table class="table table-sm table-borderless mb-0 bg-transparent small">
                                <tr>
                                    <th style="width: 30%" class="text-muted text-uppercase">Name</th>
                                    <td class="fw-bold text-dark">{{ $quotation->buyer_name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted text-uppercase">Mobile</th>
                                    <td class="fw-semibold">{{ $quotation->buyer_mobile ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted text-uppercase">GST</th>
                                    <td class="fw-semibold">{{ $quotation->buyer_gst ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted text-uppercase">Address</th>
                                    <td class="text-muted">{{ $quotation->buyer_address ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 mb-0 border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-2 border-light">
                            <h6 class="fw-bold text-info mb-0 small"><i class="bi bi-truck me-2"></i>Consignee Profile</h6>
                        </div>
                        <div class="card-body p-3 bg-light rounded-bottom-4">
                            <table class="table table-sm table-borderless mb-0 bg-transparent small">
                                <tr>
                                    <th style="width: 30%" class="text-muted text-uppercase">Name</th>
                                    <td class="fw-bold text-dark">{{ $quotation->consignee_name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted text-uppercase">Mobile</th>
                                    <td class="fw-semibold">{{ $quotation->consignee_mobile ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted text-uppercase">GST</th>
                                    <td class="fw-semibold">{{ $quotation->consignee_gst ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted text-uppercase">Address</th>
                                    <td class="text-muted">{{ $quotation->consignee_address ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ITEM DETAILS --}}
            <div class="card mb-3 border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 border-light d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam text-primary me-2"></i>Line Items</h6>
                    <span class="badge bg-primary rounded-pill px-3">{{ $salesOrder->total_items }} Items /
                        {{ $salesOrder->total_kits }} Kits</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle table-hover mb-0 custom-align-table">
                        <thead class="bg-light text-muted x-small fw-bold text-uppercase" style="letter-spacing: 0.5px;">
                            <tr>
                                <th >#</th>
                                <th >Type</th>
                                <th >Item / Kit Description</th>
                                <th >HSN</th>
                                <th >Qty</th>
                                <th >Unit</th>
                                <th >Rate (₹)</th>
                                <th >Taxable (₹)</th>
                                <th >GST%</th>
                                <th >Total (₹)</th>
                                <th >Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($salesOrder->items as $index => $item)
                                <tr class="border-light small">
                                    <td class="ps-4 fw-semibold text-muted">{{ $index + 1 }}</td>
                                    <td><span
                                            class="badge bg-success bg-opacity-10 text-success border border-secondary rounded-pill">{{ ucfirst($item->type) }}</span>
                                    </td>
                                    <td class="py-2">
                                        <div class="fw-bold text-dark">{{ $item->item_name ?? ($item->kit_name ?? '-') }}
                                        </div>
                                        <div class="text-muted extra-small">{{ $item->category_capacity }}</div>
                                    </td>
                                    <td><span class="small text-muted">{{ $item->hsn_code ?? '-' }}</span></td>
                                    <td class="fw-bold text-dark">{{ $item->qty }}</td>
                                    <td><span class="text-muted fw-normal small">{{ $item->unit ?? '-' }}</span></td>
                                    <td class=" text-muted fw-semibold">{{ number_format($item->quote_price, 2) }}
                                    </td>
                                    <td class="text-muted fw-semibold">{{ number_format($item->sub_total, 2) }}
                                    </td>
                                    <td class="text-muted fw-semibold">{{ $item->gst_percent }}%</td>
                                    <td class="fw-bold text-primary">{{ number_format($item->total_amount, 2) }}
                                    </td>
                                    <td class="pe-4" style="max-width: 150px;">
                                        <div class="text-truncate extra-small text-muted"
                                            style="white-space: normal; word-break: break-word; max-width: 220px;"
                                            title="{{ $item->remarks_item }}">{{ $item->remarks_item ?? 'N/A' }}</div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-4 text-muted small">
                                        <i class="bi bi-inbox fs-3 d-block mb-1 opacity-50"></i>
                                        No line items present.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- SUMMARY & BOTTOM SECTIONS --}}
            <div class="row g-3 mb-3">

                {{-- LEFT SIDE: PAYMENT, REMARKS, ATTACHMENTS --}}
                <div class="col-lg-8 d-flex flex-column gap-3">

                    {{-- TERMS OF PAYMENT --}}
                    <div class="card mb-0 border-0 shadow-sm rounded-4 flex-fill">
                        <div class="card-header bg-white py-2 border-light">
                            <h6 class="fw-bold text-dark mb-0 small"><i class="bi bi-credit-card text-primary me-2"></i>Terms of
                                Payment</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-borderless table-striped mb-0 small custom-align-table">
                                    <thead class="bg-light text-muted x-small text-uppercase">
                                        <tr>
                                            <th class="py-2">Payment Type</th>
                                            <th class="py-2">Payment Percentage</th>
                                            <th class="py-2">Payment Remark</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($salesOrder->payments))
                                            @forelse ($salesOrder->payments as $payment)
                                                <tr>
                                                    <td class="py-2"><span
                                                            class="badge bg-info bg-opacity-10 text-info border border-info rounded-pill px-3 py-1">{{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</span>
                                                    </td>
                                                    <td class="fw-bold text-success py-2">{{ $payment->percentage }}%</td>
                                                    <td class="text-muted py-2"
                                                        style="white-space: normal; word-break: break-word; max-width: 220px;">
                                                        {{ $payment->remark ?? 'N/A' }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="text-muted py-3">No payment
                                                        terms defined.</td>
                                                </tr>
                                            @endforelse
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- REMARKS --}}
                    <div class="card mb-0 border-0 shadow-sm rounded-4 flex-fill">
                        <div class="card-header bg-white py-2 border-light">
                            <h6 class="fw-bold text-dark mb-0 small"><i
                                    class="bi bi-chat-left-text text-primary me-2"></i>Remarks</h6>
                        </div>
                        <div class="card-body p-3 bg-light rounded-bottom-4">
                            <p class="text-dark small mb-0 fst-italic" style="line-height: 1.5;">
                                {!! nl2br(e($salesOrder->remarks ?: 'No specific remarks mentioned for this sales order.')) !!}
                            </p>
                        </div>
                    </div>

                    {{-- ATTACHMENTS --}}
                    <div class="card mb-0 border-0 shadow-sm rounded-4 flex-fill">
                        <div class="card-header bg-white py-2 border-light">
                            <h6 class="fw-bold text-dark mb-0 small"><i
                                    class="bi bi-paperclip text-primary me-2"></i>Attachments</h6>
                        </div>
                        <div class="card-body p-3">
                            @if (isset($salesOrder->attachments) && $salesOrder->attachments->count())
                                <div class="d-flex flex-column gap-2">
                                    @foreach ($salesOrder->attachments as $attachment)
                                        <div
                                            class="d-flex align-items-center p-2 border rounded-3 hover-bg-light shadow-sm transition-all bg-white small">
                                            <div class="bg-primary bg-opacity-10 text-primary p-1 rounded-circle me-2">
                                                <i class="bi bi-file-earmark-pdf fs-5"></i>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <a href="{{ asset($attachment->file_path) }}" target="_blank"
                                                    class="text-dark small fw-bold text-decoration-none text-truncate d-block"
                                                    title="{{ $attachment->real_file_name }}">
                                                    {{ $attachment->real_file_name }}
                                                </a>
                                                <div class="text-muted x-small text-truncate mt-1">
                                                    {{ $attachment->remark ?? 'No description' }}</div>
                                            </div>
                                            <a href="{{ asset($attachment->file_path) }}" target="_blank"
                                                class="btn btn-sm btn-light border btn-icon rounded-circle ms-2 flex-shrink-0"
                                                title="View">
                                                <i class="bi bi-eye text-primary"></i>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div
                                    class="text-center py-4 border rounded-3 bg-light text-muted h-100 d-flex flex-column justify-content-center">
                                    <i class="bi bi-folder-x fs-1 d-block mb-2 opacity-50"></i>
                                    <span class="small">No attachments available</span>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

                {{-- RIGHT SIDE: SALES ORDER SUMMARY --}}
                <div class="col-lg-4">
                    <div class="position-sticky" style="top: 100px;">
                        <div class="card mb-0 border-0 shadow-sm rounded-4 text-white shadow-lg overflow-hidden"
                            style="background: linear-gradient(145deg, #4e84e7ff, #5588ffff);">
                            <div class="card-body p-3 position-relative z-1">
                                <h5
                                    class="fw-bold mb-3 border-bottom border-light border-opacity-25 pb-3 d-flex align-items-center fs-6">
                                    <i class="bi bi-receipt me-2 text-white-50"></i>SALES ORDER SUMMARY
                                </h5>

                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white fw-semibold small">Subtotal (before tax)</span>
                                    <span class="fw-bold text-white small">₹
                                        {{ number_format((float) $salesOrder->total_sub, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white fw-semibold small">Total Items</span>
                                    <span class="fw-bold text-white small">{{ $salesOrder->total_items }}</span>
                                </div>
                                <div
                                    class="d-flex justify-content-between mb-2 border-bottom border-light border-opacity-10 pb-3">
                                    <span class="text-white fw-semibold small">Total Kits</span>
                                    <span class="fw-bold text-white small">{{ $salesOrder->total_kits }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2 mt-3">
                                    <span class="text-white fw-semibold small">Taxable Amount</span>
                                    <span class="fw-bold text-white small">₹
                                        {{ number_format((float) $salesOrder->taxable_amount, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white fw-semibold small">Total GST
                                        ({{ (float) ($salesOrder->total_gst_percent ?? 0) }}%)</span>
                                    <span class="fw-bold text-info small">+ ₹
                                        {{ number_format((float) $salesOrder->gst_tax_amount, 2) }}</span>
                                </div>

                                {{-- GST BREAKUP --}}
                                <div class="px-2 border-start border-info border-opacity-50 border-2 mb-2 ms-2">
                                    @if ($salesOrder->igst_igst_percent > 0)
                                        <div class="d-flex justify-content-between mb-1 text-white"
                                            style="font-size: 0.7rem;">
                                            <span>IGST ({{ (float) ($salesOrder->igst_igst_percent ?? 0) }}%)</span>
                                            <span>₹ {{ number_format((float) $salesOrder->igst_amount, 2) }}</span>
                                        </div>
                                    @else
                                        <div class="d-flex justify-content-between mb-1 text-white"
                                            style="font-size: 0.7rem;">
                                            <span>CGST ({{ (float) ($salesOrder->cgst_cgst_percent ?? 0) }}%)</span>
                                            <span>₹ {{ number_format((float) $salesOrder->cgst_amount, 2) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between text-white" style="font-size: 0.7rem;">
                                            <span>SGST ({{ (float) ($salesOrder->sgst_sgst_percent ?? 0) }}%)</span>
                                            <span>₹ {{ number_format((float) $salesOrder->sgst_amount, 2) }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div
                                    class="d-flex justify-content-between mb-3 border-bottom border-light border-opacity-25 pb-3">
                                    <span class="text-white fw-semibold small">Round Off</span>
                                    <span class="fw-bold text-white small">{{ $salesOrder->round_off }}</span>
                                </div>

                                <div class="mt-2 text-center bg-white bg-opacity-10 rounded-3 p-3 border border-light border-opacity-25 shadow-sm"
                                    style="backdrop-filter: blur(5px);">
                                    <h6 class="mb-1 text-white text-uppercase fw-bold"
                                        style="letter-spacing: 1px; font-size: 0.75rem;">Grand Total</h6>
                                    <h4 class="mb-0 fw-black text-white">₹
                                        {{ number_format((float) $salesOrder->grand_total_amount, 2) }}</h4>
                                </div>
                            </div>
                            {{-- Decorative background --}}
                            <div class="position-absolute bg-white bg-opacity-10 rounded-circle"
                                style="width: 150px; height: 150px; bottom: -50px; right: -50px; filter: blur(30px); z-index: 0; pointer-events: none;">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PAYMENT HISTORY TABLE --}}
                <div class="card border-0 shadow-sm rounded-4 mt-4 overflow-hidden">
                    @php

                        $totalOrderAmount = $salesOrder->grand_total_amount ?? 0;

                        $totalPaidSoFar = \App\Models\DealerSalesOrderPayment::where(
                            'sales_order_id',
                            $salesOrder->id,
                        )->sum('payment_amount');

                        $balance = $totalOrderAmount - $totalPaidSoFar;

                        // PAID %
                        $paidPercent = 0;

                        if ($totalOrderAmount > 0) {
                            $paidPercent = ($totalPaidSoFar / $totalOrderAmount) * 100;
                        }

                        // REMAINING %
                        $remainingPercent = 100 - $paidPercent;

                    @endphp

                    <div class="card border-0 shadow-sm rounded-4 mt-4">

                        <div class="card-body py-3">

                            <div class="d-flex justify-content-between mb-2">

                                <div class="fw-bold text-success">
                                    Paid: {{ number_format($paidPercent, 2) }}%
                                </div>

                                <div class="fw-bold text-primary">
                                    ₹ {{ number_format($totalPaidSoFar, 2) }}
                                </div>

                            </div>

                            <div class="progress mb-2" style="height: 12px; border-radius: 20px;">

                                <div class="progress-bar bg-success" role="progressbar"
                                    style="width: {{ $paidPercent }}%">

                                </div>

                            </div>

                            <div class="d-flex justify-content-between">

                                <div class="fw-bold text-danger">
                                    Remaining: {{ number_format($remainingPercent, 2) }}%
                                </div>

                                <div class="fw-bold text-danger">
                                    ₹ {{ number_format($balance, 2) }}
                                </div>

                            </div>

                        </div>

                    </div>
                    <div class="card-header bg-white py-3 border-light d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold text-dark mb-0">

                            <i class="bi bi-credit-card-2-back text-primary me-2"></i>Payment History
                        </h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle table-hover mb-0">
                            <thead class="bg-light-subtle text-muted text-uppercase small">
                                <tr>
                                    <th class="ps-4" style="width: 50px;">#</th>
                                    <th>Payment Details</th>
                                    <th>Dealer & SO</th>
                                    <th class="text-end">Order Total</th>
                                    <th class="text-end">Amount Paid</th>
                                    <th class="text-center">Mode</th>
                                    <th class="text-center">Status</th>
                                    <th class="pe-4 text-end">Created By</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                @forelse ($salesOrder->dealer_payment as $payment)
                                    <tr>
                                        <td class="ps-4 text-muted small">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="fw-bold text-primary mb-0">{{ $payment->payment_number }}</div>
                                            <div class="text-muted extra-small">
                                                <i
                                                    class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M, Y') }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-dark small fw-semibold">{{ $payment->dealer->name ?? 'N/A' }}
                                            </div>
                                            <div class="text-muted extra-small">SO:
                                                {{ $payment->salesOrder->sales_order_number ?? 'N/A' }}</div>
                                        </td>
                                        <td class="text-end">
                                            <span class="text-dark small fw-medium">₹
                                                {{ number_format($payment->salesOrder->grand_total_amount ?? 0, 2) }}</span>
                                        </td>
                                        <td class="text-end">
                                            <span class="text-success fw-bold">₹
                                                {{ number_format($payment->payment_amount, 2) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span
                                                class="badge rounded-pill bg-info-light text-info border border-info border-opacity-25 px-3">
                                                {{ $payment->payment_mode }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @php
                                                $totalOrderAmount = $payment->salesOrder->grand_total_amount ?? 0;
                                                $totalPaidSoFar = \App\Models\DealerSalesOrderPayment::where(
                                                    'sales_order_id',
                                                    $payment->sales_order_id,
                                                )->sum('payment_amount');
                                                $balance = $totalOrderAmount - $totalPaidSoFar;
                                            @endphp

                                            @if ($balance <= 0)
                                                <span
                                                    class="badge rounded-pill bg-success-light text-success border border-success border-opacity-25 px-3">
                                                    <i class="bi bi-check-circle-fill me-1"></i> Paid
                                                </span>
                                            @else
                                                <span
                                                    class="badge rounded-pill bg-warning-light text-warning-emphasis border border-warning border-opacity-25 px-3">
                                                    <i class="bi bi-clock-history me-1"></i> Partial
                                                </span>
                                            @endif
                                        </td>
                                        <td class="pe-4 text-end">
                                            <div class="small fw-medium text-dark">
                                                {{ $payment->creator->name ?? 'Admin' }}</div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="bi bi-database-exclamation fs-2 d-block mb-2 opacity-50"></i>
                                            No payment records found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </section>
    </main>
    <style>
        /* Table Styling */
        #payment_sales_order_table thead th {
            font-weight: 700;
            letter-spacing: 0.5px;
            font-size: 0.75rem;
            padding-top: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f1f1f1;
        }

        #payment_sales_order_table tbody td {
            padding-top: 16px;
            padding-bottom: 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f8f9fa;
        }

        .extra-small {
            font-size: 0.7rem;
        }

        /* Soft Badge Colors */
        .bg-info-light {
            background-color: rgba(13, 202, 240, 0.1) !important;
        }

        .bg-success-light {
            background-color: rgba(25, 135, 84, 0.1) !important;
        }

        .bg-warning-light {
            background-color: rgba(255, 193, 7, 0.1) !important;
        }

        /* Row Hover Effect */
        #payment_sales_order_table tbody tr:hover {
            background-color: #fbfcfe;
            transition: background-color 0.2s ease;
        }

        /* Remove border from last row */
        #payment_sales_order_table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Custom Center Alignment Table */
        .custom-align-table thead th,
        .custom-align-table tbody td {
            text-align: center !important;
            vertical-align: middle !important;
        }
    </style>

    <style>
        .fw-black {
            font-weight: 900;
        }

        .bg-info-light {
            background-color: rgba(13, 202, 240, 0.1);
        }

        .bg-dark-light {
            background-color: rgba(33, 37, 41, 0.1);
        }

        .x-small {
            font-size: 0.75rem;
        }

        .hover-bg-light:hover {
            background-color: #f8f9fa;
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }

        .transition-all {
            transition: all 0.3s ease;
        }

        .border-end-md {
            border-right: 1px solid #dee2e6;
        }

        @media (max-width: 768px) {
            .border-end-md {
                border-right: none;
                border-bottom: 1px solid #dee2e6;
                padding-bottom: 1rem;
                margin-bottom: 1rem;
            }
        }
    </style>
@endsection
