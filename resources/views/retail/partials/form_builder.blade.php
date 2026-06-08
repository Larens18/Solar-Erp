@php
    /**
     * Reusable form-schema builder.
     *
     * Args:
     *   - $builderId: unique DOM id (e.g. 'taskFormBuilder')
     *   - $inputName: hidden field name posted with the parent form (e.g. 'form_schema_json')
     *   - $initial:   array (optional) — the existing schema to pre-fill
     *   - $title:     header label (optional)
     *   - $locked:    bool (optional) — when true the builder is read-only
     *   - $lockedReason: string (optional) — message shown above a locked builder
     */
    $builderId    = $builderId ?? 'formBuilder_' . uniqid();
    $inputName    = $inputName ?? 'form_schema_json';
    $initial      = $initial ?? [];
    $title        = $title ?? 'Form Fields (optional)';
    $locked       = (bool) ($locked ?? false);
    $lockedReason = $lockedReason ?? 'This form is locked and cannot be edited.';
    $excludeTypes = (array) ($excludeTypes ?? []); // field types to hide (e.g. ['bom'])
    $dataSources  = app(\App\Services\FormDataSourceService::class)->available();
    $fieldTypes   = [
        'text'        => 'Text',
        'textarea'    => 'Textarea',
        'number'      => 'Number',
        'date'        => 'Date',
        'select'      => 'Dropdown',
        'radio'       => 'Radio',
        'multiselect' => 'Checkbox group',
        'boolean'     => 'Yes / No',
        'lookup'      => 'Linked dropdown (from master)',
        'lookup_multi'=> 'Linked multi-select (from master)',
        'bom'         => 'BOM Selection (Items / Kits)',
        'attachment'  => 'Attachment (files / images / videos)',
    ];
@endphp

@once
    <script>
        // Globally-available list of master tables that can power lookup fields.
        window.FormDataSources = @json($dataSources);
    </script>
@endonce

<div class="form-builder card border" id="{{ $builderId }}" data-locked="{{ $locked ? '1' : '0' }}">
    @if ($locked)
        <div class="alert alert-warning border-bottom mb-0 rounded-0 py-2 small">
            <i class="bi bi-lock-fill me-1"></i> {{ $lockedReason }}
        </div>
    @endif
    <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
        <strong class="small text-secondary">
            <i class="bi bi-input-cursor-text me-1"></i> {{ $title }}
        </strong>
        <div class="btn-group btn-group-sm" @if($locked) style="display:none;" @endif>
            <button type="button" class="btn btn-outline-primary fb-add-field-btn" @if($locked) disabled @endif>
                <i class="bi bi-plus-lg"></i> Add Field
            </button>
            <button type="button" class="btn btn-outline-danger fb-clear-all-btn" title="Remove all fields" @if($locked) disabled @endif>
                <i class="bi bi-x-circle"></i>
            </button>
        </div>
    </div>
    <div class="card-body p-3">
        <div class="fb-empty text-center text-muted small py-3" style="display:none;">
            No form attached. Click <strong>Add Field</strong> to define the form filled when this task runs.
        </div>
        <div class="fb-fields-wrap"></div>
    </div>
    <input type="hidden" name="{{ $inputName }}" class="fb-output" value="">
</div>

