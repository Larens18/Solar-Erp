@extends('layouts.main')
@section('title', 'Govt Project Template')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Project Template',
            'breadcrumbs' => [
                'Project Master' => route('government.project-master.index'),
                'Details' => null,
            ],
            'back_url' => route('government.project-master.index'),
            'edit_url' => route('government.project-master.edit', $template->id),
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0 text-primary fw-bold"><i class="bi bi-collection me-1"></i> {{ $template->name }}</h5>
                        @if ($template->description)<small class="text-muted">{{ $template->description }}</small>@endif
                    </div>
                    <span class="badge px-3 py-2 {{ $template->status === 'Active' ? 'bg-success' : 'bg-secondary' }}">{{ $template->status }}</span>
                </div>
                <div class="card-body p-4">
                    @forelse ($template->phases as $phase)
                        <div class="border rounded p-3 mb-3">
                            <h6 class="fw-bold text-primary mb-3">
                                <span class="badge bg-primary me-2">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                {{ optional($phase->phaseMaster)->name ?? 'Phase' }}
                            </h6>
                            @if ($phase->tasks->isEmpty())
                                <p class="text-muted small mb-0">No tasks.</p>
                            @else
                                <ul class="list-group list-group-flush">
                                    @foreach ($phase->tasks as $task)
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                            <span><i class="bi bi-check2-square text-secondary me-2"></i>{{ optional($task->taskMaster)->name ?? 'Task' }}</span>
                                            @if ($task->is_bom)
                                                <span class="badge bg-warning-light text-warning border border-warning"><i class="bi bi-stack me-1"></i>BOM Task</span>
                                            @elseif ($task->is_dispatch)
                                                <span class="badge bg-primary-light text-primary border border-primary"><i class="bi bi-truck me-1"></i>Dispatch Task</span>
                                            @else
                                                <span class="badge bg-light text-dark border">Normal</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted text-center py-4 mb-0">This template has no phases.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
@endsection
