@extends('layouts.main')
@section('title', 'Edit Scheme')

@section('content')

    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Edit Scheme',
            'breadcrumbs' => [
                'Scheme Master' => route('scheme-master.index'),
                'Edit' => null,
            ],
            'back_url' => route('scheme-master.index'),
        ])

        @include('partials.alert.index')

        <section class="section">

            <form action="{{ route('scheme-master.update', $scheme->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold">
                            <i class="bi bi-pencil-square me-1"></i> Edit Scheme Details
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        <h5 class="fw-bold border-bottom pb-2 mb-3 text-secondary" style="font-size: 1rem;">SCHEME DETAILS</h5>

                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Scheme Name <span class="text-danger">*</span></label>
                                <input type="text" name="scheme_name" class="form-control" value="{{ old('scheme_name', $scheme->scheme_name) }}" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Scheme Code <span class="text-danger">*</span></label>
                                <input type="text" name="scheme_code" class="form-control" value="{{ old('scheme_code', $scheme->scheme_code) }}" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Project Type <span class="text-danger">*</span></label>
                                <select name="project_type_id" class="form-select select2" required>
                                    <option value="">Select Project Type</option>
                                    @foreach ($projectTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('project_type_id', $scheme->project_type_id) == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Remark</label>
                                <textarea name="remark" class="form-control" rows="3" placeholder="Enter remark">{{ old('remark', $scheme->remark) }}</textarea>
                            </div>

                        </div>

                        <div class="text-center mt-5 mb-3">
                            <a href="{{ route('scheme-master.index') }}"
                                class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">
                                UPDATE
                            </button>
                        </div>

                    </div>
                </div>

            </form>

        </section>

    </main>

@endsection
