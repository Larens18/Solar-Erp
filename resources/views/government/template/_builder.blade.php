{{--
    Government project-template builder.
    Expects:
      $phaseMasters — GovtPhaseMaster collection (with activeTasks)
      $existing     — array of ['govt_phase_master_id'=>, 'tasks'=>[['govt_task_master_id'=>,'task_kind'=>], ...]] (empty for create)
--}}
@php
    $phaseOptions = $phaseMasters->map(fn ($p) => ['id' => $p->id, 'name' => $p->name])->values();
    $phaseTasks = $phaseMasters->mapWithKeys(fn ($p) => [
        $p->id => $p->activeTasks->map(fn ($t) => ['id' => $t->id, 'name' => $t->name])->values(),
    ]);

    // On a validation error the submitted phases/tasks come back via old();
    // fall back to the model's saved structure ($existing) on first render.
    // Normalised to sequential arrays so the JS builder can iterate them.
    $existing = collect(old('phases', $existing ?? []))->values()->map(function ($p) {
        return [
            'govt_phase_master_id' => $p['govt_phase_master_id'] ?? null,
            'tasks' => collect($p['tasks'] ?? [])->values()->map(fn ($t) => [
                'govt_task_master_id' => $t['govt_task_master_id'] ?? null,
                'task_kind'           => $t['task_kind'] ?? 'normal',
            ])->all(),
        ];
    })->all();
@endphp

<div class="card border mb-3">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <strong><i class="bi bi-diagram-3 me-1"></i> Phases &amp; Tasks</strong>
        <button type="button" class="btn btn-sm btn-primary" id="addPhaseBtn"><i class="bi bi-plus-circle me-1"></i> Add Phase</button>
    </div>
    <div class="card-body">
        <div class="alert alert-info py-2 small mb-3">
            <i class="bi bi-info-circle me-1"></i>
            Each template needs <strong>exactly one BOM task</strong> and <strong>exactly one Dispatch task</strong>. All other tasks are normal.
        </div>
        @error('phases')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror
        <div id="phasesWrap"></div>
        <p class="text-muted small mb-0" id="phasesEmpty">No phases added yet — click “Add Phase”.</p>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const phaseOptions = @json($phaseOptions);
    const phaseTasks   = @json($phaseTasks);
    const existing     = @json($existing);
    let pCounter = 0;

    function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

    function phaseSelectHtml(pi, selected) {
        let opts = '<option value="">Select phase…</option>';
        phaseOptions.forEach(function (o) {
            opts += `<option value="${o.id}" ${String(selected) === String(o.id) ? 'selected' : ''}>${esc(o.name)}</option>`;
        });
        return `<select name="phases[${pi}][govt_phase_master_id]" class="form-select form-select-sm phase-select" required>${opts}</select>`;
    }

    function taskSelectHtml(pi, ti, phaseId, selected) {
        const list = phaseTasks[phaseId] || [];
        let opts = '<option value="">Select task…</option>';
        list.forEach(function (o) {
            opts += `<option value="${o.id}" ${String(selected) === String(o.id) ? 'selected' : ''}>${esc(o.name)}</option>`;
        });
        return `<select name="phases[${pi}][tasks][${ti}][govt_task_master_id]" class="form-select form-select-sm" required>${opts}</select>`;
    }

    function kindHtml(pi, ti, kind) {
        kind = kind || 'normal';
        const mk = (val, label, cls) =>
            `<label class="btn btn-sm btn-outline-${cls} ${kind === val ? 'active' : ''}">
                <input type="radio" class="btn-check" name="phases[${pi}][tasks][${ti}][task_kind]" value="${val}" ${kind === val ? 'checked' : ''}> ${label}
             </label>`;
        return `<div class="btn-group btn-group-sm" role="group">
            ${mk('normal','Normal','secondary')}
            ${mk('bom','BOM','warning')}
            ${mk('dispatch','Dispatch','primary')}
        </div>`;
    }

    function addTaskRow($block, data) {
        data = data || {};
        const pi = $block.data('pi');
        const ti = $block.data('tcount') || 0;
        $block.data('tcount', ti + 1);
        const phaseId = $block.find('.phase-select').val();
        const $row = $(`
            <div class="d-flex align-items-center gap-2 mb-2 task-row">
                <span class="text-muted"><i class="bi bi-arrow-return-right"></i></span>
                <div class="flex-grow-1">${taskSelectHtml(pi, ti, phaseId, data.govt_task_master_id)}</div>
                <div>${kindHtml(pi, ti, data.task_kind)}</div>
                <button type="button" class="btn btn-sm btn-outline-danger remove-task"><i class="bi bi-x-lg"></i></button>
            </div>`);
        $block.find('.tasks-wrap').append($row);
    }

    function addPhase(data) {
        data = data || {};
        const pi = pCounter++;
        const $block = $(`
            <div class="border rounded p-3 mb-3 bg-light phase-block" data-pi="${pi}">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-primary">Phase</span>
                    <div class="flex-grow-1">${phaseSelectHtml(pi, data.govt_phase_master_id)}</div>
                    <button type="button" class="btn btn-sm btn-outline-secondary add-task"><i class="bi bi-plus me-1"></i>Task</button>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-phase"><i class="bi bi-trash"></i></button>
                </div>
                <div class="tasks-wrap ps-2"></div>
            </div>`);
        $block.data('tcount', 0);
        $('#phasesWrap').append($block);
        (data.tasks || []).forEach(function (t) { addTaskRow($block, t); });
        toggleEmpty();
    }

    function toggleEmpty() {
        $('#phasesEmpty').toggle($('#phasesWrap .phase-block').length === 0);
    }

    $('#addPhaseBtn').on('click', function () { addPhase(); });
    $(document).on('click', '.add-task', function () { addTaskRow($(this).closest('.phase-block')); });
    $(document).on('click', '.remove-task', function () { $(this).closest('.task-row').remove(); });
    $(document).on('click', '.remove-phase', function () { $(this).closest('.phase-block').remove(); toggleEmpty(); });

    // Changing a phase resets that block's task option lists.
    $(document).on('change', '.phase-select', function () {
        const $block = $(this).closest('.phase-block');
        const phaseId = $(this).val();
        $block.find('.task-row').each(function () {
            const $sel = $(this).find('select');
            const name = $sel.attr('name');
            const list = phaseTasks[phaseId] || [];
            let opts = '<option value="">Select task…</option>';
            list.forEach(o => { opts += `<option value="${o.id}">${esc(o.name)}</option>`; });
            $sel.html(opts);
        });
    });

    // Keep BOM/Dispatch button visuals in sync.
    $(document).on('change', '.btn-check', function () {
        const $group = $(this).closest('.btn-group');
        $group.find('label').removeClass('active');
        $(this).closest('label').addClass('active');
    });

    // Pre-fill (edit) or start with one empty phase (create).
    if (existing && existing.length) {
        existing.forEach(function (p) { addPhase(p); });
    }
    toggleEmpty();
})();
</script>
@endpush
