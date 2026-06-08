@extends('layouts.main')
@section('title', 'Unit Master Details')
@section('content')
    <main id="main" class="main">
        {{-- <div class="dashboard-header pagetitle">
            <h1>Unit Master Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('units.index') }}">Unit Master </a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ol>
            </nav>
        </div> --}}

        @include('partials.card_header', [
            'title' => 'Unit Master Details',
            'breadcrumbs' => [
                'Unit Master' => route('units.index'),
                'Details' => null,
            ],
            'back_url' => route('units.index'),
            // 'edit_url' => $unit->deleted_at == null ? route('units.edit', $unit->id) : null,
            // 'edit_label' => 'Edit Unit'
        ])

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0">Unit Master </h4>
                                <div>
                                    @if ($unit->deleted_at == null)
                                       <span class="badge rounded-pill bg-success-light text-success border border-success px-3">
                                                           Active
                                                        </span>
                                                    @else
                                                        <span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">
                                                          Inactive
                                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th style="width: 35%; background-color: #f8f9fa;">Unit Name</th>
                                            <td><strong>{{ $unit->name }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Unit Code</th>
                                            <td> {{ $unit->code }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Unit Type</th>
                                            <td>{{ $unit->type }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Decimal Allowed</th>
                                            <td>
                                                @if ($unit->is_allowed)
                                                    <span class="text-success fw-bold">Yes</span>
                                                @else
                                                    <span class="text-secondary">No</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Decimal Points Upto</th>
                                            <td>
                                                <span
                                                    class="badge border-primary border text-primary">{{ $unit->decimal_point }}</span>
                                                Decimal Place(s)
                                            </td>
                                        </tr>

                                        {{-- Audit Details Section --}}
                                        <tr>
                                            <th style="background-color: #f8f9fa;"> Created By</th>
                                            <td>{{ $unit->creator->first_name ?? 'System' }}
                                                {{ $unit->creator->last_name ?? '' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;"> Created Date</th>
                                            <td>{{ $unit->created_at ? $unit->created_at->format('d M, Y | h:i A') : 'N/A' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Remarks</th>
                                            <td>{{ $unit->remarks ?? 'No remarks available' }}</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>

                            <div class="text-end mt-4">
                                <a href="{{ route('units.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Back
                                </a>
                                @if ($unit->deleted_at == null)
                                    <a href="{{ route('units.edit', $unit->id) }}" class="btn btn-primary">
                                        <i class="bi bi-pencil-square"></i> Edit Unit
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </section>
    </main>
@endsection
