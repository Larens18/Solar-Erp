<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $report['title'] }}</title>
    <style>
        @page { margin: 18mm 12mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h1 { font-size: 16px; margin: 0 0 4px; color: #0d6efd; }
        h2 { font-size: 12px; margin: 16px 0 4px; color: #0d6efd; page-break-after: avoid; }
        .muted { color: #6c757d; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; page-break-inside: avoid; }
        th, td { border: 1px solid #dee2e6; padding: 5px 6px; }
        th { background: #e9ecef; font-weight: bold; text-align: center; }
        td.row-label { font-weight: bold; background: #f8f9fa; }
        td.row-label .sub { display: block; color: #6c757d; font-size: 9px; font-weight: normal; }
        td.cell { text-align: center; font-weight: bold; }
        .legend { margin-top: 6px; font-size: 9px; color: #6c757d; }
        .section-sub { font-size: 9px; color: #6c757d; margin-top: -2px; }
        .footer { margin-top: 14px; font-size: 8px; color: #6c757d; text-align: right; }
    </style>
</head>
<body>
    <h1>{{ $report['title'] }}</h1>
    <div class="muted">{{ $report['subtitle'] }}</div>
    @if (!empty($report['legend']))
        <div class="legend">{{ $report['legend'] }}</div>
    @endif

    @include('government.project._report_pdf_matrix', ['matrix' => $report])

    <div class="footer">Generated {{ now()->format('d M Y, h:i A') }}</div>
</body>
</html>
