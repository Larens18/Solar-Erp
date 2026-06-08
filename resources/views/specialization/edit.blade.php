@extends('layouts.main')
@section('title', 'Specialization Master')
@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Edit Specialization Master',
            'breadcrumbs' => [
                'Specialization Master' => route('specializations.index'),
                'Edit' => null,
            ],
            'back_url' => route('specializations.index'),
        ])

        <section class="section">
            <form action="{{ route('specializations.update', $specialization->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                {{-- SECTION : SPECIALIZATION DETAILS --}}
                <div class="card shadow-sm p-4 border-0">
                    <h5 class="fw-bold border-bottom pb-2 mb-3 text-primary text-uppercase">Specialization Details</h5>
                    
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label mb-1"><strong>Specialization Name <span class="text-danger">*</span></strong></label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Enter specialization name" value="{{ old('name', $specialization->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="remark" class="form-label mb-1"><strong>Remark</strong></label>
                            <input type="text" name="remark" id="remark" class="form-control @error('remark') is-invalid @enderror"
                                placeholder="Enter remark" value="{{ old('remark', $specialization->remark) }}">
                            @error('remark')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Form Actions --}}
                        <div class="col-12 text-center mt-4 mb-3">
                            <a href="{{ route('specializations.index') }}"
                                class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                UPDATE
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
@endsection
