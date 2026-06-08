@if ($deleted_at == null)
    <span class="badge bg-success-light text-success border border-success px-3">Active</span>
@else
    <span class="badge bg-danger-light text-danger border border-danger px-3">Inactive</span>
@endif
