@extends('layouts.main')
@section('title', 'Quotation Edit')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Edit Quotation',
            'breadcrumbs' => [
                'Quotation' => route('quotation.index'),
                'edit' => null,
            ],
            'back_url' => route('quotation.index'),
        ])
        <section class="section">
            @include('partials.alert.index')
            {{-- <div class="dashboard-header pagetitle">
                <h1>Quotation Edit</h1>
            </div> --}}
            <form action="{{ route('quotation.update', $quotation->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- ================= QUOTATION DETAILS ================= --}}
                <div class="py-2 mb-3 border-0 shadow-sm">
                    <div class="row g-3">
                        <div class="col-md-6 d-flex flex-column">
                            <div class="card h-100 mb-0 border-0 shadow-sm rounded-4 border-start border-primary border-4">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-dark mb-2 border-bottom pb-2"><i
                                            class="bi bi-person-badge me-2 text-primary"></i>Dealer Details</h6>
                                    <input type="hidden" name="dealer_id" value="">
                                    <table class="table table-sm table-borderless mb-0 small">
                                        <tr>
                                            <th style="width: 30%" class="text-muted text-uppercase small">Name</th>
                                            <td class="fw-bold text-dark"><span
                                                    id="dealer_name">{{ $dealer->name ?? '' }}</span></td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted text-uppercase small">Mobile</th>
                                            <td class="fw-semibold"><span
                                                    id="dealer_mobile">{{ $dealer->mobile ?? '' }}</span></td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted text-uppercase small">Email</th>
                                            <td class="fw-semibold"><span
                                                    id="dealer_email">{{ $dealer->email ?? '' }}</span></td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted text-uppercase small">Address</th>
                                            <td class="text-muted small"><span
                                                    id="dealer_address">{{ $dealer->address ?? '' }}</span></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Enquiry Details -->
                        <input type="text" name="quotationSelect" id="quotationSelect" value="{{ $quotation->id }}"
                            hidden>
                        <div class="col-md-6 d-flex flex-column">
                            <div class="card h-100 mb-0 border-0 shadow-sm rounded-4 border-start border-success border-4">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-2">
                                        <h6 class="fw-bold text-dark mb-0"><i
                                                class="bi bi-file-earmark-text me-2 text-success"></i>Enquiry Details</h6>
                                        <span
                                            class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill"><span
                                                id="enq_no">{{ $enquiry->enq_no ?? '-' }}</span></span>
                                    </div>
                                    <table class="table table-sm table-borderless mb-0 small">
                                        <tr>
                                            <th style="width: 35%" class="text-muted text-uppercase small">Date</th>
                                            <td class="fw-semibold"><span
                                                    id="enq_date">{{ $enquiry->enquiry_date ?? '' }}</span></td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted text-uppercase small">Enquiry Name</th>
                                            <td class="fw-bold text-dark"><span
                                                    id="enq_name">{{ $enquiry->enquiry_name ?? '' }}</span></td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted text-uppercase small">Amount</th>
                                            <td class="text-success fw-bold"><span
                                                    id="enq_amount">{{ $enquiry->grand_total_amount ?? '' }}</span></td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted text-uppercase small">Description</th>
                                            <td class="text-muted small"><span
                                                    id="enq_description">{!! $enquiry->enquiry_description ?? '' !!}</span></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="py-2 mb-3 border-0 shadow-sm card">
                    <div class="px-4 container-fluid">

                        {{-- Tabs --}}
                        <ul class="mb-3 nav nav-tabs">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab1"
                                    style="cursor: pointer;">Quotation
                                    Details</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" data-bs-target="#tab2"
                                    style="cursor: pointer;">Buyer</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" data-bs-target="#tab3"
                                    style="cursor: pointer;">Consignee</a>
                            </li>
                        </ul>

                        <div class="tab-content">

                            {{-- ================= TAB 1 ================= --}}
                            <div class="tab-pane fade show active" id="tab1">

                                <div class="p-4 mb-3 shadow-sm card">
                                    <h6 class="mb-3 fw-bold text-primary">Quotation Details</h6>

                                    <div class="row g-3">

                                        <div class="col-md-4">
                                            <label class="form-label">Quotation Date <span
                                                    class="text-danger">*</span></label>
                                            <input type="date" name="quotation_date" required
                                                value="{{ old('quotation_date', $quotation->quotation_date) }}"class="form-control">
                                        </div>





                                        <div class="col-md-4">
                                            <label class="form-label fw-bold"> Enquiry No. <span
                                                    class="text-danger">*</span></label>
                                            <div><input type="text" name="" id=""
                                                    value="{{ $quotation->enquiry->enq_no ?? '' }}" class="form-control"
                                                    readonly>
                                            </div>
                                            <div style="display: none;"><select name="enquiry_id" id="enquirySelect"
                                                    class="form-control select2">
                                                    <option value="">Select Enquiry</option>
                                                    @foreach ($enquiries as $enq)
                                                        <option value="{{ $enq->id }}"
                                                            data-dealer="{{ $enq->dealer_id }}"
                                                            @selected(($quotation && $quotation->enquiry_id == $enq->id) || old('enquiry_id') == $enq->id)>
                                                            {{ $enq->enq_no }}
                                                        </option>
                                                    @endforeach
                                                </select></div>
                                        </div>
                                        {{-- <div class="col-md-4">
                                                    <label class="form-label fw-bold">Payment Terms</label>

                                                    <select name="payment_terms" class="form-control select2">
                                                        <option value="">Select</option>
                                                        <option value="100% Advance"
                                                            {{ old('payment_terms', $quotation->payment_terms) == '100% Advance' ? 'selected' : '' }}>
                                                            100% Advance</option>
                                                        <option value="Part Payment"
                                                            {{ old('payment_terms', $quotation->payment_terms) == 'Part Payment' ? 'selected' : '' }}>
                                                            Part Payment</option>
                                                    </select>
                                                </div> --}}

                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Terms of Delivery</label>
                                            <select name="delivery_terms" class="form-control select2">
                                                <option value="">Select</option>
                                                @foreach ($terms_of_delivery as $deliveryterms)
                                                    <option value="{{ $deliveryterms->name }}"
                                                        {{ old('delivery_terms', $quotation->delivery_terms) == $deliveryterms->name }})>
                                                        {{ $deliveryterms->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- <div class="col-md-4">
                                                    <label class="form-label fw-bold">Dispatch Godown <span
                                                            class="text-danger">*</span></label>

                                                    <select name="dispatch_godown" class="form-control select2" required>
                                                        <option value="">Select</option>

                                                        @foreach ($godowns as $godown)
                                                            <option value="{{ $godown->id }}"
                                                                @selected(old('dispatch_godown', $quotation->dispatch_godown) == $godown->id)>
                                                                {{ $godown->name ?? 'No Name' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div> --}}

                                        {{-- <div class="col-md-4">
                                                <label class="form-label fw-bold">Valid Till <span
                                                        class="text-danger">*</span></label>
                                                <input type="date" name="valid_till" class="form-control"
                                                    value="{{ old('valid_till') }}">
                                            </div> --}}

                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Delivery Note</label>
                                            <input type="text" name="delivery_note" class="form-control"
                                                placeholder="Optional"
                                                value="{{ old('delivery_note', $quotation->delivery_note) }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Dispatch Doc No.</label>
                                            <input type="text" name="dispatch_doc_no" class="form-control"
                                                placeholder="Optional"
                                                value="{{ old('dispatch_doc_no', $quotation->dispatch_doc_no) }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Delivery Note Date.</label>
                                            <input type="date" name="delivery_note_date" class="form-control"
                                                placeholder="Optional"
                                                value="{{ old('delivery_note_date', $quotation->delivery_note_date) }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Dispatched through.</label>
                                            <input type="text" name="dispatched_through" class="form-control"
                                                placeholder="Optional"
                                                value="{{ old('dispatched_through', $quotation->dispatched_through) }}">
                                        </div>
                                        {{-- <div class="col-md-4">
                                                <label class="form-label fw-bold">Destination.</label>
                                                <input type="text" name="reference_no" class="form-control"
                                                    placeholder="Optional" value="{{ old('reference_no') }}">
                                            </div> --}}

                                        {{-- <div class="col-md-4">
                                                <label class="form-label fw-bold">Reference No.</label>
                                                <input type="text" name="reference_no" class="form-control"
                                                    placeholder="Optional" value="{{ old('reference_no') }}">
                                            </div> --}}

                                    </div>
                                </div>

                                {{-- TEXTAREA SECTION --}}
                                <div class="p-4 shadow-sm card">
                                    <h6 class="mb-3 fw-bold text-primary">Additional Details</h6>

                                    <div class="row g-3">

                                        {{-- <div class="col-md-6">
                                                <label>Terms of Delivery</label>
                                                <textarea name="terms_of_delivery" class="form-control" style="height:180px; resize:vertical;"></textarea>
                                            </div> --}}

                                        <div class="col-md-6">
                                            <label>Declaration</label>
                                            <textarea name="declaration" class="form-control" style="height:180px; resize:vertical;">{{ old('declaration', $quotation->declaration) }}</textarea>
                                        </div>

                                    </div>
                                </div>

                            </div>

                            {{-- ================= TAB 2 ================= --}}
                            <div class="tab-pane fade" id="tab2">

                                <div class="p-4 shadow-sm card">
                                    <h6 class="mb-3 fw-bold text-primary">Buyer (Bill To)</h6>

                                    <div class="row g-3">

                                        <div class="col-md-4">
                                            <label class="form-label">Bill To <span class="text-danger">*</span></label>
                                            <input type="text" name="buyer_name" id="buyer_name" required
                                                value="{{ old('buyer_name', $quotation->buyer_name) }}"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Mobile <span class="text-danger">*</span></label>
                                            <input type="text" name="buyer_mobile" id="buyer_mobile"
                                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)"
                                                value="{{ old('buyer_mobile', $quotation->buyer_mobile) }}" required
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">GSTIN</label>
                                            <input type="text" name="buyer_gst" id="buyer_gst"
                                                value="{{ old('buyer_gst', $quotation->buyer_gst) }}"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">Address</label>
                                            <textarea name="buyer_address" id="buyer_address" class="form-control">{{ old('buyer_address', $quotation->buyer_address) }}</textarea>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Pincode</label>
                                            <input type="text" name="buyer_pincode" id="buyer_pincode"
                                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6)"
                                                value="{{ old('buyer_pincode', $quotation->buyer_pincode) }}"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">City</label>
                                            <input type="text" name="buyer_city" id="buyer_city"
                                                value="{{ old('buyer_city', $quotation->buyer_city) }}"
                                                class="form-control">
                                        </div>
                                        <input type="hidden" id="company_state_code" value="22">
                                        <div class="col-md-3">
                                            <label class="form-label">State</label>
                                            <select name="buyer_state" id="buyer_state" class="form-control select2">
                                                <option value="">Select State</option>
                                                @foreach ($states as $state)
                                                    <option value="{{ $state->id }}" @selected(old('buyer_state', $quotation->buyer_state) == $state->id)
                                                        data-code="{{ $state->gst_state_code }}">
                                                        {{ $state->name }} - Code: {{ $state->gst_state_code }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <script>
                                            $(document).ready(function() {

                                                $('#buyer_state').on('change', function() {

                                                    let selected = $(this).find(':selected');
                                                    let stateCode = selected.data('code') || '';

                                                    $('#buyer_state_code').val(stateCode);
                                                });

                                            });
                                        </script>
                                        <div class="col-md-3">
                                            {{-- @dd($quotation->buyer_state_code); --}}
                                            <label class="form-label">State Code
                                               </label>
                                            <input type="text" name="buyer_state_code" id="buyer_state_code"
                                                value="{{ $quotation->buyer_state_code }}" class="form-control">
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">Place of Supply</label>

                                            <input type="text" name="place_of_supply" id="place_of_supply"
                                                value="{{ old('place_of_supply', $quotation->place_of_supply) }}"
                                                class="form-control">
                                        </div>


                                    </div>
                                </div>

                            </div>

                            {{-- ================= TAB 3 ================= --}}
                            <div class="tab-pane fade" id="tab3">

                                <div class="p-4 shadow-sm card">
                                    <h6 class="mb-12 fw-bold text-primary">
                                        Consignee (Ship To)

                                    </h6>

                                    <div class="mb-3 text-end">
                                        <input type="checkbox" id="sameAsBuyer" class="ms-3"> Same as Buyer
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Ship To</label>
                                            <input type="text" name="consignee_name" class="form-control"
                                                value="{{ old('consignee_name', $quotation->consignee_name) }}">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Mobile</label>
                                            <input type="text" name="consignee_mobile"
                                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)"
                                                class="form-control"
                                                value="{{ old('consignee_mobile', $quotation->consignee_mobile) }}">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">GSTIN</label>
                                            <input type="text" name="consignee_gst" class="form-control"
                                                value="{{ old('consignee_gst', $quotation->consignee_gst) }}">
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">Address</label>
                                            <textarea name="consignee_address" class="form-control">{{ old('consignee_address', $quotation->consignee_address) }}</textarea>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Pincode</label>
                                            <input type="text" name="consignee_pincode" class="form-control"
                                                value="{{ old('consignee_pincode', $quotation->consignee_pincode) }}"
                                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6)">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">City</label>
                                            <input type="text" name="consignee_city" class="form-control"
                                                value="{{ old('consignee_city', $quotation->consignee_city) }}">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">State</label>
                                            <select name="consignee_state" id="consignee_state"
                                                class="form-control select2">
                                                <option value="">Select State</option>
                                                @foreach ($states as $state)
                                                    <option value="{{ $state->id }}" @selected(old('consignee_state', $quotation->consignee_state) == $state->id)
                                                        data-code="{{ $state->gst_state_code }}">
                                                        {{ $state->name }} - Code: {{ $state->gst_state_code }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <script>
                                            $(document).ready(function() {

                                                $('#consignee_state').on('change', function() {

                                                    let selecteds = $(this).find(':selected');
                                                    let stateCodes = selecteds.data('code') || '';

                                                    $('#consignee_state_code').val(stateCodes);
                                                });

                                            });
                                        </script>

                                        <div class="col-md-3">
                                            <label class="form-label">State Code</label>
                                            <input type="text" name="consignee_state_code" class="form-control"
                                                value="{{ old('consignee_state_code', $quotation->consignee_state_code) }}">
                                        </div>

                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>




                {{-- <div class="col-md-3">
                            <label class="form-label fw-bold">Dealer (Bill-to) <span class="text-danger">*</span></label>
                            <select name="dealer_id" id="dealerSelect" class="form-control select2">
                                <option value="">Select Dealer</option>
                                @foreach ($dealers as $dealer)
                                    <option value="{{ $dealer->id }}" @selected(old('dealer_id') == $dealer->id)>{{ $dealer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div> --}}

                {{-- <div class="col-md-2">
                                <label class="form-label fw-bold">Ship-to</label>
                                <input type="text" name="ship_to" class="form-control" placeholder="Same as Bill-to"
                                    value="{{ old('ship_to') }}">
                            </div> --}}






                </div>
                </div>



                {{-- Card 3: Item Details --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0" style="color: #012970;">
                            <i class="bi bi-box-seam me-2 text-primary fs-5"></i>Item Details
                        </h5>
                        <div class="text-end">
                            <button type="button" class="px-5 btn btn-success" onclick="addRow()">
                                Add New Row
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        @include('partials.edit_quotation_goods', [
                            'categories' => $categories,
                            'brands' => $brands,
                            'items' => $items,
                            'kits' => $kits,
                            'units' => $units,
                        ])
                    </div>
                    {{-- ================= SUMMARY SECTION ================= --}}
                    <div class="card-body border-top bg-light/50">
                        <div class="row g-4">
                            {{-- Left Side: Notes --}}
                            <div class="col-lg-7 col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold text-secondary">Remarks</label>
                                    <textarea name="remarks" id="remarks" class="form-control" rows="6"
                                        placeholder="Enter special instructions or terms here..." style="resize: none; border-radius: 8px;">{{ old('remarks', $quotation->remarks) }}</textarea>
                                </div>
                            </div>

                            {{-- Right Side: Quotation Summary --}}
                            <div class="col-lg-5 col-md-6">
                                <div class="bg-white border-0 shadow-sm card" style="border-radius: 12px;">
                                    <div class="p-4 card-body">
                                        <h4 class="mb-3 fw-bold text-uppercase" style="letter-spacing:1px;">
                                            QUOTATION SUMMARY
                                        </h4>
                                        <hr>

                                        <!-- SUBTOTAL -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Subtotal (before tax):</span>
                                            <span id="subtotal_text">{{ $quotation->total_sub }}</span>
                                        </div>

                                        <!-- TOTAL ITEMS -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Total Items:</span>
                                            <span id="total_items">{{ $quotation->total_items }}</span>
                                        </div>

                                        <!-- TOTAL KITS -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Total Kits:</span>
                                            <span id="total_kits">{{ $quotation->total_kits }}</span>
                                        </div>

                                        <!-- TAXABLE -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Taxable Amount:</span>
                                            <span>₹ <span
                                                    id="taxable_amount">{{ $quotation->taxable_amount }}</span></span>
                                        </div>

                                        <!-- GST -->
                                        <div class="mb-2 d-flex justify-content-between align-items-center">
                                            <span class="fw-semibold">Total GST %</span>
                                            <input type="number" id="gst_percent_input"
                                                value="{{ $quotation->total_gst_percent }}"
                                                class="form-control form-control-sm text-end" readonly
                                                style="width:80px;">
                                        </div>

                                        <div id="cgst_row" class="mb-2 d-flex justify-content-between ">
                                            <span>CGST % :</span>
                                            <span><span id="cgst_rate">{{ $quotation->cgst_cgst_percent }}</span>%</span>
                                        </div>

                                        <!-- SGST -->
                                        <div id="sgst_row" class="mb-2 d-flex justify-content-between ">
                                            <span>SGST % :</span>
                                            <span><span id="sgst_rate">{{ $quotation->sgst_sgst_percent }}</span>%</span>
                                        </div>

                                        <!-- IGST -->
                                        <div id="igst_row" class="mb-2 d-flex justify-content-between d-none">
                                            <span>IGST % :</span>
                                            <span><span id="igst_rate">{{ $quotation->igst_igst_percent }}</span>%</span>
                                        </div>

                                        <!-- TAX AMOUNT -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Total Tax Amount (₹):</span>
                                            <span id="tax_amount">{{ $quotation->gst_tax_amount }}</span>
                                        </div>

                                        <!-- ROUND OFF -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Round Off</span>
                                            <span id="round_off_text">{{ $quotation->round_off }}</span>
                                        </div>

                                        <hr>

                                        <!-- GRAND TOTAL -->
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h4 class="mb-0 fw-bold text-primary">Grand Total:</h4>
                                            <h4 class="mb-0 fw-bold text-primary">
                                                ₹ <span id="total_text">{{ $quotation->grand_total_amount }}</span>
                                            </h4>
                                        </div>

                                        <!-- HIDDEN -->

                                        <!-- SUBTOTAL -->
                                        <input type="text" name="total_sub" value="{{ $quotation->total_sub }}"
                                            id="subtotal" hidden>

                                        <!-- TAXABLE -->
                                        <input type="text" name="taxable_amount"
                                            value="{{ $quotation->taxable_amount }}" id="taxable_input" hidden>

                                        <!-- GST -->
                                        <input type="text" name="total_gst_percent"
                                            value="{{ $quotation->total_gst_percent }}" id="gst_percent_hidden" hidden>

                                        <!-- TAX -->
                                        <input type="text" name="gst_tax_amount"
                                            value="{{ $quotation->gst_tax_amount }}" id="tax" hidden>

                                        <!-- TOTAL -->
                                        <input type="text" name="grand_total_amount"
                                            value="{{ $quotation->grand_total_amount }}" id="total" hidden>

                                        <!-- ITEMS -->
                                        <input type="text" name="total_items" value="{{ $quotation->total_items }}"
                                            id="total_items_input" hidden>

                                        <!-- KITS -->
                                        <input type="text" name="total_kits" value="{{ $quotation->total_kits }}"
                                            id="total_kits_input" hidden>

                                        <input type="text" name="cgst_amount" value="{{ $quotation->cgst_amount }}"
                                            id="cgst_amount_input" hidden>
                                        <input type="text" name="sgst_amount" value="{{ $quotation->sgst_amount }}"
                                            id="sgst_amount_input" hidden>
                                        <input type="text" name="igst_amount" value="{{ $quotation->igst_amount }}"
                                            id="igst_amount_input" hidden>

                                        <input type="text" name="cgst_cgst_percent"
                                            value="{{ $quotation->cgst_cgst_percent }}" id="cgst_cgst_percent_input"
                                            hidden>
                                        <input type="text" name="sgst_sgst_percent"
                                            value="{{ $quotation->sgst_sgst_percent }}" id="sgst_sgst_percent_input"
                                            hidden>
                                        <input type="text" name="igst_igst_percent"
                                            value="{{ $quotation->igst_igst_percent }}" id="igst_igst_percent_input"
                                            hidden>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0" style="color: #012970;">
                            <i class="bi bi-credit-card me-2 text-primary fs-5"></i>Terms of Payments
                        </h5>
                    </div>
                    <div class="alert alert-warning py-2">
                        <i class="fa-solid fa-circle-info"></i>
                        Note: </b> <b>The form can only be saved when the Payment Terms total is 100%.</b>

                    </div>
                    <div class="card-body p-4">

                        <div id="paymentContainer">

                            <!-- ROW -->
                            <div class="mb-2 row g-2 payment-row">

                                <div class="col-md-4">Payment Type: <span class="text-danger">*</span> </div>
                                <div class="col-md-4">Payment Percentage: <span class="text-danger">*</span> </div>
                                <div class="col-md-3">Payment Remark: </div>
                                <div class="col-md-1">Actions</div>
                                @foreach ($quotation->payments as $index => $payment)
                                    <div class="col-md-4">
                                        <select name="payments[{{ $index }}][type]"
                                            class="form-control payment-type select2" required>
                                            <option value="">Select</option>
                                            {{-- <option value="advance" {{ $payment->payment_type == 'advance' ? 'selected' : '' }}>
                                            Advance</option> --}}
                                            @foreach ($terms_of_payments as $termspayments)
                                                <option value="{{ $termspayments->name }}" @selected($payment->payment_type == $termspayments->name)>
                                                    {{ $termspayments->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <input type="number" name="payments[{{ $index }}][percent]"
                                            class="form-control payment-percent" placeholder="%"
                                            value="{{ $payment->percentage }}" required>
                                    </div>

                                    <div class="col-md-3">
                                        <textarea name="payments[{{ $index }}][remark]" class="form-control" rows="1"
                                            style="height: 38px; min-height: 38px; resize: vertical;" placeholder="Payment Remark">{{ $payment->remark }}</textarea>
                                    </div>

                                    <div class="gap-2 col-md-1 d-flex">
                                        <button type="button" class="btn btn-success addPayment">+</button>
                                        @if ($index != 0)
                                            <button type="button" class="btn btn-danger removePayment">-</button>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                        </div>

                        <div class="mt-2 text-end">
                            <strong>Total: <span
                                    id="total_percent">{{ $quotation->payments->sum('percentage') }}</span>%</strong>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0" style="color: #012970;">
                            <i class="bi bi-file-earmark me-2 text-primary fs-5"></i>Attachment
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        {{-- <h5 class="mb-9 fw-bold "><button type="button" class="btn btn-success addAttachment">
                            add Attachment
                        </button></h5> --}}

                        <div id="attachmentContainer">

                            <!-- HEADER -->
                            <div class="mb-2 row">
                                <div class="col-md-6"><b>Document</b></div>
                                <div class="col-md-5"><b>Remark</b></div>
                                <div class="col-md-1"><b>Actions</b></div>
                            </div>

                            @if ($quotation->attachments && $quotation->attachments->count())

                                @foreach ($quotation->attachments as $index => $attachment)
                                    <div class="mb-2 row g-2 attachment-row" data-id="{{ $attachment->id }}">

                                        <!-- FILE -->
                                        <div class="col-md-6">
                                            <div class="form-control bg-light d-flex align-items-center"
                                                style="height: 38px; overflow: hidden;">
                                                <a href="{{ asset($attachment->file_path ?? '') }}" target="_blank"
                                                    class="text-truncate text-primary fw-bold"
                                                    style="text-decoration: none; width: 100%;">
                                                    <i
                                                        class="bi bi-file-earmark-text me-2 text-secondary"></i>{{ $attachment->real_file_name ?? 'File' }}
                                                </a>
                                            </div>
                                        </div>

                                        <!-- REMARK -->
                                        <div class="col-md-5">
                                            <textarea name="attachments[{{ $index }}][remark]" class="form-control" rows="1"
                                                style="height: 38px; min-height: 38px; resize: vertical;" placeholder="Remark">{{ $attachment->remark }}</textarea>
                                        </div>

                                        <!-- ACTION -->
                                        <div class="gap-2 col-md-1 d-flex">

                                            <button type="button" class="btn btn-success addAttachment">
                                                +
                                            </button>

                                            <button type="button" class="btn btn-danger removeAttachment">
                                                -
                                            </button>

                                        </div>

                                        <input type="hidden" name="attachments[{{ $index }}][id]"
                                            value="{{ $attachment->id }}">

                                    </div>
                                @endforeach
                            @else
                                <!-- DEFAULT EMPTY ROW -->
                                <div class="mb-2 row g-2 attachment-row">

                                    <div class="col-md-6">
                                        <input type="file" name="attachments[0][file]" class="form-control">
                                    </div>

                                    <div class="col-md-5">
                                        <textarea name="attachments[0][remark]" class="form-control" rows="1"
                                            style="height: 38px; min-height: 38px; resize: vertical;" placeholder="Remark"></textarea>
                                    </div>

                                    <div class="gap-2 col-md-1 d-flex">
                                        <button type="button" class="btn btn-success addAttachment">+</button>
                                        {{-- <button type="button" class="btn btn-danger removeAttachment">-</button> --}}
                                    </div>

                                </div>

                            @endif

                        </div>
                    </div>


                    {{-- Form Actions --}}
                    <div class="text-center mt-4 mb-5">
                        <a href="{{ route('quotation.index') }}"
                            class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                        <button type="submit" id="submitBtn"
                            class="btn btn-primary text-white px-5 py-2 fw-bold shadow">
                            SAVE
                        </button>
                    </div>
                </div>

            </form>

        </section>
    </main>
@endsection
@include('quotation.js.create')
@push('scripts')
    {{-- ================= JS ================= --}}
@endpush
