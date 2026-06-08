@extends('layouts.main')
@section('title', 'Task Details')

@php
    $typeLabels = [
        'text'          => 'Text',
        'textarea'      => 'Textarea',
        'number'        => 'Number',
        'date'          => 'Date',
        'select'        => 'Dropdown',
        'radio'         => 'Radio',
        'multiselect'   => 'Checkbox group',
        'boolean'       => 'Yes / No',
        'lookup'        => 'Linked dropdown',
        'lookup_multi'  => 'Linked multi-select',
        'bom'           => 'BOM Selection',
    ];

    $sourceLabels = collect(config('form_data_sources', []))
        ->mapWithKeys(fn ($def, $key) => [$key => $def['label'] ?? $key]);

    $schema = optional($task->form)->schema ?? [];
@endphp

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Task Details',
            'breadcrumbs' => [
                'Task Master' => route('retail.task-master.index'),
                'Details' => null,
            ],
            'back_url' => route('retail.task-master.index'),
        ])

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="card-title mb-0 text-primary fw-bold">
                        <i class="bi bi-info-circle me-1"></i> {{ $task->name }}
                    </h5>
                    @if ($task->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </div>
                <div class="card-body p-4">
                    <table class="table table-sm table-borderless mb-4">
                        <tr><th width="25%">Task Name</th><td>: {{ $task->name }}</td></tr>
                        <tr><th>Phase</th><td>: {{ $task->phaseMaster->name ?? 'N/A' }}</td></tr>
                        <tr><th>Sort Order</th><td>: {{ $task->sort_order }}</td></tr>
                        <tr><th>Created By</th><td>: {{ $task->creator->first_name ?? 'N/A' }} {{ $task->creator->last_name ?? '' }}</td></tr>
                        <tr><th>Created At</th><td>: {{ $task->created_at->format('d M Y, h:i A') }}</td></tr>
                        <tr>
                            <th>Form Status</th>
                            <td>:
                                @if (!empty($schema))
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        <i class="bi bi-input-cursor-text me-1"></i>
                                        {{ count($schema) }} field{{ count($schema) === 1 ? '' : 's' }}
                                    </span>
                                @else
                                    <span class="text-muted">No form attached</span>
                                @endif
                            </td>
                        </tr>
                    </table>

                    {{-- Dynamic form preview --}}
                    <div class="border rounded">
                        <div class="px-3 py-2 border-bottom bg-light d-flex justify-content-between align-items-center">
                            <strong class="text-secondary">
                                <i class="bi bi-input-cursor-text me-1"></i> Form Fields
                            </strong>
                            @if (!empty($schema))
                                <a href="{{ route('retail.task-master.edit', $task->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square me-1"></i> Edit Form
                                </a>
                            @endif
                        </div>

                        @if (empty($schema))
                            <div class="p-4 text-center text-muted small">
                                <i class="bi bi-input-cursor-text d-block fs-4 mb-1 text-secondary"></i>
                                No form is attached to this task yet.
                                <div class="mt-2">
                                    <a href="{{ route('retail.task-master.edit', $task->id) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-plus-lg me-1"></i> Add Form Fields
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%" class="text-center">#</th>
                                            <th width="28%">Field</th>
                                            <th width="20%">Type</th>
                                            <th width="10%" class="text-center">Required</th>
                                            <th>Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($schema as $i => $field)
                                            @php
                                                $type   = $field['type'] ?? 'text';
                                                $opts   = $field['options'] ?? [];
                                                $source = $field['source'] ?? '';
                                            @endphp
                                            <tr>
                                                <td class="text-center text-muted">{{ $i + 1 }}</td>
                                                <td>
                                                    <div class="fw-semibold text-dark">{{ $field['label'] ?? '-' }}</div>
                                                    <code class="small text-muted">{{ $field['key'] ?? '' }}</code>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border">
                                                        {{ $typeLabels[$type] ?? $type }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    @if (!empty($field['required']))
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Yes</span>
                                                    @else
                                                        <span class="text-muted">—</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if (in_array($type, ['select','radio','multiselect'], true) && !empty($opts))
                                                        <div class="d-flex flex-wrap gap-1">
                                                            @foreach ($opts as $o)
                                                                <span class="badge bg-secondary-subtle text-dark border">{{ $o }}</span>
                                                            @endforeach
                                                        </div>
                                                    @elseif (in_array($type, ['lookup','lookup_multi'], true))
                                                        <span class="small">
                                                            Source:
                                                            <strong class="text-primary">
                                                                {{ $sourceLabels[$source] ?? ($source ?: '—') }}
                                                            </strong>
                                                        </span>
                                                    @elseif (!empty($field['placeholder']))
                                                        <span class="text-muted small">{{ $field['placeholder'] }}</span>
                                                    @else
                                                        <span class="text-muted">—</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