<template class="fb-row-template">
    <div class="fb-row border rounded p-2 mb-2 bg-white">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small mb-1 fw-bold">Label</label>
                <input type="text" class="form-control form-control-sm fb-label" placeholder="e.g. Site Address">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1 fw-bold">Type</label>
                <select class="form-select form-select-sm fb-type no-select2">
                    @foreach ($fieldTypes as $tv => $tl)
                        @if (!in_array($tv, $excludeTypes, true))
                            <option value="{{ $tv }}">{{ $tl }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 fb-options-col" style="display:none;">
                <label class="form-label small mb-1 fw-bold">Options (comma separated)</label>
                <input type="text" class="form-control form-control-sm fb-options" placeholder="Option A, Option B">
            </div>
            <div class="col-md-3 fb-source-col" style="display:none;">
                <label class="form-label small mb-1 fw-bold">Data source</label>
                <select class="form-select form-select-sm fb-source no-select2"></select>
            </div>
            <div class="col-md-2 d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input class="form-check-input fb-required" type="checkbox" id="">
                    <label class="form-check-label small">Required</label>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger fb-remove-field-btn"
                    title="Remove this field">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
            <div class="col-md-12 mt-1">
                <input type="text" class="form-control form-control-sm fb-placeholder"
                    placeholder="Placeholder / hint (optional)">
            </div>
        </div>
    </div>
</template>

@once
    @push('scripts')
        <script>
            window.FormBuilder = (function () {
                function slugify(str) {
                    return String(str || '').toLowerCase()
                        .replace(/[^a-z0-9]+/g, '_')
                        .replace(/^_+|_+$/g, '')
                        .substring(0, 64);
                }

                function init(rootEl, initialSchema, dataSources) {
                    const $root      = $(rootEl);
                    const $template  = $root.next('template.fb-row-template');
                    const $wrap      = $root.find('.fb-fields-wrap');
                    const $empty     = $root.find('.fb-empty');
                    const $output    = $root.find('.fb-output');
                    // Prefer the per-builder list; fall back to global so
                    // older callers that don't pass it still work.
                    const sources    = Array.isArray(dataSources) ? dataSources : (window.FormDataSources || []);

                    function ensureEmptyState() {
                        $empty.toggle($wrap.children('.fb-row').length === 0);
                    }

                    function populateSourceSelect($row) {
                        const $sel = $row.find('.fb-source');
                        if ($sel.children('option').length) return; // already populated
                        let html = '<option value="">-- Select source --</option>';
                        sources.forEach(function (s) {
                            html += '<option value="' + s.key + '">' + s.label + '</option>';
                        });
                        $sel.html(html);
                    }

                    // Force-select a value on a <select>. Sets .val(), and as a
                    // belt-and-braces fallback marks the matching <option> with
                    // the `selected` attribute so it sticks even if some other
                    // script re-renders the markup later.
                    function setSelect($sel, val) {
                        if (val === undefined || val === null) return;
                        $sel.val(val);
                        if ($sel.val() === val) return;
                        const $opt = $sel.find('option').filter(function () {
                            return String(this.value) === String(val);
                        }).first();
                        if ($opt.length) {
                            $sel.find('option').prop('selected', false);
                            $opt.prop('selected', true).attr('selected', 'selected');
                            $sel.val(val);
                        }
                    }

                    function addRow(field) {
                        const tplHtml = $template.html() || $template[0].innerHTML;
                        const $row = $(tplHtml.trim()).filter('.fb-row');
                        populateSourceSelect($row);
                        // Append before setting values: setting <select>.val()
                        // on a detached element is unreliable in some browsers.
                        $wrap.append($row);
                        if (field) {
                            $row.find('.fb-label').val(field.label || '');
                            setSelect($row.find('.fb-type'),   field.type   || 'text');
                            setSelect($row.find('.fb-source'), field.source || '');
                            $row.find('.fb-required').prop('checked', !!field.required);
                            $row.find('.fb-placeholder').val(field.placeholder || '');
                            const opts = Array.isArray(field.options) ? field.options : [];
                            $row.find('.fb-options').val(opts.join(', '));
                        }
                        toggleColsForType($row);
                        if (isLocked()) applyLockToRow($row);
                        ensureEmptyState();
                        sync();
                    }

                    function isLocked() {
                        return $root.attr('data-locked') === '1';
                    }

                    function applyLockToRow($row) {
                        $row.find('input, select, textarea').prop('disabled', true);
                        $row.find('.fb-remove-field-btn').prop('disabled', true).hide();
                    }

                    function toggleColsForType($row) {
                        const t = $row.find('.fb-type').val();
                        const needsOptions = ['select', 'radio', 'multiselect'].indexOf(t) !== -1;
                        const needsSource  = ['lookup', 'lookup_multi'].indexOf(t) !== -1;
                        $row.find('.fb-options-col').toggle(needsOptions);
                        $row.find('.fb-source-col').toggle(needsSource);
                    }

                    function readSchema() {
                        const fields = [];
                        $wrap.find('.fb-row').each(function () {
                            const $r = $(this);
                            const label = ($r.find('.fb-label').val() || '').trim();
                            if (!label) return; // skip blank rows
                            const type = $r.find('.fb-type').val() || 'text';
                            const required = $r.find('.fb-required').is(':checked');
                            const placeholder = ($r.find('.fb-placeholder').val() || '').trim();
                            let options = [];
                            let source = '';
                            if (['select','radio','multiselect'].indexOf(type) !== -1) {
                                options = ($r.find('.fb-options').val() || '')
                                    .split(',').map(s => s.trim()).filter(Boolean);
                            }
                            if (['lookup','lookup_multi'].indexOf(type) !== -1) {
                                source = ($r.find('.fb-source').val() || '').trim();
                            }
                            fields.push({
                                key: slugify(label),
                                label: label,
                                type: type,
                                required: required,
                                placeholder: placeholder,
                                options: options,
                                source: source,
                            });
                        });
                        return fields;
                    }

                    function sync() {
                        const fields = readSchema();
                        $output.val(JSON.stringify(fields));
                    }

                    // Wire events
                    $root.on('click', '.fb-add-field-btn', function () {
                        if (isLocked()) return;
                        addRow();
                    });
                    $root.on('click', '.fb-clear-all-btn', function () {
                        if (isLocked()) return;
                        if ($wrap.children('.fb-row').length === 0) return;
                        if (confirm('Remove all form fields?')) {
                            $wrap.empty(); ensureEmptyState(); sync();
                        }
                    });
                    $root.on('click', '.fb-remove-field-btn', function () {
                        if (isLocked()) return;
                        $(this).closest('.fb-row').remove();
                        ensureEmptyState(); sync();
                    });
                    $root.on('change', '.fb-type', function () {
                        toggleColsForType($(this).closest('.fb-row'));
                        sync();
                    });
                    $root.on('input change', '.fb-label, .fb-required, .fb-placeholder, .fb-options, .fb-source', sync);

                    // Pre-fill
                    if (Array.isArray(initialSchema) && initialSchema.length) {
                        initialSchema.forEach(f => addRow(f));
                    } else {
                        ensureEmptyState();
                    }
                    sync();

                    return {
                        getSchema: readSchema,
                        addRow:    addRow,
                        clear:     function () { $wrap.empty(); ensureEmptyState(); sync(); },
                    };
                }

                return { init: init };
            })();
        </script>
    @endpush
@endonce

<script>
    (function () {
        $(function () {
            const initial = @json(is_array($initial) ? $initial : []);
            const sources = @json($dataSources);
            window.FormBuilder.init(document.getElementById(@json($builderId)), initial, sources);
        });
    })();
</script>
