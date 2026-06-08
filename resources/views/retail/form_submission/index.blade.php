@extends('layouts.main')
@section('title', 'Task Form Submissions')

@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>Task Form Submissions</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('retail.dashboard') }}">Retail</a></li>
                    <li class="breadcrumb-item active">Form Submissions</li>
                </ol>
            </nav>
        </div>

        @include('partials.alert.index')

        <section class="section">
            @can('Retail-FormSubmission-Index')
            {{-- Filters --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <form method="GET" action="{{ route('retail.form-submissions.index') }}" class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Search</label>
                            <input type="text" name="q" class="form-control form-control-sm"
                                value="{{ $filters['q'] ?? '' }}" placeholder="Project name / customer / phone">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Status</label>
                            <select name="status" class="form-select form-select-sm no-select2">
                                <option value="">All</option>
                                @foreach ($statuses as $s)
                                    <option value="{{ $s }}" {{ ($filters['status'] ?? '') === $s ? 'selected' : '' }}>
                                        {{ $s }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Template</label>
                            <select name="template_id" class="form-select form-select-sm no-select2">
                                <option value="">All Templates</option>
                                @foreach ($templates as $t)
                                    <option value="{{ $t->id }}" {{ ($filters['template_id'] ?? '') == $t->id ? 'selected' : '' }}>
                                        {{ $t->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">From</label>
                            <input type="date" name="from" class="form-control form-control-sm"
                                value="{{ $filters['from'] ?? '' }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">To</label>
                            <input type="date" name="to" class="form-control form-control-sm"
                                value="{{ $filters['to'] ?? '' }}">
                        </div>
                        <div class="col-md-12 d-flex flex-wrap gap-2 align-items-center mt-1">
                            <div class="form-check me-2">
                                <input class="form-check-input" type="checkbox" id="only_with_submissions"
                                    name="only_with_submissions" value="1"
                                    {{ !empty($filters['only_with_submissions']) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="only_with_submissions">
                                    Only projects with submissions
                                </label>
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="bi bi-funnel"></i> Apply Filters
                            </button>
                            <a href="{{ route('retail.form-submissions.index') }}" class="btn btn-sm btn-outline-secondary">
                                Reset
                            </a>
                            <span class="ms-auto small text-muted">
                                {{ $engagements->count() }} project{{ $engagements->count() === 1 ? '' : 's' }}
                            </span>
                        </div>
                    </form>
                </div>
            </div>

            @include('retail.form_submission._project_cards', ['engagements' => $engagements])
            @endcan
        </section>
    </main>
@endsection
