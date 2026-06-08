@extends('layouts.main')
@section('title', 'Edit Govt BOM')

@php
    $initial = $bom->items->map(fn ($i) => [
        'ref_type' => $i->ref_type,
        'ref_id'   => (int) $i->ref_id,
        'label'    => $i->refLabel(),
        'qty'      => (float) $i->qty,
        'remark'   => (string) ($i->remark ?? ''),
    ])->values();
@endphp

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Edit Government BOM',
            'breadcrumbs' => ['BOM Master' => route('government.bom-master.index'), 'Edit' => null],
            'back_url' => route('government.bom-master.index'),
        ])

        @include('partials.alert.index')
        @if ($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <section class="section">
            <form action="{{ route('government.bom-master.update', $bom->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold"><i class="bi bi-pencil-square me-1"></i> Edit BOM</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">BOM Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $bom->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Description</label>
                                <input type="text" name="description" class="form-control" value="{{ old('description', $bom->description) }}">
                            </div>
                        </div>
                    </div>
                </div>

                @include('government.bom_master._items_builder', ['initial' => $initial])

                <div class="text-center my-4">
                    <a href="{{ route('government.bom-master.index') }}" class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">UPDATE BOM</button>
                </div>
            </form>
        </section>
    </main>
@endsection
