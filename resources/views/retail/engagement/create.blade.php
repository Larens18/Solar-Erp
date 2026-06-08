@extends('layouts.main')
@section('title', 'New Project')

@php
    $templatesPayload = $templates->map(function ($t) {
        return [
            'id'          => $t->id,
            'name'        => $t->name,
            'description' => $t->description,
            'phases'      => $t->phases->map(function ($p) {
                return [
                    'id'    => $p->id,
                    'name'  => $p->phaseMaster->name ?? 'Untitled Phase',
                    'tasks' => $p->tasks->map(function ($t) {
                        return ['id' => $t->id, 'name' => $t->taskMaster->name ?? 'Untitled Task'];
                    })->values(),
                ];
            })->values(),
        ];
    })->keyBy('id');
@endphp

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Confirm New Project',
            'breadcrumbs' => [
                'Projects' => route('retail.engagements.index'),
                'New' => null,
            ],
            'back_url' => route('retail.engagements.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('retail.engagements.store') }}" method="POST">
                @csrf

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold">
                            <i class="bi bi-plus-circle me-1"></i> Project Details
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">CUSTOMER &amp; TEMPLATE</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Customer Contact <span class="text-danger">*</span></label>
                                <select name="retail_contact_id"
                                    class="form-select select2-contact @error('retail_contact_id') is-invalid @enderror" required>
                                    <option value="">-- Select Contact --</option>
                                    @foreach ($contacts as $c)
                                        <option value="{{ $c->id }}"
                                            {{ old('retail_contact_id') == $c->id ? 'selected' : '' }}>
                                            {{ trim($c->first_name . ' ' . $c->last_name) }}
                                            @if ($c->company_name) ({{ $c->company_name }}) @endif
                                            — {{ $c->phone }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('retail_contact_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Project Template <span class="text-danger">*</span></label>
                                <select id="template-select" name="retail_project_id"
                                    class="form-select select2-template @error('retail_project_id') is-invalid @enderror" required>
                                    <option value="">-- Select Template --</option>
                                    @foreach ($templates as $t)
                                        <option value="{{ $t->id }}" data-name="{{ $t->name }}"
                                            {{ old('retail_project_id') == $t->id ? 'selected' : '' }}>
                                            {{ $t->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('retail_project_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Project Name <span class="text-danger">*</span></label>
                                <input type="text" id="engagement-name" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}"
                                    placeholder="e.g. Mr. Sharma — Solar Rooftop 5 kW" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Auto-fills from template name; you can override.</small>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Description</label>
                                <textarea name="description" rows="2"
                                    class="form-control @error('description') is-invalid @enderror"
                                    placeholder="Short description of the confirmed project">{{ old('description') }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">SCHEDULE</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Estimated Start</label>
                                <input type="date" name="estimated_start_date"
                                    class="form-control @error('estimated_start_date') is-invalid @enderror"
                                    value="{{ old('estimated_start_date') }}">
                                @error('estimated_start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Estimated End</label>
                                <input type="date" name="estimated_end_date"
                                    class="form-control @error('estimated_end_date') is-invalid @enderror"
                                    value="{{ old('estimated_end_date') }}">
                                @error('estimated_end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Actual Start</label>
                                <input type="date" name="actual_start_date"
                                    class="form-control @error('actual_start_date') is-invalid @enderror"
                                    value="{{ old('actual_start_date') }}">
                                @error('actual_start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Actual End</label>
                                <input type="date" name="actual_end_date"
                                    class="form-control @error('actual_end_date') is-invalid @enderror"
                                    value="{{ old('actual_end_date') }}">
                                @error('actual_end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Status</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    @foreach (['Confirmed', 'In Progress', 'Completed', 'On Hold', 'Cancelled'] as $s)
                                        <option value="{{ $s }}" {{ old('status', 'Confirmed') === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-9">
                                <label class="form-label fw-bold">Notes</label>
                                <input type="text" name="notes"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    value="{{ old('notes') }}"
                                    placeholder="Any extra notes about this project">
                                @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Template Preview --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-secondary fw-bold">
                            <i class="bi bi-diagram-3 me-1"></i> Template Preview
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div id="template-preview-empty" class="text-center text-muted py-4">
                            Select a project template above to preview its phases &amp; tasks.
                        </div>
                        <div id="template-preview" class="d-none">
                            <div class="mb-3 small text-muted" id="template-preview-meta"></div>
                            <div class="phases-container overflow-auto pb-3" style="scrollbar-width: thin;">
                                <div class="d-flex gap-3" id="template-preview-phases" style="min-width: max-content;"></div>
                            </div>
                            <div class="alert alert-info small mt-3 mb-0">
                                <i class="bi bi-info-circle me-1"></i>
                                On confirm, this structure will be copied into the project. You can manage each phase &amp; task afterwards.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4 mb-3">
                    <a href="{{ route('retail.engagements.index') }}"
                        class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">
                        <i class="bi bi-check-circle me-1"></i> CONFIRM PROJECT
                    </button>
                </div>
            </form>
        </section>
    </main>
@endsection

@push('styles')
    <style>
        .preview-phase-card {
            width: 240px; flex-shrink: 0;
            border: 1px solid #dee2e6; border-radius: 12px;
            background: #fff;
        }
        .preview-phase-card .phase-head {
            padding: 12px;
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f3ff 100%);
            border-bottom: 1px solid #e9ecef;
            border-radius: 12px 12px 0 0;
        }
        .preview-task {
            background: #f8f9ff;
            border-left: 3px solid #0d6efd;
            border-radius: 6px;
            padding: 8px 10px;
            font-size: 0.875rem;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function () {
            const templates = @json($templatesPayload);

            $('.select2-contact').select2({ width: '100%', placeholder: '-- Select Contact --', allowClear: true });
            $('.select2-template').select2({ width: '100%', placeholder: '-- Select Template --', allowClear: true });

            function escapeHtml(s) {
                return String(s ?? '').replace(/[&<>"']/g, c => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                }[c]));
            }

            function renderPreview(templateId) {
                const tpl = templates[templateId];
                const $empty = $('#template-preview-empty');
                const $preview = $('#template-preview');
                const $list = $('#template-preview-phases');
                const $meta = $('#template-preview-meta');

                if (!tpl) {
                    $empty.removeClass('d-none');
                    $preview.addClass('d-none');
                    $list.empty();
                    return;
                }

                let totalTasks = 0;
                tpl.phases.forEach(p => totalTasks += p.tasks.length);
                $meta.html(
                    '<strong>' + escapeHtml(tpl.name) + '</strong> &middot; ' +
                    tpl.phases.length + ' phase(s), ' + totalTasks + ' task(s)'
                );

                $list.empty();
                tpl.phases.forEach(function (phase, idx) {
                    let tasksHtml = '';
                    if (phase.tasks.length) {
                        phase.tasks.forEach(function (t) {
                            tasksHtml += '<div class="preview-task mb-2">' + escapeHtml(t.name) + '</div>';
                        });
                    } else {
                        tasksHtml = '<p class="text-muted small text-center">No tasks</p>';
                    }
                    const html = `
                        <div class="preview-phase-card">
                            <div class="phase-head d-flex align-items-center gap-2">
                                <span class="badge rounded-pill bg-primary px-3">${String(idx + 1).padStart(2, '0')}</span>
                                <div>
                                    <div class="fw-bold text-primary small">${escapeHtml(phase.name)}</div>
                                    <div class="small text-muted">${phase.tasks.length} task${phase.tasks.length !== 1 ? 's' : ''}</div>
                                </div>
                            </div>
                            <div class="p-3">${tasksHtml}</div>
                        </div>`;
                    $list.append(html);
                });

                $empty.addClass('d-none');
                $preview.removeClass('d-none');
            }

            $('#template-select').on('change', function () {
                const id = $(this).val();
                renderPreview(id);

                // Auto-fill project name if user hasn't typed anything custom
                const $name = $('#engagement-name');
                const tpl = templates[id];
                if (tpl && (!$name.val() || $name.data('autofilled'))) {
                    $name.val(tpl.name).data('autofilled', true);
                }
            });

            $('#engagement-name').on('input', function () {
                $(this).removeData('autofilled');
            });

            // Initial render if a template was preselected (e.g. validation error)
            const initial = $('#template-select').val();
            if (initial) renderPreview(initial);
        });
    </script>
@endpush
