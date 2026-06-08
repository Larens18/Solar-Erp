<div class="dropdown">
    <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
        @can('LeadSource-View')
            <li>
                <a class="dropdown-item" href="{{ route('lead-source-master.show', $id) }}">
                    <i class="bi bi-eye text-info me-2"></i> View
                </a>
            </li>
        @endcan
        @can('LeadSource-Edit')
            @if ($status === 'Active')
                <li>
                    <a class="dropdown-item" href="{{ route('lead-source-master.edit', $id) }}">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                    </a>
                </li>
            @endif
        @endcan
        @if(auth()->user()->can('LeadSource-Active') || auth()->user()->can('LeadSource-Inactive'))
            <li><hr class="dropdown-divider"></li>
            <li>
                <form action="{{ route('lead-source-master.status', $id) }}" method="POST" class="d-inline">
                    @csrf
                    @if ($status === 'Active')
                        @can('LeadSource-Inactive')
                            <button type="button" class="dropdown-item text-danger inactive-button">
                                <i class="bi bi-slash-circle me-2"></i> Inactive
                            </button>
                        @endcan
                    @else
                        @can('LeadSource-Active')
                            <button type="button" class="dropdown-item text-success activate-button">
                                <i class="bi bi-check-circle me-2"></i> Active
                            </button>
                        @endcan
                    @endif
                </form>
            </li>
        @endif
    </ul>
</div>
