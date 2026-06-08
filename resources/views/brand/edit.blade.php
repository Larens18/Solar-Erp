@extends('layouts.main')
@section('title', 'Edit Brand Master ')
@section('content')
    <main id="main" class="main">
        


      
        @include('partials.card_header', [
            'title' => 'Edit Brand Master',
            'breadcrumbs' => [
                'Brand' => route('brands.index'),
                'Edit' => null,
            ],
            'back_url' => route('brands.index'),
            
        ])

        <section class="section">
            <form action="{{ route('brands.update', $brand->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0" style="color: #012970;"><i class="bi bi-tags-fill me-2 text-primary"></i>Brand Details</h5>
                                {{-- <a href="{{ route('brands.index') }}" class="btn btn-outline-dark btn-sm">
                                    <i class="bi bi-arrow-left"></i> Back
                                </a> --}}
                            </div>
                            <div class="card-body pt-4">
                                <div class="row g-3">

                                <div class="col-md-6">
                                    <label for="name" class="form-label  mb-0 "><strong>Brand Name <span
                                                class="text-danger">*</span></strong></label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" id="name"
                                        value="{{ old('name', $brand->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="remark" class="form-label  mb-0 "><strong>Remark </label>
                                    <textarea name="remark" id="remark" rows="1" class="form-control @error('remark') is-invalid @enderror">{{ old('remark', $brand->remark) }}</textarea>
                                    @error('remark')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                    {{-- Form Actions --}}
                                    <div class="col-12 text-center mt-4 mb-3">
                                        <a href="{{ route('brands.index') }}"
                                            class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                                        <button type="submit" class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                            SAVE
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
@endsection
