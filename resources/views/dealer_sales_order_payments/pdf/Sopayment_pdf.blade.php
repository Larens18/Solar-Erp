<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Receipt - {{ $payment->payment_number }}</title>
    <style>
        @page {
            margin: 30px;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #334155;
            margin: 0;
            padding: 0;
            line-height: 1.5;
            background-color: #ffffff;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .logo-container {
            width: 25%;
            vertical-align: middle;
        }
        .logo {
            max-height: 80px;
            max-width: 80px;
            display: block;
        }
        .company-details {
            width: 75%;
            text-align: right;
            vertical-align: middle;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #0b3d8f;
            margin: 0 0 3px 0;
        }
        .company-info {
            font-size: 10px;
            color: #475569;
            margin: 0;
            line-height: 1.4;
        }
        .divider {
            border-top: 3px solid #0b3d8f;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        .receipt-title-container {
            text-align: center;
            margin-bottom: 25px;
        }
        .receipt-title {
            display: inline-block;
            font-size: 16px;
            font-weight: bold;
            color: #ffffff;
            background-color: #0b3d8f;
            padding: 6px 30px;
            border-radius: 3px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .info-grid-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .info-card {
            width: 48%;
            vertical-align: top;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            background-color: #f8fafc;
            padding: 12px;
        }
        .info-card-title {
            font-size: 11px;
            font-weight: bold;
            color: #0b3d8f;
            text-transform: uppercase;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 5px;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }
        .info-row {
            margin-bottom: 4px;
            font-size: 11px;
        }
        .info-label {
            font-weight: bold;
            color: #64748b;
        }
        .info-value {
            color: #1e293b;
        }
        .grid-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .grid-table th {
            background-color: #0b3d8f;
            color: #ffffff;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            padding: 10px 8px;
            text-align: left;
            border: 1px solid #0b3d8f;
        }
        .grid-table td {
            padding: 12px 8px;
            border: 1px solid #e2e8f0;
            font-size: 11px;
            vertical-align: top;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .summary-container {
            width: 100%;
            margin-top: 15px;
        }
        .remark-box {
            width: 55%;
            vertical-align: top;
            padding-right: 20px;
        }
        .remark-title {
            font-weight: bold;
            font-size: 11px;
            color: #475569;
            margin-bottom: 4px;
        }
        .remark-content {
            font-size: 11px;
            color: #64748b;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 8px;
            border-radius: 4px;
            min-height: 50px;
        }
        .calculation-box {
            width: 45%;
            vertical-align: top;
        }
        .calc-table {
            width: 100%;
            border-collapse: collapse;
        }
        .calc-row td {
            padding: 6px 8px;
            font-size: 11px;
        }
        .calc-label {
            color: #475569;
            text-align: right;
            width: 60%;
        }
        .calc-value {
            text-align: right;
            font-weight: bold;
            color: #1e293b;
            width: 40%;
            border-bottom: 1px solid #e2e8f0;
        }
        .calc-grand-label {
            color: #0b3d8f;
            font-weight: bold;
            font-size: 12px;
            text-align: right;
        }
        .calc-grand-value {
            text-align: right;
            font-weight: bold;
            font-size: 14px;
            color: #0b3d8f;
            border-bottom: 2px double #0b3d8f;
        }
        .sig-section {
            width: 100%;
            margin-top: 40px;
        }
        .sig-box {
            width: 50%;
            text-align: right;
            vertical-align: bottom;
        }
        .sig-title {
            font-size: 11px;
            color: #475569;
            margin-bottom: 45px;
        }
        .sig-line {
            border-top: 1px solid #94a3b8;
            width: 180px;
            display: inline-block;
        }
        .sig-text {
            font-size: 10px;
            color: #64748b;
            margin-top: 4px;
        }
        .footer-note {
            text-align: center;
            margin-top: 50px;
            font-size: 9px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <table class="header-table">
        <tr>
            <td class="logo-container">
                @if(file_exists(public_path('assets/img/yasham-logo.png')))
                    <img src="data:image/jpeg;base64,{{ base64_encode(file_get_contents(public_path('assets/img/yasham-logo.png'))) }}" class="logo" alt="Logo">
                @else
                    <img src="{{ public_path('assets/img/yasham-logo.png') }}" class="logo" alt="Logo">
                @endif
            </td>
            <td class="company-details">
                <h2 class="company-name">{{ $company_settings->name ?? 'Yasham Solar Erp' }}</h2>
                <p class="company-info">
                    {{ $company_settings->address ?? 'Company Address' }}<br>
                    Phone: {{ $company_settings->phone_number ?? 'N/A' }} | Email: {{ $company_settings->email ?? 'N/A' }}<br>
                    @php $meta = []; @endphp
                    @if(!empty($company_settings->gst_no)) @php $meta[] = 'GST No: '.$company_settings->gst_no; @endphp @endif
                    @if(!empty($company_settings->pan)) @php $meta[] = 'PAN No: '.$company_settings->pan; @endphp @endif
                    @if(!empty($company_settings->tan)) @php $meta[] = 'TAN No: '.$company_settings->tan; @endphp @endif
                    {{ implode(' | ', $meta) }}
                </p>
            </td>
        </tr>
    </table>

    <!-- Divider Band -->
    <div class="divider"></div>

    <!-- Title -->
    <div class="receipt-title-container">
        <div class="receipt-title">Payment Receipt</div>
    </div>

    <!-- Info Grid Cards -->
    <table class="info-grid-table">
        <tr>
            <!-- Left Info Card -->
            <td class="info-card">
                <div class="info-card-title">Received From</div>
                <div class="info-row">
                    <span class="info-value" style="font-weight: bold; font-size: 12px; color: #0f172a;">
                        {{ $payment->dealer->name ?? 'N/A' }}
                    </span>
                </div>
                @if(!empty($payment->dealer->address))
                <div class="info-row">
                    <span class="info-value">
                        {{ $payment->dealer->address }}@if(!empty($payment->dealer->city)),{{ $payment->dealer->city }}@endif @if(!empty($payment->dealer->state)), {{ $payment->dealer->state }}@endif @if(!empty($payment->dealer->pincode)) - {{ $payment->dealer->pincode }}@endif
                    </span>
                </div>
                @endif
                @if(!empty($payment->dealer->mobile))
                <div class="info-row">
                    <span class="info-label">Mobile:</span>
                    <span class="info-value">{{ $payment->dealer->mobile }}</span>
                </div>
                @endif
                @if(!empty($payment->dealer->gst_no))
                <div class="info-row">
                    <span class="info-label">GSTIN:</span>
                    <span class="info-value">{{ $payment->dealer->gst_no }}</span>
                </div>
                @endif
            </td>
            
            <!-- Spacing column -->
            <td style="width: 4%;"></td>

            <!-- Right Info Card -->
            <td class="info-card">
                <div class="info-card-title">Receipt Details</div>
                <div class="info-row">
                    <span class="info-label">Receipt Number:</span>
                    <span class="info-value" style="font-weight: bold; color: #0b3d8f;">{{ $payment->payment_number }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Date:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Sales Order Ref:</span>
                    <span class="info-value" style="font-weight: bold;">{{ $payment->salesOrder->sales_order_number ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Mode:</span>
                    <span class="info-value">{{ $payment->payment_mode }}</span>
                </div>
            </td>
        </tr>
    </table>

    @php
        $balanceAmount = $payment->total_amount - ($payment->previous_paid_amount ?? 0) - $payment->payment_amount;
    @endphp

    <!-- Itemized Grid Table -->
    <table class="grid-table">
        <thead>
            <tr>
                <th style="width: 8%;" class="text-center">S.No.</th>
                <th style="width: 32%;">Description</th>
                <th style="width: 20%;" class="text-right">Total Value (&#8377;)</th>
                <th style="width: 20%;" class="text-right">Prev. Paid (&#8377;)</th>
                <th style="width: 20%;" class="text-right">Paid Amount (&#8377;)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">1</td>
                <td>
                    <strong>Payment Received</strong><br>
                    <span style="color: #64748b; font-size: 10px;">Being payment processed for Sales Order: {{ $payment->salesOrder->sales_order_number ?? 'N/A' }}</span>
                </td>
                <td class="text-right">{{ number_format($payment->total_amount, 2) }}</td>
                <td class="text-right">{{ number_format($payment->previous_paid_amount ?? 0, 2) }}</td>
                <td class="text-right" style="font-weight: bold; color: #0b3d8f;">{{ number_format($payment->payment_amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Summary & Calculations -->
    <table class="summary-container">
        <tr>
            <!-- Remarks -->
            <td class="remark-box">
                <div class="remark-title">Remarks / Notes:</div>
                <div class="remark-content">
                    {{ $payment->remark_item ?? 'No remarks added.' }}
                </div>
            </td>

            <!-- Financial Calculations -->
            <td class="calculation-box">
                <table class="calc-table">
                    <tr class="calc-row">
                        <td class="calc-label">Total Order Value:</td>
                        <td class="calc-value">&#8377; {{ number_format($payment->total_amount, 2) }}</td>
                    </tr>
                    <tr class="calc-row">
                        <td class="calc-label">Previous Paid:</td>
                        <td class="calc-value">&#8377; {{ number_format($payment->previous_paid_amount ?? 0, 2) }}</td>
                    </tr>
                    <tr class="calc-row">
                        <td class="calc-label">Paid in Transaction:</td>
                        <td class="calc-value">&#8377; {{ number_format($payment->payment_amount, 2) }}</td>
                    </tr>
                    <tr class="calc-row">
                        <td class="calc-label calc-grand-label">Remaining Balance:</td>
                        <td class="calc-grand-value">&#8377; {{ number_format($balanceAmount, 2) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Signature Section -->
    <table class="sig-section">
        <tr>
            <td style="width: 50%;"></td>
            <td class="sig-box">
                <div class="sig-title">For <strong>{{ $company_settings->name ?? 'Yasham Solar Erp' }}</strong></div>
                <div class="sig-line"></div>
                <div class="sig-text">Authorized Signatory</div>
            </td>
        </tr>
    </table>

    <!-- Footer Note -->
    <div class="footer-note">
        {{-- This is a computer-generated receipt/acknowledgment. All amounts are in Indian Rupees (&#8377;). --}}
    </div>

</body>
</html>
