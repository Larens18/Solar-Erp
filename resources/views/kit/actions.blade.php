<div class="dropdown">
    <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
        <li>
            <a class="dropdown-item" href="{{ route('kit-master.show', $id) }}">
                <i class="bi bi-eye text-info me-2"></i> View
            </a>
        </li>
        {{-- <li>
            <a class="dropdown-item change-kit-price-btn" href="javascript:void(0)" 
               data-id="{{ $id }}"
               data-purchase="{{ $purchase_price }}"
               data-selling="{{ $selling_price }}"
               data-kit="{{ $kit_price }}"
               data-remark="{{ $remark }}">
                <i class="bi bi-currency-rupee text-success me-2"></i> Change Price
            </a>
        </li> --}}
        @php
            $totalUsage = $total_enquiry_count + $total_quotation_count;
            $activeUsage = $enquiry_items_count + $quotation_items_count;
        @endphp

        @if ($deleted_at == null)
            {{-- Used + Active → Edit + Inactivate --}}
            <li>
                <a class="dropdown-item" href="{{ route('kit-master.edit', $id) }}">
                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                </a>
            </li>

             <li>
            <a class="dropdown-item change-kit-price-btn" href="javascript:void(0)" 
               data-id="{{ $id }}"
               data-purchase="{{ $purchase_price }}"
               data-selling="{{ $selling_price }}"
               data-kit="{{ $kit_price }}"
               data-remark="{{ $remark }}">
                <i class="bi bi-currency-rupee text-success me-2"></i> Change Price
            </a>
        </li>
            <li>
                <form action="{{ route('kit-master.destroy', $id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="button" class="dropdown-item text-danger inactive-button" data-active-usage="{{ $activeUsage }}">
                        <i class="bi bi-slash-circle me-2"></i> Inactive
                    </button>
                </form>
            </li>

            {{-- Never used → Edit + Permanent Delete --}}
            @if ($totalUsage == 0)
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('kit-master.force-delete', $id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="button" class="dropdown-item text-danger delete-permanent-button">
                            <i class="bi bi-trash3-fill me-2"></i> Delete
                        </button>
                    </form>
                </li>
            @endif
        @else
            {{-- Used + Inactive → Activate only --}}
            <li>
                <form action="{{ route('kit-master.restore', $id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="button" class="dropdown-item text-success activate-button">
                        <i class="bi bi-arrow-counterclockwise me-2"></i> Active
                    </button>
                </form>
            </li>
        @endif
    </ul>
</div>
