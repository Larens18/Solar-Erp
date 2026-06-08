@extends('layouts.main')
@section('title', 'Phase Details')

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Phase Details',
            'breadcrumbs' => [
                'Phase Master' => route('retail.phase-master.index'),
                'Details' => null,
            ],
            'back_url' => route('retail.phase-master.index'),
        ])

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="card-title mb-0 text-primary fw-bold">
                        <i class="bi bi-info-circle me-1"></i> {{ $phase->name }}
                    </h5>
                    @if ($phase->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <th width="40%">Phase Name</th><td>: {{ $phase->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Sort Order</th><td>: {{ $phase->sort_order }}</td>
                                    </tr>
                                    <tr>
                                        <th>Created By</th>
                                        <td>: {{ $phase->creator->first_name ?? 'N/A' }} {{ $phase->creator->last_name ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Created At</th><td>: {{ $phase->created_at->format('d M Y, h:i A') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Tasks under this Phase</h6>
                                @if ($phase->tasks->count())
                                    <ol class="mb-0 ps-3">
                                        @foreach ($phase->tasks as $task)
                                            <li class="mb-1">
                                                {{ $task->name }}
                                                @if ($task->status === 'Inactive')
                                                    <span class="badge bg-danger ms-1">Inactive</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ol>
                                @else
                                    <span class="text-muted">No tasks defined yet.</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
