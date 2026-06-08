@extends('layouts.main')
@section('title', 'Create HSN Master')
@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Create HSN Master',
            'breadcrumbs' => [
                'HSN Master' => route('hsn-masters.index'),
                'Create' => null,
            ],
            'back_url' => route('hsn-masters.index'),
        ])

        <section class="section">
            <form action="{{ route('hsn-masters.store') }}" method="POST">
                @csrf
                
                {{-- ✅ SECTION : HSN DETAILS --}}
                <div class="card shadow-sm p-4 border-0">
                    <h5 class="mb-0 border-bottom pb-2 mb-3 text-uppercase" style="color: #012970;">
                        <i class="bi bi-hash me-2 fs-5  text-primary"></i>HSN Details
                    </h5>
                    
                    <div class="row g-3">
                        <div class="col-md-4 mb-3">
                            <label for="hsn_code" class="form-label mb-1"><strong>HSN Code <span class="text-danger">*</span></strong></label>
                            <input type="text" name="hsn_code" id="hsn_code"
                                class="form-control @error('hsn_code') is-invalid @enderror"
                                placeholder="Enter HSN code (e.g. 8413, 8471)" value="{{ old('hsn_code') }}" required>
                            @error('hsn_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="gst" class="form-label mb-1"><strong>GST(%) <span class="text-danger">*</span></strong></label>
                            <input type="text" name="gst" id="gst" step="0.01" min="0" max="100"  
                                class="form-control @error('gst') is-invalid @enderror"
                                   oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1');if(parseFloat(this.value) > 100){this.value = 100;}"
                                placeholder="Enter GST percentage (e.g. 18.00)" value="{{ old('gst') }}" required>
                            @error('gst')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="gst" class="form-label mb-1"><strong>Effective Date From <span class="text-danger">*</span></strong></label>
                            <input type="date" name="effective_date" id="effective_date" 
                                class="form-control "
                                 value="{{ old('effective_date', date('Y-m-d')) }}" required>
                            @error('gst')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="remark" class="form-label mb-1"><strong>Remark</strong></label>
                            <textarea name="remark" id="remark" rows="4" class="form-control @error('remark') is-invalid @enderror"
                                placeholder="Enter any additional remarks or descriptions">{{ old('remark') }}</textarea>
                            @error('remark')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Form Actions --}}
                        <div class="col-12 text-center mt-4 mb-3">
                            <a href="{{ route('hsn-masters.index') }}"
                                class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                SAVE
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
@endsection
