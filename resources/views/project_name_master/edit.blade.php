@extends('layouts.main')
@section('title', 'Edit Project Name Master')

@section('content')
    <main id="main" class="main">
        @include('partials.alert.index')
        @include('partials.card_header', [
            'title' => 'Edit Project Name Master',
            'breadcrumbs' => [
                'Project Name Master' => route('project-name-master.index'),
                'Edit' => null,
            ],
            'back_url' => route('project-name-master.index'),
        ])

        <section class="section">
            <form action="{{ route('project-name-master.update', $project->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card shadow-sm border-0">
                            <div
                                class="card-header bg-light d-flex justify-content-between align-items-center border-bottom">
                                <h5 class="mb-0 fw-bold text-primary">Project Name Details</h5>
                            </div>
                            <div class="card-body pt-4">
                                <div class="row g-3">
                                    {{-- Project Name --}}
                                    <div class="col-md-4">
                                        <label for="name" class="form-label mb-1"><strong>Project Name <span
                                                    class="text-danger">*</span></strong></label>
                                        <input type="text" name="name"
                                            class="form-control @error('name') is-invalid @enderror" id="name"
                                            value="{{ old('name', $project->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Project Name Code --}}
                                    <div class="col-md-4">
                                        <label for="project_name_code" class="form-label mb-1"><strong>Project Name Code <span
                                                    class="text-danger">*</span></strong></label>
                                        <input type="text" name="project_name_code"
                                            class="form-control @error('project_name_code') is-invalid @enderror" id="project_name_code"
                                            value="{{ old('project_name_code', $project->project_name_code) }}" required>
                                        @error('project_name_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Scheme Name --}}
                                    <div class="col-md-4">
                                        <label for="scheme_id" class="form-label mb-1"><strong>Scheme Name <span
                                                    class="text-danger">*</span></strong></label>
                                        <select name="scheme_id" id="scheme_id" class="form-select select2 @error('scheme_id') is-invalid @enderror" required>
                                            <option value="">Select Scheme</option>
                                            @foreach ($schemes as $scheme)
                                                <option value="{{ $scheme->id }}" 
                                                    data-project-type="{{ $scheme->project_type }}"
                                                    {{ old('scheme_id', $project->scheme_id) == $scheme->id ? 'selected' : '' }}>
                                                    {{ $scheme->scheme_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('scheme_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Project Type (Auto Fetch) --}}
                                    <div class="col-md-4">
                                        <label for="project_type" class="form-label mb-1"><strong>Project Type</strong></label>
                                        <input type="text" id="project_type_display" class="form-control" 
                                            placeholder="Auto Fetch" readonly style="background-color: #f8f9fa;">
                                    </div>

                                    {{-- Remark/Description --}}
                                    <div class="col-md-8">
                                        <label for="remark" class="form-label mb-1"><strong>Remark</strong></label>
                                        <textarea name="remark" id="remark" rows="1" class="form-control @error('remark') is-invalid @enderror">{{ old('remark', $project->remark) }}</textarea>
                                        @error('remark')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Form Actions --}}
                                    <div class="col-12 text-center mt-4 mb-3">
                                        <a href="{{ route('project-name-master.index') }}"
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

    <script>
        $(document).ready(function() {
            // Auto-fetch Project Type when Scheme is selected
            $('#scheme_id').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const projectType = selectedOption.data('project-type');
                $('#project_type_display').val(projectType ? projectType : '');
            });

            // Trigger change on load to populate existing value
            if ($('#scheme_id').val()) {
                $('#scheme_id').trigger('change');
            }
        });
    </script>
@endsection
