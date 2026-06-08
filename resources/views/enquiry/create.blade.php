@extends('layouts.main')
@section('title', 'Create Enquiry')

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

        /* Make Select2 look exactly like readonly input */
        .readonly-select2+.select2-container .select2-selection {
            background-color: #e9ecef !important;
            pointer-events: none !important;
        }
    </style>

    {{-- {{ dd($dealersRaw, $sources, $priorities) }} --}}

    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'New Enquiry',
            'breadcrumbs' => [
                'Enquiry' => route('enquiry.index'),
                'create' => null,
            ],
            'back_url' => route('enquiry.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('enquiry.store') }}" method="POST" id="enquiryForm" enctype="multipart/form-data"
                novalidate>
                @csrf

                {{-- Card 1: Dealer Details --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0" style="color: #012970;">
                            <i class="bi bi-person-badge me-2 text-primary fs-5"></i>Dealer Details
                        </h5>
                    </div>
                    {{-- @dd($dealersRaw); --}}


                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="dealer_id" class="form-label fw-bold">Dealer Name <span
                                        class="text-danger">*</span></label>
                                <select name="dealer_id" id="dealer_id"
                                    class="form-select select2 @error('dealer_id') is-invalid @enderror" required>
                                    <option value="">Select Dealer</option>
                                    @foreach ($dealersRaw as $dealer)
                                        <option value="{{ $dealer->id }}" data-mobile="{{ $dealer->mobile }}"
                                            data-email="{{ $dealer->email }}" data-state="{{ $dealer->state }}"
                                            data-city="{{ $dealer->city }}" data-user_id="{{ $dealer->user_id }}"
                                            {{ old('dealer_id') == $dealer->id ? 'selected' : '' }}>
                                            {{ $dealer->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div style="display: none;">

                                </div>
                                @error('dealer_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="dealer_mobile" class="form-label fw-bold">Mobile</label>
                                <input type="text" name="dealer_mobile" id="dealer_mobile"
                                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)"
                                    class="form-control @error('dealer_mobile') is-invalid @enderror"
                                    value="{{ old('dealer_mobile') }}" style="height: 40px;" readonly>
                                @error('dealer_mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="dealer_email" class="form-label fw-bold">Email</label>
                                <input type="email" name="dealer_email" id="dealer_email"
                                    class="form-control @error('dealer_email') is-invalid @enderror"
                                    value="{{ old('dealer_email') }}" style="height: 40px;" readonly>
                                @error('dealer_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {

                                    const dealerSelect = $('#dealer_id'); // use jQuery for select2
                                    const createdBySelect = $('#enquiry_created_by');
                                    const originalCreatedByOptions = createdBySelect.find('option').clone();

                                    function filterCreatedBy() {
                                        let selected = dealerSelect.find(':selected');
                                        let dealerUserId = selected.attr('data-user_id') || '';

                                        // Filter enquiry_created_by options
                                        if (createdBySelect.length) {
                                            if (createdBySelect.hasClass('select2-hidden-accessible')) {
                                                createdBySelect.select2('destroy');
                                            }
                                            let prevVal = createdBySelect.val();
                                            let filteredOptions = originalCreatedByOptions.clone().filter(function() {
                                                return $(this).attr('data-is-dealer') === 'true' ? $(this).val() ==
                                                    dealerUserId : true;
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

                                    dealerSelect.on('change', function() {

                                        let selected = $(this).find(':selected');
                                        $('#dealer_mobile').val(selected.data('mobile') || '');
                                        $('#dealer_email').val(selected.data('email') || '');

                                        // Update state select (select2) with mapping and fuzzy matching
                                        let stateVal = (selected.data('state') || '').toString().trim();
                                        if (stateVal) {
                                            let stateValClean = stateVal.toLowerCase().replace(/&/g, 'and').replace(/[^a-z0-9]/g,
                                                '');
                                            let matchedValue = stateVal;

                                            // Mapping for known DB table mismatches
                                            const stateMap = {
                                                'anisons': 'andamanandnicobarislands', // A & N Islands
                                                'anislands': 'andamanandnicobarislands',
                                                'aandnislands': 'andamanandnicobarislands',
                                                'jammuandkashmir': 'jammuandkashmir',
                                                'damananddiu': 'dadraandnagarhavelianddamananddiu',
                                                'nctofdelhi': 'delhi',
                                                'delhi': 'delhi'
                                            };
                                            if (stateMap[stateValClean]) {
                                                stateValClean = stateMap[stateValClean];
                                            }

                                            $('#buyer_state option').each(function() {
                                                let optionValClean = (this.value || '').toLowerCase().replace(/&/g, 'and')
                                                    .replace(/[^a-z0-9]/g, '');
                                                if (optionValClean && (optionValClean.includes(stateValClean) ||
                                                        stateValClean.includes(optionValClean))) {
                                                    matchedValue = this.value;
                                                    return false; // break
                                                }
                                            });
                                            $('#buyer_state').val(matchedValue).trigger('change');
                                        } else {
                                            $('#buyer_state').val('').trigger('change');
                                        }

                                        // Update city input
                                        $('#dealer_city').val(selected.data('city') || '');

                                        filterCreatedBy();
                                    });

                                    // Run initially
                                    filterCreatedBy();

                                    // trigger on page load (edit mode / back validation)
                                    if (dealerSelect.val()) {
                                        let selected = dealerSelect.find(':selected');
                                        $('#dealer_mobile').val(selected.data('mobile') || '');
                                        $('#dealer_email').val(selected.data('email') || '');
                                        $('#dealer_city').val(selected.data('city') || '');
                                    }

                                });
                            </script>
                            <div class="col-md-2">
                                <label class="form-label"><strong>State</strong></label>
                                <select name="dealer_state" id="buyer_state" class="form-control select2 readonly-select2">
                                    <option value="">Select State</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->name }}" data-code="{{ $state->gst_state_code }}">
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

                            <div class="col-md-1">
                                <label for="dealer_city" class="form-label fw-bold">City</label>
                                <input type="text" name="dealer_city" id="dealer_city"
                                    class="form-control @error('dealer_city') is-invalid @enderror"
                                    value="{{ old('dealer_city', $dealer_id->city ?? '') }}" style="height: 40px;"
                                    readonly>
                                @error('dealer_city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Enquiry Details --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0" style="color: #012970;">
                            <i class="bi bi-file-earmark me-2 text-primary fs-5"></i>Enquiry Details
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><strong>Enquiry Name: <span class="required-classes">*</span></strong></label>
                                    <input type="text" name="enquiry_name" value="{{ old('enquiry_name') }}"
                                        class="form-control global_focus" required>
                                    @error('enquiry_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="enq_date" class="form-label fw-bold">Enquiry Date <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="enq_date" id="enq_date"
                                    class="form-control @error('enq_date') is-invalid @enderror"
                                    value="{{ old('enq_date', date('Y-m-d')) }}" required>
                                @error('enq_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="source" class="form-label fw-bold">Source Of Enquiry <span
                                        class="text-danger">*</span></label>
                                <select name="source" id="source"
                                    class="form-select select2 @error('source') is-invalid @enderror" required>
                                    <option value="">Select Source</option>
                                    @foreach ($sources as $src)
                                        <option value="{{ $src }}"
                                            {{ old('source') == $src ? 'selected' : '' }}>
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
                                    class="form-select select2 @error('priority') is-invalid @enderror">
                                    <option value="">Select Priority</option>
                                    @foreach ($priorities as $p)
                                        <option value="{{ $p }}"
                                            {{ old('priority') == $p ? 'selected' : '' }}>{{ $p }}</option>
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
                                            {{ old('enquiry_created_by') == $u['id'] ? 'selected' : '' }}>
                                            {{ $u['display_name'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('enquiry_created_by')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row mt-3">

                            <!-- LEFT SIDE -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="summernote" class="form-label">
                                        <strong>Enquiry Description</strong>
                                    </label>
                                    <textarea id="summernote" name="enquiry_description" class="textarea_editor form-control border-radius-0"
                                        placeholder="Enter text ..." rows="5">{{ old('enquiry_description') }}</textarea>
                                    @error('enquiry_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- RIGHT SIDE -->
                            <div class="col-md-6">
                                <label for="remarks" class="form-label fw-bold">Remarks</label>
                                <textarea name="remarks" id="remarks" rows="5" class="form-control @error('remarks') is-invalid @enderror"
                                    placeholder="Enter any additional remarks">{{ old('remarks') }}</textarea>

                                @error('remarks')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                        <input type="hidden" id="company_state_code" value="22">


                        <div class="row g-3">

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
                        @include('partials.enquiry_goods', [
                            'categories' => $categories,
                            'brands' => $brands,
                            'items' => $items,
                            'kits' => $kits,
                            'units' => $units,
                        ])
                    </div>
                    <div class="card-body border-top bg-light/50">
                        <div class="row g-4">
                            {{-- Left Side: Notes --}}
                            <div class="col-lg-7 col-md-6">
                                <div class="form-group">

                                </div>
                            </div>
                            <div class="col-lg-5 col-md-6">
                                <div class="bg-white border-0 shadow-sm card" style="border-radius: 12px;">
                                    <div class="p-4 card-body">

                                        <!-- TITLE -->
                                        <h4 class="mb-3 fw-bold text-uppercase" style="letter-spacing:1px;">
                                            ENQUIRY SUMMARY
                                        </h4>
                                        <hr>

                                        <!-- SUBTOTAL -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Subtotal (before tax):</span>
                                            <span id="subtotal_text">{{ $enquiry->net_amount ?? '0.00' }}</span>
                                        </div>

                                        <!-- TOTAL ITEMS -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Total Items:</span>
                                            <span id="total_items">0</span>
                                        </div>

                                        <!-- TOTAL KITS -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Total Kits:</span>
                                            <span id="total_kits">0</span>
                                        </div>

                                        <!-- TAXABLE -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Taxable Amount:</span>
                                            <span>₹ <span id="taxable_amount">0.00</span></span>
                                        </div>

                                        <!-- GST -->
                                        <div class="mb-2 d-flex justify-content-between align-items-center">
                                            <span class="fw-semibold">Total GST %</span>
                                            <input type="number" id="gst_percent_input" value="0"
                                                class="form-control form-control-sm text-end" readonly
                                                style="width:80px;">
                                        </div>

                                        <div id="cgst_row" class="mb-2 d-flex justify-content-between ">
                                            <span>CGST % :</span>
                                            <span><span id="cgst_rate">0</span>%</span>
                                        </div>

                                        <!-- SGST -->
                                        <div id="sgst_row" class="mb-2 d-flex justify-content-between ">
                                            <span>SGST % :</span>
                                            <span><span id="sgst_rate">0</span>%</span>
                                        </div>

                                        <!-- IGST -->
                                        <div id="igst_row" class="mb-2 d-flex justify-content-between d-none">
                                            <span>IGST % :</span>
                                            <span><span id="igst_rate">0</span>%</span>
                                        </div>
                                        <!-- TAX AMOUNT -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Total Tax Amount (₹):</span>
                                            <span id="tax_amount">0.00</span>
                                        </div>

                                        <!-- ROUND OFF -->
                                        <div class="mb-2 d-flex justify-content-between">
                                            <span class="fw-semibold">Round Off</span>
                                            <span id="round_off_text">-</span>
                                        </div>

                                        <hr>

                                        <!-- GRAND TOTAL -->
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h4 class="mb-0 fw-bold text-primary">Grand Total:</h4>
                                            <h4 class="mb-0 fw-bold text-primary">
                                                ₹ <span id="total_text">{{ $enquiry->net_amount ?? '0.00' }}</span>
                                            </h4>
                                        </div>

                                        <!-- HIDDEN -->

                                        <!-- SUBTOTAL -->
                                        <input type="text" name="total_sub" id="subtotal"
                                            value="{{ $enquiry->net_amount ?? '0.00' }}" hidden>

                                        <!-- TAXABLE -->
                                        <input type="text" name="taxable_amount" id="taxable_input" value="0.00"
                                            hidden>

                                        <!-- GST -->
                                        <input type="text" name="total_gst_percent" id="gst_percent_hidden" hidden>

                                        <!-- TAX -->
                                        <input type="text" name="gst_tax_amount" id="tax" hidden>

                                        <!-- TOTAL -->
                                        <input type="text" name="grand_total_amount"
                                            value="{{ $enquiry->net_amount ?? '0.00' }}" id="total" hidden>

                                        <!-- ITEMS -->
                                        <input type="text" name="total_items" id="total_items_input" hidden>

                                        <!-- KITS -->
                                        <input type="text" name="total_kits" id="total_kits_input" hidden>

                                        <input type="text" name="cgst_amount" id="cgst_amount_input" hidden>
                                        <input type="text" name="sgst_amount" id="sgst_amount_input" hidden>
                                        <input type="text" name="igst_amount" id="igst_amount_input" hidden>

                                        <input type="text" name="cgst_cgst_percent" id="cgst_cgst_percent_input"
                                            hidden>
                                        <input type="text" name="sgst_sgst_percent" id="sgst_sgst_percent_input"
                                            hidden>
                                        <input type="text" name="igst_igst_percent" id="igst_igst_percent_input"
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

                        <div id="attachmentContainer">

                            <!-- HEADER -->
                            <div class="mb-2 row">
                                <div class="col-md-6"><b>Document</b></div>
                                <div class="col-md-5"><b>Remark</b></div>
                                <div class="col-md-1"><b>Actions</b></div>
                            </div>

                            <!-- DEFAULT EMPTY ROW -->
                            <div id="attachment-wrapper">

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
        let attachIndex = 1;

        $(document).on('click', '.addAttachment', function() {

            let row = `
    <div class="row g-2 attachment-row mb-2">
        <div class="col-md-6">
            <input type="file" name="attachments[${attachIndex}][file]" class="form-control">
        </div>

        <div class="col-md-5">
            <textarea name="attachments[${attachIndex}][remark]" class="form-control" rows="1" style="height: 38px; resize: vertical;" placeholder="Remark"></textarea>
        </div>

        <div class="col-md-1 d-flex gap-2">
            <button type="button" class="btn btn-success addAttachment">+</button>
            <button type="button" class="btn btn-danger removeAttachment">-</button>
        </div>
    </div>`;

            $('#attachmentContainer').append(row);
            attachIndex++;
        });

        $(document).on('click', '.removeAttachment', function() {
            $(this).closest('.attachment-row').remove();
        });
    </script>
    <script>
        function initSelect2() {
            $('.select2').select2({
                width: '100%',
                placeholder: 'Search...',
                allowClear: false
            });
        }

        $(document).ready(function() {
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
