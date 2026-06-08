@extends('layouts.main')
@section('title', 'Edit Govt Phase')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Edit Government Phase',
            'breadcrumbs' => [
                'Phase Master' => route('government.phase-master.index'),
                'Edit' => null,
            ],
            'back_url' => route('government.phase-master.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('government.phase-master.update', $phase->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold"><i class="bi bi-pencil-square me-1"></i> Edit Phase</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Phase Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $phase->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Sort Order</label>
                                <input type="number" min="0" name="sort_order" class="form-control" value="{{ old('sort_order', $phase->sort_order) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Statuses <span class="text-muted fw-normal">(comma separated)</span></label>
                                <input type="text" name="statuses" class="form-control"
                                    value="{{ old('statuses', implode(', ', $phase->statuses ?? [])) }}"
                                    placeholder="e.g. Pending, In Progress, Completed, On Hold">
                                <small class="text-muted">Leave blank to use defaults ({{ implode(', ', \App\Models\GovtPhaseMaster::DEFAULT_STATUSES) }}).</small>
                            </div>
                        </div>
                        <div class="text-center mt-5 mb-3">
                            <a href="{{ route('government.phase-master.index') }}" class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">UPDATE</button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
@endsection
