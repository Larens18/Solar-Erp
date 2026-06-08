<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Dispatch #{{ $dispatch->dispatch_no }}</title>
    <style>
        * {
            font-family: DejaVu Sans, sans-serif;
        }

        body {
            font-size: 12px;
            color: #222;
        }

        h2 {
            margin: 0 0 2px;
        }

        .muted {
            color: #666;
        }

        .meta {
            width: 100%;
            margin: 10px 0 14px;
            border-collapse: collapse;
        }

        .meta td {
            padding: 3px 6px;
            vertical-align: top;
        }

        .meta .lbl {
            color: #666;
            width: 110px;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        table.items th,
        table.items td {
            border: 1px solid #999;
            padding: 6px 8px;
        }

        table.items th {
            background: #f0f0f0;
            text-align: left;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .title-bar {
            border-bottom: 2px solid #333;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }

        .badge {
            padding: 2px 6px;
            border: 1px solid #999;
            border-radius: 3px;
            font-size: 11px;
        }
    </style>
</head>

<body>
    @php $eng = $dispatch->engagement; @endphp

    <div class="title-bar">
        <h2>Dispatch Challan #{{ $dispatch->dispatch_number }}</h2>
        <span class="muted">Status: <span class="badge">{{ $dispatch->status }}</span></span>
    </div>

    <table class="meta">
        <tr>
            <td class="lbl">Dispatch</td>
            <td><strong>{{ $dispatch->dispatch_number ?? '—' }}</strong></td>
            <td class="lbl">Dispatch Date</td>
            <td>{{ $dispatch->dispatch_date }}</td>
        </tr>
        <tr>
            <td class="lbl">Dealer</td>
            <td>{{ $dispatch->bom->salesOrder->dealer->name ?? '—' }}</td>
            <td class="lbl">Dealer Mobile No.</td>
            <td>{{ $dispatch->bom->salesOrder->dealer->mobile ?? '—' }}</td>
        </tr>
        <tr>
            <td class="lbl">Created By</td>
            <td>{{ optional($dispatch->user)->first_name }} {{ optional($dispatch->user)->last_name }}</td>
            <td class="lbl">Dispatched By</td>
               <td>{{ optional($dispatch->dispatchedby)->first_name }} {{ optional($dispatch->dispatchedby)->last_name }}</td>
        </tr>
        <tr>
            <td class="lbl">Vehicle Number</td>
            <td><strong>{{ $dispatch->vehicle_number ?? '—' }}</strong></td>
            <td class="lbl">Driver Phone</td>
            <td>{{ $dispatch->driver_phone }}</td>
        </tr>
        @if ($dispatch->remark)
            <tr>
                <td class="lbl">Remark</td>
                <td colspan="3">{{ $dispatch->remark }}</td>
            </tr>
        @endif
    </table>


    <table class="items">
        <thead>
            <tr>
                <th class="center" style="width:6%;">#</th>
                <th>Item</th>
                <th class="right" style="width:14%;">Quantity</th>
                <th style="width:28%;">Remark</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dispatch->items as $i => $r)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $r['item_name'] }}</td>
                    <td class="right">{{ $r['dispatch_qty'] }}</td>
                    <td>{{ $r['remark'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="center">No items.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="muted" style="margin-top:14px;">
        Items are merged across kits — one row per item with the total dispatched quantity.
    </p>
</body>

</html>
