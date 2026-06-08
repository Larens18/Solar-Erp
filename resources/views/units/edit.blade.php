@extends('layouts.main')
@section('title', 'Edit Unit')
@section('content')
    <main id="main" class="main">
        {{-- <div class="dashboard-header pagetitle">
            <h1>Edit Unit Master </h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('units.index') }}">Unit Master </a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div> --}}

        
        @include('partials.card_header', [
            'title' => 'Edit Unit Master',
            'breadcrumbs' => [
                'Unit Master' => route('units.index'),
                'Edit' => null,
            ],
            'back_url' => route('units.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('units.update', $unit->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0" style="color: #012970;"><i class="bi bi-box me-2 text-primary"></i>Unit Master Details</h5>
                                {{-- <a href="{{ route('units.index') }}" class="btn btn-outline-dark btn-sm">
                                    <i class="bi bi-arrow-left"></i> Back
                                </a> --}}
                            </div>
                            <div class="card-body pt-4">
                                <div class="row g-3">

                                {{-- Unit Name --}}
                                <div class="col-md-4 pt-3">
                                    <label class="form-label  mb-0 "><strong>Unit Name <span
                                                class="text-danger">*</span></strong></label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $unit->name) }}" placeholder="Enter Unit Name" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Unit Code --}}
                                <div class="col-md-4 pt-3">
                                    <label class="form-label  mb-0 "><strong>Unit Code <span
                                                class="text-danger">*</span></strong></label>
                                    <input type="text" name="code"
                                        class="form-control @error('code') is-invalid @enderror"
                                        value="{{ old('code', $unit->code) }}" placeholder="Enter Unit Code" required>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Unit Type --}}
                                <div class="col-md-4 pt-3">
                                    <label class="form-label  mb-0 "><strong>Unit Type <span
                                                class="text-danger">*</span></strong></label>
                                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                        <option value="">Select Type</option>
                                        <option value="Weight" {{ old('type', $unit->type) == 'Weight' ? 'selected' : '' }}>
                                            Weight</option>
                                        <option value="Count" {{ old('type', $unit->type) == 'Count' ? 'selected' : '' }}>
                                            Count</option>
                                        <option value="Length"
                                            {{ old('type', $unit->type) == 'Length' ? 'selected' : '' }}>
                                            Length</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Unit Allowed (Decimal Logic) --}}
                                <div class="col-md-4 pt-3">
                                    <label class="form-label  mb-0 "><strong>Unit Allowed (Decimal) <span
                                                class="text-danger">*</span></strong></label>
                                    <select name="is_allowed" id="is_allowed" class="form-select" required
                                        onchange="toggleDecimal()">
                                        <option value="1"
                                            {{ old('is_allowed', $unit->is_allowed) == '1' ? 'selected' : '' }}>Yes
                                        </option>
                                        <option value="0"
                                            {{ old('is_allowed', $unit->is_allowed) == '0' ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>

                                {{-- Decimal Point --}}
                                <div class="col-md-4 pt-3">
                                    <label class="form-label  mb-0 "><strong>Decimal Point Upto</strong></label>
                                    <input type="number" name="decimal_point" id="decimal_point" class="form-control"
                                        value="{{ old('decimal_point', $unit->decimal_point) }}" min="0"
                                        max="5">
                                </div>

                                {{-- Remarks --}}
                                <div class="col-md-4 pt-3">
                                    <label class="form-label  mb-0 "><strong>Remarks</strong></label>
                                    <textarea name="remarks" class="form-control" rows="1" placeholder="Enter Remarks">{{ old('remarks', $unit->remarks) }}</textarea>
                                </div>

                                    {{-- Form Actions --}}
                                    <div class="col-12 text-center mt-4 mb-3">
                                        <a href="{{ route('units.index') }}"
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

    {{-- Logic Script --}}
    <script>
        function toggleDecimal() {
            const isAllowed = document.getElementById('is_allowed').value;
            const decimalInput = document.getElementById('decimal_point');

            if (isAllowed == "0") {
                decimalInput.value = 0;
                decimalInput.readOnly = true;
                decimalInput.classList.add('bg-light');
            } else {
                decimalInput.readOnly = false;
                decimalInput.classList.remove('bg-light');
            }
        }

        // Run on page load for initial state
        document.addEventListener('DOMContentLoaded', function() {
            toggleDecimal();
        });
    </script>
@endsection
