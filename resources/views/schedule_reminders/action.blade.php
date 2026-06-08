<div class="dropdown">
    <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-three-dots-vertical"></i>
    </a>

    <ul class="dropdown-menu dropdown-menu-end shadow border-0">

        <li>
            <a class="dropdown-item reschedule-btn" href="#" data-id="{{ $row->id }}"
                data-schedule="{{ $row->schedule_at }}" data-bs-toggle="modal" data-bs-target="#rescheduleModal">
                <i class="bi bi-calendar-event text-warning me-2"></i>
                Reschedule
            </a>
        </li>

        <li>
            <a class="dropdown-item cancel-btn" href="#" data-id="{{ $row->id }}" data-bs-toggle="modal"
                data-bs-target="#cancelModal">
                <i class="bi bi-x-circle text-danger me-2"></i>
                Cancel
            </a>
        </li>

    </ul>
</div>
