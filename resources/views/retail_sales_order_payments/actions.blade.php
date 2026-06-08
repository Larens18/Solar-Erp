<div class="text-center dropdown">
    <button class="border btn btn-sm btn-light" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </button>

    <ul class="shadow-sm dropdown-menu dropdown-menu-end">
        @can('Retail-SalesOrder-Payment-View')
            <li>
                <a class="dropdown-item d-flex align-items-center"
                    href="{{ route('retail.sales-payment.show', $payment->id) }}">
                    <i class="bi bi-eye me-2 text-primary"></i> View
                </a>
            </li>
        @endcan

        @can('Retail-SalesOrder-Payment-Pdf')
            <li>
                <a class="dropdown-item d-flex align-items-center" target="_blank"
                    href="{{ route('retail.sales-payment.pdf', $payment->id) }}">
                    <i class="bi bi-file-earmark-pdf me-2 text-danger"></i> PDF
                </a>
            </li>
        @endcan

        @if ($isLatest)
            @can('Retail-SalesOrder-Payment-Edit')
                <li>
                    <a class="dropdown-item d-flex align-items-center"
                        href="{{ route('retail.sales-payment.edit', $payment->id) }}">
                        <i class="bi bi-pencil me-2 text-warning"></i> Edit
                    </a>
                </li>
            @endcan
        @endif

        @if ($isLatest)
            @can('Retail-SalesOrder-Payment-Delete')
                <li>
                    <form action="{{ route('retail.sales-payment.destroy', $payment->id) }}" method="POST"
                        class="d-inline">
                        @csrf @method('DELETE')
                        <button type="button" class="dropdown-item text-danger delete-button">
                            <i class="bi bi-trash3-fill me-2"></i> Delete
                        </button>
                    </form>
                </li>
            @endcan
        @endif
    </ul>
</div>
