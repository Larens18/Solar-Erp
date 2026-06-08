<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dispatch #{{ $dispatch->dispatch_no }}</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 12px; color: #222; }
        h2 { margin: 0 0 2px; }
        .muted { color: #666; }
        .meta { width: 100%; margin: 10px 0 14px; border-collapse: collapse; }
        .meta td { padding: 3px 6px; vertical-align: top; }
        .meta .lbl { color: #666; width: 110px; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.items th, table.items td { border: 1px solid #999; padding: 6px 8px; }
        table.items th { background: #f0f0f0; text-align: left; }
        .right { text-align: right; }
        .center { text-align: center; }
        .title-bar { border-bottom: 2px solid #333; padding-bottom: 6px; margin-bottom: 8px; }
        .badge { padding: 2px 6px; border: 1px solid #999; border-radius: 3px; font-size: 11px; }
    </style>
</head>
<body>
    @php $eng = $dispatch->engagement; @endphp

    <div class="title-bar">
        <h2>Dispatch Challan #{{ $dispatch->dispatch_no }}</h2>
        <span class="muted">Status: <span class="badge">{{ $dispatch->status }}</span></span>
    </div>

    <table class="meta">
        <tr>
            <td class="lbl">Project</td><td><strong>{{ optional($eng)->name ?? '—' }}</strong></td>
            <td class="lbl">Dispatch Date</td><td>{{ optional($dispatch->dispatched_at)->format('d-M-Y') ?? '—' }}</td>
        </tr>
        <tr>
            <td class="lbl">Customer</td><td>{{ optional(optional($eng)->contact)->full_name ?? '—' }}</td>
            <td class="lbl">Dispatch Task</td><td>{{ optional(optional($dispatch->task)->taskMaster)->name ?? '—' }}</td>
        </tr>
        <tr>
            <td class="lbl">Created By</td>
            <td>{{ optional($dispatch->creator)->first_name }} {{ optional($dispatch->creator)->last_name }}</td>
            <td class="lbl">Approved By</td>
            <td>{{ optional($dispatch->approver)->first_name }} {{ optional($dispatch->approver)->last_name }}
                {{ $dispatch->approved_at ? '(' . $dispatch->approved_at->format('d-M-Y') . ')' : '' }}</td>
        </tr>
        @if ($dispatch->notes)
            <tr><td class="lbl">Notes</td><td colspan="3">{{ $dispatch->notes }}</td></tr>
        @endif
    </table>

    @if (!empty($schema) && !empty($dispatch->data))
        <table class="meta">
            @foreach ($schema as $f)
                @php $k = $f['key'] ?? null; @endphp
                @if ($k && isset($dispatch->data[$k]) && $dispatch->data[$k] !== '' && $dispatch->data[$k] !== null)
                    <tr>
                        <td class="lbl">{{ $f['label'] ?? $k }}</td>
                        <td colspan="3">
                            {{ is_array($dispatch->data[$k]) ? implode(', ', $dispatch->data[$k]) : $dispatch->data[$k] }}
                        </td>
                    </tr>
                @endif
            @endforeach
        </table>
    @endif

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
            @forelse ($rows as $i => $r)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $r['label'] }}</td>
                    <td class="right">{{ $r['qty'] }}</td>
                    <td>{{ $r['remark'] }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="center">No items.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="muted" style="margin-top:14px;">
        Items are merged across kits — one row per item with the total dispatched quantity.
    </p>
</body>
</html>
