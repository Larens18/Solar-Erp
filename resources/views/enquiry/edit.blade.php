@extends('layouts.main')
@section('title', 'Edit Enquiry')

@section('content')
    <style>
        /* Highlight invalid select2 elements */
        .select2-container--default .select2-selection--single.is-invalid {
            border-color: #dc3545 !important;
            padding-right: calc(1.5em + 0.75rem);
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e") !important;
            background-repeat: no-repeat !important;
            background-position: right calc(0.375em + 1.2rem) center !important;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem) !important;
        }

        .invalid-feedback.d-block {
            display: block !important;
            color: #dc3545;
            font-size: .875em;
            margin-top: .25rem;
        }
    </style>
    <script>
        const categoriesAll = @json($categories);
        const brandsAll = @json($brands);
        const itemsMaster = @json($items);
        const kitsMaster = @json($kits);
        const unitsMaster = @json($units);
    </script>
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Edit Enquiry - ' . $enquiry->enq_no,
            'breadcrumbs' => [
                'Enquiry' => route('enquiry.index'),
                'Edit' => null,
            ],
            'back_url' => route('enquiry.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('enquiry.update', $enquiry->id) }}" method="POST" id="enquiryForm"
                enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')
                <div id="deletedAttachmentsContainer"></div>

                {{-- Card 1: Dealer Details --}}
                <div class="mb-4 border-0 shadow-sm card">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0" style="color: #012970;">
                            <i class="bi bi-person-vcard me-2 text-primary fs-5"></i>Dealer Details
                        </h5>
                    </div>


                    <div class="p-4 card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="dealer_id" class="form-label fw-bold">Dealer Name <span
                                        class="text-danger">*</span></label>
                                <select name="dealer_id" id="dealer_id"
                                    class="form-select select2 readonly-select2 @error('dealer_id') is-invalid @enderror"
                                    required>
                                    <option value="">Select Dealer</option>
                                    @foreach ($dealersRaw as $dealer)
                                        <option value="{{ $dealer->id }}" data-mobile="{{ $dealer->mobile }}"
                                            data-email="{{ $dealer->email }}" data-state="{{ $dealer->state }}"
                                            data-city="{{ $dealer->city }}" data-user_id="{{ $dealer->user_id }}"
                                            {{ old('dealer_id', $enquiry->dealer_id) == $dealer->id ? 'selected' : '' }}>
                                            {{ $dealer->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('dealer_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-2">
                                <label for="dealer_mobile" class="form-label fw-bold">Mobile</label>
                                <input type="text" name="dealer_mobile" id="dealer_mobile"
                                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)"
                                    class="form-control @error('dealer_mobile') is-invalid @enderror"
                                    value="{{ old('dealer_mobile', $enquiry->dealer_mobile) }}" readonly>
                                @error('dealer_mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="dealer_email" class="form-label fw-bold">Email</label>
                                <input type="email" name="dealer_email" id="dealer_email"
                                    class="form-control @error('dealer_email') is-invalid @enderror"
                                    value="{{ old('dealer_email', $enquiry->dealer_email) }}"readonly>
                                @error('dealer_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            {{--
                            <div class="col-md-2">
                                <label for="dealer_state" class="form-label fw-bold">State</label>
                                <input type="text" name="dealer_state" id="dealer_state"
                                    class="form-control @error('dealer_state') is-invalid @enderror"
                                    value="{{ old('dealer_state', $enquiry->dealer_state) }}"

                                    >
                                @error('dealer_state')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div> --}}
                            <input type="hidden" id="company_state_code" value="22">
                            <style>
                                /* Make Select2 look exactly like readonly input */
                                .readonly-select2+.select2-container .select2-selection {
                                    background-color: #e9ecef !important;
                                    pointer-events: none !important;
                                }
                            </style>
                            <div class="col-md-2">
                                <label class="form-label fw-bold">State</label>
                                <select name="dealer_state" id="buyer_state" class="form-control select2 readonly-select2">
                                    <option value="">Select State</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->name }}" data-code="{{ $state->gst_state_code }}"
                                            {{ old('dealer_state', $enquiry->dealer_state) == $state->name || old('dealer_state', $enquiry->dealer_state) == $state->gst_state_code ? 'selected' : '' }}>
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

                            <div class="col-md-3" style="display:none;">
                                <label class="form-label">State Code</label>
                                <input type="text" name="buyer_state_code" id="buyer_state_code" class="form-control"
                                    readonly>
                            </div>

                            <div class="col-md-2">
                                <label for="dealer_city" class="form-label fw-bold">City</label>
                                <input type="text" name="dealer_city" id="dealer_city"
                                    class="form-control @error('dealer_city') is-invalid @enderror"
                                    value="{{ old('dealer_city', $enquiry->dealer_city) }}" style="height: 40px;"readonly>
                                @error('dealer_city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Enquiry Details --}}
                <div class="mb-4 border-0 shadow-sm card">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0" style="color: #012970;">
                            <i class="bi bi-file-earmark me-2 text-primary fs-5"></i>Enquiry Details
                        </h5>
                    </div>

                    <div class="p-4 card-body">
                        <div class="mb-3 row g-3">
                            <div class="col-md-3">
                                <label><strong>Enquiry Name: <span class="required-classes">*</span></strong></label>
                                <input type="text" name="enquiry_name" class="form-control global_focus"
                                    value="{{ old('enquiry_name', $enquiry->enquiry_name) }}" required>
                                @error('enquiry_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="enq_date" class="form-label fw-bold">Enquiry Date <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="enq_date" id="enq_date"
                                    class="form-control @error('enq_date') is-invalid @enderror"
                                    value="{{ old('enq_date', $enquiry->enq_date) }}" required>
                                @error('enq_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="source" class="form-label fw-bold">Source Of Enquiry <span
                                        class="text-danger">*</span></label>
                                <select name="source" id="source"
                                    class="form-select @error('source') is-invalid @enderror" required>
                                    <option value="">Select Source</option>
                                    @foreach ($sources as $src)
                                        <option value="{{ $src }}"
                                            {{ old('source', $enquiry->source) == $src ? 'selected' : '' }}>
                                            {{ $src }}</option>
                                    @endforeach
                                </select>
                                @error('source')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="priority" class="form-label fw-bold">Priority</label>
                                <select name="priority" id="priority"
                                    class="form-select @error('priority') is-invalid @enderror">
                                    <option value="">Select Priority</option>
                                    @foreach ($priorities as $p)
                                        <option value="{{ $p }}"
                                            {{ old('priority', $enquiry->priority) == $p ? 'selected' : '' }}>
                                            {{ $p }}</option>
                                    @endforeach
                                </select>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label><strong>Enquiry Created By: <span class="required-classes">*</span></strong></label>
                                <select name="enquiry_created_by" id="enquiry_created_by" class="form-select select2"
                                    required>
                                    <option value="">Select User</option>
                                    @foreach ($user as $u)
                                        <option value="{{ $u['id'] }}"
                                            data-is-dealer="{{ $u['is_dealer'] ? 'true' : 'false' }}"
                                            {{ old('enquiry_created_by', $enquiry->enquiry_created_by) == $u['id'] ? 'selected' : '' }}>
                                            {{ $u['display_name'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('enquiry_created_by')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>



                        <div class="mb-3 row g-3">
                            {{-- <div class="col-md-3">
                            <label for="last_followup_date" class="form-label fw-bold">Last Follow-up</label>
                            <input type="date" name="last_followup_date" id="last_followup_date" class="form-control @error('last_followup_date') is-invalid @enderror"
                                value="{{ old('last_followup_date', $enquiry->last_followup_date) }}">
                            @error('last_followup_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> --}}

                            {{-- <div class="col-md-3">
                            <label for="next_followup_date" class="form-label fw-bold">Next Follow-up</label>
                            <input type="date" name="next_followup_date" id="next_followup_date" class="form-control @error('next_followup_date') is-invalid @enderror"
                                value="{{ old('next_followup_date', $enquiry->next_followup_date) }}">
                            @error('next_followup_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> --}}
                        </div>

                        <div class="mt-3 row">

                            <!-- LEFT SIDE -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="summernote" class="form-label">
                                        <strong>Enquiry Description</strong>
                                    </label>
                                    <textarea id="summernote" name="enquiry_description" class="textarea_editor form-control border-radius-0"
                                        placeholder="Enter text ..." rows="5">{{ old('enquiry_description', $enquiry->enquiry_description) }}</textarea>
                                </div>
                            </div>

                            <!-- RIGHT SIDE -->
                            <div class="col-md-6">
                                <label for="remarks" class="form-label fw-bold">Remarks</label>
                                <textarea name="remarks" id="remarks" rows="5" class="form-control @error('remarks') is-invalid @enderror"
                                    placeholder="Enter any additional remarks">{{ old('remarks', $enquiry->remarks) }}</textarea>

                                @error('remarks')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Card 3: Enquiry Goods Details --}}
                <div class="mb-4 border-0 shadow-sm card">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0" style="color: #012970;">
                            <i class="bi bi-box-seam me-2 text-primary fs-5"></i>Item Details
                        </h5>
                        <div class="text-end">
                            <button type="button" class="btn btn-success" onclick="addRow()">
                                Add New Row
                            </button>
                        </div>
                    </div>

                    <div class="p-4 card-body">
                        {{-- Items Section --}}
                        <div id="section-items" style="">

                            {{-- @dd($units); --}}

                            <div class="table-responsive">
                                <table class="table table-sm table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="4%">#</th>
                                            <th width="10%">Type<span class="text-danger">*</span></th>
                                            <th width="22%">Kit / Item<span class="text-danger">*</span></th>
                                            <th width="16%">Category / Capacity</th>
                                            <th width="10%">HSN Code</th>
                                            <th width="10%">Item / KIT Price<span class="text-danger">*</span></th>
                                            <th width="8%">Qty<span class="text-danger">*</span></th>
                                            <th width="10%">Unit<span class="text-danger">*</span></th>
                                            <th width="12%">Enquire Price<span class="text-danger">*</span></th>
                                            <th width="13%">Taxable Amount</th>
                                            <th width="13%">GST (%)</th>
                                            <th width="13%">Total Amount</th>
                                            <th width="13%">Remarks</th>
                                            <th width="5%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="goodsBody">
                                        @foreach ($enquiry->items as $idx => $item)
                                            <tr class="goods-row">

                                                <td class="row-num"></td>

                                                <td>
                                                    <input type="text"
                                                        name="rows[{{ $idx }}][quotation_item_id]"
                                                        value="{{ $item->quotation_item_id ?? '' }}" hidden>

                                                    <select name="rows[{{ $idx }}][type]"
                                                        class="form-control type-select select2" required>
                                                        <option value="">Select</option>
                                                        <option value="item"
                                                            {{ $item->type === 'item' ? 'selected' : '' }}>Item</option>
                                                        <option value="kit"
                                                            {{ $item->type === 'kit' ? 'selected' : '' }}>Kit</option>
                                                    </select>
                                                </td>

                                                <td>
                                                    <select name="rows[{{ $idx }}][ref_id]"
                                                        class="form-control name-select select2" required>
                                                        <option value="">Select</option>

                                                        @if ($item->type === 'item')
                                                            @foreach ($items as $i)
                                                                <option value="{{ $i['id'] }}"
                                                                    {{ $item->ref_id == $i['id'] ? 'selected' : '' }}
                                                                    data-unit="{{ $i['unit'] ?? '' }}"
                                                                    data-hsn_code="{{ $i['hsn_code'] ?? '' }}"
                                                                    data-gst_percent="{{ $i['gst_percent'] ?? 0 }}"
                                                                    data-rate="{{ $i['item_price'] ?? 0 }}"
                                                                    data-category="{{ $i['category_id'] ?? '' }}">
                                                                    {{ $i['name'] }}
                                                                </option>
                                                            @endforeach
                                                        @else
                                                            @foreach ($kits as $k)
                                                                <option value="{{ $k['id'] }}"
                                                                    {{ $item->ref_id == $k['id'] ? 'selected' : '' }}
                                                                    data-capacity="{{ $k['capacity'] ?? '' }}"
                                                                    data-hsn_code="{{ $k['hsn_code'] ?? '' }}"
                                                                    data-gst_percent="{{ $k['gst_percent'] ?? 0 }}"
                                                                    data-rate="{{ $k['kit_price'] ?? 0 }}">
                                                                    {{ $k['kit_name'] }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </td>

                                                <td>
                                                    <input name="rows[{{ $idx }}][category_capacity]"
                                                        value="{{ $item->category_capacity }}"
                                                        class="form-control category-capacity" readonly>
                                                </td>

                                                <td>
                                                    <input name="rows[{{ $idx }}][hsn_code]"
                                                        value="{{ $item->hsn_code }}" class="form-control hsn_code"
                                                        readonly>
                                                </td>

                                                <!-- 🔥 NEW COLUMN -->
                                                <td>
                                                    <input name="rows[{{ $idx }}][price]" required
                                                        value="{{ $item->price ?? 0 }}" class="form-control rate">
                                                </td>

                                                <td>
                                                    <input name="rows[{{ $idx }}][qty]" required
                                                        value="{{ $item->qty }}" class="form-control qty"
                                                        oninput="two_decimal(this); calculateRowAmount(this.closest('tr')); updateSummary();">
                                                </td>

                                                <td>
                                                    <select name="rows[{{ $idx }}][unit]"
                                                        class="form-control unit select2" required>
                                                        @if ($item->unit)
                                                            <option value="{{ $item->unit }}" selected>
                                                                {{ $item->unit }}</option>
                                                        @else
                                                            <option value="Nos" selected>Nos</option>
                                                        @endif
                                                    </select>
                                                </td>

                                                <!-- 🔥 QUOTE PRICE -->
                                                <td>
                                                    <input name="rows[{{ $idx }}][quote_price]"
                                                        value="{{ $item->quote_price }}" class="form-control quote_price"
                                                        readonly
                                                        oninput="two_decimal(this); calculateRowAmount(this.closest('tr')); updateSummary();"
                                                        required>
                                                </td>

                                                <!-- 🔥 SUB TOTAL -->
                                                <td>
                                                    <input name="rows[{{ $idx }}][sub_total]" readonly
                                                        value="{{ $item->sub_total }}" class="form-control sub_total">
                                                </td>

                                                <!-- 🔥 GST -->
                                                <td>
                                                    <input name="rows[{{ $idx }}][gst_percent]"
                                                        value="{{ $item->gst_percent ?? 0 }}"
                                                        class="form-control gst_percent">
                                                </td>

                                                <!-- 🔥 TOTAL -->
                                                <td>
                                                    <input name="rows[{{ $idx }}][total_amount]"
                                                        value="{{ $item->total_amount }}"
                                                        class="form-control total_amount" readonly>
                                                </td>

                                                <!-- 🔥 REMARK -->
                                                <td>
                                                    <textarea name="rows[{{ $idx }}][remarks_item]" class="form-control">
        {{ $item->remarks_item ?? '' }}
    </textarea>
                                                </td>

                                                <td>
                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        onclick="removeRow(this)">🗑</button>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @error('items')
                                <div class="mt-2 mb-0 alert alert-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Kits Section --}}

                        {{-- Enquiry Summary --}}
                        <div class="card-body border-top bg-light/50">
                            <div class="row g-4">
                                {{-- Left Side: Notes --}}
                                <div class="col-lg-7 col-md-6">
                                    <div class="form-group">
                                    </div>
                                </div>

                                {{-- Right Side: Quotation Summary --}}
                                <div class="col-lg-5 col-md-6">
                                    <div class="bg-white border-0 shadow-sm card" style="border-radius: 12px;">
                                        <div class="p-4 card-body">
                                            <h4 class="mb-3 fw-bold text-uppercase" style="letter-spacing:1px;">
                                                ENQUIRY SUMMARY
                                            </h4>
                                            <hr>

                                            <!-- SUBTOTAL -->
                                            <div class="mb-2 d-flex justify-content-between">
                                                <span class="fw-semibold">Subtotal (before tax):</span>
                                                <span id="subtotal_text">{{ $enquiry->total_sub }}</span>
                                            </div>

                                            <!-- TOTAL ITEMS -->
                                            <div class="mb-2 d-flex justify-content-between">
                                                <span class="fw-semibold">Total Items:</span>
                                                <span id="total_items">{{ $enquiry->total_items }}</span>
                                            </div>

                                            <!-- TOTAL KITS -->
                                            <div class="mb-2 d-flex justify-content-between">
                                                <span class="fw-semibold">Total Kits:</span>
                                                <span id="total_kits">{{ $enquiry->total_kits }}</span>
                                            </div>

                                            <!-- TAXABLE -->
                                            <div class="mb-2 d-flex justify-content-between">
                                                <span class="fw-semibold">Taxable Amount:</span>
                                                <span>₹ <span
                                                        id="taxable_amount">{{ $enquiry->taxable_amount }}</span></span>
                                            </div>

                                            <!-- GST -->
                                            <div class="mb-2 d-flex justify-content-between align-items-center">
                                                <span class="fw-semibold">Total GST %</span>
                                                <input type="number" id="gst_percent_input"
                                                    value="{{ $enquiry->total_gst_percent }}"
                                                    class="form-control form-control-sm text-end" readonly
                                                    style="width:80px;">
                                            </div>

                                            <div id="cgst_row" class="mb-2 d-flex justify-content-between ">
                                                <span>CGST % :</span>
                                                <span><span
                                                        id="cgst_rate">{{ $enquiry->cgst_cgst_percent }}</span>%</span>
                                            </div>

                                            <!-- SGST -->
                                            <div id="sgst_row" class="mb-2 d-flex justify-content-between ">
                                                <span>SGST % :</span>
                                                <span><span
                                                        id="sgst_rate">{{ $enquiry->sgst_sgst_percent }}</span>%</span>
                                            </div>

                                            <!-- IGST -->
                                            <div id="igst_row" class="mb-2 d-flex justify-content-between d-none">
                                                <span>IGST % :</span>
                                                <span><span
                                                        id="igst_rate">{{ $enquiry->igst_igst_percent }}</span>%</span>
                                            </div>

                                            <!-- TAX AMOUNT -->
                                            <div class="mb-2 d-flex justify-content-between">
                                                <span class="fw-semibold">Total Tax Amount (₹):</span>
                                                <span id="tax_amount">{{ $enquiry->gst_tax_amount }}</span>
                                            </div>

                                            <!-- ROUND OFF -->
                                            <div class="mb-2 d-flex justify-content-between">
                                                <span class="fw-semibold">Round Off</span>
                                                <span id="round_off_text">{{ $enquiry->round_off }}</span>
                                            </div>

                                            <hr>

                                            <!-- GRAND TOTAL -->
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h4 class="mb-0 fw-bold text-primary">Grand Total:</h4>
                                                <h4 class="mb-0 fw-bold text-primary">
                                                    ₹ <span id="total_text">{{ $enquiry->grand_total_amount }}</span>
                                                </h4>
                                            </div>

                                            <!-- HIDDEN -->

                                            <!-- SUBTOTAL -->
                                            <input type="text" name="total_sub" value="{{ $enquiry->total_sub }}"
                                                id="subtotal" hidden>

                                            <!-- TAXABLE -->
                                            <input type="text" name="taxable_amount"
                                                value="{{ $enquiry->taxable_amount }}" id="taxable_input" hidden>

                                            <!-- GST -->
                                            <input type="text" name="total_gst_percent"
                                                value="{{ $enquiry->total_gst_percent }}" id="gst_percent_hidden" hidden>

                                            <!-- TAX -->
                                            <input type="text" name="gst_tax_amount"
                                                value="{{ $enquiry->gst_tax_amount }}" id="tax" hidden>

                                            <!-- TOTAL -->
                                            <input type="text" name="grand_total_amount"
                                                value="{{ $enquiry->grand_total_amount }}" id="total" hidden>

                                            <!-- ITEMS -->
                                            <input type="text" name="total_items"
                                                value="{{ $enquiry->total_items }}" id="total_items_input" hidden>

                                            <!-- KITS -->
                                            <input type="text" name="total_kits" value="{{ $enquiry->total_kits }}"
                                                id="total_kits_input" hidden>

                                            <input type="text" name="cgst_amount"
                                                value="{{ $enquiry->cgst_amount }}" id="cgst_amount_input" hidden>
                                            <input type="text" name="sgst_amount"
                                                value="{{ $enquiry->sgst_amount }}" id="sgst_amount_input" hidden>
                                            <input type="text" name="igst_amount"
                                                value="{{ $enquiry->igst_amount }}" id="igst_amount_input" hidden>

                                            <input type="text" name="cgst_cgst_percent"
                                                value="{{ $enquiry->cgst_cgst_percent }}" id="cgst_cgst_percent_input"
                                                hidden>
                                            <input type="text" name="sgst_sgst_percent"
                                                value="{{ $enquiry->sgst_sgst_percent }}" id="sgst_sgst_percent_input"
                                                hidden>
                                            <input type="text" name="igst_igst_percent"
                                                value="{{ $enquiry->igst_igst_percent }}" id="igst_igst_percent_input"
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
                                <i class="bi bi-file-earmark me-2 text-primary fs-5"></i>Attachment
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            {{-- <h5 class="mb-3 fw-bold"> <button type="button" class="btn btn-success addAttachment">
                                    add Attachment
                                </button></h5> --}}


                            <div id="attachmentContainer">

                                <!-- HEADER -->
                                <div class="mb-2 row">
                                    <div class="col-md-6"><b>Document</b></div>
                                    <div class="col-md-5"><b>Remark</b></div>
                                    <div class="col-md-1"><b>Actions</b></div>
                                </div>

                                <!-- DEFAULT EMPTY ROW -->
                                <div id="attachment-wrapper">
                                    {{-- @dd($enquiry->attachments) --}}
                                    @if ($enquiry->attachments && $enquiry->attachments->count())
                                        {{-- @php
$attachments = $enquiry->attachments;
@endphp --}}
                                        @foreach ($attachments as $index => $attachment)
                                            @if ($attachment)
                                                <div class="mb-2 row g-2 attachment-row"
                                                    data-id="{{ $attachment->id ?? '' }}">

                                                    <!-- FILE -->
                                                    <div class="col-md-6">
                                                        <div class="form-control bg-light d-flex align-items-center"
                                                            style="height: 38px; overflow: hidden;">
                                                            <a href="{{ asset($attachment->file_path ?? '') }}"
                                                                target="_blank" class="text-truncate text-primary fw-bold"
                                                                style="text-decoration: none; width: 100%;">
                                                                <i
                                                                    class="bi bi-file-earmark-text me-2 text-secondary"></i>{{ $attachment->real_file_name ?? 'File' }}
                                                            </a>
                                                        </div>
                                                    </div>

                                                    <!-- REMARK -->
                                                    <div class="col-md-5">
                                                        <textarea name="attachments[{{ $index }}][remark]" class="form-control" rows="1"
                                                            style="height: 38px; resize: vertical;" placeholder="Remark">{{ $attachment->remark ?? '' }}</textarea>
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
                                                        value="{{ $attachment->id ?? '' }}">

                                                </div>
                                            @endif
                                        @endforeach
                                    @else
                                        <!-- DEFAULT EMPTY ROW -->

                                        <div class="mb-2 row g-2 attachment-row">

                                            <div class="col-md-6">
                                                <input type="file" name="attachments[0][file]" class="form-control">
                                            </div>

                                            <div class="col-md-5">
                                                <textarea name="attachments[0][remark]" class="form-control" rows="1" style="height: 38px; resize: vertical;"
                                                    placeholder="Remark"></textarea>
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
                            <a href="{{ route('enquiry.index') }}"
                                class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">
                                SAVE
                            </button>
                        </div>
                    </div>
            </form>
        </section>
    </main>
@endsection
@push('scripts')
    <script>
        // $(document).ready(function() {
        //     addRow();
        // });


        let rowIndex = {{ count($enquiry->items) }};

        function addRow() {

            let row = `
<tr class="goods-row">

<td class="row-num"></td>

<td>
   <select name="rows[${rowIndex}][type]" class="form-control type-select select2" required>
        <option value="">Select</option>
        <option value="item">Item</option>
        <option value="kit">Kit</option>
    </select>
</td>

<td>
    <select name="rows[${rowIndex}][ref_id]" class="form-control name-select select2" required></select>
</td>

<td>
    <input name="rows[${rowIndex}][category_capacity]" class="form-control category-capacity" readonly>
</td>
<td>
    <input name="rows[${rowIndex}][hsn_code]" class="form-control hsn_code" readonly>
</td>
<td>
    <input
        name="rows[${rowIndex}][price]"
        type="text"
        class="form-control rate"
        oninput="two_decimal(this); calculateRowAmount(this.closest('tr')); updateSummary();">
</td>

<td>
    <input name="rows[${rowIndex}][qty]" oninput="two_decimal(this)" type="text" class="form-control qty"  required>
</td>

<td>
    <select name="rows[${rowIndex}][unit]" class="form-control unit select2" required>
        <option value="">Select</option>
        </select>
        </td>
        <td>
            <input name="rows[${rowIndex}][quote_price]" type="text" class="form-control quote_price" readonly oninput="without_decimal(this)" required>
        </td>
        <td>
    <input name="rows[${rowIndex}][sub_total]" oninput="two_decimal(this)" readonly class="form-control sub_total" >
</td>
        <td>
    <input name="rows[${rowIndex}][gst_percent]" oninput="gst_value(this)" class="form-control gst_percent" >
</td>



<td>
    <input name="rows[${rowIndex}][total_amount]" oninput="two_decimal(this)" class="form-control total_amount text-end" readonly>
</td>
<td>
    <textarea name="rows[${rowIndex}][remarks_item]" class="form-control text-end" ></textarea>
</td>

<td>
    <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">🗑</button>
</td>

</tr>
`;

            $('#goodsBody').append(row);

            rowIndex++;
            initSelect2();
            renumberRows();
        }


        function removeRow(btn) {
            $(btn).closest('tr').remove();

            if ($('.goods-row').length === 0) {
                addRow(); // always keep 1 row
            }
            updateSummary(); // 🔥 important
            renumberRows();
        }

        function renumberRows() {
            $('#goodsBody .row-num').each(function(i) {
                $(this).text(i + 1);
            });
        }

        function initSelect2() {
            $('.select2').select2({
                width: '100%',
                placeholder: 'Search...',
                allowClear: false
            });
        }

        $(document).on('change', '.type-select', function() {
            let row = $(this).closest('tr');
            let type = $(this).val();
            let dropdown = row.find('.name-select');

            dropdown.select2('destroy'); // reset

            if (type === 'item') {
                dropdown.html('<option value="">Select Item</option>' +
                    itemsMaster.map(i =>
                        `<option value="${i.id}"
                    data-unit="${i.unit}"
                    data-hsn_code="${i.hsn_code}"
                    data-gst_percent="${i.gst_percent}"
                      data-rate="${i.item_price ?? 0}"
                    data-category="${i.category_id}">
                    ${i.name}
                </option>`
                    ).join('')
                );

            } else if (type === 'kit') {

                dropdown.html('<option value="">Select Kit</option>' +
                    kitsMaster.map(k =>
                        `<option value="${k.id}"
                    data-capacity="${k.capacity}"
                    data-hsn_code="${k.hsn_code}"
                       data-gst_percent="${k.gst_percent}"
                    data-rate="${k.kit_price}">
                    ${k.kit_name}
                </option>`
                    ).join('')
                );
            }

            dropdown.val(null).trigger('change');

            dropdown.select2({
                width: '100%',
                placeholder: 'Search...',
                allowClear: true
            });
        });


        $(document).on('change', '.name-select', function() {

            let row = $(this).closest('tr');
            let selected = this.options[this.selectedIndex];
            let type = row.find('.type-select').val();
            let unitDropdown = row.find('.unit');

            // 🔥 reset unit dropdown to only show Select
            unitDropdown.html('<option value="">Select</option>');

            if (!selected) {
                unitDropdown.val('').trigger('change');
                return;
            }

            if (type === 'item') {

                // ✅ CATEGORY (dynamic from DB)
                let categoryId = selected.dataset.category;
                let categoryName = getCategoryName(categoryId);
                row.find('.category-capacity').val(categoryName);

                // ✅ UNIT (DB se)
                let unitVal = selected.dataset.unit || 'Nos';

                // Only show this unit option in dropdown
                unitDropdown.html(`<option value="${unitVal}" selected>${unitVal}</option>`);

                unitDropdown.val(unitVal).trigger('change');
                row.find('.rate').val(selected.dataset.rate || 0);
                row.find('.hsn_code').val(selected.dataset.hsn_code || 0);
                row.find('.gst_percent').val(selected.dataset.gst_percent || 0);

            } else if (type === 'kit') {

                // ✅ CAPACITY
                row.find('.category-capacity').val(selected.dataset.capacity || '');

                // ✅ UNIT ALWAYS SETS
                let unitVal = 'Sets';

                // Only show this unit option in dropdown
                unitDropdown.html(`<option value="${unitVal}" selected>${unitVal}</option>`);

                unitDropdown.val(unitVal).trigger('change');

                // ✅ RATE AUTO
                row.find('.rate').val(selected.dataset.rate || 0);
                row.find('.hsn_code').val(selected.dataset.hsn_code || 0);
                row.find('.gst_percent').val(selected.dataset.gst_percent || 0);
            }
        });


        function getCategoryName(id) {
            let cat = categoriesAll.find(c => c.id == id);
            return cat ? cat.name : '';
        }


        function buildUnitOptions() {
            return unitsMaster.map(u =>
                `<option value="${u.id}">${u.name}</option>`
            ).join('');
        }


        function calculateRowAmount(row) {

            let qty = parseFloat($(row).find('.qty').val()) || 0;

            let rate = parseFloat($(row).find('.rate').val()) || 0;

            let gstPercent = parseFloat($(row).find('.gst_percent').val()) || 0;

            let quotePriceInput = $(row).find('.quote_price');

            // 🔥 Default price
            let defaultEnquiryPrice = qty * rate;

            // 🔥 Only auto-fill if empty
            if (
                quotePriceInput.val() === '' ||
                parseFloat(quotePriceInput.val()) === 0
            ) {
                quotePriceInput.val(defaultEnquiryPrice.toFixed(2));
            }

            // 🔥 Manual editable enquiry price
            let enquiryPrice = parseFloat(quotePriceInput.val()) || 0;

            // 🔥 Taxable = enquiry price
            let taxable = enquiryPrice;

            // 🔥 GST
            let gst = (taxable * gstPercent) / 100;

            // 🔥 Total
            let total = taxable + gst;

            // 🔥 Update fields
            $(row).find('.sub_total').val(taxable.toFixed(2));

            $(row).find('.total_amount').val(total.toFixed(2));

            return {
                taxable,
                gst,
                total
            };
        }

        // 🔁 Recalculate row
        $(document).on('input', '.rate, .qty, .quote_price, .gst_percent', function() {
            let row = this.closest('tr');
            calculateRowAmount(row);
            updateSummary(); // 🔥 important
        });

        function updateSummary() {

            let subtotal = 0;
            let totalTax = 0;
            let grandTotal = 0;

            let totalItemsCount = 0;
            let totalKitsCount = 0;

            $('.goods-row').each(function() {

                let calc = calculateRowAmount(this);

                subtotal += calc.taxable;
                totalTax += calc.gst;
                grandTotal += calc.total;

                let type = $(this).find('.type-select').val();
                let qty = parseFloat($(this).find('.qty').val()) || 0;

                if (type === 'item') totalItemsCount += qty;
                if (type === 'kit') totalKitsCount += qty;
            });

            // ✅ CORRECT GST % FORMULA
            let totalGstPercent = 0;
            if (subtotal > 0) {
                totalGstPercent = (totalTax / subtotal) * 100;
            }

            totalGstPercent = parseFloat(totalGstPercent.toFixed(2));

            console.log(subtotal ,totalTax, totalGstPercent);

            // ---------------- ROUND OFF & GRAND TOTAL ----------------
            let roundedGrandTotal = Math.round(grandTotal);
            let roundOff = roundedGrandTotal - grandTotal;
            if (Math.abs(roundOff) < 0.005) {
                roundOff = 0;
            }

            // ---------------- UI ----------------
            $('#subtotal_text').text(subtotal.toFixed(2));
            $('#taxable_amount').text(subtotal.toFixed(2));
            $('#tax_amount').text(totalTax.toFixed(2));

            let roundOffStr = '0.00';
            if (roundOff > 0) {
                roundOffStr = '+ ' + roundOff.toFixed(2);
            } else if (roundOff < 0) {
                roundOffStr = '- ' + Math.abs(roundOff).toFixed(2);
            }
            $('#round_off_text').text(roundOffStr);
            $('#total_text').text(roundedGrandTotal.toFixed(2));

            $('#gst_percent_input').val(totalGstPercent);

            $('#total_items').text(totalItemsCount);
            $('#total_kits').text(totalKitsCount);

            // ---------------- SAVE ----------------
            $('#subtotal').val(subtotal.toFixed(2));
            $('#taxable_input').val(subtotal.toFixed(2));
            $('#tax').val(totalTax.toFixed(2));
            $('#total').val(roundedGrandTotal.toFixed(2));
            $('#gst_percent_hidden').val(totalGstPercent);
            $('#total_items_input').val(totalItemsCount);
            $('#total_kits_input').val(totalKitsCount);

            // ---------------- STATE LOGIC ----------------
            let companyState = $('#company_state_code').val();
            let selected = $('#buyer_state').find(':selected');
            let buyerState = selected.data('code') || $('#buyer_state_code').val();

            let cgstPercent = 0,
                sgstPercent = 0,
                igstPercent = 0;
            let cgstAmount = 0,
                sgstAmount = 0,
                igstAmount = 0;

            if (!buyerState || companyState == buyerState) {

                // ✅ SAME STATE
                cgstPercent = totalGstPercent / 2;
                sgstPercent = totalGstPercent / 2;

                cgstAmount = totalTax / 2;
                sgstAmount = totalTax / 2;

                $('#cgst_row').removeClass('d-none');
                $('#sgst_row').removeClass('d-none');
                $('#igst_row').addClass('d-none');

            } else {

                // ✅ DIFFERENT STATE
                igstPercent = totalGstPercent;
                igstAmount = totalTax;

                $('#cgst_row').addClass('d-none');
                $('#sgst_row').addClass('d-none');
                $('#igst_row').removeClass('d-none');
            }

            // ---------------- DISPLAY ----------------
            $('#cgst_rate').text(cgstPercent.toFixed(2));
            $('#sgst_rate').text(sgstPercent.toFixed(2));
            $('#igst_rate').text(igstPercent.toFixed(2));

            // ---------------- SAVE FINAL ----------------
            $('#cgst_cgst_percent_input').val(cgstPercent.toFixed(2));
            $('#sgst_sgst_percent_input').val(sgstPercent.toFixed(2));
            $('#igst_igst_percent_input').val(igstPercent.toFixed(2));

            $('#cgst_amount_input').val(cgstAmount.toFixed(2));
            $('#sgst_amount_input').val(sgstAmount.toFixed(2));
            $('#igst_amount_input').val(igstAmount.toFixed(2));
        }
        $('#buyer_state').on('change', function() {

            let selected = $(this).find(':selected');

            let stateCode = selected.data('code') || '';

            $('#buyer_state_code').val(stateCode);

            // 🔥 Recalculate GST split
            updateSummary();
        });

        // 🔁 Trigger initially
        $(document).ready(function() {
            // addRow();

            setTimeout(() => {
                updateSummary(); // ✅ force UI update after DOM ready
            }, 200);
        });
        $(document).on('input', '.rate, .qty,  .quote_price, .gst_percent', function() {
            let row = this.closest('tr');
            calculateRowAmount(row);
            updateSummary();
        });
        $(document).on('input', ' .rate,.qty, .quote_price, .gst_percent', function() {
            let row = this.closest('tr');
            calculateRowAmount(row);
            updateSummary();
        });
    </script>
@endpush

@push('scripts')
    <script>
        let attachIndex = {{ count($attachments) }};

        $(document).on('click', '.addAttachment', function() {

            let row = `
    <div class="mb-2 row g-2 attachment-row">
        <div class="col-md-6">
            <input type="file" name="attachments[${attachIndex}][file]" class="form-control">
        </div>

        <div class="col-md-5">
            <textarea name="attachments[${attachIndex}][remark]" class="form-control" rows="1" style="height: 38px; resize: vertical;" placeholder="Remark"></textarea>
        </div>

        <div class="gap-2 col-md-1 d-flex">
            <button type="button" class="btn btn-success addAttachment">+</button>
            <button type="button" class="btn btn-danger removeNewAttachment">-</button>
        </div>
    </div>`;

            $('#attachmentContainer').append(row);
            attachIndex++;
        });

        $(document).on('click', '.removeNewAttachment', function() {
            $(this).closest('.attachment-row').remove();
        });
    </script>
    <script>
        $(document).on('click', '.removeAttachment', function() {

            let row = $(this).closest('.attachment-row');

            let attachmentId = row.data('id');
            let attachIndex = 1;
            if (!confirm('Delete this attachment?')) {
                return;
            }

            if (attachmentId) {
                // Store the ID to delete on form submit
                $('#deletedAttachmentsContainer').append(
                    `<input type="hidden" name="deleted_attachments[]" value="${attachmentId}">`);
            }

            row.remove();

            // IF NO ATTACHMENT LEFT THEN SHOW FILE INPUT
            if ($('#attachment-wrapper .attachment-row').length == 0) {

                $('#attachment-wrapper').append(`
                    <div class="mb-2 row g-2 attachment-row">
                        <div class="col-md-6">
                            <input type="file" name="attachments[${attachIndex}][file]" class="form-control">
                        </div>

                        <div class="col-md-5">
                            <input type="text" name="attachments[${attachIndex}][remark]" class="form-control">
                        </div>

                        <div class="gap-2 col-md-1 d-flex">
                            <button type="button" class="btn btn-success addAttachment">+</button>
                            <button type="button" class="btn btn-danger removeAttachment">-</button>
                        </div>
                    </div>
                `);
            }

        });
    </script>
    <script>
        $(document).ready(function() {
            const dSelect = $('#dealer_id');
            const createdBySelect = $('#enquiry_created_by');
            const originalCreatedByOptions = createdBySelect.find('option').clone();

            function filterCreatedBy() {
                let s = dSelect.find(':selected');
                let dealerUserId = s.attr('data-user_id') || '';

                // Filter enquiry_created_by options
                if (createdBySelect.length) {
                    if (createdBySelect.hasClass('select2-hidden-accessible')) {
                        createdBySelect.select2('destroy');
                    }
                    let prevVal = createdBySelect.val();
                    let filteredOptions = originalCreatedByOptions.clone().filter(function() {
                        return $(this).attr('data-is-dealer') === 'true' ? $(this).val() == dealerUserId :
                            true;
                    });
                    createdBySelect.html(filteredOptions);
                    if (createdBySelect.find('option[value="' + prevVal + '"]').length > 0) {
                        createdBySelect.val(prevVal);
                    } else {
                        createdBySelect.val('');
                    }
                    createdBySelect.select2({
                        width: '100%',
                        placeholder: 'Select User',
                        allowClear: true
                    });
                }
            }

            function syncDealer() {
                let s = dSelect.find(':selected'),
                    st = (s.data('state') || '').toString().toLowerCase().replace(/[^a-z0-9]/g, '');

                filterCreatedBy();

                if (!s.val()) return;

                $('#dealer_mobile').val(s.data('mobile') || '');
                $('#dealer_email').val(s.data('email') || '');
                $('#dealer_city').val(s.data('city') || '');
                if (st && !$('#buyer_state').val()) {
                    $('#buyer_state option').each(function() {
                        let opt = $(this).text().toLowerCase().replace(/[^a-z0-9]/g, '');
                        if (opt.includes(st) || st.includes(opt)) {
                            $('#buyer_state').val($(this).val()).trigger('change');
                            return false;
                        }
                    });
                }
            }
            dSelect.on('change', syncDealer);
            syncDealer();

            // Form validation handler
            $('#enquiryForm').on('submit', function(e) {
                let isValid = true;

                // Clear previous custom validations
                $('.is-invalid').removeClass('is-invalid');
                $('.select2-selection').removeClass('is-invalid');
                $('.custom-select2-error').remove();

                // Validate all required inputs/selects
                $(this).find('[required]').each(function() {
                    if (!$(this).val() || $(this).val().trim() === '') {
                        isValid = false;
                        $(this).addClass('is-invalid');

                        let select2Container = $(this).next('.select2-container');
                        if (select2Container.length) {
                            let select2Selection = select2Container.find('.select2-selection');
                            select2Selection.addClass('is-invalid');

                            // Add custom error message below Select2 container
                            if (!$(this).parent().find('.custom-select2-error').length) {
                                $(this).parent().append(
                                    '<div class="invalid-feedback d-block custom-select2-error">This field is required.</div>'
                                    );
                            }
                        }
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    if (window.hideLoader) window.hideLoader();
                    // Scroll smoothly to the first invalid field
                    let firstInvalid = $('.is-invalid').first();
                    if (firstInvalid.length) {
                        $('html, body').animate({
                            scrollTop: firstInvalid.offset().top - 150
                        }, 300);
                    }
                    return false;
                }
            });

            // Dynamically clear validation when value is selected/inputted
            $(document).on('change input', '[required]', function() {
                if ($(this).val() && $(this).val().trim() !== '') {
                    $(this).removeClass('is-invalid');
                    let select2Container = $(this).next('.select2-container');
                    if (select2Container.length) {
                        select2Container.find('.select2-selection').removeClass('is-invalid');
                        $(this).parent().find('.custom-select2-error').remove();
                    }
                }
            });
        });
    </script>
@endpush
