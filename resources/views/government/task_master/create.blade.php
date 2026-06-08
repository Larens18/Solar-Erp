@extends('layouts.main')
@section('title', 'Create Govt Task')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Create Government Task',
            'breadcrumbs' => [
                'Task Master' => route('government.task-master.index'),
                'Create' => null,
            ],
            'back_url' => route('government.task-master.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('government.task-master.store') }}" method="POST">
                @csrf
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold"><i class="bi bi-plus-circle me-1"></i> New Task</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Phase <span class="text-danger">*</span></label>
                                <select name="govt_phase_master_id" class="form-select select2 @error('govt_phase_master_id') is-invalid @enderror" required>
                                    <option value="">Select Phase</option>
                                    @foreach ($phases as $p)
                                        <option value="{{ $p->id }}" {{ old('govt_phase_master_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                                    @endforeach
                                </select>
                                @error('govt_phase_master_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Task Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" placeholder="e.g. Site Survey, Material Dispatch" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Sort Order</label>
                                <input type="number" min="0" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Custom Statuses <span class="text-muted fw-normal">(optional, comma separated)</span></label>
                                <input type="text" name="statuses" class="form-control" value="{{ old('statuses') }}"
                                    placeholder="e.g. Clear, Not Clear, Re-Survey">
                                <small class="text-muted">Every task always has the static lifecycle ({{ implode(', ', \App\Models\GovtTaskMaster::STATIC_STATUSES) }}). Add extra task-specific statuses here to also track a custom status — leave blank for none.</small>
                            </div>
                        </div>

                        <div class="mt-4">
                            @include('retail.partials.form_builder', [
                                'builderId' => 'taskFormBuilder',
                                'inputName' => 'form_schema_json',
                                'initial'   => [],
                                'title'     => 'Form Fields (filled when this task runs on a site)',
                            ])
                        </div>

                        <div class="text-center mt-5 mb-3">
                            <a href="{{ route('government.task-master.index') }}" class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">SAVE</button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
@endsection

@push('scripts')
<script>
    $(document).ready(function () { $('.select2').select2({ width: '100%' }); });
</script>
@endpush
