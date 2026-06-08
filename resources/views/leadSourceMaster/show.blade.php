@extends('layouts.main')
@section('title', 'Lead Source Details')
@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Lead Source Details',
            'breadcrumbs' => [
                'Lead Source Master' => route('lead-source-master.index'),
                'Details' => null,
            ],
            'back_url' => route('lead-source-master.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0">Lead Source Information</h4>
                                <div>
                                    @if ($leadSource->status === 'Active')
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Active</span>
                                    @else
                                        <span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i> Inactive</span>
                                    @endif
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th style="width: 35%; background-color: #f8f9fa;">Source Name</th>
                                            <td><strong>{{ $leadSource->source_name }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Remark</th>
                                            <td>{!! nl2br(e($leadSource->remark ?? 'N/A')) !!}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created By</th>
                                            <td>
                                                {{ $leadSource->creator->first_name ?? ($leadSource->creator->name ?? 'N/A') }}
                                                {{ $leadSource->creator->last_name ?? '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $leadSource->created_at ? $leadSource->created_at->format('d M, Y | h:i A') : 'N/A' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
