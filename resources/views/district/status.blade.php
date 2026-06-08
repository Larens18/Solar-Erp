@if ($deleted_at == null)
    <span class="badge rounded-pill bg-success-light text-success border border-success px-3">
        Active
    </span>
@else
    <span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">
        Inactive
    </span>
@endif
