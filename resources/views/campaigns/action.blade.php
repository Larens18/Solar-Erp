<div class="dropdown text-center">
    <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
        <li>
            <a href="{{ route('campaigns.show', $row->id) }}" class="dropdown-item">
                <i class="bi bi-eye me-2"></i>
                View
            </a>
        </li>
        <li>
            <a href="{{ route('campaigns.edit', $row->id) }}" class="dropdown-item">
                <i class="bi bi-pencil-square me-2"></i>
                Edit
            </a>
        </li>
        <li>
            <form action="{{ route('campaigns.send', $row->id) }}" method="POST">
                @csrf
                <button type="submit" class="dropdown-item">
                    <i class="bi bi-send me-2"></i>
                    Send Now
                </button>
            </form>
        </li>
        <li>
            <a href="#" class="dropdown-item scheduleBtn" data-id="{{ $row->id }}" data-bs-toggle="modal"
                data-bs-target="#scheduleModal">

                <i class="bi bi-clock-history me-2"></i>
                Schedule & Reminder
            </a>
        </li>
        {{-- <li>

            <a href="#" class="dropdown-item">

                <i class="bi bi-bar-chart me-2"></i>
                Analytics
            </a>

        </li> --}}

        {{-- <li>
            <hr class="dropdown-divider">
        </li>

        <li>

            <button class="dropdown-item text-danger">

                <i class="bi bi-trash me-2"></i>
                Delete
            </button>

        </li> --}}

    </ul>

</div>
