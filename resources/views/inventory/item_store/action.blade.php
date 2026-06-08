<td class="text-center">
    <div class="dropdown">
        <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-three-dots-vertical"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
            {{-- View --}}
            {{-- <li>
                <a class="dropdown-item" href="{{ route('item-store.show', $row->id) }}">
                    <i class="bi bi-eye text-primary me-2"></i> View
                </a>
            </li> --}}

            <li>
                <a class="dropdown-item" href="{{ route('item-store.edit', $row->id) }}">
                    <i class="bi bi-pencil-square text-primary me-2"></i> Adjustment
                </a>
            </li>
        </ul>
    </div>
</td>
