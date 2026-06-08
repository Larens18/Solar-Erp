@extends('layouts.main')
@section('title', 'Follow Up Details')
@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Follow Up Details',
            'breadcrumbs' => [
                'Follow Up' => route('follow_up.index'),
                'Details' => null,
            ],
            'back_url' => route('follow_up.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                {{-- Left Card: Dealer & Contact Details --}}
                <div class="col-md-5 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-light py-3 border-0">
                            <h5 class="mb-0 text-primary fw-bold">
                                <i class="bi bi-person-badge me-2"></i>Dealer & Contact Details
                            </h5>
                        </div>
                        <div class="card-body pt-4">
                            <table class="table table-borderless align-middle">
                                <tbody>
                                    <tr class="border-bottom">
                                        <th class="fw-bold text-muted py-3" width="35%">Dealer Name</th>
                                        <td class="py-3 text-dark fw-semibold">{{ $data->dealer->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th class="fw-bold text-muted py-3">Contact Name</th>
                                        <td class="py-3 text-dark">{{ $data->follow_client_name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th class="fw-bold text-muted py-3">Mobile</th>
                                        <td class="py-3 text-dark">{{ $data->follow_client_mobile ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="fw-bold text-muted py-3">Email</th>
                                        <td class="py-3 text-dark text-break">{{ $data->follow_client_email ?? 'N/A' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Right Card: Follow Up Details --}}
                <div class="col-md-7 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-light py-3 border-0">
                            <h5 class="mb-0 text-primary fw-bold">
                                <i class="bi bi-info-circle me-2"></i>Follow Up Details
                            </h5>
                        </div>
                        <div class="card-body pt-4">
                            <table class="table table-borderless align-middle">
                                <tbody>
                                    <tr class="border-bottom">
                                        <th class="fw-bold text-muted py-3" width="30%">Follow-up From</th>
                                        <td class="py-3">
                                            @if($data->follow_type_start == 'enquiry' || $data->FollowUpEnquiry)
                                                <span >Enquiry</span>
                                            @elseif($data->follow_type_start == 'offer' || $data->FollowUpQuotation)
                                                <span >Quotation</span>
                                            @else
                                                <span>N/A</span>
                                            @endif
                                        </td>
                                    </tr>
                                    
                                    @if($data->FollowUpEnquiry)
                                    <tr class="border-bottom">
                                        <th class="fw-bold text-muted py-3">Enquiry Number</th>
                                        <td class="py-3 text-primary fw-semibold">{{ $data->FollowUpEnquiry->enq_no }}</td>
                                    </tr>
                                    @endif

                                    @if($data->FollowUpQuotation)
                                    <tr class="border-bottom">
                                        <th class="fw-bold text-muted py-3">Quotation Number</th>
                                        <td class="py-3 text-primary fw-semibold">{{ $data->FollowUpQuotation->quotation_no }}</td>
                                    </tr>
                                    @endif

                                    <tr class="border-bottom">
                                        <th class="fw-bold text-muted py-3">Followed By</th>
                                        <td class="py-3 text-dark fw-semibold">
                                            @if($data->followedBy)
                                                {{ $data->followedBy->name }}{{ $data->followedBy->user_type === 'dealer' ? ' (Dealer)' : '' }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th class="fw-bold text-muted py-3">Date & Time</th>
                                        <td class="py-3 text-dark">
                                            <i class="bi bi-calendar-event me-1 text-primary"></i>
                                            {{ date('d-M-Y', strtotime($data->follow_date)) }} 
                                            &nbsp;&nbsp;
                                            <i class="bi bi-clock me-1 text-primary"></i>
                                            {{ date('h:i A', strtotime($data->follow_time)) }}
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th class="fw-bold text-muted py-3">Follow-up Type</th>
                                        <td class="py-3">
                                            <span class="badge bg-light text-dark border px-3 py-2 fw-semibold">
                                                <i class="bi bi-chat-right-text me-1 text-secondary"></i>
                                                {{ $data->follow_type }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="fw-bold text-muted py-3">Remarks</th>
                                        <td class="py-3 text-dark text-wrap" style="max-width: 400px; word-wrap: break-word;">
                                            {{ $data->follow_remarks ?? 'No remarks added.' }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
