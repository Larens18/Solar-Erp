@extends('layouts.main')
@section('title', 'Lead Source Master')
@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Edit Lead Source Master',
            'breadcrumbs' => [
                'Lead Source Master' => route('lead-source-master.index'),
                'Edit' => null,
            ],
            'back_url' => route('lead-source-master.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('lead-source-master.update', $leadSource->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                {{-- SECTION : LEAD SOURCE DETAILS --}}
                <div class="card shadow-sm p-4 border-0">
                    <h5 class="fw-bold border-bottom pb-2 mb-3 text-primary text-uppercase">Lead Source Details</h5>
                    
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="source_name" class="form-label mb-1"><strong>Source Name <span class="text-danger">*</span></strong></label>
                            <input type="text" name="source_name" id="source_name"
                                class="form-control @error('source_name') is-invalid @enderror"
                                placeholder="Enter source name" value="{{ old('source_name', $leadSource->source_name) }}" required>
                            @error('source_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="remark" class="form-label mb-1"><strong>Remark</strong></label>
                            <textarea name="remark" id="remark" class="form-control @error('remark') is-invalid @enderror"
                                placeholder="Enter remark">{{ old('remark', $leadSource->remark) }}
                            </textarea>
                            @error('remark')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Form Actions --}}
                        <div class="col-12 text-center mt-4 mb-3">
                            <a href="{{ route('lead-source-master.index') }}"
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
