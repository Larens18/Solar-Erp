<table class="table table-bordered table-hover mb-0">

    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Type</th>
            <th>Item / Kit</th>
            <th>HSN</th>
            <th>Qty</th>
            <th>Unit</th>
            <th>Rate</th>
            <th>Taxable</th>
            <th>GST %</th>
            <th>Total</th>
            <th>Remarks</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>

                <td>
                    <span
                        class="badge bg-success bg-opacity-10 text-success border border-secondary rounded-pill">{{ ucfirst($item->type) }}</span>
                </td>

                <td>
                    <b>{{ $item->item_name ?? ($item->kit_name ?? '-') }}</b>
                    <br>
                    <small class="text-muted">
                        {{ $item->category_capacity }}
                    </small>
                </td>

                <td>{{ $item->hsn_code ?? '-' }}</td>
                <td>{{ $item->qty }}</td>
                <td>{{ $item->unit }}</td>

                <td>{{ number_format($item->quote_price, 2) }}</td>
                <td>{{ number_format($item->sub_total, 2) }}</td>
                <td>{{ $item->gst_percent }}%</td>

                <td class="fw-bold text-primary">
                    {{ number_format($item->total_amount, 2) }}
                </td>

                <td>{{ $item->remarks_item }}</td>
            </tr>
        @endforeach
    </tbody>

</table>
