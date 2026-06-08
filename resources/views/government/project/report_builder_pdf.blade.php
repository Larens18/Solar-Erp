<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $report['title'] }}</title>
    <style>
        @page { margin: 14mm 10mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #222; }
        h1 { font-size: 15px; margin: 0 0 4px; color: #0d6efd; }
        .muted { color: #6c757d; font-size: 8px; }
        .legend { margin-top: 4px; font-size: 8px; color: #6c757d; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #dee2e6; padding: 3px 5px; }
        th { background: #e9ecef; font-weight: bold; text-align: center; }
        td.rl { font-weight: bold; background: #f8f9fa; text-align: left; }
        td.cell { text-align: center; font-weight: bold; }
        tr.total td { font-weight: bold; }
        .footer { margin-top: 12px; font-size: 8px; color: #6c757d; text-align: right; }
    </style>
</head>
<body>
    <h1>{{ $report['title'] }}</h1>
    <div class="muted">{{ $report['subtitle'] }}</div>
    @if (!empty($report['legend']))
        <div class="legend">{{ $report['legend'] }}</div>
    @endif

    @php
        $rowDims  = $report['row_dims'] ?? [];
        $headerRows = $report['header_rows'] ?? [];
        $headerH  = max(1, (int) ($report['header_height'] ?? 1));
        $R        = count($rowDims);
    @endphp

    <table>
        <thead>
            @if (empty($headerRows))
                <tr>
                    @foreach ($rowDims as $label)
                        <th>{{ $label }}</th>
                    @endforeach
                </tr>
            @else
                @foreach ($headerRows as $ri => $cells)
                    <tr>
                        @if ($ri === 0)
                            @foreach ($rowDims as $label)
                                <th rowspan="{{ $headerH }}">{{ $label }}</th>
                            @endforeach
                        @endif
                        @foreach ($cells as $c)
                            <th colspan="{{ $c['colspan'] ?? 1 }}" rowspan="{{ $c['rowspan'] ?? 1 }}"
                                style="{{ !empty($c['is_total']) ? 'background:#dde3ea;' : '' }}">{{ $c['label'] }}</th>
                        @endforeach
                    </tr>
                @endforeach
            @endif
        </thead>
        <tbody>
            @forelse ($report['rows'] as $row)
                <tr class="{{ !empty($row['is_total']) ? 'total' : '' }}">
                    @foreach ($row['row_cells'] as $cell)
                        <td class="rl" style="background:{{ $cell['bg'] ?? '#f8f9fa' }};color:{{ $cell['fg'] ?? '#212529' }};">{{ $cell['value'] }}</td>
                    @endforeach
                    @foreach ($row['cells'] as $cell)
                        <td class="cell" style="background:{{ $cell['bg'] ?? '#fff' }};color:{{ $cell['fg'] ?? '#212529' }};">{{ $cell['value'] }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ max(1, $R + (int)($report['leaf_count'] ?? 0)) }}" class="muted" style="text-align:center;">No data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Generated {{ now()->format('d M Y, h:i A') }}</div>
</body>
</html>
