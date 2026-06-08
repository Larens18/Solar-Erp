@extends('layouts.main')
@section('title', 'Create Quotation Follow Up')
@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Quotation Follow Up',
            'breadcrumbs' => [
                'Follow Up' => route('retail.follow-up.index'),
                'Quotation Create' => null,
            ],
            'back_url' => route('retail.follow-up.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form class="row g-3" method="post" action="{{ route('retail.follow-up.store') }}">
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
                                        <label for="contact_id" class="form-label fw-bold">Select Contact Name <span class="text-danger">*</span></label>
                                        <select id="contact_id" name="contact_id" class="form-select select2 custom-select-client-vendor" required>
                                            <option value="{{ $contact->id }}" selected>{{ $contact->full_name }}</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="client_name" class="form-label fw-bold">Contact Name</label>
                                        <input type="text" id="client_name" name="follow_client_name" value="{{ $contact->first_name }}"
                                            class="form-control" placeholder="Contact Person Name">
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="mobile" class="form-label fw-bold">Mobile</label>
                                        <input type="text" id="mobile" pattern="[0-9]{10}" maxlength="10"
                                            oninput="for_mobile_no(this)"
                                            name="follow_client_mobile" value="{{ $contact->phone ?? '' }}" class="form-control" placeholder="10-digit Mobile">
                                        <span id="mobile_error" class="text-danger small"></span>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="email" class="form-label fw-bold">Email</label>
                                        <input type="email" id="email" name="follow_client_email" value="{{ $contact->email ?? '' }}"
                                            class="form-control" placeholder="Email Address">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ✅ Card 2: Followup Details (Merged Quotation Details + Other Details) --}}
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
                                        <label for="follow_type_start" class="form-label fw-bold">Follow-up From<span class="text-danger">*</span></label>
                                        <select id="follow_type_start" name="" class="form-select select2 custom-select-type" required>
                                            <option value="offer" selected>Quotation</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4 mb-3" id="offer-div">
                                        <label for="quotation_id" class="form-label fw-bold">Select Quotation</label>
                                        <select name="quotation_id" id="quotation_id" class="form-select select2 custom-select-quotation" required>
                                            <option value="{{ $quotation->id }}" selected>{{ $quotation->quotation_no }}</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="follow_type" class="form-label fw-bold">Followed By <span class="text-danger">*</span></label>
                                        <select id="follow_type" name="follow_by"
                                            class="form-select select2 custom-select-followed-by" required>
                                            <option value="">Select User</option>
                                            @foreach ($user as $users)
                                                @php
                                                    $roles = $users->user_type === 'dealer' ? 'Dealer' : $users->getRoleNames()->implode(', ');
                                                    $displayText = $users->name . ($roles ? ' (' . $roles . ')' : '');
                                                @endphp
                                                <option value="{{ $users->id }}" data-user-type="{{ $users->user_type }}">{{ $displayText }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Row 2: Date, Time, Type & Remarks --}}
                                <div class="row">
                                    <?php
                                    date_default_timezone_set('Asia/Kolkata');
                                    $currentDate = date('Y-m-d');
                                    ?>

                                    <div class="col-md-4 mb-3">
                                        <label for="follow_date" class="form-label fw-bold">Date <span class="text-danger">*</span></label>
                                        <input type="date" id="follow_date" name="follow_date" value="{{ $currentDate }}" class="form-control" required>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="follow_time" class="form-label fw-bold">Time <span class="text-danger">*</span></label>
                                        <input type="time" id="follow_time" value="{{ \Carbon\Carbon::now()->format('H:i') }}"
                                            name="follow_time" class="form-control" required>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="lead_by" class="form-label fw-bold">Follow-Up Type <span class="text-danger">*</span></label>
                                        <select class="form-select select2 custom-select-type-category" id="lead_by" name="follow_type" required>
                                            <option value="">Select Type</option>
                                            @foreach ($followUpTypes as $type)
                                                <option value="{{ $type }}" {{ old('follow_type') == $type ? 'selected' : '' }}>
                                                    {{ $type }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="follow_remarks" class="form-label fw-bold">Remarks</label>
                                        <textarea class="form-control" name="follow_remarks" id="follow_remarks" rows="3"
                                            placeholder="Enter Remarks"></textarea>
                                    </div>
                                </div>

                                {{-- Action Buttons --}}
                                <div class="col-12 text-center mt-4 mb-3">
                                    <a href="{{ route('retail.follow-up.index') }}"
                                        class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                                    <button type="submit"
                                        class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                        SAVE
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('.custom-select-client-vendor').select2({
                placeholder: "Select Dealer Name",
                width: '100%'
            });
            $('.custom-select-quotation').select2({
                placeholder: "Select Quotation",
                width: '100%'
            });
            $('.custom-select-type').select2({
                placeholder: "Select",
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
        });
    </script>
@endpush