<div class="dropdown">
    <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown"
        data-bs-boundary="viewport">
        <i class="bi bi-three-dots-vertical"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
        {{-- View --}}
        <li>
            <a class="dropdown-item" href="{{ route('task-master.show', $id) }}">
                <i class="bi bi-eye text-primary me-2"></i> View
            </a>
        </li>

        @if ($deleted_at == null)
            <li>
                <a class="dropdown-item" href="{{ route('task-master.edit', $id) }}">
                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                </a>
            </li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li>
                <form action="{{ route('task-master.destroy', $id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="dropdown-item text-danger inactive-button">
                        <i class="bi bi-slash-circle text-danger me-2"></i> Inactive
                    </button>
                </form>
            </li>
            <li>
                <form action="{{ route('task-master.force-delete', $id) }}" method="POST" class="d-inline delete-permanent-form">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="dropdown-item text-danger delete-permanent-button">
                        <i class="bi bi-trash-fill text-danger me-2"></i> Delete
                    </button>
                </form>
            </li>
        @else
            <li>
                <form action="{{ route('task-master.restore', $id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="button" class="dropdown-item text-success activate-button">
                        <i class="bi bi-arrow-counterclockwise activate-button me-2"></i> Activate
                    </button>
                </form>
            </li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li>
                <form action="{{ route('task-master.force-delete', $id) }}" method="POST" class="d-inline delete-permanent-form">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="dropdown-item text-danger delete-permanent-button">
                        <i class="bi bi-trash-fill text-danger me-2"></i> Delete Permanently
                    </button>
                </form>
            </li>
        @endif
    </ul>
</div>
