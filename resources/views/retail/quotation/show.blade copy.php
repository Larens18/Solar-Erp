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
        {{-- TOP BADGES & INFO --}}
        <div class="row mb-3">
            <div class="col-12">
                <div class="card p-3 mb-0 d-flex flex-row justify-content-between align-items-center border-0 shadow-sm">
                    <div>
                        <h4 class="mb-0 fw-bold text-primary d-flex align-items-center gap-2">
                            {{ $quotation->quotation_no }}
                            @if ($quotation->revision_no > 0)
                                <span class="badge bg-info fs-6">Revision R{{ $quotation->revision_no }}</span>
                            @else
                                <span class="badge bg-dark fs-6">Original</span>
                            @endif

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
                            <span class="badge bg-{{ $color }} fs-6">{{ $quotation->status }}</span>
                        </h4>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted fw-bold">Date</div>
                        <div class="fw-semibold">{{ \Carbon\Carbon::parse($quotation->quotation_date)->format('d M Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <!-- Dealer -->
            <div class="col-md-6">
                <div class="card h-100 mb-0 pt-3 border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title p-0 mb-3"><i class="bi bi-person me-2 text-primary"></i>Dealer Details</h5>
                        <table class="table table-sm table-borderless mb-0">
                            <tr><th style="width: 30%" class="text-muted">Name</th><td class="fw-semibold">{{ $dealer->name ?? '-' }}</td></tr>
                            <tr><th class="text-muted">Email</th><td>{{ $dealer->email ?? '-' }}</td></tr>
                            <tr><th class="text-muted">Mobile</th><td>{{ $dealer->mobile ?? '-' }}</td></tr>
                            <tr><th class="text-muted">Address</th><td>{{ $dealer->address ?? '-' }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Enquiry -->
            <div class="col-md-6">
                <div class="card h-100 mb-0 pt-3 border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title p-0 mb-3"><i class="bi bi-file-text me-2 text-primary"></i>Enquiry Details</h5>
                        <table class="table table-sm table-borderless mb-0">
                            <tr><th style="width: 30%" class="text-muted">Enquiry No</th><td class="fw-semibold">{{ $enquiry->enq_no ?? '-' }}</td></tr>
                            <tr><th class="text-muted">Date</th><td>{{ $enquiry->enq_date ?? '-' }}</td></tr>
                            <tr><th class="text-muted">Name</th><td>{{ $enquiry->enquiry_name ?? '-' }}</td></tr>
                            <tr><th class="text-muted">Amount</th><td class="text-success fw-bold">₹ {{ number_format($enquiry->net_amount ?? 0, 2) }}</td></tr>
                            <tr><th class="text-muted">Description</th><td>{!! $enquiry->enquiry_description ?? '-' !!}</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="card h-100 mb-0 pt-3 border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title p-0 mb-3">Buyer Details</h5>
                        <table class="table table-sm table-borderless mb-0">
                            <tr><th style="width: 30%" class="text-muted">Name</th><td class="fw-semibold">{{ $quotation->buyer_name ?? '-' }}</td></tr>
                            <tr><th class="text-muted">Mobile</th><td>{{ $quotation->buyer_mobile ?? '-' }}</td></tr>
                            <tr><th class="text-muted">GST</th><td>{{ $quotation->buyer_gst ?? '-' }}</td></tr>
                            <tr><th class="text-muted">Address</th><td>{{ $quotation->buyer_address ?? '-' }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100 mb-0 pt-3 border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title p-0 mb-3">Consignee Details</h5>
                        <table class="table table-sm table-borderless mb-0">
                            <tr><th style="width: 30%" class="text-muted">Name</th><td class="fw-semibold">{{ $quotation->consignee_name ?? '-' }}</td></tr>
                            <tr><th class="text-muted">Mobile</th><td>{{ $quotation->consignee_mobile ?? '-' }}</td></tr>
                            <tr><th class="text-muted">GST</th><td>{{ $quotation->consignee_gst ?? '-' }}</td></tr>
                            <tr><th class="text-muted">Address</th><td>{{ $quotation->consignee_address ?? '-' }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card pt-3 mb-3 border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title p-0 mb-3">General Information</h5>
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="text-muted small fw-bold">Quotation Date</div>
                        <div class="fw-semibold">{{ \Carbon\Carbon::parse($quotation->quotation_date)->format('d M Y') }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small fw-bold">Enquiry No</div>
                        <div class="fw-semibold text-primary">{{ $quotation->enquiry->enq_no ?? '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small fw-bold">Payment Terms</div>
                        <div>{{ $quotation->payment_terms ?? '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small fw-bold">Delivery Terms</div>
                        <div>{{ $quotation->delivery_terms ?? '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small fw-bold">Dispatch Godown</div>
                        <div>{{ $godowns[$quotation->dispatch_godown]->name ?? '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small fw-bold">Delivery Note</div>
                        <div>{{ $quotation->delivery_note ?? '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small fw-bold">Dispatch Doc No</div>
                        <div>{{ $quotation->dispatch_doc_no ?? '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small fw-bold">Delivery Note Date</div>
                        <div>{{ $quotation->delivery_note_date ? \Carbon\Carbon::parse($quotation->delivery_note_date)->format('d M Y') : '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small fw-bold">Dispatched Through</div>
                        <div>{{ $quotation->dispatched_through ?? '-' }}</div>
                    </div>
                    @if($quotation->declaration)
                    <div class="col-12 mt-3">
                        <div class="text-muted small fw-bold">Declaration</div>
                        <div class="small">{{ $quotation->declaration }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ITEM DETAILS --}}
        <div class="card pt-3 mb-3 border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title p-0 mb-3"><i class="bi bi-box-seam me-2 text-primary"></i>Item Details</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Type</th>
                                <th>Item / Kit</th>
                                <th>HSN</th>
                                <th>Qty</th>
                                <th>Unit</th>
                                <th>Rate</th>
                                <th>Taxable</th>
                                <th>GST %</th>
                                <th>Total</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($quotation->items as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><span class="badge bg-secondary">{{ ucfirst($item->type) }}</span></td>
                                    <td>
                                        <b>{{ $item->item_name ?? ($item->kit_name ?? '-') }}</b>
                                        <br><small class="text-muted">{{ $item->category_capacity }}</small>
                                    </td>
                                    <td>{{ $item->hsn_code ?? '-' }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td>{{ $item->unit }}</td>
                                    <td>₹ {{ number_format($item->quote_price, 2) }}</td>
                                    <td>₹ {{ number_format($item->sub_total, 2) }}</td>
                                    <td>{{ $item->gst_percent }}%</td>
                                    <td class="fw-bold text-primary">₹ {{ number_format($item->total_amount, 2) }}</td>
                                    <td>{{ $item->remarks_item }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted">No items found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- SUMMARY --}}
        <div class="row g-3 mb-3">
            <div class="col-lg-7">
                <div class="card h-100 mb-0 pt-3 border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title p-0 mb-3 text-uppercase" style="letter-spacing: 0.5px;">Remarks</h5>
                        <p class="mb-0 text-muted">{{ $quotation->remarks ?: 'No remarks provided.' }}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card h-100 mb-0 pt-3 border-0 shadow-sm bg-light">
                    <div class="card-body">
                        <h5 class="card-title p-0 mb-3 text-uppercase" style="letter-spacing: 0.5px;">Quotation Summary</h5>
                        <table class="table table-sm table-borderless mb-0 bg-transparent">
                            <tr>
                                <th class="text-muted">Subtotal (before tax):</th>
                                <td class="text-end fw-semibold">₹ {{ number_format((float)$quotation->total_sub, 2) }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Total Items / Kits:</th>
                                <td class="text-end fw-semibold">{{ $quotation->total_items }} / {{ $quotation->total_kits }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Taxable Amount:</th>
                                <td class="text-end fw-semibold">₹ {{ number_format((float)$quotation->taxable_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Total GST ({{ $quotation->total_gst_percent }}%):</th>
                                <td class="text-end fw-semibold">₹ {{ number_format((float)$quotation->gst_tax_amount, 2) }}</td>
                            </tr>
                            
                            @if ($quotation->igst_igst_percent > 0)
                                <tr>
                                    <td class="text-muted ps-4 small">↳ IGST ({{ $quotation->igst_igst_percent }}%)</td>
                                    <td class="text-end text-muted small">₹ {{ number_format((float)$quotation->igst_amount, 2) }}</td>
                                </tr>
                            @else
                                <tr>
                                    <td class="text-muted ps-4 small">↳ CGST ({{ $quotation->cgst_cgst_percent }}%)</td>
                                    <td class="text-end text-muted small">₹ {{ number_format((float)$quotation->cgst_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted ps-4 small">↳ SGST ({{ $quotation->sgst_sgst_percent }}%)</td>
                                    <td class="text-end text-muted small">₹ {{ number_format((float)$quotation->sgst_amount, 2) }}</td>
                                </tr>
                            @endif

                            <tr>
                                <th class="text-muted pb-3">Round Off:</th>
                                <td class="text-end pb-3 fw-semibold">{{ $quotation->round_off }}</td>
                            </tr>
                            <tr class="border-top">
                                <th class="pt-3"><h5 class="mb-0 fw-bold text-primary">Grand Total:</h5></th>
                                <td class="text-end pt-3">
                                    <h5 class="mb-0 fw-bold text-primary">₹ {{ number_format((float)$quotation->grand_total_amount, 2) }}</h5>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="card h-100 mb-0 pt-3 border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title p-0 mb-3">Terms of Payment</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm mb-3">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Payment Type</th>
                                        <th>Percentage</th>
                                        <th>Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($quotation->payments as $index => $payment)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td><span class="badge bg-info text-dark">{{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</span></td>
                                            <td class="fw-bold">{{ $payment->percentage }}%</td>
                                            <td>{{ $payment->remark ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center text-muted py-3">No payment terms added.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <small class="fw-bold text-muted">Total Percentage</small>
                            <b class="text-success">{{ $quotation->payments->sum('percentage') }}%</b>
                        </div>
                        <div class="progress" style="height:8px;">
                            <div class="progress-bar bg-success" style="width: {{ $quotation->payments->sum('percentage') }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 mb-0 pt-3 border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title p-0 mb-3">Attachments</h5>
                        @if ($quotation->attachments && $quotation->attachments->count())
                            <ul class="list-group list-group-flush border rounded">
                                @foreach ($quotation->attachments as $attachment)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="bi bi-file-earmark-text fs-5 text-primary me-2 align-middle"></i>
                                            <a href="{{ asset($attachment->file_path) }}" target="_blank" class="fw-semibold text-decoration-none">
                                                {{ $attachment->real_file_name }}
                                            </a>
                                            <br>
                                            <small class="text-muted ms-4 ps-2">{{ $attachment->remark ?? 'No remark' }}</small>
                                        </div>
                                        <a href="{{ asset($attachment->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="text-muted text-center py-5 border rounded bg-light">
                                <i class="bi bi-folder-x fs-2 d-block mb-2 text-secondary"></i>
                                No attachments available
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if ($allVersions->count() > 1)
        <div class="card pt-3 mb-3 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title p-0 m-0"><i class="bi bi-clock-history me-2 text-primary"></i>Revision History</h5>
                    <span class="badge bg-primary rounded-pill">{{ $allVersions->count() }} version(s)</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Version</th>
                                <th>Quotation No.</th>
                                <th>Date</th>
                                <th class="text-end">Total (₹)</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allVersions as $ver)
                                @php
                                    $isCurrent = $ver->id === $quotation->id;
                                    $vLabel = $ver->revision_no === 0 ? 'Original' : 'R' . $ver->revision_no;
                                    $vColor = $statusColors[$ver->status] ?? 'secondary';
                                @endphp
                                <tr class="{{ $isCurrent ? 'table-primary fw-semibold' : '' }}">
                                    <td class="align-middle">
                                        <span class="badge {{ $ver->revision_no === 0 ? 'bg-dark' : 'bg-info' }}">
                                            {{ $vLabel }}
                                        </span>
                                        @if ($isCurrent)
                                            <span class="ms-1 text-primary small">(current)</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">{{ $ver->quotation_no }}</td>
                                    <td class="align-middle">{{ \Carbon\Carbon::parse($ver->quotation_date)->format('d M Y') }}</td>
                                    <td class="text-end align-middle">₹ {{ number_format((float)$ver->total, 2) }}</td>
                                    <td class="text-center align-middle">
                                        <span class="badge bg-{{ $vColor }}">{{ $ver->status }}</span>
                                    </td>
                                    <td class="text-center align-middle">
                                        @if (!$isCurrent)
                                            <a href="{{ route('quotation.show', $ver->id) }}" class="btn btn-sm btn-outline-primary py-0">View</a>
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
        @endif

        @if ($quotation->FollowUpEnquiry->isNotEmpty())
        <div class="card pt-3 mb-3 border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title p-0 mb-3"><i class="bi bi-telephone me-2 text-primary"></i>Follow Up Details</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Follow Date</th>
                                <th>Person Name</th>
                                <th>Followed By</th>
                                <th>Followed Type</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($quotation->FollowUpEnquiry as $data)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($data->follow_date)->format('d F Y') }} <span class="ms-2 badge bg-light text-dark border">{{ $data->follow_time }}</span></td>
                                    <td>{{ $data->follow_client_name }}</td>
                                    <td>{{ $data->followedBy->name ?? '-' }}</td>
                                    <td>{{ $data->follow_type }}</td>
                                    <td>{{ $data->follow_remarks }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

    </section>
</main>
@endsection

