@extends('layouts.main')
@section('title', 'View Enquiry')

@section('content')
    <main id="main" class="main bg-light min-vh-100">
        @include('partials.card_header', [
            'title' => 'Enquiry #' . $enquiry->enq_no,
            'breadcrumbs' => [
                'Enquiry' => route('enquiry.index'),
                'View' => null,
            ],
            'back_url' => route('enquiry.index'),
            'edit_url' => null,
        ])

        @include('partials.alert.index')

        <section class="section">
            {{-- TOP INFO CARD --}}
            <div class="card p-4 mb-4 border-0 shadow-sm rounded-4">
                <div
                    class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom pb-3 mb-3">
                    <h4 class="mb-0 fw-black text-primary d-flex align-items-center gap-3">
                        <i class="bi bi-file-earmark-text"></i> {{ $enquiry->enquiry_name ?? 'N/A' }}
                        @php
                            $statusColors = [
                                'New' => 'primary',
                                'Quoted' => 'warning',
                                'Follow-up' => 'info',
                                'Won' => 'success',
                                'Lost' => 'danger',
                                'Deferred' => 'secondary',
                            ];
                            $color = $statusColors[$enquiry->status] ?? 'secondary';
                        @endphp
                        <span
                            class="badge rounded-pill bg-{{ $color }} px-3 py-2 fs-6 shadow-sm">{{ $enquiry->status }}</span>
                    </h4>
                    <div class="text-md-end">
                        <div class="small text-muted text-uppercase fw-bold" style="letter-spacing: 0.5px;">Enquiry Date
                        </div>
                        <h6 class="fw-bold text-dark mb-0">{{ \Carbon\Carbon::parse($enquiry->enq_date)->format('d M, Y') }}
                        </h6>
                    </div>
                </div>

                <div class="row g-3 small">
                    <div class="col-sm-6 col-md-3">
                        <small class="text-muted text-uppercase fw-bold x-small">Enquiry No</small>
                        <div class="fw-bold text-dark">{{ $enquiry->enq_no }}</div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <small class="text-muted text-uppercase fw-bold x-small">Dealer</small>
                        <div class="fw-bold text-dark">{{ $enquiry->dealer->name ?? 'N/A' }}</div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <small class="text-muted text-uppercase fw-bold x-small">Dealer Mobile No.</small>
                        <div class="text-dark">{{ $enquiry->dealer_mobile ?? 'N/A' }}</div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <small class="text-muted text-uppercase fw-bold x-small">Dealer Email</small>
                        <div class="text-dark">{{ $enquiry->dealer_email ?? 'N/A' }}</div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <small class="text-muted text-uppercase fw-bold x-small">Dealer Location</small>
                        <div class="text-dark">{{ $enquiry->dealer_city ?? 'N/A' }}, {{ $enquiry->dealer_state ?? 'N/A' }}
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <small class="text-muted text-uppercase fw-bold x-small">Source</small>
                        <div class="text-dark">{{ $enquiry->source ?? 'N/A' }}</div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <small class="text-muted text-uppercase fw-bold x-small">Priority</small>
                        <div class="text-dark">{{ $enquiry->priority ?? 'N/A' }}</div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <small class="text-muted text-uppercase fw-bold x-small">Created By</small>
                        <div class="text-dark">{{ $enquiry->rm->first_name ?? 'N/A' }} {{ $enquiry->rm->last_name ?? '' }}
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <small class="text-muted text-uppercase fw-bold x-small">Enquiry Added By</small>
                        <div class="text-dark">{{ $enquiry->creator->first_name ?? 'N/A' }} {{ $enquiry->creator->last_name ?? '' }}</div>
                    </div>
                    @if (isset($enquiry->enquiry_description) && $enquiry->enquiry_description)
                        <div class="col-12 mt-3 pt-3 border-top">
                            <small class="text-muted text-uppercase fw-bold x-small mb-1 d-block">Description</small>
                            <div class="p-3 bg-light rounded-3 text-dark small">{!! $enquiry->enquiry_description !!}</div>
                        </div>
                    @endif
                </div>
            </div>

            @if ($enquiry->status == 'Lost')
                <div
                    class="card p-4 mb-4 border-0 shadow-sm rounded-4 border-start border-danger border-4 bg-danger bg-opacity-10">
                    <h5 class="text-danger mb-3 fw-bold">
                        <i class="bi bi-x-circle me-2"></i> Lost Enquiry Details
                    </h5>
                    <div class="row g-3 small">
                        <div class="col-md-6">
                            <small class="text-muted text-uppercase fw-bold x-small d-block mb-1">Remarks</small>
                            <div class="fw-semibold text-dark">{{ $enquiry->close_remarks ?? 'N/A' }}</div>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted text-uppercase fw-bold x-small d-block mb-1">Lost Date</small>
                            <div class="fw-bold text-danger">
                                {{ $enquiry->close_date ? \Carbon\Carbon::parse($enquiry->close_date)->format('d-M-Y') : 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- LINE ITEMS --}}
            <div class="card mb-4 border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 border-light d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam text-primary me-2"></i>Line Items</h6>
                    <span class="badge bg-primary rounded-pill px-3">{{ $enquiry->total_items }} Items /
                        {{ $enquiry->total_kits }} Kits</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle table-hover mb-0 custom-align-table">
                        <thead class="bg-light text-muted x-small fw-bold text-uppercase" style="letter-spacing: 0.5px;">
                            <tr>
                                <th>#</th>
                                <th>Type</th>
                                <th>Item / Kit Description</th>
                                <th>HSN</th>
                                <th>Qty</th>
                                <th>Unit</th>
                                <th>Rate (₹)</th>
                                <th>Taxable (₹)</th>
                                <th>GST%</th>
                                <th>Total (₹)</th>
                                <th>Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($enquiry->items as $index => $item)
                                <tr class="border-light small">
                                    <td class="ps-4 fw-semibold text-muted">{{ $index + 1 }}</td>
                                    <td><span
                                            class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill">{{ ucfirst($item->type) }}</span>
                                    </td>
                                    <td class="py-2">
                                        <div class="fw-bold text-dark">{{ $item->item_name ?? ($item->kit_name ?? '-') }}
                                        </div>
                                        <div class="text-muted extra-small">{{ $item->category_capacity }}</div>
                                    </td>
                                    <td><span class="small text-muted">{{ $item->hsn_code ?? '-' }}</span></td>
                                    <td class="fw-bold text-dark">{{ $item->qty }}</td>
                                    <td><span class="text-muted fw-normal small">{{ $item->unit ?? '-' }}</span></td>
                                    <td class="text-muted fw-semibold">{{ number_format($item->quote_price, 2) }}</td>
                                    <td class="text-muted fw-semibold">{{ number_format($item->sub_total, 2) }}</td>
                                    <td class="text-muted fw-semibold">{{ $item->gst_percent }}%</td>
                                    <td class="fw-bold text-primary">{{ number_format($item->total_amount, 2) }}</td>
                                    <td class="pe-4" style="max-width: 150px;">
                                        <div class="text-truncate extra-small text-muted"
                                            style="white-space: normal; word-break: break-word; max-width: 220px;"
                                            title="{{ $item->remarks_item }}">{{ $item->remarks_item ?? 'N/A' }}</div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-5 text-muted small">
                                        <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                                        No line items present.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- BOTTOM ROW: REMARKS/ATTACHMENTS & SUMMARY --}}
            <div class="row g-4 mb-4">
                <div class="col-lg-8 d-flex flex-column gap-4">
                    {{-- REMARKS --}}
                    <div class="card mb-0 border-0 shadow-sm rounded-4 flex-fill">
                        <div class="card-header bg-white py-3 border-light">
                            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-chat-left-text text-primary me-2"></i>Remarks
                            </h6>
                        </div>
                        <div class="card-body p-4 bg-light rounded-bottom-4">
                            <p class="text-dark small mb-0 fst-italic" style="line-height: 1.6;">
                                {!! nl2br(e($enquiry->remarks ?: 'No specific remarks mentioned.')) !!}
                            </p>
                        </div>
                    </div>

                    {{-- ATTACHMENTS --}}
                    <div class="card mb-0 border-0 shadow-sm rounded-4 flex-fill">
                        <div class="card-header bg-white py-3 border-light">
                            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-paperclip text-primary me-2"></i>Attachments
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            @if (isset($attachments) && $attachments->count())
                                <div class="d-flex flex-column gap-3">
                                    @foreach ($attachments as $attachment)
                                        <div
                                            class="d-flex align-items-center p-3 border rounded-3 hover-bg-light shadow-sm transition-all bg-white">
                                            <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle me-3">
                                                <i class="bi bi-file-earmark-pdf fs-4"></i>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <a href="{{ asset($attachment->file_path ?? '') }}" target="_blank"
                                                    class="text-dark small fw-bold text-decoration-none text-truncate d-block"
                                                    title="{{ $attachment->real_file_name ?? '' }}">
                                                    {{ $attachment->real_file_name ?? '' }}
                                                </a>
                                                <div class="text-muted x-small mt-1"
                                                    style="white-space: normal; word-break: break-word;"
                                                    title="{{ $attachment->remark ?? '' }}">
                                                    {{ $attachment->remark ?? 'No description' }}</div>
                                            </div>
                                            <a href="{{ asset($attachment->file_path ?? '') }}" target="_blank"
                                                class="btn btn-sm btn-light border btn-icon rounded-circle ms-2 flex-shrink-0"
                                                title="View">
                                                <i class="bi bi-eye text-primary"></i>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div
                                    class="text-center py-4 border rounded-3 bg-light text-muted h-100 d-flex flex-column justify-content-center">
                                    <i class="bi bi-folder-x fs-1 d-block mb-2 opacity-50"></i>
                                    <span class="small">No attachments available</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- RIGHT SIDE: SUMMARY --}}
                <div class="col-lg-4">
                    <div class="position-sticky" style="top: 100px;">
                        <div class="card mb-0 border-0 shadow-sm rounded-4 text-white shadow-lg overflow-hidden"
                            style="background: linear-gradient(145deg, #4e84e7ff, #5588ffff);">
                            <div class="card-body p-3 position-relative z-1">
                                <h5
                                    class="fw-bold mb-3 border-bottom border-light border-opacity-25 pb-3 d-flex align-items-center fs-6">
                                    <i class="bi bi-receipt me-2 text-white-50"></i>ENQUIRY SUMMARY
                                </h5>

                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white fw-semibold small">Subtotal (before tax)</span>
                                    <span class="fw-bold text-white small">₹
                                        {{ number_format((float) $enquiry->total_sub, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white fw-semibold small">Total Items</span>
                                    <span class="fw-bold text-white small">{{ $enquiry->total_items }}</span>
                                </div>
                                <div
                                    class="d-flex justify-content-between mb-2 border-bottom border-light border-opacity-10 pb-3">
                                    <span class="text-white fw-semibold small">Total Kits</span>
                                    <span class="fw-bold text-white small">{{ $enquiry->total_kits }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2 mt-3">
                                    <span class="text-white fw-semibold small">Taxable Amount</span>
                                    <span class="fw-bold text-white small">₹
                                        {{ number_format((float) $enquiry->taxable_amount, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white fw-semibold small">Total GST
                                        ({{ (float) ($enquiry->total_gst_percent ?? 0) }}%)</span>
                                    <span class="fw-bold text-info small">+ ₹
                                        {{ number_format((float) $enquiry->gst_tax_amount, 2) }}</span>
                                </div>

                                {{-- GST BREAKUP --}}
                                <div class="px-2 border-start border-info border-opacity-50 border-2 mb-2 ms-2">
                                    @if ($enquiry->igst_igst_percent > 0)
                                        <div class="d-flex justify-content-between mb-1 text-white"
                                            style="font-size: 0.7rem;">
                                            <span>IGST ({{ (float) ($enquiry->igst_igst_percent ?? 0) }}%)</span>
                                            <span>₹ {{ number_format((float) $enquiry->igst_amount, 2) }}</span>
                                        </div>
                                    @else
                                        <div class="d-flex justify-content-between mb-1 text-white"
                                            style="font-size: 0.7rem;">
                                            <span>CGST ({{ (float) ($enquiry->cgst_cgst_percent ?? 0) }}%)</span>
                                            <span>₹ {{ number_format((float) $enquiry->cgst_amount, 2) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between text-white" style="font-size: 0.7rem;">
                                            <span>SGST ({{ (float) ($enquiry->sgst_sgst_percent ?? 0) }}%)</span>
                                            <span>₹ {{ number_format((float) $enquiry->sgst_amount, 2) }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div
                                    class="d-flex justify-content-between mb-3 border-bottom border-light border-opacity-25 pb-3">
                                    <span class="text-white fw-semibold small">Round Off</span>
                                    <span class="fw-bold text-white small">{{ $enquiry->round_off }}</span>
                                </div>

                                <div class="mt-2 text-center bg-white bg-opacity-10 rounded-3 p-3 border border-light border-opacity-25 shadow-sm"
                                    style="backdrop-filter: blur(5px);">
                                    <h6 class="mb-1 text-white text-uppercase fw-bold"
                                        style="letter-spacing: 1px; font-size: 0.75rem;">Grand Total</h6>
                                    <h4 class="mb-0 fw-black text-white">₹
                                        {{ number_format((float) $enquiry->grand_total_amount, 2) }}</h4>
                                </div>
                            </div>
                            <div class="position-absolute bg-white bg-opacity-10 rounded-circle"
                                style="width: 150px; height: 150px; bottom: -50px; right: -50px; filter: blur(30px); z-index: 0; pointer-events: none;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($enquiry->FollowUpEnquiry->isNotEmpty())
                {{-- Follow-Up History --}}
                <div class="card shadow-sm border-0 mb-4 rounded-4 overflow-hidden">
                    <div class="card-header bg-white py-3 border-light d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold text-dark mb-0"><i
                                class="bi bi-telephone-forward text-primary me-2"></i>Follow-Up History</h6>
                        <span class="badge bg-primary rounded-pill px-3">{{ $enquiry->FollowUpEnquiry->count() }}
                            Follow-ups</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle table-hover mb-0 custom-align-table">
                            <thead class="bg-light text-muted x-small fw-bold text-uppercase">
                                <tr>
                                    <th>Follow Date & Time</th>
                                    <th>Client Name</th>
                                    <th>Followed By</th>
                                    <th>Type</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($enquiry->FollowUpEnquiry as $data)
                                    <tr class="border-light small">
                                        <td>
                                            <div class="fw-bold text-dark">
                                                {{ \Carbon\Carbon::parse($data->follow_date)->format('d M Y') }}</div>
                                            <div class="text-muted extra-small"><i
                                                    class="bi bi-clock me-1"></i>{{ $data->follow_time }}</div>
                                        </td>
                                        <td class="fw-semibold text-dark">{{ $data->follow_client_name }}</td>
                                        <td><span
                                                class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary rounded-pill px-3">{{ $data->followedBy->name ?? '-' }}</span>
                                        </td>
                                        <td><span
                                                class="fw-bold text-uppercase small text-dark">{{ $data->follow_type }}</span>
                                        </td>
                                        <td class="text-muted small pe-4"
                                            style="max-width: 250px; white-space: normal; word-break: break-word;">
                                            {{ $data->follow_remarks ?? 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </section>
    </main>

    <style>
        .fw-black {
            font-weight: 900;
        }

        .bg-info-light {
            background-color: rgba(13, 202, 240, 0.1);
        }

        .bg-dark-light {
            background-color: rgba(33, 37, 41, 0.1);
        }

        .x-small {
            font-size: 0.75rem;
        }

        .extra-small {
            font-size: 0.7rem;
        }

        .hover-bg-light:hover {
            background-color: #f8f9fa;
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }

        .transition-all {
            transition: all 0.3s ease;
        }

        /* Custom Center Alignment Table */
        .custom-align-table thead th,
        .custom-align-table tbody td {
            text-align: center !important;
            vertical-align: middle !important;
        }
    </style>
@endsection
