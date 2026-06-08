<div class="dropdown text-center">
    <button class="shadow-none btn btn-light btn-sm border" type="button" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </button>
    <ul class="border-0 shadow dropdown-menu dropdown-menu-end">
        @can('Retail-Enquiry-View')
            <li>
                <a class="dropdown-item" href="{{ route('retail.enquiry.show', $id) }}">
                    <i class="bi bi-eye text-info me-2"></i> View
                </a>
            </li>
        @endcan


        @if ($status == 'New')
            @can('Retail-Enquiry-Edit')
                <li>
                    <a class="dropdown-item" href="{{ route('retail.enquiry.edit', $id) }}">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                    </a>
                </li>
            @endcan


            @can('Retail-Enquiry-Lost')
                <li>

                    <button type="button" class="dropdown-item text-danger open-close-modal" data-id="{{ $id }}">

                        <i class="bi bi-trash me-2"></i>

                        Lost

                    </button>

                </li>
            @endcan

            @can('Retail-Enquiry-Create-Quotation')
                <li>
                    <a class="dropdown-item text-success" href="{{ route('retail.quotation.create', $id) }}">
                        <i class="bi bi-file-earmark-plus me-2"></i> Create Quotation
                    </a>
                </li>
            @endcan
        @endif

        @can('Retail-Enquiry-Follow-up')
            <li>
                <a href="{{ route('retail.enquiry.follow_up', $id) }}" class="dropdown-item text-info">
                    <i class="bi bi-telephone-forward me-2"></i> Follow Up
                </a>
            </li>
        @endcan
    </ul>
</div>
