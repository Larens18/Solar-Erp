{{-- Government site dispatch modal (pick-list against the site BOM). --}}
<div class="modal fade" id="gDispatchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-truck me-1 text-primary"></i> Dispatch — <span id="gDispatchTitle">—</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="gDispatchAlert" class="alert d-none mb-3"></div>
                <input type="hidden" id="gDispatchEditId" value="">

                <div class="alert alert-warning d-none mb-3" id="gDispatchNoBom">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    <strong>No dispatch without BOM creation.</strong> Build this site's BOM first.
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Dispatch Date</label>
                        <input type="date" id="gDispatchDate" class="form-control form-control-sm" value="{{ now()->toDateString() }}">
                    </div>
                    <div class="col-md-9">
                        <label class="form-label small fw-bold">Notes</label>
                        <input type="text" id="gDispatchNotes" class="form-control form-control-sm" placeholder="e.g. transporter, partial shipment reason">
                    </div>
                </div>

                <div id="gDispatchFieldsWrap" class="d-none">
                    <h6 class="fw-bold small text-secondary border-bottom pb-1">Dispatch Details</h6>
                    <div class="row g-3 mb-3" id="gDispatchFields"></div>
                </div>

                <h6 class="fw-bold small text-secondary border-bottom pb-1">
                    BOM PICK-LIST <span class="text-muted">(enter quantity to dispatch now — limited to pending)</span>
                </h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th width="4%" class="text-center">#</th>
                                <th>Item</th>
                                <th width="14%">Source</th>
                                <th width="10%" class="text-end">BOM</th>
                                <th width="10%" class="text-end">Dispatched</th>
                                <th width="10%" class="text-end">Pending</th>
                                <th width="13%">Dispatch Now</th>
                                <th>Remark</th>
                            </tr>
                        </thead>
                        <tbody id="gPicklistBody"></tbody>
                    </table>
                </div>

                <h6 class="fw-bold small text-secondary border-bottom pb-1 mt-3">Dispatch History</h6>
                <div id="gDispatchHistory" class="small text-muted">—</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary d-none" id="gDispatchCancelEdit"><i class="bi bi-x-lg me-1"></i> Cancel edit</button>
                <button type="button" class="btn btn-primary" id="gDispatchSave"><i class="bi bi-truck me-1"></i> Save Dispatch (Pending)</button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const csrf = $('meta[name="csrf-token"]').attr('content');
    const routes = {
        picklist: (id) => `{{ url('government/site-tasks') }}/${id}/dispatch/picklist`,
        store:    (id) => `{{ url('government/site-tasks') }}/${id}/dispatch`,
        update:   (id) => `{{ url('government/dispatches') }}/${id}`,
        approve:  (id) => `{{ url('government/dispatches') }}/${id}/approve`,
        pdf:      (id) => `{{ url('government/dispatches') }}/${id}/pdf`,
    };
    let schema = [], hasBom = false, taskId = null, list = [], modal = null;
    function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }
    function ensureModal() { if (!modal) modal = new bootstrap.Modal(document.getElementById('gDispatchModal')); return modal; }
    function fmtQty(n) { n = parseFloat(n || 0); return (Math.round(n * 100) / 100).toString(); }

    function alertBox(type, msg) {
        $('#gDispatchAlert').removeClass('d-none alert-success alert-danger alert-info').addClass('alert-' + type).html(msg);
        const $b = $('#gDispatchModal .modal-body');
        if ($b.length) $b.stop().animate({ scrollTop: 0 }, 200);
    }

    function renderFields(s, data) {
        data = data || {};
        const $wrap = $('#gDispatchFields');
        if (!s || !s.length) { $('#gDispatchFieldsWrap').addClass('d-none'); $wrap.empty(); return; }
        $('#gDispatchFieldsWrap').removeClass('d-none');
        $wrap.html(s.map(function (f) {
            const k = f.key, t = f.type || 'text', v = data[k] != null ? data[k] : '';
            const lbl = `<label class="form-label small fw-bold">${esc(f.label || k)}${f.required ? ' <span class="text-danger">*</span>' : ''}</label>`;
            let input;
            if (t === 'textarea') input = `<textarea class="form-control form-control-sm disp-field" data-key="${k}" rows="2">${esc(v)}</textarea>`;
            else if (t === 'number') input = `<input type="number" step="any" class="form-control form-control-sm disp-field" data-key="${k}" value="${esc(v)}">`;
            else if (t === 'date') input = `<input type="date" class="form-control form-control-sm disp-field" data-key="${k}" value="${esc(v)}">`;
            else if (t === 'select' || t === 'radio') {
                let opts = '<option value="">Select…</option>';
                (f.options || []).forEach(o => { opts += `<option value="${esc(o)}" ${String(v) === String(o) ? 'selected' : ''}>${esc(o)}</option>`; });
                input = `<select class="form-select form-select-sm disp-field" data-key="${k}">${opts}</select>`;
            } else if (t === 'boolean') {
                input = `<select class="form-select form-select-sm disp-field" data-key="${k}"><option value="">—</option><option value="1" ${v === '1' || v === 1 || v === true ? 'selected' : ''}>Yes</option><option value="0" ${v === '0' || v === 0 || v === false ? 'selected' : ''}>No</option></select>`;
            } else input = `<input type="text" class="form-control form-control-sm disp-field" data-key="${k}" value="${esc(v)}">`;
            return `<div class="col-md-4">${lbl}${input}</div>`;
        }).join(''));
    }
    function collectFields() { const o = {}; $('#gDispatchFields .disp-field').each(function () { o[$(this).data('key')] = $(this).val(); }); return o; }

    function statusBadge(s) {
        const map = { Pending: 'bg-warning text-dark', Approved: 'bg-success text-white', Cancelled: 'bg-danger text-white' };
        return `<span class="badge ${map[s] || 'bg-secondary text-white'}">${esc(s)}</span>`;
    }

    function renderPicklist(rows) {
        const $body = $('#gPicklistBody');
        if (!rows || !rows.length) { $body.html('<tr><td colspan="8" class="text-center text-muted py-3">No BOM yet for this site. Build the BOM task first.</td></tr>'); return; }
        let html = '', lastGroup = '__x__', n = 0;
        rows.forEach(function (r) {
            const grp = r.source_kit_id ? ('kit-' + r.source_kit_id) : 'direct';
            if (grp !== lastGroup) {
                lastGroup = grp;
                html += `<tr class="${r.source_kit_id ? 'table-warning' : 'table-light'}"><td colspan="8" class="fw-bold small">
                    <input type="checkbox" class="form-check-input me-2 disp-group-check" data-group="${grp}">
                    ${r.source_kit_id ? '<i class="bi bi-stack me-1"></i> Kit: ' + esc(r.kit_name || ('Kit #' + r.source_kit_id)) : '<i class="bi bi-box me-1"></i> Direct Items'}</td></tr>`;
            }
            n++;
            const pending = parseFloat(r.pending || 0);
            const dis = pending <= 0 ? 'disabled' : '';
            html += `<tr class="disp-row" data-key="${esc(r.key)}" data-group="${grp}" data-pending="${pending}">
                <td class="text-center text-muted small">${n}</td>
                <td>${r.source_kit_id ? '<span class="ms-3"></span>' : ''}${esc(r.label || '')}</td>
                <td class="small text-muted">${r.source_path ? esc(r.source_path) : '—'}</td>
                <td class="text-end">${fmtQty(r.bom_qty)}</td>
                <td class="text-end">${fmtQty(r.dispatched)}</td>
                <td class="text-end fw-bold ${pending <= 0 ? 'text-success' : 'text-danger'}">${fmtQty(pending)}</td>
                <td><input type="number" min="0" step="0.01" max="${pending}" class="form-control form-control-sm disp-qty" ${dis} placeholder="0"></td>
                <td><input type="text" class="form-control form-control-sm disp-remark" placeholder="optional" ${dis}></td>
            </tr>`;
        });
        $body.html(html);
    }

    $(document).on('change', '.disp-group-check', function () {
        const g = $(this).data('group'), on = this.checked;
        $(`#gPicklistBody .disp-row[data-group="${g}"]`).each(function () {
            const p = parseFloat($(this).data('pending') || 0);
            if (p > 0) $(this).find('.disp-qty').val(on ? p : '');
        });
    });

    function renderHistory(items) {
        list = items || [];
        const $w = $('#gDispatchHistory');
        if (!list.length) { $w.html('<span class="text-muted">No dispatches recorded yet.</span>'); return; }
        let html = '<table class="table table-sm table-bordered mb-0"><thead class="bg-light"><tr><th>#</th><th>Date</th><th>Items</th><th>Status</th><th>Actions</th></tr></thead><tbody>';
        list.forEach(function (d) {
            let actions = `<a href="${routes.pdf(d.id)}" target="_blank" class="btn btn-sm btn-outline-secondary py-0"><i class="bi bi-file-earmark-pdf"></i> PDF</a>`;
            if (d.can_edit) actions += ` <button class="btn btn-sm btn-outline-primary py-0 disp-edit" data-id="${d.id}">Edit</button>`;
            if (d.can_approve) actions += ` <button class="btn btn-sm btn-outline-success py-0 disp-approve" data-id="${d.id}">Approve</button>`;
            html += `<tr><td>#${d.dispatch_no}</td><td>${esc(d.dispatched_at_h || '—')}</td><td>${d.items_count}</td><td>${statusBadge(d.status)}</td><td>${actions}</td></tr>`;
        });
        $w.html(html + '</tbody></table>');
    }

    function exitEdit() {
        $('#gDispatchEditId').val('');
        $('#gDispatchCancelEdit').addClass('d-none');
        $('#gDispatchSave').html('<i class="bi bi-truck me-1"></i> Save Dispatch (Pending)');
    }

    function loadPicklist() {
        $('#gPicklistBody').html('<tr><td colspan="8" class="text-center text-muted py-3">Loading…</td></tr>');
        $.get(routes.picklist(taskId)).done(function (resp) {
            schema = resp.schema || []; hasBom = !!resp.has_bom;
            renderFields(schema, {});
            renderPicklist(resp.rows || []);
            renderHistory(resp.dispatches || []);
            $('#gDispatchNoBom').toggleClass('d-none', hasBom);
            $('#gDispatchSave').prop('disabled', !hasBom);
        }).fail(function () { $('#gPicklistBody').html('<tr><td colspan="8" class="text-center text-danger py-3">Could not load the pick-list.</td></tr>'); });
    }

    $(document).on('click', '.task-dispatch-open', function () {
        taskId = $(this).data('task-id');
        $('#gDispatchTitle').text($(this).data('task-name') || 'Dispatch');
        $('#gDispatchAlert').addClass('d-none');
        $('#gDispatchNotes').val('');
        $('#gDispatchDate').val('{{ now()->toDateString() }}');
        exitEdit();
        ensureModal().show();
        loadPicklist();
    });

    $(document).on('click', '.disp-edit', function () {
        const d = list.find(x => x.id === $(this).data('id'));
        if (!d) return;
        $('#gDispatchEditId').val(d.id);
        $('#gDispatchDate').val(d.dispatched_at || '');
        $('#gDispatchNotes').val(d.notes || '');
        renderFields(schema, d.data || {});
        $('#gPicklistBody tr.disp-row').each(function () { $(this).find('.disp-qty').val(''); $(this).find('.disp-remark').val(''); });
        (d.items || []).forEach(function (it) {
            const $tr = $(`#gPicklistBody tr.disp-row[data-key="${$.escapeSelector(it.key)}"]`);
            if ($tr.length) { $tr.find('.disp-qty').val(it.qty); $tr.find('.disp-remark').val(it.remark || ''); }
        });
        $('#gDispatchSave').html('<i class="bi bi-save me-1"></i> Update Dispatch #' + d.dispatch_no);
        $('#gDispatchCancelEdit').removeClass('d-none');
        alertBox('info', 'Editing Dispatch #' + d.dispatch_no + ' — change quantities / fields and Update.');
    });
    $('#gDispatchCancelEdit').on('click', function () { exitEdit(); loadPicklist(); $('#gDispatchAlert').addClass('d-none'); });

    $(document).on('click', '.disp-approve', function () {
        const id = $(this).data('id');
        Swal.fire({ title: 'Approve this dispatch?', text: 'Stock will be checked and deducted.', icon: 'question', showCancelButton: true, confirmButtonColor: '#198754', confirmButtonText: 'Yes, approve' })
            .then(function (r) {
                if (!r.isConfirmed) return;
                $.ajax({ url: routes.approve(id), method: 'POST', headers: { 'X-CSRF-TOKEN': csrf }, dataType: 'json' })
                    .done(function (resp) { Swal.fire({ title: 'Approved', text: resp.message, icon: 'success' }); loadPicklist(); })
                    .fail(function (xhr) {
                        const j = xhr.responseJSON || {};
                        if (j.shortages && j.shortages.length) {
                            const rows = j.shortages.map(s => `<tr><td class="text-start">${esc(s.item)}</td><td class="text-end">${s.required}</td><td class="text-end text-danger">${s.available}</td></tr>`).join('');
                            Swal.fire({ title: 'Insufficient Stock', icon: 'error', html: `<p>Not enough stock:</p><table class="table table-sm table-bordered"><thead><tr><th>Item</th><th>Required</th><th>Available</th></tr></thead><tbody>${rows}</tbody></table>` });
                        } else Swal.fire({ title: 'Could not approve', text: j.message || 'Error', icon: 'error' });
                    });
            });
    });

    $('#gDispatchSave').on('click', function () {
        if (!hasBom) { alertBox('danger', 'No dispatch without BOM creation — build the site BOM first.'); return; }
        const items = [];
        $('#gPicklistBody tr.disp-row').each(function () {
            const qty = parseFloat($(this).find('.disp-qty').val() || '0');
            if (qty > 0) items.push({ key: $(this).attr('data-key'), qty: qty, remark: $(this).find('.disp-remark').val() || '' });
        });
        if (!items.length) { alertBox('danger', 'Enter a quantity for at least one item.'); return; }
        const editId = $('#gDispatchEditId').val();
        const $btn = $(this).prop('disabled', true);
        $.ajax({
            url: editId ? routes.update(editId) : routes.store(taskId),
            method: editId ? 'PUT' : 'POST',
            headers: { 'X-CSRF-TOKEN': csrf },
            data: { dispatched_at: $('#gDispatchDate').val() || null, notes: $('#gDispatchNotes').val() || null, data: collectFields(), items: items },
            dataType: 'json',
        }).done(function (resp) {
            alertBox('success', resp.message || 'Saved.');
            exitEdit(); $('#gDispatchNotes').val(''); loadPicklist();
        }).fail(function (xhr) {
            let msg = 'Could not save the dispatch.';
            const j = xhr.responseJSON;
            if (j && j.errors) msg = Object.values(j.errors).flat().join('<br>');
            else if (j && j.message) msg = j.message;
            else if (xhr.status === 419) msg = 'Your session expired — please refresh and try again.';
            alertBox('danger', msg);
        }).always(function () { $btn.prop('disabled', false); });
    });
})();
</script>
