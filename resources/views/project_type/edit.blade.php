@extends('layouts.main')
@section('title', 'Edit Project Type Master')

@section('content')
    <main id="main" class="main">
        {{-- <div class="dashboard-header pagetitle">
            <h1>Edit Project Type Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('project-type.index') }}">Project Type Master</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div> --}}

           @include('partials.card_header', [
            'title' => 'Edit Project Type Details',
            'breadcrumbs' => [
                'Project Type Master' => route('project-name-master.index'),
                'create' => null,
            ],
            'back_url' => route('project-name-master.index'),
          
        ])

        <section class="section">
            <form action="{{ route('project-type.update', $projectType->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card shadow-sm border-0">
                            <div
                                class="card-header bg-light d-flex justify-content-between align-items-center border-bottom">
                                <h5 class="mb-0 fw-bold text-primary">Project Type Details</h5>
                                {{-- <a href="{{ route('project-type.index') }}"
                                    class="btn btn-outline-dark btn-sm shadow-sm">
                                    <i class="bi bi-arrow-left"></i> Back
                                </a> --}}
                            </div>
                            <div class="card-body pt-4">
                                <div class="row g-3">
                                    {{-- Project Type Name --}}
                                    <div class="col-md-6">
                                        <label for="name" class="form-label mb-1"><strong>Project Type Name <span
                                                    class="text-danger">*</span></strong></label>
                                        <input type="text" name="name"
                                            class="form-control @error('name') is-invalid @enderror" id="name"
                                            value="{{ old('name', $projectType->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Remark/Description --}}
                                    <div class="col-md-6">
                                        <label for="remark" class="form-label mb-1"><strong>Remark /
                                                Description</strong></label>
                                        <textarea name="remark" id="remark" rows="1" class="form-control @error('remark') is-invalid @enderror">{{ old('remark', $projectType->remark) }}</textarea>
                                        @error('remark')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    {{-- Form Actions --}}
                                    <div class="col-12 text-center mt-4 mb-3">
                                        <a href="{{ route('project-type.index') }}"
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
