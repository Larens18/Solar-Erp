@extends('layouts.main')
@section('title', 'Create BOM')

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Create BOM',
            'breadcrumbs' => [
                'BOM Master' => route('retail.bom-master.index'),
                'Create' => null,
            ],
            'back_url' => route('retail.bom-master.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('retail.bom-master.store') }}" method="POST">
                @csrf
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold">
                            <i class="bi bi-plus-circle me-1"></i> New BOM
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">BOM Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}"
                                    placeholder="e.g. 3kW Rooftop Solar Panel - Adani" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Description</label>
                                <input type="text" name="description" class="form-control"
                                    value="{{ old('description') }}"
                                    placeholder="Short note about this BOM (optional)">
                            </div>
                        </div>

                        <div class="mt-4">
                            @include('retail.bom_master._items_builder', [
                                'builderId'   => 'bomItemsCreate',
                                'inputPrefix' => 'items',
                                'initial'     => [],
                            ])
                        </div>

                        <div class="text-center mt-5 mb-3">
                            <a href="{{ route('retail.bom-master.index') }}" class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">SAVE</button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
@endsection
