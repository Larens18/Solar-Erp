@extends('layouts.main')
@section('title', 'Godown Details')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Godown Details',
            'breadcrumbs' => [
                'Godown Master' => route('godowns.index'),
                'Details' => null,
            ],
            'back_url' => route('godowns.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                {{-- Godown Information Card --}}
                <div class="col-lg-12">
                    <div class="card pt-4 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0 text-primary">Godown Information</h4>
                                <div>
                                    @if ($godown->deleted_at == null)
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
                                            <th style="width: 30%; background-color: #f8f9fa;">Godown Name</th>
                                            <td class="fw-bold text-dark">{{ $godown->name }}</td>
                                        </tr>

                                        <tr>
                                            <th style="background-color: #f8f9fa;">Contractor</th>
                                            <td>{{ $godown->contractor->name ?? 'Direct / N/A' }}</td>
                                        </tr>

                                        <tr>
                                            <th style="background-color: #f8f9fa;">City</th>
                                            <td>{{ $godown->city ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">State</th>
                                            <td>{{ $godown->state ?? 'N/A' }}</td>
                                        </tr>

                                        <tr>
                                            <th style="background-color: #f8f9fa;">Pincode</th>
                                            <td>
                                                <span class="badge border-primary border text-primary">
                                                    {{ $godown->pincode ?? 'N/A' }}
                                                </span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created By</th>
                                            <td>{{ $godown->creator->name ?? 'N/A' }}</td>
                                        </tr>

                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $godown->created_at ? $godown->created_at->format('d M, Y | h:i A') : 'N/A' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- Address Section --}}
                            <div class="mt-4 p-3 bg-light rounded border-start border-4 border-primary">
                                <h6 class="fw-bold"><i class="bi bi-geo-alt me-2"></i>Full Address:</h6>
                                <p class="mb-0 text-dark">{{ $godown->address ?? 'No address provided' }}</p>
                            </div>

                            {{-- Remark Section --}}
                            <div class="mt-3 p-3 bg-light rounded border-start border-4 border-info">
                                <h6 class="fw-bold"><i class="bi bi-chat-left-text me-2"></i>Remark:</h6>
                                <p class="mb-0 text-dark">{{ $godown->remark ?? 'No remark available' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
