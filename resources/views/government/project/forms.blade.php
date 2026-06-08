@extends('layouts.main')
@section('title', 'Forms Filled')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Forms Filled',
            'breadcrumbs' => [
                'Projects' => route('government.projects.index'),
                $project->name => route('government.projects.show', $project->id),
                'Forms' => null,
            ],
            'back_url' => route('government.projects.show', $project->id),
        ])

        @include('partials.alert.index')

        <section class="section">
            <h5 class="text-primary fw-bold mb-1"><i class="bi bi-buildings me-1"></i> {{ $project->name }}</h5>
            <p class="text-muted small">Template: {{ optional($project->template)->name ?? '—' }}</p>

            @include('government.project._tabs', ['tab' => 'forms'])

            @if ($bySite->isEmpty())
                <div class="card border-0 shadow-sm"><div class="card-body text-center text-muted py-5">
                    <i class="bi bi-card-checklist fs-1 d-block mb-2 opacity-50"></i>
                    No forms have been filled on any site yet.
                </div></div>
            @else
                <div class="accordion" id="formsAcc">
                    @foreach ($bySite as $i => $group)
                        @php $site = $group['site']; $subs = $group['submissions']; @endphp
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#fs{{ optional($site)->id }}">
                                    <i class="bi bi-geo-alt me-2 text-primary"></i>
                                    <strong>{{ optional($site)->name ?? 'Site' }}</strong>
                                    <span class="text-muted ms-2 small">{{ optional(optional($site)->district)->name }}
                                        @if (optional($site)->site_code) &middot; ID: {{ $site->site_code }} @endif</span>
                                    <span class="badge bg-primary ms-2">{{ $subs->count() }} form{{ $subs->count() === 1 ? '' : 's' }}</span>
                                </button>
                            </h2>
                            <div id="fs{{ optional($site)->id }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#formsAcc">
                                <div class="accordion-body p-0">
                                    <table class="table table-sm mb-0 align-middle">
                                        <thead class="bg-light"><tr><th>Task</th><th>Phase</th><th>Submitted By</th><th>On</th><th width="90"></th></tr></thead>
                                        <tbody>
                                            @foreach ($subs as $sub)
                                                @php
                                                    $task = $sub->task; $tm = optional($task)->taskMaster;
                                                    $schema = optional(optional($tm)->form)->schema ?? [];
                                                @endphp
                                                <tr>
                                                    <td class="fw-semibold">{{ optional($tm)->name ?? 'Task' }}</td>
                                                    <td class="small text-muted">{{ optional(optional(optional($task)->phase)->phaseMaster)->name ?? '—' }}</td>
                                                    <td class="small">{{ optional($sub->submitter) ? trim(($sub->submitter->first_name ?? '').' '.($sub->submitter->last_name ?? '')) : '—' }}</td>
                                                    <td class="small text-muted">{{ optional($sub->submitted_at)->format('d M Y, h:i A') }}</td>
                                                    <td><button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#sub{{ $sub->id }}">View</button></td>
                                                </tr>
                                                <tr class="collapse" id="sub{{ $sub->id }}">
                                                    <td colspan="5" class="bg-light">
                                                        @if (empty($schema))
                                                            <span class="text-muted small">No form fields.</span>
                                                        @else
                                                            <table class="table table-sm table-borderless mb-0">
                                                                @foreach ($schema as $f)
                                                                    @php $k = $f['key'] ?? null; $type = $f['type'] ?? 'text'; @endphp
                                                                    @continue(!$k || $type === 'bom')
                                                                    @php $val = data_get($sub->data, $k); @endphp
                                                                    <tr>
                                                                        <th width="30%" class="text-secondary">{{ $f['label'] ?? $k }}</th>
                                                                        <td>
                                                                            @if ($type === 'attachment')
                                                                                @php $files = optional($task)->attachments ? $task->attachments->where('field_key', $k) : collect(); @endphp
                                                                                @forelse ($files as $a)
                                                                                    <a href="{{ route('government.task-attachments.download', $a->id) }}" target="_blank" class="badge bg-white text-dark border text-decoration-none me-1 mb-1">
                                                                                        <i class="bi bi-{{ $a->isImage() ? 'image' : 'file-earmark' }} me-1"></i>{{ $a->original_name }}
                                                                                    </a>
                                                                                @empty <span class="text-muted">—</span> @endforelse
                                                                            @elseif ($type === 'multiselect' && is_array($val))
                                                                                {{ implode(', ', $val) ?: '—' }}
                                                                            @elseif ($type === 'boolean')
                                                                                {{ $val === true || $val === '1' || $val === 1 ? 'Yes' : ($val === false || $val === '0' || $val === 0 ? 'No' : '—') }}
                                                                            @else
                                                                                {{ is_array($val) ? implode(', ', $val) : ($val !== null && $val !== '' ? $val : '—') }}
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </table>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
@endsection
