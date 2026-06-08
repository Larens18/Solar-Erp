<div class="dropdown text-center">
    <a class="icon" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
        @can('Payment-View')
        <li>
            <a class="dropdown-item"
                href="{{ route('dealer.sales-payment.show', $payment->id) }}">
                <i class="bi bi-eye text-info"></i> View
            </a>
        </li>
        <li>
            <a class="dropdown-item" target="_blank"
                href="{{ route('dealer.sales-payment.pdf', $payment->id) }}">
                <i class="bi bi-file-pdf text-success"></i> Print PDF
            </a>
        </li>
        @endcan

        @if ($isLatest)
            @can('Payment-Edit')
            <li>
                <a class="dropdown-item"
                    href="{{ route('dealer.sales-payment.edit', $payment->id) }}">
                    <i class="bi bi-pencil-square text-primary"></i> Edit
                </a>
            </li>
            @endcan
        @endif

        <li>
            <hr class="dropdown-divider">
        </li>

        @if ($isLatest)
            @can('Payment-Delete')
            <li>
                <form
                    action="{{ route('dealer.sales-payment.destroy', $payment->id) }}"
                    method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                        class="dropdown-item text-danger inactive-button">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            </li>
            @endcan
        @endif
    </ul>
</div>
