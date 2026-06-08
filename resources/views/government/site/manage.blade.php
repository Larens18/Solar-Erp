@extends('layouts.main')
@section('title', 'Manage Site')

@php
    $statusBadge = [
        'Pending'     => 'bg-light text-dark border',
        'In Progress' => 'bg-warning text-dark',
        'Completed'   => 'bg-success text-white',
        'On Hold'     => 'bg-secondary text-white',
        'Cancelled'   => 'bg-danger text-white',
    ];
    $totalTasks = $site->phases->sum(fn ($p) => $p->tasks->count());
    $doneTasks  = $site->phases->sum(fn ($p) => $p->tasks->where('status', 'Completed')->count());
    $progress   = $totalTasks > 0 ? round($doneTasks / $totalTasks * 100) : 0;
@endphp

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Manage Site',
            'breadcrumbs' => [
                'Projects' => route('government.projects.index'),
                $project->name => route('government.projects.show', $project->id),
                $site->name => null,
            ],
            'back_url' => route('government.projects.show', $project->id),
        ])

        @include('partials.alert.index')

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <section class="section">
            <form action="{{ route('government.projects.sites.manage.update', [$project->id, $site->id]) }}" method="POST">
                @csrf @method('PUT')

                {{-- Site header --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom">
                        <div>
                            <h5 class="card-title mb-0 text-primary fw-bold"><i class="bi bi-geo-alt me-1"></i> {{ $site->name }}</h5>
                            <small class="text-muted">
                                {{ optional($site->district)->name ?? '-' }}, {{ optional(optional($site->district)->state)->name ?? '-' }}
                                @if ($site->site_code) &middot; Code: <strong>{{ $site->site_code }}</strong> @endif
                            </small>
                        </div>
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            @include('retail.partials.assign_badges', [
                                'type' => 'govt-site', 'id' => $site->id, 'label' => $site->name,
                                'employee' => $site->assignedEmployee, 'contractor' => $site->assignedContractor,
                            ])
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Site Status</label>
                                <select name="site_status" class="form-select form-select-sm">
                                    @foreach ($siteStatuses as $s)
                                        <option value="{{ $s }}" {{ old('site_status', $site->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-9">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-muted">Progress</span>
                                    <span class="fw-bold">{{ $doneTasks }} / {{ $totalTasks }} tasks</span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-success" style="width: {{ $progress }}%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Phases & tasks --}}
                @forelse ($site->phases as $pi => $phase)
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <span class="fw-bold text-primary">
                                <span class="badge bg-primary me-1">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                {{ optional($phase->phaseMaster)->name ?? 'Phase' }}
                            </span>
                            <div class="d-flex align-items-center flex-wrap gap-1">
                                @include('retail.partials.assign_badges', [
                                    'type' => 'govt-phase', 'id' => $phase->id, 'label' => optional($phase->phaseMaster)->name ?? 'Phase',
                                    'employee' => $phase->assignedEmployee, 'contractor' => $phase->assignedContractor,
                                ])
                            </div>
                        </div>
                        <div class="card-body p-3">
                            <div class="row g-2 mb-3">
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Phase Status</label>
                                    @php
                                        $pOpts = collect(optional($phase->phaseMaster)->effectiveStatuses() ?: $phaseStatuses);
                                        if (!$pOpts->contains($phase->status)) $pOpts->prepend($phase->status);
                                    @endphp
                                    <select name="phases[{{ $phase->id }}][status]" class="form-select form-select-sm">
                                        @foreach ($pOpts as $s)
                                            <option value="{{ $s }}" {{ old("phases.$phase->id.status", $phase->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Started</label>
                                    <input type="date" name="phases[{{ $phase->id }}][started_at]" class="form-control form-control-sm"
                                        value="{{ old("phases.$phase->id.started_at", optional($phase->started_at)->format('Y-m-d')) }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Ended</label>
                                    <input type="date" name="phases[{{ $phase->id }}][ended_at]" class="form-control form-control-sm"
                                        value="{{ old("phases.$phase->id.ended_at", optional($phase->ended_at)->format('Y-m-d')) }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Running Remarks</label>
                                    <input type="text" name="phases[{{ $phase->id }}][running_remarks]" class="form-control form-control-sm"
                                        value="{{ old("phases.$phase->id.running_remarks", $phase->running_remarks) }}">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="text-muted small">
                                        <tr>
                                            <th>Task</th>
                                            <th width="15%">Status</th>
                                            <th width="14%">Started</th>
                                            <th width="14%">Ended</th>
                                            <th width="18%">Remarks</th>
                                            <th width="22%">Assignment</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($phase->tasks as $task)
                                            <tr>
                                                @php
                                                    $taskHasForm = !$task->is_bom && !$task->is_dispatch
                                                        && optional(optional($task->taskMaster)->form)->hasFields() === true;
                                                @endphp
                                                <td class="fw-semibold">
                                                    {{ optional($task->taskMaster)->name ?? 'Task' }}
                                                    @if ($task->is_bom)<span class="badge bg-warning-light text-warning border border-warning ms-1"><i class="bi bi-stack"></i> BOM</span>@endif
                                                    @if ($task->is_dispatch)<span class="badge bg-primary-light text-primary border border-primary ms-1"><i class="bi bi-truck"></i> Dispatch</span>@endif
                                                    @if ($taskHasForm)
                                                        <div class="mt-1">
                                                            <button type="button" class="btn btn-sm btn-outline-{{ $task->submission ? 'success' : 'warning' }} task-form-fill"
                                                                data-task-id="{{ $task->id }}" data-task-name="{{ optional($task->taskMaster)->name ?? 'Task' }}">
                                                                <i class="bi bi-list-check"></i> {{ $task->submission ? 'View / Edit Form' : 'Fill Form' }}
                                                            </button>
                                                        </div>
                                                    @elseif ($task->is_bom)
                                                        <div class="mt-1">
                                                            <button type="button" class="btn btn-sm btn-outline-{{ $task->bomSelection ? 'success' : 'warning' }} task-form-fill"
                                                                data-task-id="{{ $task->id }}" data-task-name="{{ optional($task->taskMaster)->name ?? 'BOM' }}">
                                                                <i class="bi bi-stack"></i> {{ $task->bomSelection ? 'View / Edit BOM' : 'Build BOM' }}
                                                            </button>
                                                        </div>
                                                    @elseif ($task->is_dispatch)
                                                        <div class="mt-1">
                                                            <button type="button" class="btn btn-sm btn-primary task-dispatch-open"
                                                                data-task-id="{{ $task->id }}" data-task-name="{{ optional($task->taskMaster)->name ?? 'Dispatch' }}">
                                                                <i class="bi bi-truck"></i> Dispatch
                                                                @if ($task->dispatches->count())<span class="badge bg-light text-dark ms-1">{{ $task->dispatches->count() }}</span>@endif
                                                            </button>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>
                                                    @php
                                                        // Static lifecycle status — always present on every task.
                                                        $tOpts = collect($taskStatuses);
                                                        if (!$tOpts->contains($task->status)) $tOpts->prepend($task->status);
                                                        // Custom statuses defined on this task's master (optional).
                                                        $customOpts = collect(optional($task->taskMaster)->customStatuses() ?: []);
                                                        if ($task->custom_status && !$customOpts->contains($task->custom_status)) {
                                                            $customOpts->prepend($task->custom_status);
                                                        }
                                                    @endphp
                                                    <select name="tasks[{{ $task->id }}][status]" class="form-select form-select-sm no-select2" title="Status">
                                                        @foreach ($tOpts as $s)
                                                            <option value="{{ $s }}" {{ old("tasks.$task->id.status", $task->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                                                        @endforeach
                                                    </select>
                                                    @if ($customOpts->isNotEmpty())
                                                        <select name="tasks[{{ $task->id }}][custom_status]" class="form-select form-select-sm no-select2 mt-1" title="Custom status">
                                                            <option value="">— custom —</option>
                                                            @foreach ($customOpts as $s)
                                                                <option value="{{ $s }}" {{ old("tasks.$task->id.custom_status", $task->custom_status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                                                            @endforeach
                                                        </select>
                                                    @endif
                                                </td>
                                                <td><input type="date" name="tasks[{{ $task->id }}][started_at]" class="form-control form-control-sm" value="{{ old("tasks.$task->id.started_at", optional($task->started_at)->format('Y-m-d')) }}"></td>
                                                <td><input type="date" name="tasks[{{ $task->id }}][ended_at]" class="form-control form-control-sm" value="{{ old("tasks.$task->id.ended_at", optional($task->ended_at)->format('Y-m-d')) }}"></td>
                                                <td><input type="text" name="tasks[{{ $task->id }}][running_remarks]" class="form-control form-control-sm" value="{{ old("tasks.$task->id.running_remarks", $task->running_remarks) }}" placeholder="notes"></td>
                                                <td>
                                                    @include('retail.partials.assign_badges', [
                                                        'type' => 'govt-task', 'id' => $task->id, 'label' => optional($task->taskMaster)->name ?? 'Task',
                                                        'employee' => $task->assignedEmployee, 'contractor' => $task->assignedContractor,
                                                    ])
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="6" class="text-muted text-center py-2">No tasks in this phase.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card border-0 shadow-sm"><div class="card-body text-center text-muted py-5">This site has no phases.</div></div>
                @endforelse

                <div class="text-center my-4">
                    <a href="{{ route('government.projects.show', $project->id) }}" class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow"><i class="bi bi-check-circle me-1"></i> SAVE SITE</button>
                </div>
            </form>

            {{-- Note: BOM creation & dispatch for the BOM/Dispatch tasks come in the next increment. --}}
        </section>

        {{-- Employee / Contractor assignment side panel (site / phase / task) --}}
        @include('retail.partials.assignment_panel')

        {{-- ===== Dispatch Modal ===== --}}
        @include('government.site._dispatch_modal')

        {{-- ===== Task Form Modal ===== --}}
        <div class="modal fade" id="taskFormModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="bi bi-list-check me-1 text-primary"></i> Task Form — <span id="taskFormTitle">—</span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div id="taskFormAlert" class="alert d-none mb-3"></div>
                        <div id="taskFormMeta" class="alert alert-light small d-none mb-3"></div>
                        <div id="taskFormBody"><div class="text-center text-muted py-4">Loading…</div></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="taskFormSaveBtn"><i class="bi bi-check-circle me-1"></i> Save</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
<script>
(function () {
    const csrf = $('meta[name="csrf-token"]').attr('content');
    const routes = {
        show:   (id) => `{{ url('government/site-tasks') }}/${id}/form`,
        submit: (id) => `{{ url('government/site-tasks') }}/${id}/form`,
    };
    let currentTaskId = null;
    let modal = null;
    let formSchema = [];
    let formBom = null;                 // { masters, selection } from the server
    let formAttachments = {};           // { fieldKey: [{id,name,url,image}] }
    const formBomState = {};            // per-key { masterId, notes, items[] }
    const ATTACH_DELETE_URL = (id) => `{{ url('government/task-attachments') }}/${id}`;

    // Reused shared-inventory data sources (item/kit search + BOM master items).
    const BOM_SOURCE_URL = {
        item: '{{ url('retail/form-data-sources/item_masters') }}',
        kit:  '{{ url('retail/form-data-sources/kit_masters') }}',
    };
    const BOM_ITEMS_URL = (id) => `{{ url('government/bom-master') }}/${id}/items`;

    function ensureModal() { if (!modal) modal = new bootstrap.Modal(document.getElementById('taskFormModal')); return modal; }
    function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }
    function alertBox(type, msg) {
        $('#taskFormAlert').removeClass('d-none alert-success alert-danger').addClass('alert-' + type).html(msg);
    }

    function renderField(f, val) {
        const k = f.key, t = f.type || 'text', ph = esc(f.placeholder || '');
        const req = f.required ? '<span class="text-danger">*</span>' : '';
        let input = '';
        if (t === 'textarea') {
            input = `<textarea class="form-control" name="data[${k}]" rows="2" placeholder="${ph}">${esc(val ?? '')}</textarea>`;
        } else if (t === 'number') {
            input = `<input type="number" step="any" class="form-control" name="data[${k}]" value="${esc(val ?? '')}">`;
        } else if (t === 'date') {
            input = `<input type="date" class="form-control" name="data[${k}]" value="${esc(val ?? '')}">`;
        } else if (t === 'select') {
            const opts = (f.options || []).map(o => `<option value="${esc(o)}" ${val === o ? 'selected' : ''}>${esc(o)}</option>`).join('');
            input = `<select class="form-select" name="data[${k}]"><option value="">Select…</option>${opts}</select>`;
        } else if (t === 'radio') {
            input = (f.options || []).map((o, i) =>
                `<div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="data[${k}]" id="${k}_${i}" value="${esc(o)}" ${val === o ? 'checked' : ''}><label class="form-check-label small" for="${k}_${i}">${esc(o)}</label></div>`).join('');
        } else if (t === 'multiselect') {
            const arr = Array.isArray(val) ? val : [];
            input = (f.options || []).map((o, i) =>
                `<div class="form-check"><input class="form-check-input" type="checkbox" name="data[${k}][]" id="${k}_${i}" value="${esc(o)}" ${arr.indexOf(o) !== -1 ? 'checked' : ''}><label class="form-check-label small" for="${k}_${i}">${esc(o)}</label></div>`).join('');
        } else if (t === 'boolean') {
            input = `<select class="form-select" name="data[${k}]"><option value="">—</option><option value="1" ${val === true || val === '1' ? 'selected' : ''}>Yes</option><option value="0" ${val === false || val === '0' ? 'selected' : ''}>No</option></select>`;
        } else if (t === 'bom') {
            return renderBomField(k);
        } else if (t === 'attachment') {
            return renderAttachmentField(f);
        } else {
            input = `<input type="text" class="form-control" name="data[${k}]" placeholder="${ph}" value="${esc(val ?? '')}">`;
        }
        return `<div class="mb-3"><label class="form-label fw-bold">${esc(f.label || k)} ${req}</label>${input}<div class="text-danger small mt-1" data-error-for="${k}"></div></div>`;
    }

    // ---- Attachment field (multiple files: images / videos / documents) ----
    function attachChip(a) {
        const inner = a.image
            ? `<img src="${esc(a.url)}" style="height:46px;width:46px;object-fit:cover;border-radius:4px;">`
            : `<i class="bi bi-file-earmark-text fs-3 text-secondary"></i>`;
        return `<div class="attach-chip border rounded p-1 d-inline-flex align-items-center gap-1" data-id="${a.id}">
            <a href="${esc(a.url)}" target="_blank" class="text-decoration-none d-inline-flex align-items-center gap-1 text-dark">
                ${inner}<span class="small text-truncate" style="max-width:120px;">${esc(a.name)}</span>
            </a>
            <button type="button" class="btn btn-sm btn-link text-danger p-0 ms-1 attach-del" data-id="${a.id}" title="Remove"><i class="bi bi-x-circle"></i></button>
        </div>`;
    }

    function renderAttachmentField(f) {
        const k = f.key, req = f.required ? '<span class="text-danger">*</span>' : '';
        const existing = (formAttachments && formAttachments[k]) || [];
        const chips = existing.length
            ? existing.map(attachChip).join('')
            : '<span class="text-muted small">No files yet.</span>';
        return `<div class="mb-3">
            <label class="form-label fw-bold">${esc(f.label || k)} ${req}</label>
            <div class="attach-existing d-flex flex-wrap gap-2 mb-2" data-key="${k}">${chips}</div>
            <input type="file" class="form-control attach-input" data-key="${k}" multiple>
            <div class="form-text">Select one or more files (images, videos, documents). Saved files appear above.</div>
            <div class="text-danger small mt-1" data-error-for="attachments.${k}"></div>
        </div>`;
    }

    // Delete an already-saved attachment.
    $(document).on('click', '.attach-del', function () {
        const id = $(this).data('id');
        Swal.fire({ title: 'Remove this file?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Remove' })
            .then(function (r) {
                if (!r.isConfirmed) return;
                $.ajax({ url: ATTACH_DELETE_URL(id), method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrf }, dataType: 'json' })
                    .done(function () { $(`.attach-chip[data-id="${id}"]`).remove(); })
                    .fail(function () { Swal.fire({ title: 'Error', text: 'Could not remove the file.', icon: 'error' }); });
            });
    });

    // ---- BOM builder (mirrors retail; reuses shared item/kit sources) ----
    function renderBomField(key) {
        const info = formBom || { masters: [], selection: null };
        const masters = info.masters || [];
        const sel = info.selection || { bom_master_id: null, notes: '', items: [] };
        formBomState[key] = {
            masterId: sel.bom_master_id || null,
            notes: sel.notes || '',
            items: Array.isArray(sel.items) ? sel.items.slice() : [],
        };
        const masterOptions = masters.map(m =>
            `<option value="${m.id}" ${sel.bom_master_id && Number(sel.bom_master_id) === Number(m.id) ? 'selected' : ''}>${esc(m.name)}</option>`).join('');
        return `
            <div class="bom-field-wrap card border" data-key="${key}">
                <div class="card-body p-3">
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Pre-defined BOM (optional)</label>
                            <select class="form-select bom-master-select"><option value="">— Build from scratch —</option>${masterOptions}</select>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <button type="button" class="btn btn-sm btn-outline-primary bom-add-row"><i class="bi bi-plus-lg"></i> Add Item / Kit</button>
                            <button type="button" class="btn btn-sm btn-outline-danger bom-clear-rows ms-1"><i class="bi bi-x-circle"></i> Clear</button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-2 bom-grid">
                            <thead class="bg-light"><tr>
                                <th style="width:34px;" class="text-center">#</th><th style="width:90px;">Type</th>
                                <th>Item / Kit</th><th style="width:140px;">Source</th><th style="width:90px;">Qty</th><th>Remark</th><th style="width:40px;"></th>
                            </tr></thead>
                            <tbody class="bom-rows"></tbody>
                        </table>
                    </div>
                    <div class="bom-empty text-center text-muted small py-2" style="display:none;">No items yet.</div>
                    <div class="mt-2"><label class="form-label small fw-bold mb-1">Notes</label>
                        <textarea class="form-control form-control-sm bom-notes" rows="2">${esc(sel.notes || '')}</textarea></div>
                </div>
            </div>`;
    }

    function wireBomField(rootEl) {
        const $root = $(rootEl);
        const key = $root.data('key');

        function renderRows() {
            const state = formBomState[key] || { items: [] };
            const $body = $root.find('.bom-rows');
            $body.find('select.bom-row-ref').each(function () { if ($(this).data('select2')) $(this).select2('destroy'); });
            $body.empty();
            (state.items || []).forEach(function (row, idx) {
                const srcText = row.source || '';
                const srcCell = srcText
                    ? `<span class="badge bg-info-subtle text-info border border-info-subtle" title="${esc(srcText)}"><i class="bi bi-diagram-3 me-1"></i>${esc(srcText)}</span>`
                    : '<span class="text-muted small">—</span>';
                const $tr = $(`
                    <tr class="bom-row-tr" data-idx="${idx}" data-source="${esc(srcText)}" data-source-kit-id="${row.source_kit_id != null ? row.source_kit_id : ''}">
                        <td class="text-center small text-muted">${idx + 1}</td>
                        <td><select class="form-select form-select-sm bom-row-type">
                            <option value="item" ${row.ref_type === 'item' ? 'selected' : ''}>Item</option>
                            <option value="kit" ${row.ref_type === 'kit' ? 'selected' : ''}>Kit</option></select></td>
                        <td><select class="form-select form-select-sm bom-row-ref"></select></td>
                        <td class="bom-row-source">${srcCell}</td>
                        <td><input type="number" min="0" step="0.01" class="form-control form-control-sm bom-row-qty" value="${row.qty != null ? row.qty : 1}"></td>
                        <td><input type="text" class="form-control form-control-sm bom-row-remark" value="${esc(row.remark || '')}"></td>
                        <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger bom-row-del"><i class="bi bi-trash"></i></button></td>
                    </tr>`);
                $body.append($tr);
                initRefSelect($tr, row);
            });
            $root.find('.bom-empty').toggle((state.items || []).length === 0);
        }

        function initRefSelect($tr, row) {
            const $type = $tr.find('.bom-row-type'), $sel = $tr.find('.bom-row-ref');
            function buildSelect(typeVal, prefill) {
                if ($sel.data('select2')) $sel.select2('destroy');
                $sel.empty();
                if (prefill && prefill.value) $sel.append(new Option(prefill.label, prefill.value, true, true));
                $sel.select2({
                    width: '100%', placeholder: 'Search ' + (typeVal === 'kit' ? 'kits' : 'items') + '…',
                    allowClear: true, dropdownParent: $('#taskFormModal'),
                    ajax: { url: BOM_SOURCE_URL[typeVal], dataType: 'json', delay: 200,
                        data: (p) => ({ q: p.term || '' }),
                        processResults: (resp) => ({ results: (resp.data || []).map(o => ({ id: o.value, text: o.label })) }) },
                });
            }
            buildSelect($type.val(), row && row.ref_id ? { value: row.ref_id, label: row.label || ('#' + row.ref_id) } : null);
            $type.on('change.bom', function () { buildSelect($(this).val(), null); });
        }

        function captureRows() {
            const items = [];
            $root.find('.bom-row-tr').each(function () {
                const $tr = $(this);
                const type = $tr.find('.bom-row-type').val();
                const refId = parseInt($tr.find('.bom-row-ref').val(), 10);
                if (!type || !refId) return;
                const data = $tr.find('.bom-row-ref').select2('data');
                items.push({
                    ref_type: type, ref_id: refId,
                    label: (data && data[0]) ? data[0].text : ('#' + refId),
                    source: $tr.attr('data-source') || '', source_kit_id: $tr.attr('data-source-kit-id') || null,
                    qty: parseFloat($tr.find('.bom-row-qty').val() || '1'), remark: $tr.find('.bom-row-remark').val() || '',
                });
            });
            formBomState[key].items = items;
            formBomState[key].notes = $root.find('.bom-notes').val() || '';
            formBomState[key].masterId = $root.find('.bom-master-select').val() || null;
        }
        $root.data('captureRows', captureRows);

        $root.on('click', '.bom-add-row', function () { captureRows(); formBomState[key].items.push({ ref_type: 'item', ref_id: null, label: '', source: '', qty: 1, remark: '' }); renderRows(); });
        $root.on('click', '.bom-row-del', function () { captureRows(); formBomState[key].items.splice($(this).closest('.bom-row-tr').data('idx'), 1); renderRows(); });
        $root.on('click', '.bom-clear-rows', function () { if (!formBomState[key].items.length) return; if (!confirm('Remove all line items?')) return; formBomState[key].items = []; renderRows(); });
        $root.on('change', '.bom-master-select', function () {
            const masterId = $(this).val();
            formBomState[key].masterId = masterId || null;
            if (!masterId) return;
            if (formBomState[key].items.length && !confirm('Replace current items with the selected BOM template?')) return;
            $root.find('.bom-empty').text('Loading BOM…').show();
            $.get(BOM_ITEMS_URL(masterId)).done(function (resp) {
                formBomState[key].items = (resp.items || []).map(r => ({
                    ref_type: r.ref_type, ref_id: r.ref_id, label: r.label, source: r.source || '',
                    source_kit_id: r.source_kit_id != null ? r.source_kit_id : null, qty: r.qty != null ? r.qty : 1, remark: r.remark || '',
                }));
                renderRows();
            }).fail(() => { alert('Could not load the BOM template.'); $root.find('.bom-empty').text('No items yet.'); });
        });
        renderRows();
    }

    function collectBomPayload() {
        const bomField = (formSchema || []).find(f => f.type === 'bom');
        if (!bomField) return null;
        const $wrap = $(`#taskFormBody .bom-field-wrap[data-key="${bomField.key}"]`);
        if (!$wrap.length) return null;
        const items = [];
        $wrap.find('.bom-row-tr').each(function () {
            const $tr = $(this);
            const type = $tr.find('.bom-row-type').val();
            const refId = parseInt($tr.find('.bom-row-ref').val(), 10);
            if (!type || !refId) return;
            items.push({
                ref_type: type, ref_id: refId,
                source: $tr.attr('data-source') || '', source_kit_id: $tr.attr('data-source-kit-id') || null,
                qty: parseFloat($tr.find('.bom-row-qty').val() || '1'), remark: $tr.find('.bom-row-remark').val() || '',
            });
        });
        return { bom_master_id: $wrap.find('.bom-master-select').val() || null, notes: $wrap.find('.bom-notes').val() || '', items: items };
    }

    function collectData() {
        const out = {};
        $('#taskFormBody [name^="data["]').each(function () {
            const m = $(this).attr('name').match(/^data\[([^\]]+)\](\[\])?$/);
            if (!m) return;
            const key = m[1];
            if (this.type === 'checkbox') {
                if (!Array.isArray(out[key])) out[key] = [];
                if (this.checked) out[key].push(this.value);
            } else if (this.type === 'radio') {
                if (this.checked) out[key] = this.value;
            } else {
                out[key] = $(this).val();
            }
        });
        return out;
    }

    function loadForm() {
        $('#taskFormMeta').addClass('d-none');
        $('#taskFormBody').html('<div class="text-center text-muted py-4">Loading…</div>');
        return $.get(routes.show(currentTaskId)).done(function (resp) {
            const data = (resp.submission && resp.submission.data) || {};
            formSchema = resp.schema || [];
            formBom = resp.bom || null;
            formAttachments = resp.attachments || {};
            if (!formSchema.length) {
                $('#taskFormBody').html('<p class="text-muted">This task has no form fields.</p>');
                return;
            }
            $('#taskFormBody').html(formSchema.map(f => renderField(f, data[f.key])).join(''));
            $('#taskFormBody .bom-field-wrap').each(function () { wireBomField(this); });
            if (resp.submission && resp.submission.submitted_for_humans) {
                $('#taskFormMeta').removeClass('d-none')
                    .html(`<i class="bi bi-clock-history me-1"></i> Last saved ${esc(resp.submission.submitted_for_humans)}` +
                          (resp.submission.submitter ? ` by ${esc(resp.submission.submitter)}` : ''));
            }
        }).fail(function () {
            $('#taskFormBody').html('<p class="text-danger">Could not load the form.</p>');
        });
    }

    $(document).on('click', '.task-form-fill', function () {
        currentTaskId = $(this).data('task-id');
        $('#taskFormTitle').text($(this).data('task-name') || 'Task');
        $('#taskFormAlert').addClass('d-none');
        ensureModal().show();
        loadForm();
    });

    $('#taskFormSaveBtn').on('click', function () {
        if (!currentTaskId) return;
        const $btn = $(this).prop('disabled', true);
        $('#taskFormBody [data-error-for]').text('');
        const isBom = (formSchema || []).some(f => f.type === 'bom');
        const hasAttach = (formSchema || []).some(f => f.type === 'attachment');

        // Multipart so attachment files ride along; BOM goes as a JSON string.
        const fd = new FormData();
        const data = collectData();
        Object.keys(data).forEach(function (k) {
            const v = data[k];
            if (Array.isArray(v)) v.forEach(x => fd.append(`data[${k}][]`, x));
            else fd.append(`data[${k}]`, v == null ? '' : v);
        });
        const bom = collectBomPayload();
        if (bom) fd.append('bom', JSON.stringify(bom));
        $('#taskFormBody .attach-input').each(function () {
            const k = $(this).data('key');
            Array.from(this.files).forEach(file => fd.append(`attachments[${k}][]`, file));
        });

        $.ajax({
            url: routes.submit(currentTaskId), method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf }, data: fd, processData: false, contentType: false, dataType: 'json',
        }).done(function (resp) {
            alertBox('success', resp.message || 'Saved.');
            const $b = $(`.task-form-fill[data-task-id="${currentTaskId}"]`);
            const lbl = isBom ? '<i class="bi bi-stack"></i> View / Edit BOM' : '<i class="bi bi-list-check"></i> View / Edit Form';
            $b.removeClass('btn-outline-warning').addClass('btn-outline-success').html(lbl);
            // Reload so newly uploaded files show (and inputs clear); else close.
            if (hasAttach) { loadForm(); } else { setTimeout(() => ensureModal().hide(), 700); }
        }).fail(function (xhr) {
            const j = xhr.responseJSON || {};
            if (j.errors) {
                Object.keys(j.errors).forEach(function (full) {
                    let k = full;
                    if (!k.startsWith('attachments.')) {
                        k = k.replace(/^data\./, '');
                    }
                    k = k.replace(/\.\*$/, '').replace(/\.\d+$/, '');
                    $(`#taskFormBody [data-error-for="${k}"]`).text(j.errors[full][0] || '');
                });
                alertBox('danger', 'Please fix the highlighted fields.');
            } else {
                alertBox('danger', j.message || 'Could not save the form.');
            }
        }).always(function () { $btn.prop('disabled', false); });
    });
})();
</script>
@endpush
