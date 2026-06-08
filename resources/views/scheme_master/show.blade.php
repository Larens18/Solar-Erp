@extends('layouts.main')
@section('title', 'Scheme Details')

@section('content')

    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Scheme Details',
            'breadcrumbs' => [
                'Scheme Master' => route('scheme-master.index'),
                'Details' => null,
            ],
            'back_url' => route('scheme-master.index'),
        ])

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="card-title mb-0 text-primary fw-bold">
                        <i class="bi bi-info-circle me-1"></i> Scheme Information
                    </h5>
                    <div>
                      
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">
                        {{-- Basic Information --}}
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Basic Information</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <th width="40%">Scheme Name</th>
                                        <td>: {{ $scheme->scheme_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Scheme Code</th>
                                        <td>: {{ $scheme->scheme_code }}</td>
                                    </tr>
                                    <tr>
                                        <th>Project Type</th>
                                        <td>: {{ $scheme->projectType->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>: 
                                            @if($scheme->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        {{-- Metadata --}}
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">System Metadata</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <th width="40%">Created By</th>
                                        <td>: {{ $scheme->creator->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Created At</th>
                                        <td>: {{ $scheme->created_at->format('d M Y, h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Last Updated</th>
                                        <td>: {{ $scheme->updated_at->format('d M Y, h:i A') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        {{-- Remarks --}}
                        <div class="col-md-12">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Remark / Long Description</h6>
                                <div class="text-dark" style="white-space: pre-wrap;">
                                    {{ $scheme->remark ?? 'No remarks provided.' }}
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection
