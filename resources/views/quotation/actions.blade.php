<div class="text-center dropdown">
    <button class="border btn btn-sm btn-light shadow-none" type="button" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </button>
    <ul class="shadow border-0 dropdown-menu dropdown-menu-end">

        @can('Quotation-View')
            <li>
                <a class="dropdown-item d-flex align-items-center" href="{{ route('quotation.show', $id) }}">
                    <i class="bi bi-eye me-2 text-primary"></i> View
                </a>
            </li>
        @endcan


        @if ($status == 'Pending' || $status == 'Revised')
            @can('Quotation-Edit')
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="{{ route('quotation.edit', $id) }}">
                        <i class="bi bi-pencil me-2 text-warning"></i> Edit
                    </a>
                </li>
            @endcan

            @can('Quotation-Revise')
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="{{ route('quotation.revise', $id) }}">
                        <i class="bi bi-arrow-repeat me-2 text-info"></i> Revise
                    </a>
                </li>
            @endcan
        @endif


        @can('Quotation-Pdf')
            <li>
                <a class="dropdown-item d-flex align-items-center whatsappQuotationBtn" href="#"
                    data-id="{{ $id }}">

                    <i class="bi bi-whatsapp me-2 text-success"></i>
                    Send WhatsApp
                </a>
            </li>
        @endcan
        @can('Quotation-Pdf')
            <li>
                <a class="dropdown-item d-flex align-items-center" target="_blank" href="{{ route('quotation.pdf', $id) }}">
                    <i class="bi bi-file-earmark-pdf me-2 text-danger"></i> PDF Download
                </a>
            </li>
        @endcan


        @if ($status == 'Pending' || $status == 'Revised')
            @can('Quotation-Follow-up')
                <li>
                    <a href="{{ route('quotation.follow_up', $id) }}" class="dropdown-item text-info">
                        <i class="bi bi-telephone-forward me-2"></i> Follow Up
                    </a>
                </li>
            @endcan

            @can('Quotation-Convert-Sales-Order')
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <a href="{{ route('sales-order.quotation.create', $id) }}"
                        class="dropdown-item d-flex align-items-center text-success">
                        <i class="bi bi-check-circle me-2"></i> Convert to Sales Order
                    </a>
                </li>
            @endcan

            @can('Quotation-Rejected')
                <li>
                    <a href="javascript:void(0)"
                        class="dropdown-item d-flex align-items-center text-danger new-rejected-button"
                        data-url="{{ route('quotation.convert', $id) }}">
                        <i class="bi bi-x-circle me-2"></i> Rejected
                    </a>
                </li>
            @endcan
        @endif
    </ul>
</div>
