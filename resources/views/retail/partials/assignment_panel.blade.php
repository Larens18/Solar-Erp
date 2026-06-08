{{--
    Reusable Employee / Contractor assignment + tracking side panel.

    Include once per page:  @include('retail.partials.assignment_panel')

    Open it from any element with these data attributes:
        data-assign-open
        data-assign-type="engagement|phase|task"
        data-assign-id="{id}"
        data-assign-label="Readable name"
--}}

<div id="assignPanelBackdrop" class="assign-panel-backdrop"></div>

<aside id="assignPanel" class="assign-panel">
    <div class="assign-panel-header">
        <div class="flex-grow-1">
            <div class="small text-muted" id="assignPanelKind">Assignment</div>
            <h6 class="mb-0 fw-bold text-primary" id="assignPanelTitle">—</h6>
        </div>
        <button type="button" class="btn btn-sm btn-light" id="assignPanelClose">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="assign-panel-body">
        <div id="assignPanelAlert" class="alert d-none m-3 mb-0"></div>

        {{-- Assignment editor --}}
        <div class="p-3 border-bottom">
            <label class="form-label small fw-bold mb-1">
                <i class="bi bi-person-badge me-1"></i> Assigned Employee
                <span class="text-muted fw-normal">(optional)</span>
            </label>
            <select id="assignEmployee" class="form-select form-select-sm">
                <option value="">— None —</option>
            </select>
            <div class="small text-success mt-1" id="assignEmployeeMeta"></div>

            <label class="form-label small fw-bold mb-1 mt-3">
                <i class="bi bi-hammer me-1"></i> Assigned Contractor
                <span class="text-muted fw-normal">(optional)</span>
            </label>
            <select id="assignContractor" class="form-select form-select-sm">
                <option value="">— None —</option>
            </select>
            <div class="small text-success mt-1" id="assignContractorMeta"></div>

            <button type="button" class="btn btn-primary btn-sm w-100 mt-3" id="assignSaveBtn">
                <i class="bi bi-check-circle me-1"></i> Save Assignment
            </button>
        </div>

        {{-- Tracking history --}}
        <div class="assign-panel-section-header">
            <strong><i class="bi bi-clock-history me-1"></i> Assignment History</strong>
            <span class="text-muted small" id="assignLogCount"></span>
        </div>
        <div class="assign-panel-logs" id="assignLogList">
            <div class="text-center text-muted small py-3">Open a project, phase or task to see its assignment history.</div>
        </div>
    </div>
</aside>

