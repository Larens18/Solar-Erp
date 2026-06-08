@extends('layouts.main')
@section('title', 'Create Govt Project Template')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Create Government Project Template',
            'breadcrumbs' => [
                'Project Master' => route('government.project-master.index'),
                'Create' => null,
            ],
            'back_url' => route('government.project-master.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('government.project-master.store') }}" method="POST">
                @csrf
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold"><i class="bi bi-plus-circle me-1"></i> New Project Template</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Template Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" placeholder="e.g. Rural Solar Pump Scheme" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Description</label>
                                <input type="text" name="description" class="form-control" value="{{ old('description') }}" placeholder="Optional">
                            </div>
                        </div>
                    </div>
                </div>

                @include('government.template._builder', ['phaseMasters' => $phaseMasters, 'existing' => []])

                {{-- Dynamic "Add Site" form (no BOM/Dispatch field) --}}
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold"><i class="bi bi-pin-map me-1"></i> Site Add Form <span class="text-muted fw-normal small">(extra fields captured when adding a site)</span></h5>
                    </div>
                    <div class="card-body p-4">
                        @include('retail.partials.form_builder', [
                            'builderId'    => 'siteFormBuilder',
                            'inputName'    => 'site_form_json',
                            'title'        => 'Site Fields (optional)',
                            'excludeTypes' => ['bom', 'dispatch'],
                            'initial'      => json_decode(old('site_form_json') ?? '[]', true) ?: [],
                        ])
                    </div>
                </div>

                <div class="text-center mb-4">
                    <a href="{{ route('government.project-master.index') }}" class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">SAVE TEMPLATE</button>
                </div>
            </form>
        </section>
    </main>
@endsection
