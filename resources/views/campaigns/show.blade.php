@extends('layouts.main')

@section('title', 'Campaign Details')

@section('content')
    <style>
        table thead th {
            text-align: left !important;
        }
    </style>
    <main id="main" class="main">

        {{-- HEADER --}}
        @include('partials.card_header', [
            'title' => 'Campaign Details',
        
            'breadcrumbs' => [
                'Campaigns' => route('campaigns.index'),
        
                $campaign->campaign_name => null,
            ],
        
            'back_url' => route('campaigns.index'),
        ])

        <section class="section mt-4">

            {{-- TOP INFO --}}
            <div class="row g-3 mb-4">

                {{-- TOTAL --}}
                <div class="col-md-3">

                    <div class="card shadow-sm border-0">

                        <div class="card-body text-center">

                            <h6 class="text-muted">
                                Total Contacts
                            </h6>

                            <h2 class="fw-bold text-dark">
                                {{ $totalContacts }}
                            </h2>

                        </div>
                    </div>
                </div>

                {{-- DELIVERED --}}
                <div class="col-md-3">

                    <div class="card shadow-sm border-0">

                        <div class="card-body text-center">

                            <h6 class="text-muted">
                                Delivered
                            </h6>

                            <h2 class="fw-bold text-success">
                                {{ $deliveredCount }}
                            </h2>

                        </div>
                    </div>
                </div>

                {{-- FAILED --}}
                <div class="col-md-3">

                    <div class="card shadow-sm border-0">

                        <div class="card-body text-center">

                            <h6 class="text-muted">
                                Failed
                            </h6>

                            <h2 class="fw-bold text-danger">
                                {{ $failedCount }}
                            </h2>

                        </div>
                    </div>
                </div>

                {{-- PENDING --}}
                <div class="col-md-3">

                    <div class="card shadow-sm border-0">

                        <div class="card-body text-center">

                            <h6 class="text-muted">
                                Pending
                            </h6>

                            <h2 class="fw-bold text-warning">
                                {{ $pendingCount }}
                            </h2>

                        </div>
                    </div>
                </div>
            </div>

            {{-- CAMPAIGN DETAILS --}}
            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-white">

                    <h5 class="mb-0 fw-bold">

                        Campaign Information
                    </h5>
                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-4">
                            <label class="text-muted">
                                Campaign Name
                            </label>

                            <h6 class="fw-bold">
                                {{ $campaign->campaign_name }}
                            </h6>
                        </div>

                        <div class="col-md-4">
                            <label class="text-muted">
                                Campaign Type
                            </label>

                            <h6>
                                {!! $campaign->campaign_type_badge !!}
                            </h6>
                        </div>

                        <div class="col-md-4">
                            <label class="text-muted">
                                Created By
                            </label>

                            <h6 class="fw-bold">
                                {{ $campaign->user->name ?? '-' }}
                            </h6>
                        </div>

                        <div class="col-md-4">
                            <label class="text-muted">
                                Group Name
                            </label>

                            <h6 class="fw-bold">
                                {{ $campaign->group->group_name ?? '-' }}
                            </h6>
                        </div>

                        <div class="col-md-4">
                            <label class="text-muted">
                                Template
                            </label>

                            <h6 class="fw-bold">
                                {{ $campaign->template->name ?? '-' }}
                            </h6>
                        </div>

                        <div class="col-md-4">
                            <label class="text-muted">
                                Schedule Time
                            </label>

                            <h6 class="fw-bold">
                                {{ $campaign->schedule_at ? $campaign->schedule_at->format('d M Y h:i A') : '-' }}
                            </h6>
                        </div>

                        <div class="col-md-12">

                            <label class="text-muted">
                                Message
                            </label>

                            <div class="border rounded p-3 bg-light">

                                {!! nl2br(e($campaign->message)) !!}

                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- CONTACTS TABLE --}}
            <div class="card shadow-sm border-0">

                <div class="card-header bg-white">

                    <h5 class="mb-0 fw-bold">

                        Campaign Contacts
                    </h5>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">

                                <tr>

                                    <th>S.No</th>

                                    <th>Name</th>

                                    <th>Phone</th>

                                    <th>Email</th>

                                    <th>Status</th>

                                    <th>Sent Time</th>

                                    <th>Response</th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach ($campaign->items as $item)
                                    <tr>

                                        <td>
                                            {{ $loop->iteration }}
                                        </td>

                                        <td>
                                            {{ $item->contact_name }}
                                        </td>

                                        <td>
                                            {{ $item->contact_number }}
                                        </td>

                                        <td>
                                            {{ $item->contact_email }}
                                        </td>

                                        <td>

                                            @if ($item->status == 'delivered')
                                                <span class="badge bg-success">
                                                    Delivered
                                                </span>
                                            @elseif($item->status == 'failed')
                                                <span class="badge bg-danger">
                                                    Failed
                                                </span>
                                            @else
                                                <span class="badge bg-warning">
                                                    Pending
                                                </span>
                                            @endif

                                        </td>

                                        <td>

                                            {{ $item->sent_at ? \Carbon\Carbon::parse($item->sent_at)->format('d M Y h:i A') : '-' }}

                                        </td>

                                        <td>

                                            <small class="text-muted">

                                                {{ Str::limit($item->response, 60) }}

                                            </small>

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

        </section>

    </main>

@endsection
