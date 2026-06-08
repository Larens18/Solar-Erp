@extends('layouts.main')
@section('title', 'Create Phase Master')

@section('content')
    <main id="main" class="main">

        {{-- <div class="dashboard-header pagetitle">
            <h1>Phase Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('phase-master.index') }}">Phase Master</a></li>
                    <li class="breadcrumb-item active">New Phase</li>
                </ol>
            </nav>
        </div> --}}


        @include('partials.card_header', [
            'title' => 'Phase Master',
            'breadcrumbs' => [
                'Phase Master' => route('phase-master.index'),
                'Create' => null,
            ],
            'back_url' => route('phase-master.index')
           
        ])

        {{-- @include('partials.alert.index') --}}
        <section class="section">
            <form action="{{ route('phase-master.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card shadow-sm border-0">
                            <div
                                class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                                <h5 class="card-title mb-0 text-primary">
                                    <i class="bi bi-plus-circle me-1"></i> Phase DETAILS
                                </h5>
                                {{-- <a href="{{ route('phase-master.index') }}"
                                    class="btn btn-outline-secondary btn-sm shadow-sm">
                                    <i class="bi bi-arrow-left"></i> BACK
                                </a> --}}
                            </div>

                            <div class="card-body p-4">
                                <div class="row g-4">
                                    {{-- Phase Name --}}
                                    <div class="col-md-4">
                                        <label for="name" class="form-label fw-bold">Phase Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="name" id="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            placeholder="Enter Phase Name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Phase Type --}}
                                    <div class="col-md-4">
                                        <label for="phase_type" class="form-label fw-bold">Phase Type <span
                                                class="text-danger">*</span></label>
                                        <select name="phase_type" id="phase_type"
                                            class="form-select select2 @error('phase_type') is-invalid @enderror"
                                            required>
                                            <option value="">Select an Option</option>
                                            <option value="Global" {{ old('phase_type') == 'Global' ? 'selected' : '' }}>
                                                Global
                                            </option>
                                            <option value="Project" {{ old('phase_type') == 'Project' ? 'selected' : '' }}>
                                                Project
                                            </option>
                                            <option value="Site" {{ old('phase_type') == 'Site' ? 'selected' : '' }}>Site
                                            </option>
                                        </select>
                                        @error('phase_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Is Mandatory --}}
                                    <div class="col-md-4">
                                        <label for="is_mandatory" class="form-label fw-bold">Is Mandatory <span
                                                class="text-danger">*</span></label>
                                        <select name="is_mandatory" id="is_mandatory"
                                            class="form-select select2 @error('is_mandatory') is-invalid @enderror"
                                            required>
                                            <option value="">Select an Option</option>
                                            <option value="1" {{ old('is_mandatory') == '1' ? 'selected' : '' }}>Yes
                                            </option>
                                            <option value="0" {{ old('is_mandatory') == '0' ? 'selected' : '' }}>No
                                            </option>
                                        </select>
                                        @error('is_mandatory')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Description --}}
                                    <div class="col-md-8">
                                        <label for="description" class="form-label fw-bold">Description</label>
                                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                            placeholder="Enter description" rows="1">{{ old('description') }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    {{-- Form Actions --}}
                                    <div class="col-12 text-center mt-4 mb-3">
                                        <a href="{{ route('phase-master.index') }}"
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
