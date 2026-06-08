@extends('layouts.main')
@section('title', 'Edit Department')

@section('content')

    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Edit Department',
            'breadcrumbs' => [
                'Department Master' => route('department.index'),
                'Edit' => null,
            ],
            'back_url' => route('department.index'),
        ])

        @include('partials.alert.index')

        <section class="section">

            <form action="{{ route('department.update', $department->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold">
                            <i class="bi bi-pencil-square me-1"></i> Edit Department Details
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        <h5 class="fw-bold border-bottom pb-2 mb-3 text-secondary" style="font-size: 1rem;">DEPARTMENT DETAILS</h5>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Department Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $department->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Remarks</label>
                                <textarea name="remarks" class="form-control @error('remarks') is-invalid @enderror"
                                    rows="3" placeholder="Enter remarks">{{ old('remarks', $department->remarks) }}</textarea>
                                @error('remarks')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="text-center mt-5 mb-3">
                            <a href="{{ route('department.index') }}"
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