<style>
    .assign-panel-backdrop {
        position: fixed; inset: 0;
        background: rgba(0,0,0,.35);
        opacity: 0; pointer-events: none;
        transition: opacity .2s ease;
        z-index: 1045;
    }
    .assign-panel-backdrop.show { opacity: 1; pointer-events: auto; }

    .assign-panel {
        position: fixed; top: 0; right: 0; bottom: 0;
        width: 420px; max-width: 95vw;
        background: #fff;
        box-shadow: -4px 0 20px rgba(0,0,0,.1);
        z-index: 1055;
        transform: translateX(100%);
        transition: transform .25s ease;
        display: flex; flex-direction: column;
    }
    .assign-panel.show { transform: translateX(0); }

    .assign-panel-header {
        padding: 16px;
        border-bottom: 1px solid #e9ecef;
        display: flex; align-items: center; gap: 10px;
        background: linear-gradient(135deg, #f8f9ff 0%, #f0f3ff 100%);
    }
    .assign-panel-body { flex: 1 1 auto; overflow-y: auto; display: flex; flex-direction: column; min-height: 0; }
    .assign-panel-section-header {
        padding: 10px 16px; background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        display: flex; justify-content: space-between; align-items: center;
        position: sticky; top: 0; z-index: 1;
    }
    .assign-panel-logs { padding: 12px 16px; }
    .assign-log-item {
        border-left: 3px solid #0d6efd;
        background: #f8f9ff;
        padding: 8px 10px; margin-bottom: 8px;
        border-radius: 4px; font-size: 0.85rem;
    }
</style>

<script>
(function () {
    const $ = window.jQuery;
    if (!$) { return; }
    const csrf = $('meta[name="csrf-token"]').attr('content');
    const base = "{{ url('retail/assignments') }}";
    let curType = null, curId = null;

    function escapeHtml(s) { return $('<div>').text(s == null ? '' : s).html(); }
    function kindLabel(t) {
        return t === 'engagement' ? 'Project Assignment'
             : t === 'phase' ? 'Phase Assignment'
             : 'Task Assignment';
    }
    function alertBox(type, msg) {
        $('#assignPanelAlert').removeClass('d-none alert-success alert-danger alert-info')
            .addClass('alert-' + type).html(msg);
    }
    function clearAlert() { $('#assignPanelAlert').addClass('d-none'); }

    // Build a searchable Select2 (falls back to a native select if the
    // plugin isn't present). Rebuilds cleanly each time options change.
    function populateSelect($sel, options, current, placeholder) {
        if ($.fn.select2 && $sel.hasClass('select2-hidden-accessible')) {
            $sel.select2('destroy');
        }
        let html = '<option value=""></option>';
        (options || []).forEach(function (o) {
            const sel = current && current.id === o.id ? 'selected' : '';
            html += `<option value="${o.id}" ${sel}>${escapeHtml(o.name)}</option>`;
        });
        $sel.html(html);

        if ($.fn.select2) {
            $sel.select2({
                width: '100%',
                placeholder: placeholder,
                allowClear: true,
                dropdownParent: $('#assignPanel'),
            });
        }
    }

    function renderMeta(sel, cur) {
        if (cur && cur.elapsed) {
            $(sel).html(`<i class="bi bi-clock"></i> assigned for ${escapeHtml(cur.elapsed)} — since ${escapeHtml(cur.since_h || '')}`);
        } else {
            $(sel).html('');
        }
    }

    function renderLogs(logs) {
        logs = logs || [];
        $('#assignLogCount').text(logs.length ? '(' + logs.length + ')' : '');
        if (!logs.length) {
            $('#assignLogList').html('<div class="text-center text-muted small py-3">No assignment activity yet.</div>');
            return;
        }
        let html = '';
        logs.forEach(function (l) {
            const kindIcon = l.kind === 'contractor' ? 'bi-hammer' : 'bi-person-badge';
            const kindLbl  = l.kind === 'contractor' ? 'Contractor' : 'Employee';
            let line;
            if (l.action === 'unassigned') {
                line = `Unassigned <strong>${escapeHtml(l.previous || '—')}</strong>`;
            } else if (l.action === 'reassigned') {
                line = `Reassigned to <strong>${escapeHtml(l.assignee)}</strong> <span class="text-muted">(was ${escapeHtml(l.previous || '—')})</span>`;
            } else {
                line = `Assigned <strong>${escapeHtml(l.assignee)}</strong>`;
            }
            let dur = '';
            if (l.duration) {
                dur = l.ongoing
                    ? `<span class="badge bg-success-subtle text-success border border-success-subtle">ongoing · ${escapeHtml(l.duration)}</span>`
                    : `<span class="badge bg-light text-dark border">${escapeHtml(l.duration)}</span>`;
            }
            html += `<div class="assign-log-item">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><i class="bi ${kindIcon} me-1"></i>${kindLbl}</span>
                    ${dur}
                </div>
                <div class="mt-1">${line}</div>
                <div class="small text-muted mt-1"><i class="bi bi-person"></i> by ${escapeHtml(l.by)} · ${escapeHtml(l.at_h || '')}</div>
            </div>`;
        });
        $('#assignLogList').html(html);
    }

    function load() {
        $('#assignLogList').html('<div class="text-center text-muted small py-3">Loading…</div>');
        $('#assignEmployeeMeta, #assignContractorMeta').html('');
        $.get(`${base}/${curType}/${curId}`).done(function (resp) {
            populateSelect($('#assignEmployee'), resp.options.employees, resp.current.employee, '— Search employee —');
            populateSelect($('#assignContractor'), resp.options.contractors, resp.current.contractor, '— Search contractor —');
            renderMeta('#assignEmployeeMeta', resp.current.employee);
            renderMeta('#assignContractorMeta', resp.current.contractor);
            renderLogs(resp.logs);
        }).fail(function () {
            $('#assignLogList').html('<div class="text-center text-danger small py-3">Could not load assignment.</div>');
        });
    }

    function openPanel(type, id, label) {
        curType = type; curId = id;
        $('#assignPanelTitle').text(label || '—');
        $('#assignPanelKind').text(kindLabel(type));
        clearAlert();
        $('#assignPanel').addClass('show');
        $('#assignPanelBackdrop').addClass('show');
        load();
    }
    function closePanel() {
        $('#assignPanel').removeClass('show');
        $('#assignPanelBackdrop').removeClass('show');
    }

    $(document).on('click', '[data-assign-open]', function (e) {
        e.preventDefault();
        e.stopPropagation();
        openPanel($(this).data('assign-type'), $(this).data('assign-id'), $(this).data('assign-label'));
    });
    $(document).on('click', '#assignPanelClose, #assignPanelBackdrop', closePanel);

    $(document).on('click', '#assignSaveBtn', function () {
        if (!curType || !curId) return;
        const $btn = $(this).prop('disabled', true);
        clearAlert();
        $.ajax({
            url: `${base}/${curType}/${curId}`,
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf },
            data: {
                assigned_employee_id: $('#assignEmployee').val() || null,
                assigned_contractor_id: $('#assignContractor').val() || null,
            },
            dataType: 'json',
        }).done(function (resp) {
            alertBox('success', resp.message || 'Assignment updated.');
            renderMeta('#assignEmployeeMeta', resp.current.employee);
            renderMeta('#assignContractorMeta', resp.current.contractor);
            renderLogs(resp.logs);
        }).fail(function (xhr) {
            let msg = 'Could not save the assignment.';
            const j = xhr.responseJSON;
            if (j && j.errors) { msg = Object.values(j.errors).flat().join('<br>'); }
            else if (j && j.message) { msg = j.message; }
            else if (xhr.status === 419) { msg = 'Your session expired — please refresh and try again.'; }
            alertBox('danger', msg);
        }).always(function () {
            $btn.prop('disabled', false);
        });
    });
})();
</script>
