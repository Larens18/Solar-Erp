@extends('layouts.main')
@section('title', 'State Master')
@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Edit State Master',
            'breadcrumbs' => [
                'State Master' => route('states.index'),
                'Edit' => null,
            ],
            'back_url' => route('states.index'),
        ])

        <section class="section">
            <form action="{{ route('states.update', $state->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- ✅ SECTION : STATE DETAILS --}}
                <div class="card shadow-sm p-4 border-0">
                    <h5 class="fw-bold border-bottom pb-2 mb-3 text-primary text-uppercase">State Details</h5>
                    
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label mb-1"><strong>State Name <span class="text-danger">*</span></strong></label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Enter state name" value="{{ old('name', $state->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="country" class="form-label mb-1"><strong>Country <span class="text-danger">*</span></strong></label>
                            <input type="text" name="country" id="country"
                                class="form-control @error('country') is-invalid @enderror"
                                placeholder="Enter country name" value="{{ old('country', $state->country ?? 'India') }}" required>
                            @error('country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="state_code" class="form-label mb-1"><strong>State Code <span class="text-danger">*</span></strong></label>
                            <input type="text" name="state_code" id="state_code"
                                class="form-control @error('state_code') is-invalid @enderror"
                                placeholder="Enter state code" value="{{ old('state_code', $state->state_code) }}" required>
                            @error('state_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="gst_state_code" class="form-label mb-1"><strong>GST State Code <span class="text-danger">*</span></strong></label>
                            <input type="text" name="gst_state_code" id="gst_state_code"
                                class="form-control @error('gst_state_code') is-invalid @enderror"
                                placeholder="Enter GST state code" value="{{ old('gst_state_code', $state->gst_state_code) }}" required>
                            @error('gst_state_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="remark" class="form-label mb-1"><strong>Remark</strong></label>
                            <textarea name="remark" id="remark" rows="1" class="form-control @error('remark') is-invalid @enderror"
                                placeholder="Enter remark">{{ old('remark', $state->remark) }}</textarea>
                            @error('remark')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- Form Actions --}}
                        <div class="col-12 text-center mt-4 mb-3">
                            <a href="{{ route('states.index') }}"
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
