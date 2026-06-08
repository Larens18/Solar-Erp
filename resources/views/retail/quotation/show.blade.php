@extends('layouts.main')
@section('title', 'Quotation Details')

@section('content')
<main id="main" class="main bg-light min-vh-100">

    @include('partials.card_header', [
        'title' => 'Quotation Details',
        'breadcrumbs' => [
            'Quotations' => route('retail.quotation.index'),
            'Details' => null,
        ],
        'back_url' => route('retail.quotation.index'),
        'edit_url' => auth()->user()->can('Retail-Quotation-Pdf') ? route('retail.quotation.pdf', $quotation->id) : null,
    ])
   
   
    @include('partials.alert.index')

    <section class="section">   
        {{-- TOP BADGES & INFO --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card p-4 mb-0 d-flex flex-row justify-content-between align-items-center border-0 shadow-sm rounded-4">
                    <div>
                        <h3 class="mb-0 fw-black text-primary d-flex align-items-center gap-3">
                            <i class="bi bi-file-earmark-text fs-2"></i>
                            #{{ $quotation->quotation_no }}
                            
                            @if ($quotation->revision_no > 0)
                                <span class="badge bg-info-light text-info border border-info rounded-pill px-3 py-2 fs-6">Revision R{{ $quotation->revision_no }}</span>
                            @else
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-secondary rounded-pill">Original</span>
                            @endif

                            @php
                                $statusColors = [
                                    'Pending' => 'warning',
                                    'Approved' => 'success',
                                    'Rejected' => 'danger',
                                    'Converted' => 'primary',   
                                    'Revised' => 'secondary',
                                ];
                                $color = $statusColors[$quotation->status] ?? 'success';
                            @endphp
                            <span class="badge rounded-pill bg-{{ $color }}-light text-{{ $color }} border border-{{ $color }}">{{ strtoupper($quotation->status) }}</span>
                        </h3>
                    </div>
                    <div class="text-end border-start ps-4">
                        <div class="small text-muted text-uppercase fw-bold" style="letter-spacing: 0.5px;">Created On</div>
                        <h5 class="fw-bold text-dark mb-0">{{ \Carbon\Carbon::parse($quotation->quotation_date)->format('d M, Y') }}</h5>
                    </div>

                    <div class="text-end border-start ps-4">
                        <div class="small text-muted text-uppercase fw-bold" style="letter-spacing: 0.5px;">Created By</div>
                        <h5 class="fw-bold text-dark mb-0">{{ $quotation->creator->name ?? 'N/A' }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <!-- Contact Person -->
            <div class="col-md-6">
                <div class="card h-100 mb-0 border-0 shadow-sm rounded-4 border-start border-primary border-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark mb-3 border-bottom pb-2"><i class="bi bi-person-badge me-2 text-primary"></i>Contact Person Details</h5>
                        <table class="table table-sm table-borderless mb-0">
                            <tr><th style="width: 30%" class="text-muted small text-uppercase">Name</th><td class="fw-bold text-dark">{{ $contact->full_name ?? '-' }}</td></tr>
                            <tr><th class="text-muted small text-uppercase">Email</th><td><a href="mailto:{{ $contact->email ?? 'N/A' }}" class="text-decoration-none">{{ $contact->email ?? 'N/A' }}</a></td></tr>
                            <tr><th class="text-muted small text-uppercase">Mobile</th><td class="fw-semibold">{{ $contact->phone ?? 'N/A' }}</td></tr>
                            <tr><th class="text-muted small text-uppercase">State</th><td class="small">{{ $contact->state ?? 'N/A' }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Enquiry -->
            <div class="col-md-6">
                <div class="card h-100 mb-0 border-0 shadow-sm rounded-4 border-start border-success border-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-file-earmark-text me-2 text-success"></i>Enquiry Details</h5>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill">{{ $enquiry->enq_no ?? '-' }}</span>
                        </div>
                        <table class="table table-sm table-borderless mb-0">
                            <tr><th style="width: 30%" class="text-muted small text-uppercase">Date</th><td class="fw-semibold">{{ $enquiry->enq_date ?? 'N/A' }}</td></tr>
                            <tr><th class="text-muted small text-uppercase">Name</th><td class="fw-bold text-dark">{{ $enquiry->enquiry_name ?? 'N/A' }}</td></tr>
                            <tr><th class="text-muted small text-uppercase">Amount</th><td class="text-success fw-bold"> {{ number_format($enquiry->grand_total_amount ?? 0, 2) }}</td></tr>
                            <tr><th class="text-muted small text-uppercase">Description</th><td class="small fst-italic">{!! strip_tags($enquiry->enquiry_description ?? 'N/A') !!}</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card h-100 mb-0 border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white py-3 border-light">
                        <h6 class="fw-bold text-primary mb-0"><i class="bi bi-building me-2"></i>Buyer Profile</h6>
                    </div>
                    <div class="card-body p-4 bg-light rounded-bottom-4">
                        <table class="table table-sm table-borderless mb-0 bg-transparent">
                            <tr><th style="width: 30%" class="text-muted small text-uppercase">Name</th><td class="fw-bold text-dark">{{ $quotation->buyer_name ?? 'N/A' }}</td></tr>
                            <tr><th class="text-muted small text-uppercase">Mobile</th><td class="fw-semibold">{{ $quotation->buyer_mobile ?? 'N/A' }}</td></tr>
                            <tr><th class="text-muted small text-uppercase">GST</th><td class="fw-semibold">{{ $quotation->buyer_gst ?? 'N/A' }}</td></tr>
                            <tr><th class="text-muted small text-uppercase">Address</th><td class="small">{{ $quotation->buyer_address ?? 'N/A' }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100 mb-0 border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white py-3 border-light">
                        <h6 class="fw-bold text-info mb-0"><i class="bi bi-truck me-2"></i>Consignee Profile</h6>
                    </div>
                    <div class="card-body p-4 bg-light rounded-bottom-4">
                        <table class="table table-sm table-borderless mb-0 bg-transparent">
                            <tr><th style="width: 30%" class="text-muted small text-uppercase">Name</th><td class="fw-bold text-dark">{{ $quotation->consignee_name ?? 'N/A' }}</td></tr>
                            <tr><th class="text-muted small text-uppercase">Mobile</th><td class="fw-semibold">{{ $quotation->consignee_mobile ?? 'N/A' }}</td></tr>
                            <tr><th class="text-muted small text-uppercase">GST</th><td class="fw-semibold">{{ $quotation->consignee_gst ?? 'N/A' }}</td></tr>
                            <tr><th class="text-muted small text-uppercase">Address</th><td class="small">{{ $quotation->consignee_address ?? 'N/A' }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4 border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-light">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-info-square text-primary me-2"></i>General Information</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    {{-- <div class="col-sm-6 col-md-3 border-end-md">
                        <div class="text-muted x-small fw-bold text-uppercase mb-1">Payment Terms</div>
                        <div class="fw-semibold text-dark">{{ $quotation->payment_terms ?? 'N/A' }}</div>
                    </div> --}}
                    <div class="col-sm-6 col-md-3 border-end-md">
                        <div class="text-muted x-small fw-bold text-uppercase mb-1">Terms of Delivery</div>
                        <div class="fw-semibold text-dark">{{ $quotation->delivery_terms ?? 'N/A' }}</div>
                    </div>
                    {{-- <div class="col-sm-6 col-md-3 border-end-md">
                        <div class="text-muted x-small fw-bold text-uppercase mb-1">Dispatch Godown</div>
                        <div class="fw-semibold text-dark">{{ $godowns[$quotation->dispatch_godown]->name ?? 'N/A' }}</div>
                    </div> --}}
                    <div class="col-sm-6 col-md-3">
                        <div class="text-muted x-small fw-bold text-uppercase mb-1">Dispatched Through</div>
                        <div class="fw-semibold text-dark">{{ $quotation->dispatched_through ?? 'N/A' }}</div>
                    </div>
                    
                    <div class="col-sm-6 col-md-3 border-end-md pt-2 mt-0">
                        <div class="text-muted x-small fw-bold text-uppercase mb-1">Delivery Note</div>
                        <div class="fw-semibold text-dark">{{ $quotation->delivery_note ?? 'N/A' }}</div>
                    </div>
                    <div class="col-sm-6 col-md-3 border-end-md pt-2 mt-0">
                        <div class="text-muted x-small fw-bold text-uppercase mb-1">Dispatch Doc No</div>
                        <div class="fw-semibold text-dark">{{ $quotation->dispatch_doc_no ?? 'N/A' }}</div>
                    </div>
                    <div class="col-sm-6 col-md-3 pt-2 mt-0">
                        <div class="text-muted x-small fw-bold text-uppercase mb-1">Delivery Note Date</div>
                        <div class="fw-semibold text-dark">{{ $quotation->delivery_note_date ? \Carbon\Carbon::parse($quotation->delivery_note_date)->format('d M Y') : '-' }}</div>
                    </div>
                    
                    @if($quotation->declaration)
                    <div class="col-12 mt-4 pt-3 border-top">
                        <div class="text-muted x-small fw-bold text-uppercase mb-2">Declaration</div>
                        <div class="p-3 bg-light rounded-3 text-dark small fst-italic border-start border-3 border-secondary">{{ $quotation->declaration }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ITEM DETAILS --}}
        <div class="card mb-4 border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 border-light d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam text-primary me-2"></i>Line Items</h6>
                <span class="badge bg-primary rounded-pill px-3">{{ $quotation->total_items }} Items / {{ $quotation->total_kits }} Kits</span>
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
                        @forelse ($quotation->items as $index => $item)
                            <tr class="border-light small">
                                <td class="ps-4 fw-semibold text-muted">{{ $index + 1 }}</td>
                                <td><span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill">{{ ucfirst($item->type) }}</span></td>
                                <td class="py-2">
                                    <div class="fw-bold text-dark">{{ $item->item_name ?? ($item->kit_name ?? '-') }}</div>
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
                                    <div class="text-truncate extra-small text-muted" style="white-space: normal; word-break: break-word; max-width: 220px;" title="{{ $item->remarks_item }}">{{ $item->remarks_item ?? 'N/A' }}</div>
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

        {{-- SUMMARY & BOTTOM SECTIONS --}}
        <div class="row g-4 mb-4">
            
            {{-- LEFT SIDE: PAYMENT, REMARKS, ATTACHMENTS --}}
            <div class="col-lg-8 d-flex flex-column gap-4">
                
                {{-- TERMS OF PAYMENT --}}
                <div class="card mb-0 border-0 shadow-sm rounded-4 flex-fill">
                    <div class="card-header bg-white py-3 border-light">
                        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-credit-card text-primary me-2"></i>Terms of Payment</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-borderless table-striped mb-0 small custom-align-table">
                                <thead class="bg-light text-muted x-small text-uppercase">
                                    <tr>
                                        <th>Payment Type</th>
                                        <th>Payment Percentage</th>
                                        <th>Payment Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($quotation->payments as $payment)
                                        <tr>
                                            <td class="py-2"><span class="badge bg-info bg-opacity-10 text-info border border-info rounded-pill px-3 py-1">{{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</span></td>
                                            <td class="fw-bold text-success py-2">{{ $payment->percentage }}%</td>
                                            <td class="text-muted py-2" style="white-space: normal; word-break: break-word; max-width: 220px;">{{ $payment->remark ?? 'N/A' }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center text-muted py-3">No payment terms defined.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 pt-3 border-top">
                            <div class="d-flex justify-content-between mb-2 small">
                                {{-- <span class="text-muted fw-bold text-uppercase x-small">Total Allocation</span>
                                <span class="text-success fw-bold">{{ $quotation->payments->sum('percentage') }}%</span> --}}
                            </div>
                            {{-- <div class="progress rounded-pill" style="height: 8px;"> --}}
                                {{-- <div class="progress-bar bg-success" style="width: {{ $quotation->payments->sum('percentage') }}%"></div> --}}
                            {{-- </div> --}}
                        </div>
                    </div>
                </div>

                {{-- REMARKS --}}
                <div class="card mb-0 border-0 shadow-sm rounded-4 flex-fill">
                    <div class="card-header bg-white py-3 border-light">
                        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-chat-left-text text-primary me-2"></i>Remarks</h6>
                    </div>
                    <div class="card-body p-4 bg-light rounded-bottom-4">
                        <p class="text-dark small mb-0 fst-italic" style="line-height: 1.6;">
                            {!! nl2br(e($quotation->remarks ?: 'No specific remarks mentioned for this quotation.')) !!}
                        </p>
                    </div>
                </div>

                {{-- ATTACHMENTS --}}
                <div class="card mb-0 border-0 shadow-sm rounded-4 flex-fill">
                    <div class="card-header bg-white py-3 border-light">
                        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-paperclip text-primary me-2"></i>Attachments</h6>
                    </div>
                    <div class="card-body p-4">
                        @if ($quotation->attachments && $quotation->attachments->count())
                            <div class="d-flex flex-column gap-3">
                                @foreach ($quotation->attachments as $attachment)
                                    <div class="d-flex align-items-center p-3 border rounded-3 hover-bg-light shadow-sm transition-all bg-white">
                                        <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle me-3">
                                            <i class="bi bi-file-earmark-pdf fs-4"></i>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <a href="{{ asset($attachment->file_path) }}" target="_blank" class="text-dark small fw-bold text-decoration-none text-truncate d-block" title="{{ $attachment->real_file_name }}">
                                                {{ $attachment->real_file_name }}
                                            </a>
                                            <div class="text-muted x-small text-truncate mt-1">{{ $attachment->remark ?? 'No description' }}</div>
                                        </div>
                                        <a href="{{ asset($attachment->file_path) }}" target="_blank" class="btn btn-sm btn-light border btn-icon rounded-circle ms-2 flex-shrink-0" title="View">
                                            <i class="bi bi-eye text-primary"></i>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4 border rounded-3 bg-light text-muted h-100 d-flex flex-column justify-content-center">
                                <i class="bi bi-folder-x fs-1 d-block mb-2 opacity-50"></i>
                                <span class="small">No attachments available</span>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
            
            {{-- RIGHT SIDE: QUOTATION SUMMARY --}}
            <div class="col-lg-4">
                <div class="position-sticky" style="top: 100px;">
                    <div class="card mb-0 border-0 shadow-sm rounded-4 text-white shadow-lg overflow-hidden" style="background: linear-gradient(145deg, #4e84e7ff, #5588ffff);">
                        <div class="card-body p-3 position-relative z-1">
                            <h5 class="fw-bold mb-3 border-bottom border-light border-opacity-25 pb-3 d-flex align-items-center fs-6">
                                <i class="bi bi-receipt me-2 text-white-50"></i>QUOTATION SUMMARY
                            </h5>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-white fw-semibold small">Subtotal (before tax)</span>
                                <span class="fw-bold text-white small">₹ {{ number_format((float)$quotation->total_sub, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-white fw-semibold small">Total Items</span>
                                <span class="fw-bold text-white small">{{ $quotation->total_items }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 border-bottom border-light border-opacity-10 pb-3">
                                <span class="text-white fw-semibold small">Total Kits</span>
                                <span class="fw-bold text-white small">{{ $quotation->total_kits }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 mt-3">
                                <span class="text-white fw-semibold small">Taxable Amount</span>
                                <span class="fw-bold text-white small">₹ {{ number_format((float)$quotation->taxable_amount, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-white fw-semibold small">Total GST ({{ $quotation->total_gst_percent }}%)</span>
                                <span class="fw-bold text-info small">+ ₹ {{ number_format((float)$quotation->gst_tax_amount, 2) }}</span>
                            </div>
                            
                            {{-- GST BREAKUP --}}
                            <div class="px-2 border-start border-info border-opacity-50 border-2 mb-2 ms-2">
                                @if ($quotation->igst_igst_percent > 0)
                                    <div class="d-flex justify-content-between mb-1 text-white" style="font-size: 0.7rem;">
                                        <span>IGST ({{ $quotation->igst_igst_percent }}%)</span>
                                        <span>₹ {{ number_format((float)$quotation->igst_amount, 2) }}</span>
                                    </div>
                                @else
                                    <div class="d-flex justify-content-between mb-1 text-white" style="font-size: 0.7rem;">
                                        <span>CGST ({{ $quotation->cgst_cgst_percent }}%)</span>
                                        <span>₹ {{ number_format((float)$quotation->cgst_amount, 2) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between text-white" style="font-size: 0.7rem;">
                                        <span>SGST ({{ $quotation->sgst_sgst_percent }}%)</span>
                                        <span>₹ {{ number_format((float)$quotation->sgst_amount, 2) }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex justify-content-between mb-3 border-bottom border-light border-opacity-25 pb-3">
                                <span class="text-white fw-semibold small">Round Off</span>
                                <span class="fw-bold text-white small">{{ $quotation->round_off }}</span>
                            </div>
                            
                            <div class="mt-2 text-center bg-white bg-opacity-10 rounded-3 p-3 border border-light border-opacity-25 shadow-sm" style="backdrop-filter: blur(5px);">
                                <h6 class="mb-1 text-white text-uppercase fw-bold" style="letter-spacing: 1px; font-size: 0.75rem;">Grand Total</h6>
                                <h4 class="mb-0 fw-black text-white">₹ {{ number_format((float)$quotation->grand_total_amount, 2) }}</h4>
                            </div>
                        </div>
                        {{-- Decorative background --}}
                        <div class="position-absolute bg-white bg-opacity-10 rounded-circle" style="width: 150px; height: 150px; bottom: -50px; right: -50px; filter: blur(30px); z-index: 0; pointer-events: none;"></div>
                    </div>
                </div>
            </div>
        </div>

        @if ($allVersions->count() > 1)
        <div class="card mb-4 border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 border-light d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Revision History</h6>
                <span class="badge bg-primary rounded-pill px-3">{{ $allVersions->count() }} Versions</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead class="bg-light text-muted x-small fw-bold text-uppercase">
                        <tr>
                            <th class="ps-4 py-3">Version</th>
                            <th class="py-3">Quotation No.</th>
                            <th class="py-3">Date</th>
                            <th class="text-end py-3">Total (₹)</th>
                            <th class="text-center py-3">Status</th>
                            <th class="text-center pe-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($allVersions as $ver)
                            @php
                                $isCurrent = $ver->id === $quotation->id;
                                $vLabel = $ver->revision_no === 0 ? 'Original' : 'R' . $ver->revision_no;
                                $vColor = $statusColors[$ver->status] ?? 'secondary';
                            @endphp
                            <tr class="{{ $isCurrent ? 'bg-primary bg-opacity-10' : '' }}">
                                <td class="ps-4">
                                    <span class="badge {{ $ver->revision_no === 0 ? 'bg-secondary' : 'bg-info' }} rounded-pill px-3 py-2 shadow-sm">{{ $vLabel }}</span>
                                    @if ($isCurrent) <span class="ms-2 text-primary x-small fw-bold text-uppercase">(Current)</span> @endif
                                </td>
                                <td class="fw-bold text-dark">{{ $ver->quotation_no }}</td>
                                <td class="text-muted">{{ \Carbon\Carbon::parse($ver->quotation_date)->format('d M Y') }}</td>
                                <td class="text-end fw-bold text-dark">₹ {{ number_format((float)$ver->grand_total_amount, 2) }}</td>
                                <td class="text-center"><span class="badge bg-{{ $vColor }} rounded-pill px-3 py-2 shadow-sm">{{ $ver->status }}</span></td>
                                <td class="text-center pe-4">
                                    @if (!$isCurrent)
                                        <a href="{{ route('retail.quotation.show', $ver->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View</a>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        @if ($quotation->FollowUpEnquiry->isNotEmpty())
        <div class="card mb-4 border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 border-light">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-telephone-inbound text-primary me-2"></i>Follow Up Details</h6>
            </div>
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead class="bg-light text-muted x-small fw-bold text-uppercase">
                        <tr>
                            <th class="ps-4 py-3">Date & Time</th>
                            <th class="py-3">Client Name</th>
                            <th class="py-3">Followed By</th>
                            <th class="py-3">Type</th>
                            <th class="pe-4 py-3">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($quotation->FollowUpEnquiry as $data)
                            <tr class="border-light">
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($data->follow_date)->format('d M Y') }}</div>
                                    <div class="text-muted x-small"><i class="bi bi-clock me-1"></i>{{ $data->follow_time }}</div>
                                </td>
                                <td class="fw-semibold text-dark">{{ $data->follow_client_name }}</td>
                                <td><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary rounded-pill px-3">{{ $data->followedBy->name ?? '-' }}</span></td>
                                <td><span class="fw-bold text-uppercase small text-dark">{{ $data->follow_type }}</span></td>
                                <td class="text-muted small pe-4">{{ $data->follow_remarks ?? 'N/A' }}</td>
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
    .fw-black { font-weight: 900; }
    .bg-info-light { background-color: rgba(13, 202, 240, 0.1); }
    .bg-dark-light { background-color: rgba(33, 37, 41, 0.1); }
    .x-small { font-size: 0.75rem; }
    .extra-small { font-size: 0.7rem; }
    .hover-bg-light:hover { background-color: #f8f9fa; transform: translateY(-2px); transition: all 0.3s ease; }
    .transition-all { transition: all 0.3s ease; }
    .border-end-md { border-right: 1px solid #dee2e6; }
    @media (max-width: 768px) {
        .border-end-md { border-right: none; border-bottom: 1px solid #dee2e6; padding-bottom: 1rem; margin-bottom: 1rem; }
    }

    /* Custom Center Alignment Table */
    .custom-align-table thead th,
    .custom-align-table tbody td {
        text-align: center !important;
        vertical-align: middle !important;
    }
</style>
@endsection
