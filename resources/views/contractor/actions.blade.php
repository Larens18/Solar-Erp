<div class="dropdown">
    <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
        @can('Contractor-View')
            <li>
                <a class="dropdown-item" href="{{ route('contractor.show', $id) }}">
                    <i class="bi bi-eye text-info me-2"></i> View
                </a>
            </li>
        @endcan
        @if ($deleted_at == null)
            @can('Contractor-Edit')
                <li>
                    <a class="dropdown-item" href="{{ route('contractor.edit', $id) }}">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                    </a>
                </li>
            @endcan
            <li>
                <hr class="dropdown-divider">
            </li>

            @can('Contractor-Inactive')
                <li>
                    <form action="{{ route('contractor.destroy', $id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="button" class="dropdown-item text-danger inactive-button">
                            <i class="bi bi-slash-circle me-2"></i> Inactive
                        </button>
                    </form>
                </li>
            @endcan
        @else
        @can('Contractor-Active')
            <li>
                <form action="{{ route('contractor.restore', $id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="button" class="dropdown-item text-success activate-button">
                        <i class="bi bi-arrow-counterclockwise me-2"></i> Activate
                    </button>
                </form>
            </li>
        @endcan
        @endif
    </ul>
</div>
