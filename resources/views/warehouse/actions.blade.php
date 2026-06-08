<div class="dropdown">
    <button class="btn btn-light btn-sm shadow-none" type="button"
        data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
        @can('Warehouse-View')
        <li>
            <a class="dropdown-item" href="{{ route('warehouse.show', $id) }}">
                <i class="bi bi-eye text-info me-2"></i> View
            </a>
        </li>
        @endcan

        @if ($deleted_at == null)
            @can('Warehouse-Edit')
                <li>
                    <a class="dropdown-item" href="{{ route('warehouse.edit', $id) }}">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                    </a>
                </li>
            @endcan

            <li>
                <hr class="dropdown-divider">
            </li>

            @can('Warehouse-Inactive')
            <li>
                <form action="{{ route('warehouse.destroy', $id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="button" class="dropdown-item text-danger inactive-button">
                        <i class="bi bi-trash me-2"></i> Inactive
                    </button>
                </form>
            </li>
            @endcan
        @else
        @can('Warehouse-Active')
            <li>
                <form action="{{ route('warehouse.restore', $id) }}" method="POST" class="d-inline">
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
