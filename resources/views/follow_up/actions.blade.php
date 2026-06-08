<div class="text-center dropdown">
    <button class="border btn btn-sm btn-light shadow-none" type="button" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </button>
    <ul class="shadow border-0 dropdown-menu dropdown-menu-end">

        @can('Follow-up-View')
        <li>
            <a class="dropdown-item d-flex align-items-center" href="{{ route('follow_up.show', $id) }}">
                <i class="bi bi-eye me-2 text-primary"></i> View
            </a>
        </li>
        @endcan

        @can('Follow-up-Edit')
        <li>
            <a class="dropdown-item d-flex align-items-center" href="{{ route('follow_up.edit', $id) }}">
                <i class="bi bi-pencil me-2 text-warning"></i> Edit
            </a>
        </li>
        @endcan

        @can('Follow-up-Delete')
        
        <li>
            <form method="POST" action="{{ route('follow_up.delete', $id) }}">
                @csrf @method('DELETE')
                <button type="submit" class="dropdown-item delete-confirm-button text-danger">
                    <i class="bi bi-trash me-2"></i> Delete
                </button>
            </form>
        </li>
        @endcan
        
    </ul>
</div>
