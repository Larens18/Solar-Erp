{{--
    Assign trigger button + current employee / contractor badges.

    @include('retail.partials.assign_badges', [
        'type' => 'engagement|phase|task',
        'id' => $model->id,
        'label' => 'Readable name',
        'employee' => $model->assignedEmployee,
        'contractor' => $model->assignedContractor,
    ])
--}}
@php($emp = $employee ?? null)
@php($con = $contractor ?? null)

<button type="button" class="btn btn-sm btn-outline-secondary"
    data-assign-open
    data-assign-type="{{ $type }}"
    data-assign-id="{{ $id }}"
    data-assign-label="{{ $label }}"
    title="Assign employee / contractor">
    <i class="bi bi-person-gear"></i> Assign
</button>

@if ($emp)
    <span class="badge bg-info-subtle text-info border border-info-subtle ms-1" title="Assigned employee">
        <i class="bi bi-person-badge me-1"></i>{{ $emp->full_name ?: ('Employee #' . $emp->id) }}
    </span>
@endif
@if ($con)
    <span class="badge bg-warning-subtle text-warning border border-warning-subtle ms-1" title="Assigned contractor">
        <i class="bi bi-hammer me-1"></i>{{ $con->name ?: ('Contractor #' . $con->id) }}
    </span>
@endif
