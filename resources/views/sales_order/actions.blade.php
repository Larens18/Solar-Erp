<div class="text-center dropdown">
    <button class="border btn btn-sm btn-light" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </button>

    <ul class="shadow-sm dropdown-menu dropdown-menu-end">
        @can('Sales-Order-View')
            <li>
                <a class="dropdown-item d-flex align-items-center" href="{{ route('sales-order.show', $sales->id) }}">
                    <i class="bi bi-eye me-2 text-primary"></i> View
                </a>
            </li>
        @endcan

        @can('Dealer-BOM-Create')
            @if ($sales->status == 'Ready For Dispatch')
                <li>
                    <a class="dropdown-item d-flex align-items-center"
                        href="{{ route('dealer.bom.create', ['sales_order_id' => $sales->id]) }}">
                        <i class="bi bi-boxes me-2 text-success"></i> Create BOM
                    </a>
                </li>
            @endif
        @endcan

        @if ($sales->status == 'Ready For Dispatch')
            @can('Sales-Order-Change-Status')
                <li>
                    <a href="javascript:void(0)"
                        class="dropdown-item d-flex align-items-center text-primary change-status-btn"
                        data-id="{{ $sales->id }}" data-bs-toggle="modal" data-bs-target="#changeStatusModal">
                        <i class="bi bi-pencil-square me-2 text-primary"></i> Change Status
                    </a>
                </li>
            @endcan
        @endif
        @can('Sales-Order-Pdf')
            <li>
                <a class="dropdown-item d-flex align-items-center whatsappQuotationBtn" href="#"
                    data-id="{{ $sales->id }}">

                    <i class="bi bi-whatsapp me-2 text-success"></i>
                    Send WhatsApp
                </a>
            </li>
            @endcan
            @can('Sales-Order-Pdf')
                <li>
                    <a class="dropdown-item d-flex align-items-center" target="_blank"
                        href="{{ route('sales-order.pdf', $sales->id) }}">
                        <i class="bi bi-file-earmark-pdf me-2 text-danger"></i> PDF
                    </a>
                </li>
            @endcan


            @if ($sales->status == 'Pending')
                @can('Sales-Order-Edit')
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="{{ route('sales-order.edit', $sales->id) }}">
                            <i class="bi bi-pencil me-2 text-warning"></i> Edit
                        </a>
                    </li>
                @endcan


                @can('Sales-Order-Delete')
                    <li>
                        <form action="{{ route('sales-order.destroy', $sales->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="button" class="dropdown-item text-danger delete-button">
                                <i class="bi bi-trash3-fill me-2"></i> Delete
                            </button>
                        </form>
                    </li>
                @endcan

                @can('Sales-Order-Approved')
                    <li>
                        <a class="dropdown-item d-flex align-items-center"
                            href="{{ route('sales-order.approved', $sales->id) }}">
                            <i class="bi bi-arrow-repeat me-2 text-info"></i>
                            Approved
                        </a>
                    </li>
                @endcan
            @endif
            @if ($sales->status != 'Pending' && $sales->status != 'Ready For Dispatch' && $sales->status != 'Completed')
                @can('Sales-Order-Dispatch')
                    <li>
                        <a href="javascript:void(0)" class="dropdown-item text-info ready-dispatch-btn"
                            data-id="{{ $sales->id }}" data-bs-toggle="modal" data-bs-target="#dispatchModal">
                            <i class="bi bi-telephone-forward me-2"></i>
                            Ready For Dispatch
                        </a>
                    </li>
                @endcan

                <li>
                    <hr class="dropdown-divider">
                </li>
                {{-- <li>
                <a href="javascript:void(0)"
                    class="dropdown-item d-flex align-items-center text-danger new-rejected-button"
                    data-url="{{ route('quotation.convert', $sales->id) }}">
                    <i class="bi bi-check-circle me-2"></i> Cancelled
                </a>
            </li> --}}
            @endif
        </ul>
    </div>
