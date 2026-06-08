@extends('layouts.main')
@section('title', 'Edit Task Master')
@section('content')
    <main id="main" class="main">
        {{-- <div class="dashboard-header pagetitle">
            <h1>Edit Task Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('task-master.index') }}">Task Master</a></li>
                    <li class="breadcrumb-item active">Edit Record</li>
                </ol>
            </nav>
        </div> --}}

               @include('partials.card_header', [
            'title' => 'Edit Task Details',
            'breadcrumbs' => [
                'Task Master' => route('task-master.index'),
                'Edit' => null,
            ],
            'back_url' => route('task-master.index'),
          
        ])

        <section class="section">
            {{-- Note: Route change to .update and method PUT --}}
            <form action="{{ route('task-master.update', $taskMaster->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-lg-12">
                        {{-- SECTION 1 : Phase Details --}}
                        <div class="card shadow-sm border-0">
                            <div
                                class="card-header bg-white d-flex justify-content-between align-items-center border-bottom">
                                <h5 class="mb-0 fw-bold text-dark">PHASE DETAILS</h5>
                                {{-- <a href="{{ route('task-master.index') }}" class="btn btn-outline-dark btn-sm fw-bold">
                                    <i class="bi bi-arrow-left"></i> BACK
                                </a> --}}
                            </div>
                            <div class="card-body pt-4">
                                <div class="row g-3">
                                    {{-- Project Type --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small">Project Type: <span
                                                class="text-danger">*</span></label>
                                        <select name="project_type_id" id="project_type_id" class="form-select @error('project_type_id') is-invalid @enderror"
                                            required>
                                            <option value=""></option>
                                            @foreach ($projectTypes as $type)
                                                <option value="{{ $type->id }}" data-project-id="{{ $type->project_id }}"
                                                    {{ (old('project_type_id') ?? $taskMaster->project_type_id) == $type->id ? 'selected' : '' }}>
                                                    {{ $type->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Project Name (Master) --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small">Project Name: <span class="text-danger">*</span></label>
                                        <select name="project_name_id" id="project_name_id" class="form-select" data-old="{{ old('project_name_id') ?? ($taskMaster->project_name_id ?? '') }}">
                                            <option value=""></option>
                                            @foreach ($projectNames as $project)
                                                <option value="{{ $project->id }}"
                                                    {{ (old('project_name_id') ?? ($taskMaster->projectType->project_id ?? '')) == $project->id ? 'selected' : '' }}>
                                                    {{ $project->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Phase Select (Selected value set) --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small">Phase: <span
                                                class="text-danger">*</span></label>
                                        <select name="phase_id" id="phase_id" class="form-select @error('phase_id') is-invalid @enderror"
                                            required>
                                            <option value="">Select Phase</option>
                                            @foreach ($phases as $phase)
                                                <option value="{{ $phase->id }}"
                                                    {{ (old('phase_id') ?? $taskMaster->phase_id) == $phase->id ? 'selected' : '' }}>
                                                    {{ $phase->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Task Type (Selected value set) --}}
                                    {{-- <div class="col-md-4">
                                        <label class="form-label fw-bold small">Task Type: <span
                                                class="text-danger">*</span></label>
                                        <select name="task_type" id="task_type"
                                            class="form-select @error('task_type') is-invalid @enderror" required>
                                            <option value="">Global / Project / Site</option>
                                            <option value="Global"
                                                {{ (old('task_type') ?? $taskMaster->task_type) == 'Global' ? 'selected' : '' }}>
                                                Global</option>
                                            <option value="Project"
                                                {{ (old('task_type') ?? $taskMaster->task_type) == 'Project' ? 'selected' : '' }}>
                                                Project</option>
                                            <option value="Site"
                                                {{ (old('task_type') ?? $taskMaster->task_type) == 'Site' ? 'selected' : '' }}>
                                                Site</option>
                                        </select>
                                    </div> --}}

                                    {{-- Remark --}}
                                    <div class="col-md-8">
                                        <label class="form-label fw-bold small">Remark</label>
                                        <input type="text" name="remark" class="form-control" placeholder="Enter Remark"
                                            value="{{ old('remark') ?? $taskMaster->remark }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 2 : Task Details (Repeater Partial) --}}
                        <div class="card shadow-sm mt-3 border-0">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0 fw-bold text-dark">TASK DETAILS</h5>
                            </div>
                            <div class="card-body">
                                {{-- Hum wahi partial use karenge, data automatic load hoga script se --}}
                                @include('partials.task_detail.create', ['tasks' => $taskMaster->details])

                                {{-- Form Actions --}}
                                <div class="col-12 text-center mt-4 mb-3">
                                    <a href="{{ route('task-master.index') }}"
                                        class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                                    <button type="submit" class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                        UPDATE
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('#project_type_id').select2({
                width: '100%',
                placeholder: 'Select Project Type',
                allowClear: true
            });
            $('#project_name_id').select2({
                width: '100%',
                placeholder: 'Select Project Name',
                allowClear: true
            });
            $('#phase_id, #task_type').select2({
                width: '100%',
                placeholder: 'Select Phase',
                allowClear: true
            });

            // Handle Project Type change to select and filter Project Name
            $('#project_type_id').on('change', function() {
                var selectedOption = $(this).find(':selected');
                var projectId = selectedOption.data('project-id');
                
                // Save the original options if not already saved
                if (!window.originalProjectOptions) {
                    window.originalProjectOptions = $('#project_name_id option').clone();
                }

                if (projectId) {
                    // Empty and re-add only matching
                    $('#project_name_id').empty();
                    $('#project_name_id').append('<option value=""></option>');
                    
                    window.originalProjectOptions.each(function() {
                        if ($(this).val() == projectId) {
                            $('#project_name_id').append($(this).clone());
                        }
                    });
                    
                    // Select the matching one and refresh Select2
                    var oldVal = $('#project_name_id').attr('data-old');
                    $('#project_name_id').val(oldVal ? oldVal : projectId).trigger('change');
                    $('#project_name_id').removeAttr('data-old'); // Clear after first use
                } else {
                    // Restore all options
                    $('#project_name_id').empty().append(window.originalProjectOptions.clone());
                    var oldVal = $('#project_name_id').attr('data-old') || '';
                    $('#project_name_id').val(oldVal).trigger('change');
                    $('#project_name_id').removeAttr('data-old'); // Clear after first use
                }
            });

            // Trigger change on load
            if ($('#project_type_id').val()) {
                $('#project_type_id').trigger('change');
            }

            // Show validation errors as SweetAlert
            @if ($errors->any())
                let errorMessages = '';
                @foreach ($errors->all() as $error)
                    errorMessages += '{{ $error }}\n';
                @endforeach
                
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: errorMessages,
                    confirmButtonText: 'OK'
                });
            @endif
        });
    </script>
@endpush
