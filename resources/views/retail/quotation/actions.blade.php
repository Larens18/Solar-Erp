<div class="text-center dropdown">
    <button class="border btn btn-sm btn-light shadow-none" type="button" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </button>
    <ul class="shadow border-0 dropdown-menu dropdown-menu-end">

        @can('Retail-Quotation-View')
            <li>
                <a class="dropdown-item d-flex align-items-center" href="{{ route('retail.quotation.show', $id) }}">
                    <i class="bi bi-eye me-2 text-primary"></i> View
                </a>
            </li>
        @endcan


        @if ($status == 'Pending' || $status == 'Revised')
            @can('Retail-Quotation-Edit')
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="{{ route('retail.quotation.edit', $id) }}">
                        <i class="bi bi-pencil me-2 text-warning"></i> Edit
                    </a>
                </li>
            @endcan

            @can('Retail-Quotation-Revise')
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="{{ route('retail.quotation.revise', $id) }}">
                        <i class="bi bi-arrow-repeat me-2 text-info"></i> Revise
                    </a>
                </li>
            @endcan
        @endif


        @can('Retail-Quotation-Pdf')
            <li>
                <a class="dropdown-item d-flex align-items-center" target="_blank"
                    href="{{ route('retail.quotation.pdf', $id) }}">
                    <i class="bi bi-file-earmark-pdf me-2 text-danger"></i> PDF Download
                </a>
            </li>
        @endcan


        @if ($status == 'Pending' || $status == 'Revised')
            @can('Retail-Quotation-Follow-up')
                <li>
                    <a href="{{ route('retail.quotation.follow_up', $id) }}" class="dropdown-item text-info">
                        <i class="bi bi-telephone-forward me-2"></i> Follow Up
                    </a>
                </li>
            @endcan

            @can('Retail-Quotation-Convert-Sales-Order')
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <a href="{{ route('retail.sales-order.quotation.create', $id) }}"
                        class="dropdown-item d-flex align-items-center text-success">
                        <i class="bi bi-check-circle me-2"></i> Convert to Sales Order
                    </a>
                </li>
            @endcan

            @can('Retail-Quotation-Rejected')
                <li>
                    <a href="javascript:void(0)"
                        class="dropdown-item d-flex align-items-center text-danger new-rejected-button"
                        data-url="{{ route('retail.quotation.convert', $id) }}">
                        <i class="bi bi-x-circle me-2"></i> Rejected
                    </a>
                </li>
            @endcan
        @endif
    </ul>
</div>
