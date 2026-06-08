@extends('layouts.main')
@section('title', 'New Government Project')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'New Government Project',
            'breadcrumbs' => ['Projects' => route('government.projects.index'), 'Create' => null],
            'back_url' => route('government.projects.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('government.projects.store') }}" method="POST">
                @csrf
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold"><i class="bi bi-plus-circle me-1"></i> Project Details</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Project Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" placeholder="e.g. PM Solar Pump 2026 — Phase II" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Project Template <span class="text-danger">*</span></label>
                                <select name="govt_project_template_id" class="form-select select2 @error('govt_project_template_id') is-invalid @enderror" required>
                                    <option value="">Select template</option>
                                    @foreach ($templates as $t)
                                        <option value="{{ $t->id }}" {{ old('govt_project_template_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Every site in this project is built from this template.</small>
                                @error('govt_project_template_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Status</label>
                                <select name="status" class="form-select no-select2">
                                    @foreach (['Confirmed','In Progress','Completed','On Hold','Cancelled'] as $s)
                                        <option value="{{ $s }}" {{ old('status', 'Confirmed') === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Estimated Start</label>
                                <input type="date" name="estimated_start_date" class="form-control" value="{{ old('estimated_start_date') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Estimated End</label>
                                <input type="date" name="estimated_end_date" class="form-control" value="{{ old('estimated_end_date') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Description / Notes</label>
                                <textarea name="description" rows="2" class="form-control">{{ old('description') }}</textarea>
                            </div>
                        </div>
                        <div class="text-center mt-5 mb-3">
                            <a href="{{ route('government.projects.index') }}" class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">CREATE PROJECT</button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
@endsection

@push('scripts')
<script>$(function(){ $('.select2').select2({ width: '100%' }); });</script>
@endpush
