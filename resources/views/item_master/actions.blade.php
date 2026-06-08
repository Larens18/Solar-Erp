<div class="dropdown">
    <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
        @can('ItemMaster-View')
        <li>
            <a class="dropdown-item" href="{{ route('item-master.show', $id) }}">
                <i class="bi bi-eye text-info me-2"></i> View
            </a>
        </li>
        @endcan

        {{-- @can('ItemMaster-Change-Price')
        <li>
            <a class="dropdown-item change-price-btn" href="javascript:void(0)" 
               data-id="{{ $id }}"
               data-purchase="{{ $purchase_price }}"
               data-margin="{{ $margin_percentage }}"
               data-selling="{{ $selling_price }}"
               data-remarks="{{ $remarks }}">
                <i class="bi bi-currency-rupee text-success me-2"></i> Change Price
            </a>
        </li>
        @endcan --}}
        @php
            $totalUsage = $total_kit_items_count + $total_enquiry_items_count + $total_quotation_items_count;
            $activeUsage = $kit_items_count + $enquiry_items_count + $quotation_items_count;
        @endphp

        @if ($deleted_at == null)
            {{-- Used + Active -> Edit + Inactivate --}}
            @can('ItemMaster-Edit')
            <li>
                <a class="dropdown-item" href="{{ route('item-master.edit', $id) }}">
                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                </a>
            </li>
            @endcan

             @can('ItemMaster-Change-Price')
        <li>
            <a class="dropdown-item change-price-btn" href="javascript:void(0)" 
               data-id="{{ $id }}"
               data-purchase="{{ $purchase_price }}"
               data-margin="{{ $margin_percentage }}"
               data-selling="{{ $selling_price }}"
               data-remarks="{{ $remarks }}">
                <i class="bi bi-currency-rupee text-success me-2"></i> Change Price
            </a>
        </li>
        @endcan

            @can('ItemMaster-Inactive')
            <li>
                <form action="{{ route('item-master.destroy', $id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="button" class="dropdown-item text-danger inactive-button" data-active-usage="{{ $activeUsage }}">
                        <i class="bi bi-slash-circle me-2"></i> Inactive
                    </button>
                </form>
            </li>
            @endcan

            {{-- Never used -> Edit + Permanent Delete --}}
            @if ($totalUsage == 0)
                <li><hr class="dropdown-divider"></li>
                @can('ItemMaster-Delete')
                <li>
                    <form action="{{ route('item-master.force-delete', $id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="button" class="dropdown-item text-danger delete-permanent-button">
                            <i class="bi bi-trash3-fill me-2"></i> Delete
                        </button>
                    </form>
                </li>
                @endcan
            @endif
        @else
            {{-- Used + Inactive -> Activate only --}}
            @can('ItemMaster-Active')
            <li>
                <form action="{{ route('item-master.restore', $id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="button" class="dropdown-item text-success activate-button">
                        <i class="bi bi-arrow-counterclockwise me-2"></i> Active
                    </button>
                </form>
            </li>
            @endcan
        @endif
    </ul>
</div>
