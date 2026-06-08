<div class="dropdown">
    <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
        <li>
            <a class="dropdown-item" href="{{ route('item_kit_price_master.show', $id) }}">
                <i class="bi bi-eye text-info me-2"></i> View
            </a>
        </li>

        @if ($total_usage == 0)
            <li>
                <a class="dropdown-item" href="{{ route('item_kit_price_master.edit', $id) }}">
                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                </a>
            </li>
            {{-- Note: Permanent delete form is currently not active in original blade, but let's keep edit condition safe --}}
        @elseif ($deleted_at == null)
            <li>
                <a class="dropdown-item" href="{{ route('item_kit_price_master.edit', $id) }}">
                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                </a>
            </li>
        @endif
    </ul>
</div>
