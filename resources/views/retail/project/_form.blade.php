@php
    /** @var bool $isEdit */
    $isEdit = $isEdit ?? false;

    // Build phase masters payload for client JS
    $phaseMastersPayload = $phaseMasters->map(function ($pm) {
        return [
            'id' => $pm->id,
            'name' => $pm->name,
            'tasks' => $pm->activeTasks->map(fn($t) => ['id' => $t->id, 'name' => $t->name])->values(),
        ];
    })->values();

    // Build pre-filled phases
    $oldPhases = old('phases');
    if ($oldPhases === null) {
        if ($isEdit && isset($project)) {
            $oldPhases = $project->phases->map(function ($phase) {
                return [
                    'retail_phase_master_id' => $phase->retail_phase_master_id,
                    'tasks' => $phase->tasks->map(fn($t) => [
                        'retail_task_master_id' => $t->retail_task_master_id,
                        'task_kind' => $t->is_bom ? 'bom' : ($t->is_dispatch ? 'dispatch' : 'normal'),
                    ])->toArray(),
                ];
            })->toArray();
        } else {
            $oldPhases = [
                ['retail_phase_master_id' => '', 'tasks' => [['retail_task_master_id' => '']]],
            ];
        }
    }
@endphp

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
        <h5 class="card-title mb-0 text-primary fw-bold">
            <i class="bi bi-{{ $isEdit ? 'pencil-square' : 'plus-circle' }} me-1"></i>
            {{ $isEdit ? 'Edit Project Template' : 'New Project Template' }}
        </h5>
    </div>

    <div class="card-body p-4">
        <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">PROJECT DETAILS</h6>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-bold">Project Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $project->name ?? '') }}"
                    placeholder="e.g. Household Solar Panel Installation" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-12">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                    rows="2" placeholder="Short description of this project template">{{ old('description', $project->description ?? '') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
            <h6 class="fw-bold text-secondary mb-0">PHASES &amp; TASKS</h6>
            <button type="button" class="btn btn-sm btn-outline-primary" id="add-phase-btn">
                <i class="bi bi-plus-circle me-1"></i> Add Phase
            </button>
        </div>

        <div class="alert alert-info py-2 small mb-3">
            <i class="bi bi-info-circle me-1"></i>
            Every project needs exactly one <span class="badge bg-warning text-dark">BOM Task</span>
            and one <span class="badge bg-primary">Dispatch Task</span> — pick the type next to each
            task. These two have a <strong>fixed form</strong> (the BOM builder / the dispatch
            pick-list); all other tasks keep their normal custom form. They are mandatory and
            locked into every project created from this template.
        </div>

        @error('phases')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror

        <div id="phases-wrapper">
            @foreach ($oldPhases as $pIndex => $phase)
                <div class="phase-block border rounded p-3 mb-3 bg-light" data-phase-index="{{ $pIndex }}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-primary phase-label">Phase #{{ $pIndex + 1 }}</span>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-phase-btn">
                            <i class="bi bi-x-circle"></i> Remove Phase
                        </button>
                    </div>

                    <div class="row g-2 mb-3 align-items-end">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Phase <span class="text-danger">*</span></label>
                            <div class="input-group flex-nowrap">
                                <select
                                    name="phases[{{ $pIndex }}][retail_phase_master_id]"
                                    class="form-select phase-master-select @error('phases.'.$pIndex.'.retail_phase_master_id') is-invalid @enderror"
                                    required>
                                    <option value="">Select Phase</option>
                                    @foreach ($phaseMasters as $pm)
                                        <option value="{{ $pm->id }}"
                                            {{ ($phase['retail_phase_master_id'] ?? '') == $pm->id ? 'selected' : '' }}>
                                            {{ $pm->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-outline-primary add-phase-master-btn"
                                    title="Add new phase to master list">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </div>
                            @error('phases.'.$pIndex.'.retail_phase_master_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold text-secondary small">TASKS</span>
                        <button type="button" class="btn btn-sm btn-outline-success add-task-btn">
                            <i class="bi bi-plus"></i> Add Task Row
                        </button>
                    </div>

                    <div class="tasks-wrapper">
                        @php $tasks = $phase['tasks'] ?? [['retail_task_master_id' => '']]; @endphp
                        @foreach ($tasks as $tIndex => $task)
                            <div class="task-row mb-2" data-task-index="{{ $tIndex }}">
                                <div class="input-group flex-nowrap">
                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-check2-square text-success"></i>
                                    </span>
                                    <select
                                        name="phases[{{ $pIndex }}][tasks][{{ $tIndex }}][retail_task_master_id]"
                                        class="form-select task-master-select @error('phases.'.$pIndex.'.tasks.'.$tIndex.'.retail_task_master_id') is-invalid @enderror">
                                        <option value="">Select Task</option>
                                        @php
                                            $selectedPhaseId = $phase['retail_phase_master_id'] ?? null;
                                            $tasksForPhase = $selectedPhaseId
                                                ? optional($phaseMasters->firstWhere('id', (int) $selectedPhaseId))->activeTasks
                                                : null;
                                        @endphp
                                        @if ($tasksForPhase)
                                            @foreach ($tasksForPhase as $tm)
                                                <option value="{{ $tm->id }}"
                                                    {{ ($task['retail_task_master_id'] ?? '') == $tm->id ? 'selected' : '' }}>
                                                    {{ $tm->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>

                                    <!-- Fixed alignment for + and - buttons -->
                                    <div class="input-group-append d-flex">
                                        <button type="button" class="btn btn-outline-primary add-task-master-btn"
                                            title="Add new task to master list">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger remove-task-btn"
                                            title="Remove this task row">
                                            <i class="bi bi-dash-lg"></i>
                                        </button>
                                    </div>
                                </div>
                                @error('phases.'.$pIndex.'.tasks.'.$tIndex.'.retail_task_master_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                    </div> --}}

                    {{-- Inside the phase-block --}}
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold text-secondary small">TASKS</span>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-success add-task-btn">
                                <i class="bi bi-plus-circle me-1"></i> Add Task Row
                            </button>
                            <button type="button" class="btn btn-outline-primary add-task-master-btn">
                                <i class="bi bi-plus-lg me-1"></i> New Master Task
                            </button>
                        </div>
                    </div>

                    <div class="tasks-wrapper">
                        @php $tasks = $phase['tasks'] ?? [['retail_task_master_id' => '']]; @endphp
                        @foreach ($tasks as $tIndex => $task)
                            @php $tkind = $task['task_kind'] ?? 'normal'; @endphp
                            <div class="task-row mb-2" data-task-index="{{ $tIndex }}">
                                <div class="input-group flex-nowrap">
                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-check2-square text-success"></i>
                                    </span>
                                    <select name="phases[{{ $pIndex }}][tasks][{{ $tIndex }}][retail_task_master_id]"
                                            style="flex:3 1 0;min-width:0;"
                                            class="form-select no-select2 task-master-select @error('phases.'.$pIndex.'.tasks.'.$tIndex.'.retail_task_master_id') is-invalid @enderror">
                                        <option value="">Select Task</option>
                                        @php
                                            $selectedPhaseId = $phase['retail_phase_master_id'] ?? null;
                                            $tasksForPhase = $selectedPhaseId
                                                ? optional($phaseMasters->firstWhere('id', (int)$selectedPhaseId))->activeTasks
                                                : null;
                                        @endphp
                                        @if ($tasksForPhase)
                                            @foreach ($tasksForPhase as $tm)
                                                <option value="{{ $tm->id }}"
                                                    {{ ($task['retail_task_master_id'] ?? '') == $tm->id ? 'selected' : '' }}>
                                                    {{ $tm->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <select name="phases[{{ $pIndex }}][tasks][{{ $tIndex }}][task_kind]"
                                            style="flex:1 1 0;min-width:0;"
                                            class="form-select no-select2 task-kind-select"
                                            title="Task type — auto-set from the task; exactly one BOM and one Dispatch per template">
                                        <option value="normal"   {{ $tkind === 'normal' ? 'selected' : '' }}>Normal Task</option>
                                        <option value="bom"      {{ $tkind === 'bom' ? 'selected' : '' }}>BOM Task</option>
                                        <option value="dispatch" {{ $tkind === 'dispatch' ? 'selected' : '' }}>Dispatch Task</option>
                                    </select>
                                    <button type="button" class="btn btn-outline-danger remove-task-btn"
                                            title="Remove this task">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                @error('phases.'.$pIndex.'.tasks.'.$tIndex.'.retail_task_master_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-5 mb-3">
            <a href="{{ route('retail.project-master.index') }}"
                class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
            <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">
                {{ $isEdit ? 'UPDATE' : 'SAVE' }}
            </button>
        </div>
    </div>
</div>

{{-- ============================== Add Phase Modal ============================== --}}
<div class="modal fade" id="addPhaseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-diagram-2 me-1 text-primary"></i> Add New Phase</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2 text-muted small">
                    This will be added to the Phase Master so you can reuse it across templates.
                </div>
                <label class="form-label fw-bold">Phase Name <span class="text-danger">*</span></label>
                <input type="text" id="new-phase-name" class="form-control" placeholder="e.g. Quality Audit">
                <div class="invalid-feedback d-block text-danger small mt-1" id="new-phase-error"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="save-new-phase-btn">
                    <i class="bi bi-check-circle me-1"></i> Save Phase
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ============================== Add Task Modal ============================== --}}
<div class="modal fade" id="addTaskModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-check2-square me-1 text-success"></i> Add New Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2 text-muted small">
                    Task will be added under the selected phase in the Task Master.
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Phase</label>
                    <input type="text" id="new-task-phase-name" class="form-control" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Task Name <span class="text-danger">*</span></label>
                    <input type="text" id="new-task-name" class="form-control" placeholder="e.g. Site Survey">
                    <div class="invalid-feedback d-block text-danger small mt-1" id="new-task-error"></div>
                </div>

                <div class="mt-3">
                    @include('retail.partials.form_builder', [
                        'builderId' => 'newTaskFormBuilder',
                        'inputName' => 'new_task_form_schema_json',
                        'initial'   => [],
                        'title'     => 'Form Fields (optional — fill if this task should ask for data)',
                    ])
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="save-new-task-btn">
                    <i class="bi bi-check-circle me-1"></i> Save Task
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function () {
            const phaseMasters = @json($phaseMastersPayload);
            const tasksByPhaseId = {};
            phaseMasters.forEach(function (pm) {
                tasksByPhaseId[pm.id] = pm.tasks.slice();
            });

            const csrfToken = $('meta[name="csrf-token"]').attr('content');

            let activePhaseBlock = null;
            let activeTaskRow = null;

            function buildPhaseOptionsHtml(selectedId) {
                let html = '<option value="">Select Phase</option>';
                phaseMasters.forEach(function (pm) {
                    const sel = (pm.id == selectedId) ? 'selected' : '';
                    html += `<option value="${pm.id}" ${sel}>${escapeHtml(pm.name)}</option>`;
                });
                return html;
            }

            function buildTaskOptionsHtml(phaseId, selectedId) {
                let html = '<option value="">Select Task</option>';
                const list = tasksByPhaseId[phaseId] || [];
                list.forEach(function (t) {
                    const sel = (t.id == selectedId) ? 'selected' : '';
                    html += `<option value="${t.id}" ${sel}>${escapeHtml(t.name)}</option>`;
                });
                return html;
            }

            function escapeHtml(s) {
                return String(s).replace(/[&<>"']/g, c => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                }[c]));
            }

            // Updated buildPhaseBlock - uses new task header
            function buildPhaseBlock(phaseIndex) {
                return `
                <div class="phase-block border rounded p-3 mb-3 bg-light" data-phase-index="${phaseIndex}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-primary phase-label">Phase #${phaseIndex + 1}</span>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-phase-btn">
                            <i class="bi bi-x-circle"></i> Remove Phase
                        </button>
                    </div>

                    <div class="row g-2 mb-3 align-items-end">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Phase <span class="text-danger">*</span></label>
                            <div class="input-group flex-nowrap">
                                <select name="phases[${phaseIndex}][retail_phase_master_id]"
                                    class="form-select phase-master-select" required>
                                    ${buildPhaseOptionsHtml(null)}
                                </select>
                                <button type="button" class="btn btn-outline-primary add-phase-master-btn"
                                    title="Add new phase to master list">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold text-secondary small">TASKS</span>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-success add-task-btn">
                                <i class="bi bi-plus-circle me-1"></i> Add Task Row
                            </button>
                            <button type="button" class="btn btn-outline-primary add-task-master-btn">
                                <i class="bi bi-plus-lg me-1"></i> New Master Task
                            </button>
                        </div>
                    </div>

                    <div class="tasks-wrapper">
                        ${buildTaskRow(phaseIndex, 0, '')}
                    </div>
                </div>`;
            }

            // Updated buildTaskRow - Only Remove (Trash) button, NO + button
            function buildTaskRow(phaseIndex, taskIndex, taskOptionsHtml) {
                if (!taskOptionsHtml) {
                    taskOptionsHtml = '<option value="">Select Task</option>';
                }
                return `
                <div class="task-row mb-2" data-task-index="${taskIndex}">
                    <div class="input-group flex-nowrap">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-check2-square text-success"></i>
                        </span>
                        <select name="phases[${phaseIndex}][tasks][${taskIndex}][retail_task_master_id]"
                            style="flex:3 1 0;min-width:0;"
                            class="form-select no-select2 task-master-select">
                            ${taskOptionsHtml}
                        </select>
                        <select name="phases[${phaseIndex}][tasks][${taskIndex}][task_kind]"
                            style="flex:1 1 0;min-width:0;"
                            class="form-select no-select2 task-kind-select"
                            title="Task type — auto-set from the task; exactly one BOM and one Dispatch per template">
                            <option value="normal">Normal Task</option>
                            <option value="bom">BOM Task</option>
                            <option value="dispatch">Dispatch Task</option>
                        </select>
                        <button type="button" class="btn btn-outline-danger remove-task-btn"
                            title="Remove this task">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>`;
            }

            function reindexAll() {
                $('#phases-wrapper').children('.phase-block').each(function (pIdx) {
                    const $phase = $(this);
                    $phase.attr('data-phase-index', pIdx);
                    $phase.find('.phase-label').first().text('Phase #' + (pIdx + 1));

                    $phase.find('.phase-master-select').first()
                        .attr('name', `phases[${pIdx}][retail_phase_master_id]`);

                    $phase.find('.tasks-wrapper').children('.task-row').each(function (tIdx) {
                        const $task = $(this);
                        $task.attr('data-task-index', tIdx);
                        $task.find('.task-master-select').attr('name',
                            `phases[${pIdx}][tasks][${tIdx}][retail_task_master_id]`);
                        $task.find('.task-kind-select').attr('name',
                            `phases[${pIdx}][tasks][${tIdx}][task_kind]`);
                    });
                });
            }

            // The BOM and Dispatch task types are unique across the whole
            // template. Picking one for a row demotes any other row that
            // currently holds the same type back to "Normal".
            function paintKindSelects() {
                $('.task-kind-select').each(function () {
                    const v = $(this).val();
                    $(this).toggleClass('border-warning bg-warning-subtle', v === 'bom')
                           .toggleClass('border-primary bg-primary-subtle', v === 'dispatch');
                });
            }

            $(document).on('change', '.task-kind-select', function () {
                const v = $(this).val();
                if (v === 'bom' || v === 'dispatch') {
                    $('.task-kind-select').not(this).each(function () {
                        if ($(this).val() === v) $(this).val('normal');
                    });
                }
                paintKindSelects();
            });

            // Task type is auto-derived from the chosen task: a "BOM …" task
            // → BOM Task, a "Dispatch …" task → Dispatch Task, anything else
            // → Normal. Keeps the picker in sync without manual fiddling.
            function detectKindFromName(name) {
                const n = (name || '').toLowerCase().trim();
                if (n.indexOf('dispatch') !== -1) return 'dispatch';
                if (/\bbom\b/.test(n) || n.indexOf('bom') !== -1) return 'bom';
                return 'normal';
            }

            function autoKindFromTask($taskSel, silent) {
                const txt  = $taskSel.find('option:selected').text();
                const kind = $taskSel.val() ? detectKindFromName(txt) : 'normal';
                const $kind = $taskSel.closest('.task-row').find('.task-kind-select');
                if ($kind.val() !== kind) {
                    $kind.val(kind);
                    if (!silent) $kind.trigger('change');
                }
            }

            $(document).on('change', '.task-master-select', function () {
                autoKindFromTask($(this));
            });

            // Normalise every existing row once on load (edit screen / old_input).
            $(function () {
                $('.task-master-select').each(function () { autoKindFromTask($(this), true); });
                paintKindSelects();
            });

            paintKindSelects();

            function refreshTaskSelectsInBlock($block, preserveSelected) {
                const phaseId = $block.find('.phase-master-select').val();
                $block.find('.task-master-select').each(function () {
                    const $sel = $(this);
                    const oldVal = preserveSelected ? $sel.val() : '';
                    $sel.html(buildTaskOptionsHtml(phaseId, oldVal));
                });
            }

            // ====================== Event Handlers ======================

            $('#add-phase-btn').on('click', function () {
                const nextIndex = $('#phases-wrapper').children('.phase-block').length;
                $('#phases-wrapper').append(buildPhaseBlock(nextIndex));
                reindexAll();
            });

            $(document).on('click', '.remove-phase-btn', function () {
                const $wrapper = $('#phases-wrapper');
                if ($wrapper.children('.phase-block').length <= 1) {
                    Swal.fire({ title: 'Not allowed', text: 'A project template must have at least one phase.', icon: 'warning' });
                    return;
                }
                const $block = $(this).closest('.phase-block');
                Swal.fire({
                    title: 'Remove this phase?',
                    text: 'All its tasks will be removed too.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Yes, remove it'
                }).then((r) => {
                    if (r.isConfirmed) {
                        $block.remove();
                        reindexAll();
                    }
                });
            });

            $(document).on('change', '.phase-master-select', function () {
                const $block = $(this).closest('.phase-block');
                refreshTaskSelectsInBlock($block, false);
            });

            $(document).on('click', '.add-task-btn', function () {
                const $phase = $(this).closest('.phase-block');
                const pIdx = $('#phases-wrapper .phase-block').index($phase);
                const phaseId = $phase.find('.phase-master-select').val();
                const nextTaskIdx = $phase.find('.tasks-wrapper .task-row').length;

                const optsHtml = buildTaskOptionsHtml(phaseId, null);
                $phase.find('.tasks-wrapper').append(buildTaskRow(pIdx, nextTaskIdx, optsHtml));
                reindexAll();
            });

            $(document).on('click', '.remove-task-btn', function () {
                const $phase = $(this).closest('.phase-block');
                const $tasks = $phase.find('.tasks-wrapper .task-row');

                if ($tasks.length <= 1) {
                    $(this).closest('.task-row').find('.task-master-select').val('');
                    return;
                }
                $(this).closest('.task-row').remove();
                reindexAll();
            });

            $(document).on('click', '.add-phase-master-btn', function () {
                activePhaseBlock = $(this).closest('.phase-block');
                $('#new-phase-name').val('');
                $('#new-phase-error').text('');
                new bootstrap.Modal(document.getElementById('addPhaseModal')).show();
            });

            $(document).on('click', '.add-task-master-btn', function () {
                const $block = $(this).closest('.phase-block');
                const phaseId = $block.find('.phase-master-select').val();

                if (!phaseId) {
                    Swal.fire({
                        title: 'Select Phase First',
                        text: 'Please select a phase before adding a new master task.',
                        icon: 'info'
                    });
                    return;
                }

                activeTaskRow = $(this).closest('.task-row');
                const phaseName = $block.find('.phase-master-select option:selected').text();

                $('#new-task-phase-name').val(phaseName);
                $('#addTaskModal').data('phase-id', phaseId);
                $('#new-task-name').val('');
                $('#new-task-error').text('');

                // Reset the runtime form builder
                const $fb = $('#newTaskFormBuilder');
                $fb.find('.fb-fields-wrap').empty();
                $fb.find('.fb-empty').show();
                $fb.find('.fb-output').val('[]');

                new bootstrap.Modal(document.getElementById('addTaskModal')).show();
            });

            $('#save-new-phase-btn').on('click', function () {
                const $btn = $(this);
                const name = $('#new-phase-name').val().trim();
                $('#new-phase-error').text('');

                if (!name) {
                    $('#new-phase-error').text('Phase name is required.');
                    return;
                }

                $btn.prop('disabled', true);
                $.ajax({
                    url: '{{ route('retail.phase-master.quick-store') }}',
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    data: { name: name },
                    dataType: 'json',
                }).done(function (resp) {
                    const newPhase = { id: resp.phase.id, name: resp.phase.name, tasks: [] };
                    phaseMasters.push(newPhase);
                    tasksByPhaseId[newPhase.id] = [];

                    $('.phase-master-select').each(function () {
                        const $sel = $(this);
                        const currentVal = $sel.val();
                        $sel.append(`<option value="${newPhase.id}">${escapeHtml(newPhase.name)}</option>`);
                        $sel.val(currentVal);
                    });

                    if (activePhaseBlock) {
                        activePhaseBlock.find('.phase-master-select').val(newPhase.id).trigger('change');
                    }

                    bootstrap.Modal.getInstance(document.getElementById('addPhaseModal')).hide();
                }).fail(function (xhr) {
                    let msg = 'Could not save phase.';
                    if (xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.name) {
                        msg = xhr.responseJSON.errors.name[0];
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    $('#new-phase-error').text(msg);
                }).always(function () {
                    $btn.prop('disabled', false);
                });
            });

            $('#save-new-task-btn').on('click', function () {
                const $btn = $(this);
                const name = $('#new-task-name').val().trim();
                const phaseId = $('#addTaskModal').data('phase-id');
                const schemaJson = $('#newTaskFormBuilder .fb-output').val() || '[]';
                $('#new-task-error').text('');

                if (!name) {
                    $('#new-task-error').text('Task name is required.');
                    return;
                }
                if (!phaseId) {
                    $('#new-task-error').text('Phase is missing. Please reopen the dialog.');
                    return;
                }

                $btn.prop('disabled', true);
                $.ajax({
                    url: '{{ route('retail.task-master.quick-store') }}',
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    data: {
                        name: name,
                        retail_phase_master_id: phaseId,
                        form_schema_json: schemaJson,
                    },
                    dataType: 'json',
                }).done(function (resp) {
                    const newTask = { id: resp.task.id, name: resp.task.name };
                    if (!tasksByPhaseId[phaseId]) tasksByPhaseId[phaseId] = [];
                    tasksByPhaseId[phaseId].push(newTask);

                    const pm = phaseMasters.find(p => p.id == phaseId);
                    if (pm) pm.tasks.push(newTask);

                    $('.phase-block').each(function () {
                        const $block = $(this);
                        if ($block.find('.phase-master-select').val() == phaseId) {
                            refreshTaskSelectsInBlock($block, true);
                        }
                    });

                    if (activeTaskRow) {
                        activeTaskRow.find('.task-master-select').val(newTask.id).trigger('change');
                    }

                    bootstrap.Modal.getInstance(document.getElementById('addTaskModal')).hide();
                }).fail(function (xhr) {
                    let msg = 'Could not save task.';
                    if (xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.name) {
                        msg = xhr.responseJSON.errors.name[0];
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    $('#new-task-error').text(msg);
                }).always(function () {
                    $btn.prop('disabled', false);
                });
            });
        });
    </script>
@endpush

{{-- @push('scripts')
    <script>
        $(document).ready(function () {
            const phaseMasters = @json($phaseMastersPayload);
            const tasksByPhaseId = {};
            phaseMasters.forEach(function (pm) {
                tasksByPhaseId[pm.id] = pm.tasks.slice();
            });

            const csrfToken = $('meta[name="csrf-token"]').attr('content');

            let activePhaseBlock = null;
            let activeTaskRow = null;

            function buildPhaseOptionsHtml(selectedId) {
                let html = '<option value="">Select Phase</option>';
                phaseMasters.forEach(function (pm) {
                    const sel = (pm.id == selectedId) ? 'selected' : '';
                    html += `<option value="${pm.id}" ${sel}>${escapeHtml(pm.name)}</option>`;
                });
                return html;
            }

            function buildTaskOptionsHtml(phaseId, selectedId) {
                let html = '<option value="">Select Task</option>';
                const list = tasksByPhaseId[phaseId] || [];
                list.forEach(function (t) {
                    const sel = (t.id == selectedId) ? 'selected' : '';
                    html += `<option value="${t.id}" ${sel}>${escapeHtml(t.name)}</option>`;
                });
                return html;
            }

            function escapeHtml(s) {
                return String(s).replace(/[&<>"']/g, c => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                }[c]));
            }

            function buildPhaseBlock(phaseIndex) {
                return `
                <div class="phase-block border rounded p-3 mb-3 bg-light" data-phase-index="${phaseIndex}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-primary phase-label">Phase #${phaseIndex + 1}</span>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-phase-btn">
                            <i class="bi bi-x-circle"></i> Remove Phase
                        </button>
                    </div>
                    <div class="row g-2 mb-3 align-items-end">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Phase <span class="text-danger">*</span></label>
                            <div class="input-group flex-nowrap">
                                <select name="phases[${phaseIndex}][retail_phase_master_id]"
                                    class="form-select phase-master-select" required>
                                    ${buildPhaseOptionsHtml(null)}
                                </select>
                                <button type="button" class="btn btn-outline-primary add-phase-master-btn"
                                    title="Add new phase to master list">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold text-secondary small">TASKS</span>
                        <button type="button" class="btn btn-sm btn-outline-success add-task-btn">
                            <i class="bi bi-plus"></i> Add Task Row
                        </button>
                    </div>
                    <div class="tasks-wrapper">
                        ${buildTaskRow(phaseIndex, 0, '')}
                    </div>
                </div>`;
            }

            function buildTaskRow(phaseIndex, taskIndex, taskOptionsHtml) {
                if (!taskOptionsHtml) {
                    taskOptionsHtml = '<option value="">Select Task</option>';
                }
                return `
                <div class="task-row mb-2" data-task-index="${taskIndex}">
                    <div class="input-group flex-nowrap">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-check2-square text-success"></i>
                        </span>
                        <select name="phases[${phaseIndex}][tasks][${taskIndex}][retail_task_master_id]"
                            class="form-select task-master-select">
                            ${taskOptionsHtml}
                        </select>
                        <div class="input-group-append d-flex">
                            <button type="button" class="btn btn-outline-primary add-task-master-btn"
                                title="Add new task to master list">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                            <button type="button" class="btn btn-outline-danger remove-task-btn"
                                title="Remove this task row">
                                <i class="bi bi-dash-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>`;
            }

            function reindexAll() {
                $('#phases-wrapper').children('.phase-block').each(function (pIdx) {
                    const $phase = $(this);
                    $phase.attr('data-phase-index', pIdx);
                    $phase.find('.phase-label').first().text('Phase #' + (pIdx + 1));
                    $phase.find('.phase-master-select').first()
                        .attr('name', `phases[${pIdx}][retail_phase_master_id]`);

                    $phase.find('.tasks-wrapper').children('.task-row').each(function (tIdx) {
                        const $task = $(this);
                        $task.attr('data-task-index', tIdx);
                        $task.find('.task-master-select').attr('name',
                            `phases[${pIdx}][tasks][${tIdx}][retail_task_master_id]`);
                        $task.find('.task-kind-select').attr('name',
                            `phases[${pIdx}][tasks][${tIdx}][task_kind]`);
                    });
                });
            }

            // The BOM and Dispatch task types are unique across the whole
            // template. Picking one for a row demotes any other row that
            // currently holds the same type back to "Normal".
            function paintKindSelects() {
                $('.task-kind-select').each(function () {
                    const v = $(this).val();
                    $(this).toggleClass('border-warning bg-warning-subtle', v === 'bom')
                           .toggleClass('border-primary bg-primary-subtle', v === 'dispatch');
                });
            }

            $(document).on('change', '.task-kind-select', function () {
                const v = $(this).val();
                if (v === 'bom' || v === 'dispatch') {
                    $('.task-kind-select').not(this).each(function () {
                        if ($(this).val() === v) $(this).val('normal');
                    });
                }
                paintKindSelects();
            });

            // Task type is auto-derived from the chosen task: a "BOM …" task
            // → BOM Task, a "Dispatch …" task → Dispatch Task, anything else
            // → Normal. Keeps the picker in sync without manual fiddling.
            function detectKindFromName(name) {
                const n = (name || '').toLowerCase().trim();
                if (n.indexOf('dispatch') !== -1) return 'dispatch';
                if (/\bbom\b/.test(n) || n.indexOf('bom') !== -1) return 'bom';
                return 'normal';
            }

            function autoKindFromTask($taskSel, silent) {
                const txt  = $taskSel.find('option:selected').text();
                const kind = $taskSel.val() ? detectKindFromName(txt) : 'normal';
                const $kind = $taskSel.closest('.task-row').find('.task-kind-select');
                if ($kind.val() !== kind) {
                    $kind.val(kind);
                    if (!silent) $kind.trigger('change');
                }
            }

            $(document).on('change', '.task-master-select', function () {
                autoKindFromTask($(this));
            });

            // Normalise every existing row once on load (edit screen / old_input).
            $(function () {
                $('.task-master-select').each(function () { autoKindFromTask($(this), true); });
                paintKindSelects();
            });

            paintKindSelects();

            function refreshTaskSelectsInBlock($block, preserveSelected) {
                const phaseId = $block.find('.phase-master-select').val();
                $block.find('.task-master-select').each(function () {
                    const $sel = $(this);
                    const oldVal = preserveSelected ? $sel.val() : '';
                    $sel.html(buildTaskOptionsHtml(phaseId, oldVal));
                });
            }

            // Rest of your JavaScript (unchanged)
            $('#add-phase-btn').on('click', function () {
                const nextIndex = $('#phases-wrapper').children('.phase-block').length;
                $('#phases-wrapper').append(buildPhaseBlock(nextIndex));
                reindexAll();
            });

            $(document).on('click', '.remove-phase-btn', function () {
                const $wrapper = $('#phases-wrapper');
                if ($wrapper.children('.phase-block').length <= 1) {
                    Swal.fire({
                        title: 'Not allowed',
                        text: 'A project template must have at least one phase.',
                        icon: 'warning',
                        confirmButtonColor: '#3085d6',
                    });
                    return;
                }
                const $block = $(this).closest('.phase-block');
                Swal.fire({
                    title: 'Remove this phase?', text: 'All its tasks will be removed too.',
                    icon: 'warning', showCancelButton: true,
                    confirmButtonColor: '#d33', cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, remove it'
                }).then((r) => {
                    if (r.isConfirmed) { $block.remove(); reindexAll(); }
                });
            });

            $(document).on('change', '.phase-master-select', function () {
                const $block = $(this).closest('.phase-block');
                refreshTaskSelectsInBlock($block, false);
            });

            $(document).on('click', '.add-task-btn', function () {
                const $phase = $(this).closest('.phase-block');
                const pIdx = $phase.index();
                const phaseId = $phase.find('.phase-master-select').val();
                const nextTaskIdx = $phase.find('.tasks-wrapper').children('.task-row').length;
                const optsHtml = buildTaskOptionsHtml(phaseId, null);
                $phase.find('.tasks-wrapper').append(buildTaskRow(pIdx, nextTaskIdx, optsHtml));
                reindexAll();
            });

            // $(document).on('click', '.remove-task-btn', function () {
            //     const $phase = $(this).closest('.phase-block');
            //     const $tasks = $phase.find('.tasks-wrapper').children('.task-row');
            //     if ($tasks.length <= 1) {
            //         $(this).closest('.task-row').find('.task-master-select').val('');
            //         return;
            //     }
            //     $(this).closest('.task-row').remove();
            //     reindexAll();
            // });

            $(document).on('click', '.add-phase-master-btn', function () {
                activePhaseBlock = $(this).closest('.phase-block');
                $('#new-phase-name').val('');
                $('#new-phase-error').text('');
                new bootstrap.Modal(document.getElementById('addPhaseModal')).show();
            });

            $('#save-new-phase-btn').on('click', function () {
                const $btn = $(this);
                const name = $('#new-phase-name').val().trim();
                $('#new-phase-error').text('');
                if (!name) {
                    $('#new-phase-error').text('Phase name is required.');
                    return;
                }
                $btn.prop('disabled', true);
                $.ajax({
                    url: '{{ route('retail.phase-master.quick-store') }}',
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    data: { name: name },
                    dataType: 'json',
                }).done(function (resp) {
                    const newPhase = { id: resp.phase.id, name: resp.phase.name, tasks: [] };
                    phaseMasters.push(newPhase);
                    tasksByPhaseId[newPhase.id] = [];
                    $('.phase-master-select').each(function () {
                        const currentVal = $(this).val();
                        $(this).append(`<option value="${newPhase.id}">${escapeHtml(newPhase.name)}</option>`);
                        $(this).val(currentVal);
                    });
                    if (activePhaseBlock) {
                        activePhaseBlock.find('.phase-master-select').val(newPhase.id).trigger('change');
                    }
                    bootstrap.Modal.getInstance(document.getElementById('addPhaseModal')).hide();
                }).fail(function (xhr) {
                    let msg = 'Could not save phase.';
                    if (xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.name) {
                        msg = xhr.responseJSON.errors.name[0];
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    $('#new-phase-error').text(msg);
                }).always(function () {
                    $btn.prop('disabled', false);
                });
            });

            // $(document).on('click', '.add-task-master-btn', function () {
            //     const $row = $(this).closest('.task-row');
            //     const $block = $(this).closest('.phase-block');
            //     const phaseId = $block.find('.phase-master-select').val();
            //     if (!phaseId) {
            //         Swal.fire({
            //             title: 'Pick a phase first',
            //             text: 'Select a phase for this block before adding a new task.',
            //             icon: 'info',
            //             confirmButtonColor: '#3085d6',
            //         });
            //         return;
            //     }
            //     activeTaskRow = $row;
            //     $('#new-task-name').val('');
            //     $('#new-task-error').text('');
            //     const phaseName = $block.find('.phase-master-select option:selected').text();
            //     $('#new-task-phase-name').val(phaseName);
            //     $('#addTaskModal').data('phase-id', phaseId);
            //     new bootstrap.Modal(document.getElementById('addTaskModal')).show();
            // });

            // Add this new handler
            $(document).on('click', '.add-task-master-btn', function () {
                const $block = $(this).closest('.phase-block');
                const phaseId = $block.find('.phase-master-select').val();

                if (!phaseId) {
                    Swal.fire({
                        title: 'Select Phase First',
                        text: 'Please select a phase before adding a new master task.',
                        icon: 'info'
                    });
                    return;
                }

                activeTaskRow = $(this).closest('.task-row'); // optional: pre-select after creation
                const phaseName = $block.find('.phase-master-select option:selected').text();

                $('#new-task-phase-name').val(phaseName);
                $('#addTaskModal').data('phase-id', phaseId);
                $('#new-task-name').val('');
                $('#new-task-error').text('');

                new bootstrap.Modal(document.getElementById('addTaskModal')).show();
            });

            // Update remove button handler (just visual change)
            $(document).on('click', '.remove-task-btn', function () {
                const $phase = $(this).closest('.phase-block');
                const $tasks = $phase.find('.tasks-wrapper .task-row');

                if ($tasks.length <= 1) {
                    $(this).closest('.task-row').find('.task-master-select').val('');
                    return;
                }

                $(this).closest('.task-row').remove();
                reindexAll();
            });

            // Optional: Improve "Add Task Row" button text clarity
            $(document).on('click', '.add-task-btn', function () {
                const $phase = $(this).closest('.phase-block');
                const pIdx = $('#phases-wrapper .phase-block').index($phase);
                const phaseId = $phase.find('.phase-master-select').val();
                const nextTaskIdx = $phase.find('.tasks-wrapper .task-row').length;

                const optsHtml = buildTaskOptionsHtml(phaseId, null);
                $phase.find('.tasks-wrapper').append(buildTaskRow(pIdx, nextTaskIdx, optsHtml));
                reindexAll();
            });

            $('#save-new-task-btn').on('click', function () {
                const $btn = $(this);
                const name = $('#new-task-name').val().trim();
                const phaseId = $('#addTaskModal').data('phase-id');
                $('#new-task-error').text('');
                if (!name) {
                    $('#new-task-error').text('Task name is required.');
                    return;
                }
                $btn.prop('disabled', true);
                $.ajax({
                    url: '{{ route('retail.task-master.quick-store') }}',
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    data: {
                        name: name,
                        retail_phase_master_id: phaseId,
                    },
                    dataType: 'json',
                }).done(function (resp) {
                    const newTask = { id: resp.task.id, name: resp.task.name };
                    if (!tasksByPhaseId[phaseId]) tasksByPhaseId[phaseId] = [];
                    tasksByPhaseId[phaseId].push(newTask);

                    $('.phase-block').each(function () {
                        const $block = $(this);
                        if ($block.find('.phase-master-select').val() == phaseId) {
                            refreshTaskSelectsInBlock($block, true);
                        }
                    });

                    if (activeTaskRow) {
                        activeTaskRow.find('.task-master-select').val(newTask.id);
                    }
                    bootstrap.Modal.getInstance(document.getElementById('addTaskModal')).hide();
                }).fail(function (xhr) {
                    let msg = 'Could not save task.';
                    if (xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.name) {
                        msg = xhr.responseJSON.errors.name[0];
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    $('#new-task-error').text(msg);
                }).always(function () {
                    $btn.prop('disabled', false);
                });
            });
        });
    </script>
@endpush --}}
