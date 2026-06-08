@extends('layouts.main')
@section('title', 'Category Master Create')
@section('content')
    <main id="main" class="main">
        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($message = Session::get('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @include('partials.card_header', [
            'title' => 'Add New Item Category Master',
            'breadcrumbs' => [
                'Item Category' => route('categories.index'),
                'Add' => null,
            ],
            'back_url' => route('categories.index'),
            
        ])

        @include('partials.alert.index')
        <section class="section">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0" style="color: #012970;"><i class="bi bi-folder-fill me-2 text-primary"></i>Item Category Details</h5>
                               
                            </div>
                            <div class="card-body pt-4">
                                <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label  mb-0 "><strong>Category Name <span
                                                class="text-danger">*</span></strong></label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" id="name"
                                        placeholder="Enter Category Name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="remark" class="form-label  mb-0 "><strong>Remark</strong></label>
                                    <textarea name="remark" id="remark" rows="1" class="form-control @error('remark') is-invalid @enderror"
                                        placeholder="Enter Remark">{{ old('remark') }}</textarea>
                                    @error('remark')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                    {{-- Form Actions --}}
                                    <div class="col-12 text-center mt-4 mb-3">
                                        <a href="{{ route('categories.index') }}"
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
