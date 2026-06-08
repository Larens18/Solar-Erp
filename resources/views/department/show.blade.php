@extends('layouts.main')
@section('title', 'Department Details')

@section('content')

    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Department Details',
            'breadcrumbs' => [
                'Department Master' => route('department.index'),
                'Details' => null,
            ],
            'back_url' => route('department.index'),
        ])

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="card-title mb-0 text-primary fw-bold">
                        <i class="bi bi-info-circle me-1"></i> Department Information
                    </h5>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">
                        {{-- Basic Information --}}
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Basic Information</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <th width="40%">Department Name</th>
                                        <td>: {{ $department->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>:
                                            @if($department->status === 'Active')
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
                                        <td>: {{ $department->creator->first_name ?? 'N/A' }} {{ $department->creator->last_name ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Created At</th>
                                        <td>: {{ $department->created_at->format('d M Y, h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Last Updated</th>
                                        <td>: {{ $department->updated_at->format('d M Y, h:i A') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        {{-- Remarks --}}
                        <div class="col-md-12">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Remarks</h6>
                                <textarea class="form-control" readonly cols="20" rows="5" style="white-space: pre-wrap;">
                                    {!! $department->remarks ?? 'No remarks provided.' !!}
                                </textarea>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection
