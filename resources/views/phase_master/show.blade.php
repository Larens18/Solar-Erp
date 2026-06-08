@extends('layouts.main')
@section('title', 'Phase Details')

@section('content')
    <main id="main" class="main">
        {{-- <div class="dashboard-header pagetitle">
            <h1>Phase Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('phase-master.index') }}">Phase Master</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ol>
            </nav>
        </div>
         --}}


           @include('partials.card_header', [
            'title' => 'Phase Master Details',
            'breadcrumbs' => [
                'Phase Master' => route('phase-master.index'),
                'Details' => null,
            ],
            'back_url' => route('phase-master.index'),
            'edit_url' =>  null,
            'edit_label' => 'Edit Phase'
        ])
        
        {{-- <section class="section">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body d-flex justify-content-end py-3">
                            <a href="{{ route('phase-master.index') }}" class="btn btn-secondary me-2 shadow-sm">
                                <i class="bi bi-arrow-left"></i> Back to List
                            </a>
                            @if ($phase->deleted_at == null)
                                <a href="{{ route('phase-master.edit', $phase->id) }}" class="btn btn-primary shadow-sm">
                                    <i class="bi bi-pencil-square"></i> Edit Phase
                                </a>
                            @endif
                        </div>
                    </div>
                </div> --}}

                {{-- Phase Information Card --}}
                <div class="col-lg-12">
                    <div class="card pt-4 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0 text-primary">Phase Information</h4>
                                <div>
                                    @if ($phase->deleted_at == null)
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
                                <table class="table table-bordered align-middle">
                                    <tbody>
                                        <tr>
                                            <th style="width: 30%; background-color: #f8f9fa;">Phase Name</th>
                                            <td class="fw-bold">{{ $phase->name }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Phase Type</th>
                                            <td>
                                                <span class="badge border-secondary border text-secondary">
                                                    {{ $phase->phase_type }}
                                                </span>
                                            </td>
                                        </tr>
                                        {{-- <tr>
                                            <th style="background-color: #f8f9fa;">Sequence Order</th>
                                            <td>{{ $phase->sequence_order }}</td>
                                        </tr> --}}
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Is Mandatory?</th>
                                            <td>
                                                @if ($phase->is_mandatory)
                                                    <span class="text-primary fw-bold"><i
                                                            class="bi bi-check2-square me-1"></i> YES</span>
                                                @else
                                                    <span class="text-muted">NO</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $phase->created_at ? $phase->created_at->format('d M, Y | h:i A') : 'N/A' }}
                                            </td>
                                        </tr>
                                       
                                    </tbody>
                                </table>
                            </div>

                            {{-- Description Section --}}
                            <div class="mt-4 p-3 bg-light rounded border-start border-4 border-primary">
                                <h6 class="fw-bold"><i class="bi bi-info-circle me-2"></i>Description:</h6>
                                <p class="mb-0 text-dark">
                                    {{ $phase->description ?? 'No description provided for this phase.' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
