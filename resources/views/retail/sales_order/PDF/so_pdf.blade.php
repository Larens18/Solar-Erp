<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
        }

        .invoice {
            width: 100%;
            border: 1px solid #000;
        }

        .header {
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            border-bottom: 1px solid #000;
            padding: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            border: 1px solid #000;
            padding: 4px;
            vertical-align: top;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .no-border td {
            border: none;
        }

        .section {
            border-bottom: 1px solid #000;
        }

        .small {
            font-size: 10px;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .invoice-table th,
        .invoice-table td {
            border: 1px solid #000;
            padding: 6px;
        }

        .invoice-table th {
            text-align: center;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-row td {
            font-size: 13px;
            font-weight: bold;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            font-size: 12px;
        }

        .summary-table th,
        .summary-table td {
            border: 1px solid #000;
            padding: 5px;
        }

        .summary-table th {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="invoice">

        <div class="header">Retail Sales Order</div>

        <!-- TOP SECTION -->
        <table>
            <tr>
                <td width="50%">

                    <div class="section" style="height:110px;">
                        <b>{{ $company_settings->name }}</b><br>
                        {!! preg_replace('/((?:\S+\s+){5})/', '$1<br>', e($company_settings->address)) !!}<br>
                        {{ $company_settings->city }} {{ $company_settings->pincode }}<br>
                        GSTIN: {{ $company_settings->gst_no }}<br>
                        State Name : {{ $company_settings->state }} {{ $company_settings->code }}<br>
                        E-mail : {{ $company_settings->email }}<br>
                    </div>

                    <div class="section" style="height:80px;">
                        <b>Consignee</b><br>
                        {{ $salesOrder->consignee_name }}<br>
                        {{ $salesOrder->consignee_address }}<br>
                        GSTIN: {{ $salesOrder->consignee_gst }} <br>
                        State: {{ $salesOrder->consignee_state }} Code : {{ $salesOrder->consignee_state_code }}<br>

                    </div>

                    <div style="height:80px;">
                        <b>Buyer</b><br>
                        {{ $salesOrder->buyer_name }}<br>
                        {{ $salesOrder->buyer_address }}<br>
                        GSTIN: {{ $salesOrder->buyer_gst }}<br>
                        State: {{ $salesOrder->buyer_state }} Code : {{ $salesOrder->buyer_state_code }}<br>
                        Place of Supply: {{ $salesOrder->place_of_supply }} <br>
                    </div>

                </td>

                <td width="50%" style="padding:0;">

                    <table style="width:100%; border-collapse:collapse;">

                        <tr>
                            <td style="width:50%; border:1px solid #000; padding:5px;">
                                Sales Order No.<br>
                                <b>{{ $salesOrder->sales_order_number }}</b>
                            </td>
                            <td style="width:50%; border:1px solid #000; padding:5px;">
                                Dated<br>
                                <b>{{ $salesOrder->sales_order_date }}</b>
                            </td>
                        </tr>

                        <tr>
                            <td style="border:1px solid #000; padding:5px;">
                                Quotation Ref.<br>
                                <b>{{ $salesOrder->quotation?->quotation_no }}</b>
                            </td>
                            <td style="border:1px solid #000; padding:5px;">
                                Delivery Date<br>
                                <b>{{ $salesOrder->delivery_date }}</b>
                            </td>
                        </tr>

                        <tr>
                            <td style="border:1px solid #000; padding:5px;">
                                Buyer's Order No.
                            </td>
                            <td style="border:1px solid #000; padding:5px;">
                                Dated {{ $salesOrder->sales_order_date }}
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" style="border:1px solid #000; padding:5px; height:60px;">
                                Destination
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="border:1px solid #000; padding:5px; height:60px;">
                                Terms of Delivery
                            </td>
                        </tr>

                    </table>

                </td>
            </tr>

        </table>


        <!-- ITEMS -->
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Sl</th>
                    <th>Description of Goods</th>
                    <th>HSN</th>
                    <th>GST</th>
                    <th>Qty</th>
                    <th>Rate</th>
                    <th>Per</th>
                    <th>Amount</th>
                </tr>
            </thead>

            <tbody>
                @php
                    $totalQty = 0;
                @endphp

                @foreach ($salesOrder->items as $index => $item)
                    @php
                        $totalQty += $item->qty;
                    @endphp

                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            <b>{{ $item->item_name }}</b>
                        </td>
                        <td class="text-center">{{ $item->hsn_code }}</td>
                        <td class="text-center">{{ $item->gst_percent }}%</td>
                        <td class="text-right"><b>{{ $item->qty }} {{ $item->unit }}</b></td>
                        <td class="text-right">{{ number_format($item->quote_price, 2) }}</td>
                        <td class="text-center">{{ $item->unit }}</td>
                        <td class="text-right"><b>{{ number_format($item->sub_total, 2) }}</b></td>
                    </tr>
                @endforeach

                {{-- TAX SECTION --}}
                @if ($salesOrder->igst_amount > 0)
                    <tr>
                        <td colspan="7" class="text-right">IGST</td>
                        <td class="text-right">{{ number_format($salesOrder->igst_amount, 2) }}</td>
                    </tr>
                @else
                    <tr>
                        <td colspan="7" class="text-right">CGST</td>
                        <td class="text-right">{{ number_format($salesOrder->cgst_amount, 2) }}</td>
                    </tr>

                    <tr>
                        <td colspan="7" class="text-right">SGST</td>
                        <td class="text-right">{{ number_format($salesOrder->sgst_amount, 2) }}</td>
                    </tr>
                @endif

                {{-- TOTAL --}}
                <tr class="total-row">
                    <td colspan="4">Total</td>
                    <td class="text-right"><b>{{ $totalQty }}</b></td>
                    <td colspan="2" class="text-right"><b></b></td>
                    <td class="text-right">
                        <b>{{ number_format($salesOrder->grand_total_amount, 2) }}</b>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- AMOUNT WORD -->
        <table style="width:100%; border-top:1px solid #000;">
            <tr class="no-border">
                <td class="no-border" style="padding:5px;">
                    Amount Chargeable (in words) :<br>
                    <b>INR {{ $totalAmountInWords }}</b>
                </td>
                <td class="no-border" style="text-align:right; padding:5px;">
                    E. & O.E
                </td>
            </tr>
        </table>
        <!-- TAX TABLE -->
        <table class="summary-table">
            <thead>
                <tr>
                    <th rowspan="2">HSN/SAC</th>
                    <th rowspan="2">Taxable Value</th>
                    <th colspan="2">CGST</th>
                    <th colspan="2">SGST/UTGST</th>
                    <th rowspan="2">Total Tax Amount</th>
                </tr>
                <tr>
                    <th>Rate</th>
                    <th>Amount</th>
                    <th>Rate</th>
                    <th>Amount</th>
                </tr>
            </thead>

            <tbody>
                @php
                    $grouped = collect($salesOrder->items)->groupBy('hsn_code');

                    $totalTaxable = 0;
                    $totalCgst = 0;
                    $totalSgst = 0;
                    $totalTax = 0;
                @endphp

                @foreach ($grouped as $hsn => $items)
                    @php
                        $taxable = $items->sum('sub_total');
                        $gstPercent = $items->first()->gst_percent;

                        $cgstRate = $gstPercent / 2;
                        $sgstRate = $gstPercent / 2;

                        $cgstAmount = $taxable * ($cgstRate / 100);
                        $sgstAmount = $taxable * ($sgstRate / 100);

                        $total = $cgstAmount + $sgstAmount;

                        // totals
                        $totalTaxable += $taxable;
                        $totalCgst += $cgstAmount;
                        $totalSgst += $sgstAmount;
                        $totalTax += $total;
                    @endphp

                    <tr>
                        <td class="text-center">{{ $hsn }}</td>
                        <td class="text-right">{{ number_format($taxable, 2) }}</td>

                        <td class="text-center">{{ $cgstRate }}%</td>
                        <td class="text-right">{{ number_format($cgstAmount, 2) }}</td>

                        <td class="text-center">{{ $sgstRate }}%</td>
                        <td class="text-right">{{ number_format($sgstAmount, 2) }}</td>

                        <td class="text-right">{{ number_format($total, 2) }}</td>
                    </tr>
                @endforeach

                {{-- TOTAL ROW --}}
                <tr>
                    <td class="text-right"><b>Total</b></td>
                    <td class="text-right"><b>{{ number_format($totalTaxable, 2) }}</b></td>

                    <td></td>
                    <td class="text-right"><b>{{ number_format($totalCgst, 2) }}</b></td>

                    <td></td>
                    <td class="text-right"><b>{{ number_format($totalSgst, 2) }}</b></td>

                    <td class="text-right"><b>{{ number_format($totalTax, 2) }}</b></td>
                </tr>
            </tbody>
        </table>
        <!-- FOOTER -->
        {{-- TAX AMOUNT IN WORDS --}}
        <table style="width:100%; border:1px solid #000; border-bottom:none; border-collapse:collapse; font-size:12px;">
            <tr>
                <td style="padding:5px;">
                    <b>Tax Amount (in words)</b> :
                    <b>INR {{ $totalAmountInWords }}</b>
                </td>
            </tr>
        </table>

        {{-- MAIN BOX --}}
        <table style="width:100%; border:1px solid #000; border-collapse:collapse; font-size:12px;">
            <tr>

                {{-- LEFT SIDE --}}
                <td style="width:50%; vertical-align:top; padding:6px; border-right:1px solid #000;">

                    {{-- PAN BOX --}}
                    <table style="width:100%; border:1px solid #000; border-collapse:collapse;">
                        <tr class="no-border">
                            <td style="padding:4px; width:40%;" class="no-border"><b>Company's PAN</b></td>
                            <td style="padding:4px;" class="no-border">: {{ $company_settings->pan ?? 'AAHFG6734E' }}
                            </td>
                        </tr>
                    </table>

                    <br>

                    {{-- DECLARATION --}}
                    <b>Declaration</b><br>
                    <span style="font-size:11px; line-height:1.4;">
                        We declare that this invoice shows the actual price of the goods described and that all
                        particulars are true and correct.
                    </span>

                </td>

                {{-- RIGHT SIDE --}}
                <td style="width:50%; vertical-align:top; padding:8px 5px;" class="no-border">

                    <b>Company's Bank Details</b><br><br>

                    <table style="width:100%; font-size:12px;" class="no-border">
                        <tr class="no-border">
                            <td style="width:40%; vertical-align:top;">A/c Holder's Name</td>
                            <td style="vertical-align:top;">: <b>{{ $company_settings->name }}</b></td>
                        </tr>
                        <tr class="no-border">
                            <td style="vertical-align:top;">Bank Name</td>
                            <td style="vertical-align:top;">: <b>{{ $company_settings->bank_name }}</b></td>
                        </tr>
                        <tr class="no-border">
                            <td style="vertical-align:top;">A/c No.</td>
                            <td style="vertical-align:top;">: {{ $company_settings->ac_number }}</td>
                        </tr>
                        <tr class="no-border">
                            <td style="vertical-align:top;">Branch & IFS Code</td>
                            <td style="vertical-align:top;">: {{ $company_settings->branch }} &
                                {{ $company_settings->ifsc_code }}</td>
                        </tr>
                    </table>

                    {{-- SIGNATURE --}}
                    <div style="margin-top:20px;" class="no-border">
                        <div style="text-align:right; font-size:12px;">
                            <b>for {{ $company_settings->name }}</b>
                            <br><br><br>
                            Authorised Signatory
                        </div>
                    </div>

                </td>

            </tr>
        </table>

        {{-- FOOTER --}}
        <div style="border:1px solid #000; border-top:none; text-align:center; padding:5px; font-size:11px;">
            SUBJECT TO RAIPUR JURISDICTION <br>
            This is a Computer Generated Retail Sales Order
        </div>
    </div>

</body>

</html>
