@extends('layouts.main')
@section('title', 'Create Department')

@section('content')

    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Create Department',
            'breadcrumbs' => [
                'Department Master' => route('department.index'),
                'Create' => null,
            ],
            'back_url' => route('department.index'),
        ])

        @include('partials.alert.index')

        <section class="section">

            <form action="{{ route('department.store') }}" method="POST">
                @csrf

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold">
                            <i class="bi bi-plus-circle me-1"></i> New Department Details
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        <h5 class="fw-bold border-bottom pb-2 mb-3 text-secondary" style="font-size: 1rem;">DEPARTMENT DETAILS</h5>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Department Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" placeholder="Enter department name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Remarks</label>
                                <textarea name="remarks" class="form-control @error('remarks') is-invalid @enderror"
                                    rows="3" placeholder="Enter remarks">{{ old('remarks') }}</textarea>
                                @error('remarks')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="text-center mt-5 mb-3">
                            <a href="{{ route('department.index') }}"
                                class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">
                                SAVE
                            </button>
                        </div>

                    </div>
                </div>

            </form>

        </section>

    </main>

@endsection
