@extends('layouts.main')
@section('title', 'District Master')
@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Edit District Master',
            'breadcrumbs' => [
                'District Master' => route('districts.index'),
                'Edit' => null,
            ],
            'back_url' => route('districts.index'),
        ])

        <section class="section">
            <form action="{{ route('districts.update', $district->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                {{-- SECTION : DISTRICT DETAILS --}}
                <div class="card shadow-sm p-4 border-0">
                    <h5 class="fw-bold border-bottom pb-2 mb-3 text-primary text-uppercase">District Details</h5>
                    
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label mb-1"><strong>District Name <span class="text-danger">*</span></strong></label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Enter district name" value="{{ old('name', $district->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="state_id" class="form-label mb-1"><strong>State <span class="text-danger">*</span></strong></label>
                            <select name="state_id" id="state_id" class="form-select @error('state_id') is-invalid @enderror select2" required>
                                <option value="">Select State</option>
                                @foreach($states as $state)
                                    <option value="{{ $state->id }}" {{ old('state_id', $district->state_id) == $state->id ? 'selected' : '' }}>
                                        {{ $state->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('state_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="remark" class="form-label mb-1"><strong>Remark</strong></label>
                            <textarea name="remark" id="remark" rows="3" class="form-control @error('remark') is-invalid @enderror"
                                placeholder="Enter remark">{{ old('remark', $district->remark) }}</textarea>
                            @error('remark')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Form Actions --}}
                        <div class="col-12 text-center mt-4 mb-3">
                            <a href="{{ route('districts.index') }}"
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
