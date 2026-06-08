@extends('layouts.main')
@section('title', 'Edit Project')

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Edit Project',
            'breadcrumbs' => [
                'Projects' => route('retail.engagements.index'),
                'Edit' => null,
            ],
            'back_url' => route('retail.engagements.show', $engagement->id),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('retail.engagements.update', $engagement->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold">
                            <i class="bi bi-pencil-square me-1"></i> Edit Project Details
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">CUSTOMER</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Customer Contact <span class="text-danger">*</span></label>
                                <select name="retail_contact_id"
                                    class="form-select select2-contact @error('retail_contact_id') is-invalid @enderror" required>
                                    <option value="">-- Select Contact --</option>
                                    @foreach ($contacts as $c)
                                        <option value="{{ $c->id }}"
                                            {{ old('retail_contact_id', $engagement->retail_contact_id) == $c->id ? 'selected' : '' }}>
                                            {{ trim($c->first_name . ' ' . $c->last_name) }}
                                            @if ($c->company_name) ({{ $c->company_name }}) @endif
                                            — {{ $c->phone }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('retail_contact_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Source Template</label>
                                <input type="text" class="form-control" value="{{ optional($engagement->template)->name }}" disabled>
                                <small class="text-muted">Template cannot be changed after confirmation.</small>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Project Name <span class="text-danger">*</span></label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $engagement->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Description</label>
                                <textarea name="description" rows="2"
                                    class="form-control @error('description') is-invalid @enderror">{{ old('description', $engagement->description) }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">SCHEDULE</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Estimated Start</label>
                                <input type="date" name="estimated_start_date"
                                    class="form-control @error('estimated_start_date') is-invalid @enderror"
                                    value="{{ old('estimated_start_date', optional($engagement->estimated_start_date)->format('Y-m-d')) }}">
                                @error('estimated_start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Estimated End</label>
                                <input type="date" name="estimated_end_date"
                                    class="form-control @error('estimated_end_date') is-invalid @enderror"
                                    value="{{ old('estimated_end_date', optional($engagement->estimated_end_date)->format('Y-m-d')) }}">
                                @error('estimated_end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Actual Start</label>
                                <input type="date" name="actual_start_date"
                                    class="form-control @error('actual_start_date') is-invalid @enderror"
                                    value="{{ old('actual_start_date', optional($engagement->actual_start_date)->format('Y-m-d')) }}">
                                @error('actual_start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Actual End</label>
                                <input type="date" name="actual_end_date"
                                    class="form-control @error('actual_end_date') is-invalid @enderror"
                                    value="{{ old('actual_end_date', optional($engagement->actual_end_date)->format('Y-m-d')) }}">
                                @error('actual_end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Status</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    @foreach (['Confirmed', 'In Progress', 'Completed', 'On Hold', 'Cancelled'] as $s)
                                        <option value="{{ $s }}"
                                            {{ old('status', $engagement->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-9">
                                <label class="form-label fw-bold">Notes</label>
                                <input type="text" name="notes"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    value="{{ old('notes', $engagement->notes) }}">
                                @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="text-center mt-4 mb-3">
                            <a href="{{ route('retail.engagements.show', $engagement->id) }}"
                                class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">UPDATE</button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('.select2-contact').select2({ width: '100%', placeholder: '-- Select Contact --', allowClear: true });
        });
    </script>
@endpush
