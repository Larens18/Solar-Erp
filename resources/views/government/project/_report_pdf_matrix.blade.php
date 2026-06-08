<table>
    <thead>
        @if (!empty($matrix['has_grouped_columns']))
            <tr>
                <th rowspan="2" style="text-align:left; vertical-align:middle;">{{ $matrix['row_label'] }}</th>
                @foreach ($matrix['column_groups'] as $i => $g)
                    @php $tone = $i % 2 === 0 ? '#EEF4FF' : '#F4ECFF'; @endphp
                    <th colspan="{{ $g['span'] }}" style="background:{{ $tone }};">
                        <strong>{{ $g['label'] }}</strong>
                        @if (!empty($g['sub']))<br><span class="sub">{{ $g['sub'] }}</span>@endif
                    </th>
                @endforeach
            </tr>
            <tr>
                @foreach ($matrix['columns'] as $c)
                    <th>{{ $c['label'] }}</th>
                @endforeach
            </tr>
        @else
            <tr>
                <th style="text-align:left;">{{ $matrix['row_label'] }}</th>
                @foreach ($matrix['columns'] as $c)
                    <th>{{ $c['label'] }}</th>
                @endforeach
            </tr>
        @endif
    </thead>
    <tbody>
        @forelse ($matrix['rows'] as $row)
            <tr>
                <td class="row-label">
                    {{ $row['label'] }}
                    @if (!empty($row['sub']))<span class="sub">{{ $row['sub'] }}</span>@endif
                </td>
                @foreach ($row['cells'] as $cell)
                    @php $bg = $cell['bg'] ?? '#FFFFFF'; $fg = $cell['fg'] ?? '#212529'; @endphp
                    <td class="cell" style="background-color: {{ $bg }}; color: {{ $fg }};">{{ $cell['value'] }}</td>
                @endforeach
            </tr>
        @empty
            <tr><td colspan="{{ count($matrix['columns']) + 1 }}" class="muted" style="text-align:center;">No data.</td></tr>
        @endforelse
    </tbody>
</table>
