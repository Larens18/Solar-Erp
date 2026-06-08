@extends('layouts.main')
@section('title', 'Edit Follow Up')
@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Edit Follow Up',
            'breadcrumbs' => [
                'Follow Up' => route('retail.follow-up.index'),
                'Edit' => null,
            ],
            'back_url' => route('retail.follow-up.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form class="row g-3" method="post" action="{{ route('retail.follow-up.update', $followUp->id) }}">
                @csrf

                {{-- ✅ Card 1: Contact Person Details --}}
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card shadow-sm mb-0">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0" style="color: #012970;">
                                    <i class="bi bi-person-badge me-2 fs-5 text-primary"></i>Contact Person Details
                                </h5>
                            </div>
                            <div class="card-body pt-4">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label for="client_vendor" class="form-label fw-bold">Select Contact Name <span
                                                class="text-danger">*</span></label>
                                        <select id="client_vendor"
                                            onchange="get_client_data(this.value, '{{ csrf_token() }}')" name="contact_id"
                                            class="form-select select2 custom-select-client-vendor" required>
                                            <option value="">Select Contact Name</option>
                                            @foreach ($contacts as $contact)
                                                <option value="{{ $contact->id }}"
                                                    {{ $followUp->contact_id == $contact->id ? 'selected' : '' }}>
                                                    {{ $contact->full_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="client_name" class="form-label fw-bold">Contact Name</label>
                                        <input type="text" id="client_name" name="follow_client_name"
                                            value="{{ $followUp->follow_client_name }}" class="form-control"
                                            placeholder="Contact Person Name">
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="mobile" class="form-label fw-bold">Mobile</label>
                                        <input type="text" id="mobile" pattern="[0-9]{10}" maxlength="10"
                                            oninput="for_mobile_no(this)" name="follow_client_mobile"
                                            value="{{ $followUp->follow_client_mobile }}" class="form-control"
                                            placeholder="10-digit Mobile">
                                        <span id="mobile_error" class="text-danger small"></span>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="email" class="form-label fw-bold">Email</label>
                                        <input type="email" id="email" name="follow_client_email"
                                            value="{{ $followUp->follow_client_email }}" class="form-control"
                                            placeholder="Email Address">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ✅ Card 2: Followup Details (Merged Enquiry Details + Other Details) --}}
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="mb-0" style="color: #012970;">
                                    <i class="bi bi-info-circle me-2 fs-5 text-primary"></i>Followup Details
                                </h5>
                            </div>
                            <div class="card-body pt-4">
                                {{-- Row 1: Enquiry/Quotation Selection --}}
                                <div class="row mb-1">
                                    <div class="col-md-4 mb-3">
                                        <label for="follow_type_start" class="form-label fw-bold">Follow-up From*<span
                                                class="text-danger">*</span></label>
                                        <select id="follow_type_start" name="" onchange="show_enquiry()"
                                            class="form-select select2 custom-select-type" required>
                                            <option value="">Select Type</option>
                                            <option value="enquiry" {{ $followUp->enquiry_id ? 'selected' : '' }}>Enquiry
                                            </option>
                                            <option value="offer" {{ $followUp->quotation_id ? 'selected' : '' }}>Quotation
                                            </option>
                                        </select>
                                    </div>

                                    <div class="col-md-4 mb-3" id="default-div"
                                        style="{{ $followUp->enquiry_id || $followUp->quotation_id ? 'display: none;' : 'display: block;' }}">
                                        <label class="form-label fw-bold">Select Enquiry / Quotation</label>
                                        <select class="form-select select2" disabled>
                                            <option value="">Select Enquiry / Quotation</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4 mb-3" id="enquiry-div"
                                        style="{{ $followUp->enquiry_id ? 'display: block;' : 'display: none;' }}">
                                        <label for="enquiry_id" class="form-label fw-bold">Select Enquiry</label>
                                        <select id="enquiry_id" name="enquiry_id"
                                            class="form-select select2 custom-select-enquiry">
                                            <option value="">Select Enquiry</option>
                                            @foreach ($enquiry as $enquirys)
                                                <option value="{{ $enquirys->id }}"
                                                    {{ $followUp->enquiry_id == $enquirys->id ? 'selected' : '' }}>
                                                    {{ $enquirys->enq_no }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4 mb-3" id="offer-div" style="{{ $followUp->quotation_id ? 'display: block;' : 'display: none;' }}">
                                        <label for="quotation_id" class="form-label fw-bold">Select Quotation</label>
                                        <select name="quotation_id" id="offer_id" class="form-select select2 custom-select-quotation">
                                            <option value="">Select Quotation</option>
                                            @foreach ($quotation as $quotations)
                                                <option value="{{ $quotations->id }}"
                                                    {{ $followUp->quotation_id == $quotations->id ? 'selected' : '' }}>
                                                    {{ $quotations->quotation_no }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="follow_type" class="form-label fw-bold">Followed By <span
                                                class="text-danger">*</span></label>
                                        <select id="follow_type" name="follow_by"
                                            class="form-select select2 custom-select-followed-by" required>
                                            <option value="">Select User</option>
                                            @foreach ($user as $users)
                                                @php
                                                    $roles =
                                                        $users->user_type === 'dealer'
                                                            ? 'Dealer'
                                                            : $users->getRoleNames()->implode(', ');
                                                    $displayText = $users->name . ($roles ? ' (' . $roles . ')' : '');
                                                @endphp
                                                <option value="{{ $users->id }}"
                                                    data-user-type="{{ $users->user_type }}"
                                                    {{ $followUp->follow_by == $users->id ? 'selected' : '' }}>
                                                    {{ $displayText }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Row 2: Date, Time, Type & Remarks --}}
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="follow_date" class="form-label fw-bold">Date <span
                                                class="text-danger">*</span></label>
                                        <input type="date" id="follow_date" name="follow_date"
                                            value="{{ $followUp->follow_date }}" class="form-control" required>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="follow_time" class="form-label fw-bold">Time <span
                                                class="text-danger">*</span></label>
                                        <input type="time" id="follow_time" value="{{ $followUp->follow_time }}"
                                            name="follow_time" class="form-control" required>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="lead_by" class="form-label fw-bold">Follow-up Type <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select select2 custom-select-type-category" id="lead_by"
                                            name="follow_up_type" required>
                                            <option value="">Select Type</option>
                                            @foreach ($followUpTypes as $type)
                                                <option value="{{ $type }}"
                                                    {{ old('follow_up_type', $followUp->follow_type) == $type ? 'selected' : '' }}>
                                                    {{ $type }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="follow_up_remarks" class="form-label fw-bold">Remarks</label>
                                        <textarea class="form-control" name="follow_up_remarks" id="follow_up_remarks" rows="3"
                                            placeholder="Enter Remarks">{{ $followUp->follow_remarks }}</textarea>
                                    </div>
                                </div>

                                {{-- Standardized Premium Action Buttons --}}
                                <div class="col-12 text-center mt-4 mb-3">
                                    <a href="{{ route('retail.follow-up.index') }}"
                                        class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                                    <button type="submit"
                                        class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                        Update
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>

    <script>
        $(document).ready(function() {
            $('.custom-select-client-vendor').select2({
                placeholder: "Select Dealer Name",
                allowClear: true,
                width: '100%'
            });
            $('.custom-select-enquiry').select2({
                placeholder: "Select Enquiry",
                allowClear: true,
                width: '100%'
            });
            $('.custom-select-type').select2({
                placeholder: "Select Type",
                allowClear: true,
                width: '100%'
            });
            $('.custom-select-quotation').select2({
                placeholder: "Select Quotation",
                allowClear: true,
                width: '100%'
            });
            $('.custom-select-followed-by').select2({
                placeholder: "Select Followed By",
                allowClear: true,
                width: '100%'
            });
            $('.custom-select-type-category').select2({
                placeholder: "Select Type",
                allowClear: true,
                width: '100%'
            });

            // Store all original options of Followed By dropdown
            let allFollowedByOptions = $('#follow_type option').clone();

            function filterFollowedBy() {
                let selectedDealerOption = $('#client_vendor option:selected');
                let selectedDealerUserId = selectedDealerOption.attr('data-user-id');
                let currentFollowedByValue = $('#follow_type').val();

                // Destroy Select2 before modifying options
                if ($('#follow_type').hasClass('select2-hidden-accessible')) {
                    $('#follow_type').select2('destroy');
                }

                $('#follow_type').empty();

                allFollowedByOptions.each(function() {
                    let optionUserType = $(this).attr('data-user-type');
                    let optionValue = $(this).val();

                    if (optionValue === '') {
                        // Append empty option
                        $('#follow_type').append($(this).clone());
                    } else if (optionUserType !== 'dealer') {
                        // Append non-dealer users
                        $('#follow_type').append($(this).clone());
                    } else if (selectedDealerUserId && optionValue == selectedDealerUserId) {
                        // Append selected dealer's user
                        $('#follow_type').append($(this).clone());
                    }
                });

                // Re-initialize Select2
                $('#follow_type').select2({
                    placeholder: "Select Followed By",
                    allowClear: true,
                    width: '100%'
                });

                // Restore selected value if it still exists in the dropdown
                if (currentFollowedByValue && $('#follow_type option[value="' + currentFollowedByValue + '"]')
                    .length) {
                    $('#follow_type').val(currentFollowedByValue).trigger('change.select2');
                } else {
                    $('#follow_type').val('').trigger('change.select2');
                }
            }

            // Trigger filtering when dealer selection changes
            $('#client_vendor').on('change', function() {
                filterFollowedBy();
            });

            // Run initial filtering on load
            filterFollowedBy();

            // Trigger show_enquiry when Select2 is changed or cleared
            $('#follow_type_start').on('change', function() {
                show_enquiry();
            });
        });
    </script>
    <script>
        function show_enquiry() {
            var type = $('#follow_type_start').val();

            document.getElementById('default-div').style.display = 'none';
            document.getElementById('enquiry-div').style.display = 'none';
            document.getElementById('offer-div').style.display = 'none';

            if (type === 'enquiry') {
                document.getElementById('enquiry-div').style.display = 'block';
                $('#status_for_enquiry').css('display', 'grid');
                $('#status_for_offer').css('display', 'none');
            } else if (type === 'offer') {
                $('#status_for_enquiry').css('display', 'none');
                $('#status_for_offer').css('display', 'grid');
                document.getElementById('offer-div').style.display = 'block';
            } else {
                document.getElementById('default-div').style.display = 'block';
                $('#status_for_enquiry').css('display', 'none');
                $('#status_for_offer').css('display', 'none');

                // Clear the values of enquiry and quotation dropdowns
                $('#enquiry_id').val('').trigger('change');
                $('#offer_id').val('').trigger('change');
            }
        }
    </script>

    <script>
        function get_client_data(id, csrf) {
            let contact_id = id;
            $.ajax({
                url: "{{ route('retail.follow-up.get_data_client') }}",
                method: "POST",
                data: {
                    contact_id: contact_id,
                    _token: csrf,
                },
                success: function(res) {
                    console.log(res);

                    document.getElementById('client_name').value = (res.contact_name) ? res.contact_name : '';
                    document.getElementById('mobile').value = (res.mobile) ? res.mobile : '';
                    document.getElementById('email').value = (res.email) ? res.email : '';

                    // Update Enquiry Dropdown
                    let enquirySelect = $('#enquiry_id');
                    enquirySelect.empty();
                    enquirySelect.append('<option value="">Select Enquiry</option>');
                    if (res.enquiries && res.enquiries.length > 0) {
                        $.each(res.enquiries, function(key, value) {
                            enquirySelect.append('<option value="' + value.id + '">' + value.enq_no +
                                '</option>');
                        });
                    }
                    enquirySelect.trigger('change');

                    // Update Quotation Dropdown
                    let offerSelect = $('#offer_id');
                    offerSelect.empty();
                    offerSelect.append('<option value="">Select Quotation</option>');
                    if (res.quotations && res.quotations.length > 0) {
                        $.each(res.quotations, function(key, value) {
                            offerSelect.append('<option value="' + value.id + '">' + value
                                .quotation_no + '</option>');
                        });
                    }
                    offerSelect.trigger('change');
                },
            });
        }
    </script>
    <script>
        $(document).ready(function() {
            $('.custom-select').select2();
            $('.custom-select').on('select2:open', function() {
                document.querySelector('.select2-search__field').focus();
            });
        });
    </script>
@endsection
