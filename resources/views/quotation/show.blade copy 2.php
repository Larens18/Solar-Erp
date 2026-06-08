@extends('layouts.main')
@section('title', 'Quotation Details')

@section('content')
<main id="main" class="main">

    @include('partials.card_header', [
        'title' => 'Quotation Details',
        'breadcrumbs' => [
            'Quotations' => route('quotation.index'),
            'Details' => null,
        ],
        'back_url' => route('quotation.index'),
    ])

    @include('partials.alert.index')

    <section class="section">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-lg-5 p-4">
                
                {{-- INVOICE HEADER --}}
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 pb-4 border-bottom">
                    <div class="mb-3 mb-md-0">
                        <h2 class="fw-bolder text-primary mb-2 d-flex align-items-center gap-3">
                            {{ $quotation->quotation_no }}
                            @if ($quotation->revision_no > 0)
                                <span class="badge bg-info bg-opacity-10 text-info border border-info rounded-pill fs-6 px-3 py-1">R{{ $quotation->revision_no }}</span>
                            @else
                                <span class="badge bg-dark bg-opacity-10 text-dark border border-dark rounded-pill fs-6 px-3 py-1">Original</span>
                            @endif
                        </h2>
                        <div class="text-muted fw-semibold">
                            Date: <span class="text-dark">{{ \Carbon\Carbon::parse($quotation->quotation_date)->format('d F Y') }}</span>
                        </div>
                    </div>
                    <div class="text-md-end">
                        @php
                            $statusColors = [
                                'Pending' => 'warning',
                                'Approved' => 'success',
                                'Rejected' => 'danger',
                                'Converted' => 'primary',
                                'Revised' => 'secondary',
                            ];
                            $color = $statusColors[$quotation->status] ?? 'secondary';
                        @endphp
                        <span class="badge bg-{{ $color }} rounded-pill fs-6 px-4 py-2 shadow-sm" style="letter-spacing: 0.5px;">{{ strtoupper($quotation->status) }}</span>
                    </div>
                </div>

                {{-- INFO BLOCKS --}}
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <div class="p-4 bg-light rounded-4 h-100 border border-light shadow-sm">
                            <h6 class="text-uppercase text-primary fw-bolder mb-4" style="letter-spacing: 1px;"><i class="bi bi-person-badge fs-5 me-2 align-middle"></i>Dealer & Enquiry</h6>
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="text-muted fw-semibold" style="width: 40%;">Dealer Name</td>
                                    <td class="text-dark fw-bold">{{ $dealer->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-semibold">Enquiry No</td>
                                    <td class="text-dark">{{ $enquiry->enq_no ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-semibold">Enquiry Name</td>
                                    <td class="text-dark">{{ $enquiry->enquiry_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-semibold pt-2">Amount</td>
                                    <td class="text-success fw-bolder fs-6 pt-2">₹ {{ number_format($enquiry->net_amount ?? 0, 2) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-4 bg-light rounded-4 h-100 border border-light shadow-sm">
                            <h6 class="text-uppercase text-primary fw-bolder mb-4" style="letter-spacing: 1px;"><i class="bi bi-truck fs-5 me-2 align-middle"></i>Buyer & Consignee</h6>
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="text-muted fw-semibold" style="width: 40%;">Buyer Name</td>
                                    <td class="text-dark fw-bold">{{ $quotation->buyer_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-semibold">Buyer Mobile</td>
                                    <td class="text-dark">{{ $quotation->buyer_mobile ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-semibold pt-3">Consignee</td>
                                    <td class="text-dark fw-bold pt-3">{{ $quotation->consignee_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-semibold">Consignee GST</td>
                                    <td class="text-dark">{{ $quotation->consignee_gst ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- GENERAL DETAILS GRID --}}
                <div class="mb-5">
                    <h6 class="text-uppercase text-primary fw-bolder mb-4" style="letter-spacing: 1px;">General Information</h6>
                    <div class="row g-4 bg-white border border-light rounded-4 p-4 shadow-sm mx-0">
                        <div class="col-md-3 col-sm-6">
                            <span class="d-block text-muted small fw-bold mb-1 text-uppercase" style="letter-spacing: 0.5px;">Payment Terms</span>
                            <span class="text-dark fw-semibold">{{ $quotation->payment_terms ?? '-' }}</span>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <span class="d-block text-muted small fw-bold mb-1 text-uppercase" style="letter-spacing: 0.5px;">Delivery Terms</span>
                            <span class="text-dark fw-semibold">{{ $quotation->delivery_terms ?? '-' }}</span>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <span class="d-block text-muted small fw-bold mb-1 text-uppercase" style="letter-spacing: 0.5px;">Dispatch Godown</span>
                            <span class="text-dark fw-semibold">{{ $godowns[$quotation->dispatch_godown]->name ?? '-' }}</span>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <span class="d-block text-muted small fw-bold mb-1 text-uppercase" style="letter-spacing: 0.5px;">Dispatched Through</span>
                            <span class="text-dark fw-semibold">{{ $quotation->dispatched_through ?? '-' }}</span>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <span class="d-block text-muted small fw-bold mb-1 text-uppercase" style="letter-spacing: 0.5px;">Delivery Note</span>
                            <span class="text-dark fw-semibold">{{ $quotation->delivery_note ?? '-' }}</span>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <span class="d-block text-muted small fw-bold mb-1 text-uppercase" style="letter-spacing: 0.5px;">Dispatch Doc No</span>
                            <span class="text-dark fw-semibold">{{ $quotation->dispatch_doc_no ?? '-' }}</span>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <span class="d-block text-muted small fw-bold mb-1 text-uppercase" style="letter-spacing: 0.5px;">Delivery Note Date</span>
                            <span class="text-dark fw-semibold">{{ $quotation->delivery_note_date ? \Carbon\Carbon::parse($quotation->delivery_note_date)->format('d M Y') : '-' }}</span>
                        </div>
                        @if($quotation->declaration)
                        <div class="col-12 mt-4 pt-4 border-top border-light">
                            <span class="d-block text-muted small fw-bold mb-2 text-uppercase" style="letter-spacing: 0.5px;">Declaration</span>
                            <div class="p-3 bg-light rounded text-dark small fst-italic">{{ $quotation->declaration }}</div>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- ITEMS TABLE --}}
                <div class="mb-5">
                    <h6 class="text-uppercase text-primary fw-bolder mb-4" style="letter-spacing: 1px;">Item Details</h6>
                    <div class="table-responsive rounded-4 border shadow-sm">
                        <table class="table table-borderless align-middle mb-0">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th class="py-3 px-4 rounded-top-start fw-semibold">#</th>
                                    <th class="py-3 fw-semibold">Type</th>
                                    <th class="py-3 fw-semibold">Item / Kit</th>
                                    <th class="py-3 fw-semibold">HSN</th>
                                    <th class="py-3 text-end fw-semibold">Qty</th>
                                    <th class="py-3 fw-semibold">Unit</th>
                                    <th class="py-3 text-end fw-semibold">Rate</th>
                                    <th class="py-3 text-end fw-semibold">Taxable</th>
                                    <th class="py-3 text-end fw-semibold">GST %</th>
                                    <th class="py-3 px-4 text-end rounded-top-end fw-bold">Total (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($quotation->items as $index => $item)
                                    <tr class="border-bottom border-light {{ $loop->even ? 'bg-light bg-opacity-50' : '' }}">
                                        <td class="px-4 py-3">{{ $index + 1 }}</td>
                                        <td class="py-3"><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary rounded-pill px-3">{{ ucfirst($item->type) }}</span></td>
                                        <td class="py-3">
                                            <div class="fw-bold text-dark">{{ $item->item_name ?? ($item->kit_name ?? '-') }}</div>
                                            <div class="small text-muted">{{ $item->category_capacity }}</div>
                                            @if($item->remarks_item)
                                                <div class="small text-info fst-italic mt-1"><i class="bi bi-info-circle me-1"></i>{{ $item->remarks_item }}</div>
                                            @endif
                                        </td>
                                        <td class="py-3">{{ $item->hsn_code ?? '-' }}</td>
                                        <td class="py-3 text-end fw-semibold">{{ $item->qty }}</td>
                                        <td class="py-3">{{ $item->unit }}</td>
                                        <td class="py-3 text-end">₹ {{ number_format($item->quote_price, 2) }}</td>
                                        <td class="py-3 text-end">₹ {{ number_format($item->sub_total, 2) }}</td>
                                        <td class="py-3 text-end">{{ $item->gst_percent }}%</td>
                                        <td class="py-3 px-4 text-end fw-bolder text-primary">₹ {{ number_format($item->total_amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted py-5">
                                            <i class="bi bi-box-seam fs-2 d-block mb-2 opacity-50"></i>
                                            No items added to this quotation.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- SUMMARY SECTION --}}
                <div class="row mb-5 g-4">
                    <div class="col-lg-7">
                        <h6 class="text-uppercase text-primary fw-bolder mb-4" style="letter-spacing: 1px;">Remarks</h6>
                        <div class="p-4 bg-light rounded-4 h-100 text-dark border border-light shadow-sm" style="font-size: 0.95rem; line-height: 1.6;">
                            {!! nl2br(e($quotation->remarks ?: 'No remarks provided.')) !!}
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="p-4 rounded-4 border border-light bg-primary bg-opacity-10 shadow-sm h-100 d-flex flex-column justify-content-center">
                            <table class="table table-borderless table-sm mb-0 bg-transparent">
                                <tr>
                                    <td class="text-muted fw-semibold py-2">Subtotal (before tax)</td>
                                    <td class="text-end text-dark fw-bold py-2">₹ {{ number_format((float)$quotation->total_sub, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-semibold py-2">Total Items / Kits</td>
                                    <td class="text-end text-dark fw-bold py-2">{{ $quotation->total_items }} / {{ $quotation->total_kits }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-semibold py-2">Taxable Amount</td>
                                    <td class="text-end text-dark fw-bold py-2">₹ {{ number_format((float)$quotation->taxable_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-semibold py-2">Total GST ({{ $quotation->total_gst_percent }}%)</td>
                                    <td class="text-end text-dark fw-bold py-2">₹ {{ number_format((float)$quotation->gst_tax_amount, 2) }}</td>
                                </tr>
                                
                                @if ($quotation->igst_igst_percent > 0)
                                    <tr>
                                        <td class="text-muted ps-4 small py-1">↳ IGST ({{ $quotation->igst_igst_percent }}%)</td>
                                        <td class="text-end text-muted small py-1">₹ {{ number_format((float)$quotation->igst_amount, 2) }}</td>
                                    </tr>
                                @else
                                    <tr>
                                        <td class="text-muted ps-4 small py-1">↳ CGST ({{ $quotation->cgst_cgst_percent }}%)</td>
                                        <td class="text-end text-muted small py-1">₹ {{ number_format((float)$quotation->cgst_amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted ps-4 small py-1">↳ SGST ({{ $quotation->sgst_sgst_percent }}%)</td>
                                        <td class="text-end text-muted small py-1">₹ {{ number_format((float)$quotation->sgst_amount, 2) }}</td>
                                    </tr>
                                @endif

                                <tr>
                                    <td class="text-muted fw-semibold border-bottom border-light pb-3 py-2">Round Off</td>
                                    <td class="text-end text-dark fw-bold border-bottom border-light pb-3 py-2">{{ $quotation->round_off }}</td>
                                </tr>
                                <tr>
                                    <td class="pt-4"><h4 class="mb-0 fw-black text-primary" style="font-weight: 900;">Grand Total</h4></td>
                                    <td class="text-end pt-4"><h4 class="mb-0 fw-black text-primary" style="font-weight: 900;">₹ {{ number_format((float)$quotation->grand_total_amount, 2) }}</h4></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- PAYMENTS & ATTACHMENTS --}}
                <div class="row g-4 mb-2">
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-primary fw-bolder mb-4" style="letter-spacing: 1px;">Terms of Payment</h6>
                        <div class="table-responsive border border-light shadow-sm rounded-4 mb-3">
                            <table class="table table-borderless table-striped mb-0">
                                <thead class="bg-light text-muted small text-uppercase">
                                    <tr>
                                        <th class="px-4 py-3">Type</th>
                                        <th class="py-3">Percentage</th>
                                        <th class="py-3 pe-4">Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($quotation->payments as $payment)
                                        <tr class="border-top border-light">
                                            <td class="px-4 py-3"><span class="badge bg-info bg-opacity-10 text-info border border-info rounded-pill px-3">{{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</span></td>
                                            <td class="py-3 fw-bolder text-success">{{ $payment->percentage }}%</td>
                                            <td class="py-3 pe-4 text-muted small">{{ $payment->remark ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr class="border-top border-light"><td colspan="3" class="text-center text-muted py-4">No payment terms specified.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-between mb-2 mt-2 px-2 small">
                            <span class="text-muted fw-bold text-uppercase" style="letter-spacing: 0.5px;">Total Percentage Setup</span>
                            <span class="text-success fw-bolder fs-6">{{ $quotation->payments->sum('percentage') }}%</span>
                        </div>
                        <div class="progress rounded-pill shadow-sm mx-2" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: {{ $quotation->payments->sum('percentage') }}%"></div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-primary fw-bolder mb-4" style="letter-spacing: 1px;">Attachments</h6>
                        <div class="p-4 border border-light rounded-4 bg-light h-100 shadow-sm">
                            @if ($quotation->attachments && $quotation->attachments->count())
                                <div class="d-flex flex-column gap-3">
                                    @foreach ($quotation->attachments as $attachment)
                                        <div class="d-flex align-items-center p-3 bg-white border border-light rounded-4 shadow-sm transition-all hover-shadow">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                <i class="bi bi-file-earmark-text fs-4"></i>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <a href="{{ asset($attachment->file_path) }}" target="_blank" class="fw-bold text-dark text-decoration-none d-block text-truncate" title="{{ $attachment->real_file_name }}">
                                                    {{ $attachment->real_file_name }}
                                                </a>
                                                <small class="text-muted text-truncate d-block">{{ $attachment->remark ?? 'No description' }}</small>
                                            </div>
                                            <div class="ms-3">
                                                <a href="{{ asset($attachment->file_path) }}" target="_blank" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                                                    View
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted">
                                    <div class="bg-white p-4 rounded-circle shadow-sm mb-3">
                                        <i class="bi bi-folder-x fs-2 text-secondary opacity-50"></i>
                                    </div>
                                    <span class="fw-semibold">No attachments available</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- REVISIONS & FOLLOW-UPS --}}
        @if ($allVersions->count() > 1 || $quotation->FollowUpEnquiry->isNotEmpty())
        <div class="row g-4 mt-1">
            @if ($allVersions->count() > 1)
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                        <h5 class="card-title p-0 m-0 text-primary fw-bolder" style="letter-spacing: 0.5px;"><i class="bi bi-clock-history me-2"></i>Revision History</h5>
                    </div>
                    <div class="card-body p-4 pt-3">
                        <div class="table-responsive rounded-4 border border-light shadow-sm">
                            <table class="table table-hover table-borderless align-middle mb-0">
                                <thead class="bg-light text-muted small text-uppercase">
                                    <tr>
                                        <th class="ps-4 py-3">Version</th>
                                        <th class="py-3">Quotation No.</th>
                                        <th class="py-3">Date</th>
                                        <th class="py-3 text-end">Total (₹)</th>
                                        <th class="py-3 text-center">Status</th>
                                        <th class="py-3 text-center pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($allVersions as $ver)
                                        @php
                                            $isCurrent = $ver->id === $quotation->id;
                                            $vLabel = $ver->revision_no === 0 ? 'Original' : 'R' . $ver->revision_no;
                                            $vColor = $statusColors[$ver->status] ?? 'secondary';
                                        @endphp
                                        <tr class="border-top border-light {{ $isCurrent ? 'bg-primary bg-opacity-10' : '' }}">
                                            <td class="ps-4 py-3">
                                                <span class="badge {{ $ver->revision_no === 0 ? 'bg-dark' : 'bg-info' }} rounded-pill px-3">{{ $vLabel }}</span>
                                                @if ($isCurrent)
                                                    <span class="ms-2 text-primary small fw-bolder">(Current)</span>
                                                @endif
                                            </td>
                                            <td class="fw-bold text-dark py-3">{{ $ver->quotation_no }}</td>
                                            <td class="py-3">{{ \Carbon\Carbon::parse($ver->quotation_date)->format('d M Y') }}</td>
                                            <td class="text-end fw-bolder text-dark py-3">₹ {{ number_format((float)$ver->total, 2) }}</td>
                                            <td class="text-center py-3"><span class="badge bg-{{ $vColor }} rounded-pill px-3">{{ $ver->status }}</span></td>
                                            <td class="text-center pe-4 py-3">
                                                @if (!$isCurrent)
                                                    <a href="{{ route('quotation.show', $ver->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-4">View</a>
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
                </div>
            </div>
            @endif

            @if ($quotation->FollowUpEnquiry->isNotEmpty())
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                        <h5 class="card-title p-0 m-0 text-primary fw-bolder" style="letter-spacing: 0.5px;"><i class="bi bi-telephone me-2"></i>Follow Up Details</h5>
                    </div>
                    <div class="card-body p-4 pt-3">
                        <div class="table-responsive rounded-4 border border-light shadow-sm">
                            <table class="table table-hover table-borderless align-middle mb-0">
                                <thead class="bg-light text-muted small text-uppercase">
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
                                        <tr class="border-top border-light">
                                            <td class="ps-4 py-3">
                                                <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($data->follow_date)->format('d M Y') }}</div>
                                                <div class="small text-muted mt-1"><i class="bi bi-clock me-1"></i>{{ $data->follow_time }}</div>
                                            </td>
                                            <td class="fw-bold py-3">{{ $data->follow_client_name }}</td>
                                            <td class="py-3"><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary rounded-pill px-3">{{ $data->followedBy->name ?? '-' }}</span></td>
                                            <td class="py-3"><span class="fw-semibold text-dark">{{ $data->follow_type }}</span></td>
                                            <td class="text-muted small pe-4 py-3">{{ $data->follow_remarks }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif

    </section>
</main>
@endsection


