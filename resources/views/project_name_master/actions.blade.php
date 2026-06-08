<div class="dropdown">
    <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
        <li>
            <a class="dropdown-item" href="{{ route('project-name-master.show', $id) }}">
                <i class="bi bi-eye text-info me-2"></i> View
            </a>
        </li>

        @if ($totalUsage == 0)
            {{-- Never used → Edit + Delete --}}
            <li>
                <a class="dropdown-item" href="{{ route('project-name-master.edit', $id) }}">
                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form action="{{ route('project-name-master.force-delete', $id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="button" class="dropdown-item text-danger delete-permanent-button">
                        <i class="bi bi-trash3-fill me-2"></i> Delete
                    </button>
                </form>
            </li>
        @elseif ($deleted_at == null)
            {{-- Used + Active → Edit + Inactive --}}
            <li>
                <a class="dropdown-item" href="{{ route('project-name-master.edit', $id) }}">
                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form action="{{ route('project-name-master.destroy', $id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="button" class="dropdown-item text-danger inactive-button"
                        data-active-usage="{{ $activeUsage }}">
                        <i class="bi bi-slash-circle me-2"></i> Inactive
                    </button>
                </form>
            </li>
        @else
            {{-- Used + Inactive → Activate only --}}
            <li>
                <form action="{{ route('project-name-master.restore', $id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="button" class="dropdown-item text-success activate-button">
                        <i class="bi bi-arrow-counterclockwise me-2"></i> Active
                    </button>
                </form>
            </li>
        @endif
    </ul>
</div>
