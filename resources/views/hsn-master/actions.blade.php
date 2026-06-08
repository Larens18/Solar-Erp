<div class="dropdown">
    <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
        <li>
            <a class="dropdown-item" href="{{ route('hsn-masters.show', $id) }}">
                <i class="bi bi-eye text-info me-2"></i> View
            </a>
        </li>
        @php
            $today = now()->format('Y-m-d');
            // HSN code already used in Item or Kit, and effective date is <= today
            $isUsed = ($has_kits || $has_items) && $effective_date <= $today;
        @endphp

        @if (!$isUsed)
            {{-- Edit --}}
            @if ($deleted_at == null)
            <li>
                <a class="dropdown-item" href="{{ route('hsn-masters.edit', $id) }}">
                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                </a>
            </li>
            @endif
            <li><hr class="dropdown-divider"></li>

            @if ($deleted_at == null)
                {{-- Active -> Show Inactive button --}}
                <li>
                    <form action="{{ route('hsn-masters.destroy', $id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="button" class="dropdown-item text-danger inactive-button">
                            <i class="bi bi-slash-circle me-2"></i> Inactive
                        </button>
                    </form>
                </li>
            @else
                {{-- Inactive -> Show Active button --}}
                <li>
                    <form action="{{ route('hsn-masters.restore', $id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="button" class="dropdown-item text-success activate-button">
                            <i class="bi bi-arrow-counterclockwise me-2"></i> Active
                        </button>
                    </form>
                </li>
            @endif

            {{-- Permanent Delete --}}
            <li>
                <form action="{{ route('hsn-masters.force-delete', $id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="button" class="dropdown-item text-danger delete-permanent-button">
                        <i class="bi bi-trash3-fill me-2"></i> Delete
                    </button>
                </form>
            </li>
        @endif
    </ul>
</div>
