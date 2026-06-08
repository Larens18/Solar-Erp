<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Govt Dispatch #{{ $dispatch->dispatch_no }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h2 { margin: 0 0 4px; }
        .muted { color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
        th { background: #f0f0f0; }
        .meta td { border: none; padding: 2px 4px; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h2>Dispatch Challan #{{ $dispatch->dispatch_no }}</h2>
    <div class="muted">Status: {{ $dispatch->status }} &middot; Date: {{ optional($dispatch->dispatched_at)->format('d-M-Y') }}</div>

    <table class="meta" style="margin-top:10px;">
        <tr>
            <td><strong>Site:</strong> {{ optional($dispatch->site)->name }}</td>
            <td><strong>District:</strong> {{ optional(optional($dispatch->site)->district)->name }},
                {{ optional(optional(optional($dispatch->site)->district)->state)->name }}</td>
        </tr>
        <tr>
            <td><strong>Site Code:</strong> {{ optional($dispatch->site)->site_code ?: '—' }}</td>
            <td><strong>Created by:</strong>
                {{ optional($dispatch->creator) ? trim(($dispatch->creator->first_name ?? '').' '.($dispatch->creator->last_name ?? '')) : '—' }}</td>
        </tr>
    </table>

    @if (!empty($schema))
        <table class="meta" style="margin-top:6px;">
            @foreach ($schema as $f)
                @php $val = data_get($dispatch->data, $f['key'] ?? ''); @endphp
                <tr><td><strong>{{ $f['label'] ?? ($f['key'] ?? '') }}:</strong>
                    {{ is_array($val) ? implode(', ', $val) : ($val ?: '—') }}</td></tr>
            @endforeach
        </table>
    @endif

    <table>
        <thead>
            <tr><th style="width:40px;">#</th><th>Item</th><th class="right" style="width:90px;">Qty</th><th>Remark</th></tr>
        </thead>
        <tbody>
            @forelse ($rows as $i => $r)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $r['label'] }}</td>
                    <td class="right">{{ $r['qty'] }}</td>
                    <td>{{ $r['remark'] }}</td>
                </tr>
            @empty
                <tr><td colspan="4">No items.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if ($dispatch->notes)
        <p style="margin-top:10px;"><strong>Notes:</strong> {{ $dispatch->notes }}</p>
    @endif
</body>
</html>
