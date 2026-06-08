@extends('layouts.main')
@section('title', 'Retail Sales Order')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Retail Sales Order Edit',
            'breadcrumbs' => [
                'Retail Sales Orders' => route('retail.sales-order.index'),
                'Edit' => null,
            ],
            'back_url' => route('retail.sales-order.index'),
        ])
        <section class="section">
            @include('partials.alert.index')
            {{-- <div class="dashboard-header pagetitle">
                <h1>Quotation Edit</h1>
            </div> --}}
            <form action="{{ route('retail.sales-order.update', $salesOrder->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- ================= QUOTATION DETAILS ================= --}}
                <div class="py-2 mb-3 border-0 shadow-sm">
                    <div class="row g-3">

                            <div class="col-md-6 d-flex flex-column">
                                <div class="card h-100 mb-0 border-0 shadow-sm rounded-4 border-start border-primary border-4">
                                    <div class="card-body p-3">
                                        <h6 class="fw-bold text-dark mb-2 border-bottom pb-2"><i class="bi bi-person-badge me-2 text-primary"></i>Dealer Details</h6>
                                        <input type="hidden" name="contact_id" value="{{ $contact->id }}">
                                        <table class="table table-sm table-borderless mb-0 small">
                                            <tr>
                                                <th style="width: 30%" class="text-muted text-uppercase small">Name</th>
                                                <td class="fw-bold text-dark"><span id="dealer_name">{{ $contact->full_name ?? '-' }}</span></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase small">Mobile</th>
                                                <td class="fw-semibold"><span id="dealer_mobile">{{ $contact->phone ?? '-' }}</span></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase small">Email</th>
                                                <td class="fw-semibold"><span id="dealer_email">{{ $contact->email ?? '-' }}</span></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase small">Company</th>
                                                <td class="fw-semibold"><span id="dealer_company">{{ $contact->company_name ?? '-' }}</span></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase small">Address</th>
                                                <td class="text-muted small"><span id="dealer_address">{{ $contact->full_address ?? '-' }}</span></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Quotation Details -->
                            <input type="text" name="quotation_id" id="quotation_id" value="{{ $quotation->id }}" hidden>
                            <div class="col-md-6 d-flex flex-column">
                                <div class="card h-100 mb-0 border-0 shadow-sm rounded-4 border-start border-success border-4">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-2">
                                            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-file-earmark-text me-2 text-success"></i>Quotation Details</h6>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill"><span id="enq_no">{{ $quotation->quotation_no ?? '-' }}</span></span>
                                        </div>
                                        <table class="table table-sm table-borderless mb-0 small">
                                            <tr>
                                                <th style="width: 35%" class="text-muted text-uppercase small">Date</th>
                                                <td class="fw-semibold"><span id="enq_date">{{ \Carbon\Carbon::parse($quotation->quotation_date)->format('d-M-y') }}</span></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase small">Total Goods</th>
                                                <td class="fw-bold text-dark"><span id="enq_name">{{ $quotation->items->count() ?? '-' }}</span></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase small">Amount</th>
                                                <td class="text-success fw-bold"><span id="enq_amount">{{ $quotation->grand_total_amount ?? '0' }}</span></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase small">GST (%)</th>
                                                <td class="fw-semibold"><span id="enq_description">{!! $quotation->gst_tax_amount ?? '-' !!}</span></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase small">Enquiry No</th>
                                                <td class="text-muted small"><span id="enq_description">{!! $quotation->enquiry->enq_no ?? '-' !!}</span></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>

                <div class="py-2 mb-4 border-0 shadow-sm card">
                    <div class="px-4 container-fluid">

                                {{-- Tabs --}}
                                <ul class="mb-3 nav nav-tabs">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab1" role="button" style="cursor: pointer;">Sales Order
                                            Details</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" data-bs-target="#tab2" role="button" style="cursor: pointer;">Buyer</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" data-bs-target="#tab3" role="button" style="cursor: pointer;">Consignee</a>
                                    </li>
                                </ul>

                                <div class="tab-content">

                                    {{-- ================= TAB 1 ================= --}}
                                    <div class="tab-pane fade show active" id="tab1">

                                        <div class="p-4 mb-3 shadow-sm card">
                                            <h6 class="mb-3 fw-bold text-primary">SALES ORDER DETAILS</h6>

                                            <div class="row g-3">

                                                <div class="col-md-4">
                                                    <label class="form-label">Sales Order Number <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" required
                                                        value="{{ old('sales_order_number', $salesOrder->sales_order_number) }}"
                                                        readonly class="form-control">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Sales Order Date <span
                                                            class="text-danger">*</span></label>
                                                    <input type="date" name="sales_order_date" required
                                                        value="{{ old('sales_order_date', $salesOrder->sales_order_date) }}"class="form-control">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Source <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="source" required
                                                        value="{{ old('source', $salesOrder->source) }}" readonly
                                                        class="form-control">
                                                </div>


                                            </div>
                                        </div>



                                        {{-- <div class="col-md-4">
                                                <label class="form-label fw-bold">Valid Till <span
                                                        class="text-danger">*</span></label>
                                                <input type="date" name="valid_till" class="form-control"
                                                    value="{{ old('valid_till') }}">
                                            </div> --}}


                                    </div>

                                    {{-- ================= TAB 2 ================= --}}
                                    <div class="tab-pane fade" id="tab2">

                                        <div class="p-4 shadow-sm card">
                                            <h6 class="mb-3 fw-bold text-primary">Buyer (Bill To)</h6>

                                            <div class="row g-3">

                                                <div class="col-md-4">
                                                    <label class="form-label">Bill To <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="buyer_name" id="buyer_name" required
                                                        value="{{ old('buyer_name', $salesOrder->buyer_name) }}"
                                                        class="form-control">
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label">Mobile <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="buyer_mobile" id="buyer_mobile"
                                                        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)"
                                                        value="{{ old('buyer_mobile', $salesOrder->buyer_mobile) }}"
                                                        required class="form-control">
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label">GSTIN</label>
                                                    <input type="text" name="buyer_gst" id="buyer_gst"
                                                        value="{{ old('buyer_gst', $salesOrder->buyer_gst) }}"
                                                        class="form-control">
                                                </div>

                                                <div class="col-md-12">
                                                    <label class="form-label">Address</label>
                                                    <textarea name="buyer_address" id="buyer_address" class="form-control">{{ old('buyer_address', $salesOrder->buyer_address) }}</textarea>
                                                </div>

                                                <div class="col-md-3">
                                                    <label class="form-label">Pincode</label>
                                                    <input type="text" name="buyer_pincode" id="buyer_pincode"
                                                        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6)"
                                                        value="{{ old('buyer_pincode', $salesOrder->buyer_pincode) }}"
                                                        class="form-control">
                                                </div>

                                                <div class="col-md-3">
                                                    <label class="form-label">City</label>
                                                    <input type="text" name="buyer_city" id="buyer_city"
                                                        value="{{ old('buyer_city', $salesOrder->buyer_city) }}"
                                                        class="form-control">
                                                </div>
                                                <input type="hidden" id="company_state_code" value="22">
                                                <div class="col-md-3">
                                                    <label class="form-label">State</label>
                                                    <select name="buyer_state" id="buyer_state"
                                                        class="form-control select2">
                                                        <option value="">Select State</option>
                                                        @foreach ($states as $state)
                                                            <option value="{{ $state->id }}"
                                                                @selected(old('buyer_state', $salesOrder->buyer_state) == $state->id)
                                                                data-code="{{ $state->gst_state_code }}">
                                                                {{ $state->name }} - Code:
                                                                {{ $state->gst_state_code }}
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
                                                        value="{{ $salesOrder->buyer_state_code }}" class="form-control">
                                                </div>

                                                <div class="col-md-12">
                                                    <label class="form-label">Place of Supply</label>

                                                    <input type="text" name="place_of_supply" id="place_of_supply"
                                                        value="{{ old('place_of_supply', $salesOrder->place_of_supply) }}"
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
                                                        value="{{ old('consignee_name', $salesOrder->consignee_name) }}">
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label">Mobile</label>
                                                    <input type="text" name="consignee_mobile"
                                                        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)"
                                                        class="form-control"
                                                        value="{{ old('consignee_mobile', $salesOrder->consignee_mobile) }}">
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label">GSTIN</label>
                                                    <input type="text" name="consignee_gst" class="form-control"
                                                        value="{{ old('consignee_gst', $salesOrder->consignee_gst) }}">
                                                </div>

                                                <div class="col-md-12">
                                                    <label class="form-label">Address</label>
                                                    <textarea name="consignee_address" class="form-control">{{ old('consignee_address', $salesOrder->consignee_address) }}</textarea>
                                                </div>

                                                <div class="col-md-3">
                                                    <label class="form-label">Pincode</label>
                                                    <input type="text" name="consignee_pincode" class="form-control"
                                                        value="{{ old('consignee_pincode', $salesOrder->consignee_pincode) }}"
                                                        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6)">
                                                </div>

                                                <div class="col-md-3">
                                                    <label class="form-label">City</label>
                                                    <input type="text" name="consignee_city" class="form-control"
                                                        value="{{ old('consignee_city', $salesOrder->consignee_city) }}">
                                                </div>

                                                <div class="col-md-3">
                                                    <label class="form-label">State</label>
                                                    <input type="text" name="consignee_state" class="form-control"
                                                        value="{{ old('consignee_state', $salesOrder->consignee_state) }}">
                                                </div>

                                                <div class="col-md-3">
                                                    <label class="form-label">State Code</label>
                                                    <input type="text" name="consignee_state_code"
                                                        class="form-control"
                                                        value="{{ old('consignee_state_code', $salesOrder->consignee_state_code) }}">
                                                </div>

                                            </div>
                                        </div>

                                    </div>

                                </div>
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
                        @include('partials.edit_sales_order', [
                            'categories' => $categories,
                            'brands' => $brands,
                            'items' => $items,
                            'kits' => $kits,
                            'units' => $units,
                            'salesOrder' => $salesOrder,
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
                                        placeholder="Enter special instructions or terms here..." style="resize: none; border-radius: 8px;">{{ old('remarks', $salesOrder->remarks) }}</textarea>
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
                                            <span id="subtotal_text">{{ $salesOrder->total_sub }}</span>
                                        </div>

                                        <!-- TOTAL ITEMS -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Total Items:</span>
                                            <span id="total_items">{{ $salesOrder->total_items }}</span>
                                        </div>

                                        <!-- TOTAL KITS -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Total Kits:</span>
                                            <span id="total_kits">{{ $salesOrder->total_kits }}</span>
                                        </div>

                                        <!-- TAXABLE -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Taxable Amount:</span>
                                            <span>₹ <span id="taxable_amount">{{ $salesOrder->taxable_amount }}</span></span>
                                        </div>

                                        <!-- GST -->
                                        <div class="mb-2 d-flex justify-content-between align-items-center">
                                            <span class="fw-semibold">Total GST %</span>
                                            <input type="number" id="gst_percent_input"
                                                value="{{ $salesOrder->total_gst_percent }}"
                                                class="form-control form-control-sm text-end" readonly style="width:80px;">
                                        </div>

                                        <div id="cgst_row" class="mb-2 d-flex justify-content-between ">
                                            <span>CGST % :</span>
                                            <span><span id="cgst_rate">{{ $salesOrder->cgst_cgst_percent }}</span>%</span>
                                        </div>

                                        <!-- SGST -->
                                        <div id="sgst_row" class="mb-2 d-flex justify-content-between ">
                                            <span>SGST % :</span>
                                            <span><span id="sgst_rate">{{ $salesOrder->sgst_sgst_percent }}</span>%</span>
                                        </div>

                                        <!-- IGST -->
                                        <div id="igst_row" class="mb-2 d-flex justify-content-between d-none">
                                            <span>IGST % :</span>
                                            <span><span id="igst_rate">{{ $salesOrder->igst_igst_percent }}</span>%</span>
                                        </div>

                                        <!-- TAX AMOUNT -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Total Tax Amount (₹):</span>
                                            <span id="tax_amount">{{ $salesOrder->gst_tax_amount }}</span>
                                        </div>

                                        <!-- ROUND OFF -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Round Off</span>
                                            <span id="round_off_text">{{ $salesOrder->round_off }}</span>
                                        </div>

                                        <hr>

                                        <!-- GRAND TOTAL -->
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h4 class="mb-0 fw-bold text-primary">Grand Total:</h4>
                                            <h4 class="mb-0 fw-bold text-primary">
                                                ₹ <span id="total_text">{{ $salesOrder->grand_total_amount }}</span>
                                            </h4>
                                        </div>

                                        <!-- HIDDEN -->

                                        <!-- SUBTOTAL -->
                                        <input type="text" name="total_sub" value="{{ $salesOrder->total_sub }}"
                                            id="subtotal" hidden>

                                        <!-- TAXABLE -->
                                        <input type="text" name="taxable_amount"
                                            value="{{ $salesOrder->taxable_amount }}" id="taxable_input" hidden>

                                        <!-- GST -->
                                        <input type="text" name="total_gst_percent"
                                            value="{{ $salesOrder->total_gst_percent }}" id="gst_percent_hidden" hidden>

                                        <!-- TAX -->
                                        <input type="text" name="gst_tax_amount"
                                            value="{{ $salesOrder->gst_tax_amount }}" id="tax" hidden>

                                        <!-- TOTAL -->
                                        <input type="text" name="grand_total_amount"
                                            value="{{ $salesOrder->grand_total_amount }}" id="total" hidden>

                                        <!-- ITEMS -->
                                        <input type="text" name="total_items" value="{{ $salesOrder->total_items }}"
                                            id="total_items_input" hidden>

                                        <!-- KITS -->
                                        <input type="text" name="total_kits" value="{{ $salesOrder->total_kits }}"
                                            id="total_kits_input" hidden>

                                        <input type="text" name="cgst_amount" value="{{ $salesOrder->cgst_amount }}"
                                            id="cgst_amount_input" hidden>
                                        <input type="text" name="sgst_amount" value="{{ $salesOrder->sgst_amount }}"
                                            id="sgst_amount_input" hidden>
                                        <input type="text" name="igst_amount" value="{{ $salesOrder->igst_amount }}"
                                            id="igst_amount_input" hidden>

                                        <input type="text" name="cgst_cgst_percent"
                                            value="{{ $salesOrder->cgst_cgst_percent }}" id="cgst_cgst_percent_input" hidden>
                                        <input type="text" name="sgst_sgst_percent"
                                            value="{{ $salesOrder->sgst_sgst_percent }}" id="sgst_sgst_percent_input" hidden>
                                        <input type="text" name="igst_igst_percent"
                                            value="{{ $salesOrder->igst_igst_percent }}" id="igst_igst_percent_input" hidden>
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
                            <!-- HEADER -->
                            <div class="mb-2 row fw-bold">
                                <div class="col-md-3">Source</div>
                                <div class="col-md-3">Payment Type</div>
                                <div class="col-md-2">Percentage</div>
                                <div class="col-md-3">Remark</div>
                                <div class="col-md-1">Actions</div>
                            </div>

                            <div id="paymentContainer">
                                {{-- @dd($salesOrder->payments) --}}
                                @foreach (($salesOrder->payments ?? collect([])) as $index => $payment)
                                    <div class="mb-2 row payment-row">

                                        <div class="col-md-3">
                                            <select name="payments[{{ $index }}][source]" class="form-control select2"
                                                required>
                                                <option value="Quotation" selected>Quotation</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <select name="payments[{{ $index }}][type]" class="form-control select2"
                                                required>
                                                <option value="">Select</option>
                                                @foreach ($terms_of_payments as $termspayments)
                                                    <option value="{{ $termspayments->name }}" @selected($payment->payment_type == $termspayments->name)>
                                                        {{ $termspayments->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-2">
                                            <input type="number" name="payments[{{ $index }}][percent]"
                                                class="form-control payment-percent" value="{{ $payment->percentage }}"
                                                required>
                                        </div>

                                        <div class="col-md-3">
                                            <input type="text" name="payments[{{ $index }}][remark]"
                                                class="form-control" value="{{ $payment->remark }}">
                                        </div>

                                        <div class="gap-2 col-md-1 d-flex">
                                            <button type="button" class="btn btn-success addPayment">+</button>
                                            @if ($index != 0)
                                                <button type="button" class="btn btn-danger removePayment">-</button>
                                            @endif
                                        </div>

                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-2 text-end">
                                <strong>Total:
                                    <span id="total_percent">
                                        {{ ($quotation->payments ?? collect([]))->sum('percentage') }}
                                    </span>%
                                </strong>
                            </div>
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

                        <div id="attachmentContainer">

                            <!-- HEADER -->
                            <div class="mb-2 row">
                                <div class="col-md-6"><b>Document</b></div>
                                <div class="col-md-5"><b>Remark</b></div>
                                <div class="col-md-1"><b>Actions</b></div>
                            </div>

                            <!-- DEFAULT EMPTY ROW -->
                            <div id="attachment-wrapper">

                                @if ($salesOrder->attachments && $salesOrder->attachments->count())

                                    @foreach ($salesOrder->attachments as $index => $attachment)
                                        <div class="mb-2 row g-2 attachment-row" data-id="{{ $attachment->id }}">

                                            <!-- FILE -->
                                            <div class="col-md-6">
                                                <div class="form-control bg-light d-flex align-items-center" style="height: 38px; overflow: hidden;">
                                                    <a href="{{ asset($attachment->file_path ?? '') }}" target="_blank" class="text-truncate text-primary fw-bold" style="text-decoration: none; width: 100%;">
                                                        <i class="bi bi-file-earmark-text me-2 text-secondary"></i>{{ $attachment->real_file_name ?? 'File' }}
                                                    </a>
                                                </div>
                                            </div>

                                            <!-- REMARK -->
                                            <div class="col-md-5">

                                                <input type="text" name="attachments[{{ $index }}][remark]"
                                                    class="form-control" value="{{ $attachment->remark }}">

                                            </div>

                                            <!-- ACTION -->
                                            <div class="gap-1 col-md-1 d-flex">

                                                <button type="button" class="btn btn-success addAttachment">
                                                    +
                                                </button>

                                                <button type="button" class="btn btn-danger removeAttachment">
                                                    -
                                                </button>

                                            </div>

                                            <!-- IMPORTANT FOR UPDATE -->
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
                                            <input type="text" name="attachments[0][remark]" class="form-control"
                                                placeholder="Remark">
                                        </div>

                                        <div class="gap-2 col-md-1 d-flex">
                                            <button type="button" class="btn btn-success addAttachment">+</button>
                                        </div>

                                    </div>

                                @endif

                            </div>


                        </div>
                    </div>


                {{-- Form Actions --}}
                <div class="text-center mt-4 mb-5">
                    <a href="{{ route('retail.sales-order.index') }}"
                        class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                    <button type="submit" id="submitBtn" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">
                        SAVE
                    </button>
                </div>
                  </div>

            </form>

        </section>
    </main>
@endsection
@include('retail.sales_order.js.create')
@push('scripts')
    {{-- ================= JS ================= --}}
@endpush
