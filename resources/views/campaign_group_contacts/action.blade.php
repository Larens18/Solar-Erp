<div class="dropdown text-center">
    <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0">

        @can('DealerMaster-View')
            {{-- View --}}
            <li>
                <a class="dropdown-item" href="{{ route('campaign-group-contacts.show', $row->id) }}">
                    <i class="bi bi-eye text-primary me-2"></i> View
                </a>
            </li>
        @endcan

        @can('DealerMaster-Edit')
            @if ($row->deleted_at == null)
                <li>
                    <a class="dropdown-item" href="{{ route('campaign-group-contacts.edit', $row->id) }}">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                    </a>
                </li>
            @endif
        @endcan
        <li>
            <hr class="dropdown-divider">
        </li>

        <li>
            @if ($row->deleted_at != null)
                @can('DealerMaster-Active')
                    <form action="{{ route('campaign-group-contacts.restore', $row->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="button" class="dropdown-item text-success activate-button">
                            <i class="bi bi-arrow-counterclockwise me-2"></i> Activate
                        </button>
                    </form>
                @endcan
            @else
                @can('DealerMaster-Inactive')
                    <form action="{{ route('campaign-group-contacts.destroy', $row->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="dropdown-item text-danger inactive-button">
                            <i class="bi bi-slash-circle me-2"></i> Inactive
                        </button>
                    </form>
                @endcan
            @endif
        </li>
    </ul>
</div>
