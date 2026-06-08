@extends('layouts.main')
@section('title', 'Customer Master')
@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Create Customer Master',
            'breadcrumbs' => [
                'Customer' => route('customer.index'),
                'Create' => null,
            ],
            'back_url' => route('customer.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('customer.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-12">

                        {{-- ✅ SECTION 1 : Customer Details --}}
                        <div class="card shadow-sm">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-primary"><i class="bi bi-person-badge me-2"></i>Customer Details</h5>

                            </div>
                            <div class="card-body pt-4">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="name" class="form-label fw-bold">Customer Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="name" id="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            placeholder="Enter full name" value="{{ old('name') }}">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="mobile" class="form-label fw-bold">Mobile Number <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="mobile" id="mobile"
                                            class="form-control @error('mobile') is-invalid @enderror"
                                            oninput="for_mobile_no(this)" placeholder="10-digit mobile" maxlength="10"
                                            value="{{ old('mobile') }}">
                                        @error('mobile')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="email" class="form-label fw-bold">Email Address</label>
                                        <input type="email" name="email" id="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            placeholder="example@domain.com" value="{{ old('email') }}">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="type" class="form-label fw-bold">Customer Type <span
                                                class="text-danger">*</span></label>
                                        <select name="type" id="type"
                                            class="form-select select2 @error('type') is-invalid @enderror">
                                            <option value="">-- Select Type --</option>
                                            <option value="Govt" {{ old('type') == 'Govt' ? 'selected' : '' }}>Government
                                            </option>
                                            <option value="Private" {{ old('type') == 'Private' ? 'selected' : '' }}>
                                                Private</option>
                                            <option value="Other" {{ old('type') == 'Other' ? 'selected' : '' }}>Other
                                            </option>
                                        </select>
                                        @error('type')
                                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="gst_no" class="form-label fw-bold">GST Number</label>
                                        <input type="text" name="gst_no" id="gst_no"
                                            class="form-control text-uppercase @error('gst_no') is-invalid @enderror"
                                            placeholder="15-digit GSTIN" maxlength="15" value="{{ old('gst_no') }}">
                                        @error('gst_no')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="remarks" class="form-label fw-bold">Remarks</label>
                                        <input type="text" name="remarks" id="remarks"
                                            class="form-control @error('remarks') is-invalid @enderror"
                                            placeholder="Additional notes" value="{{ old('remarks') }}">
                                        @error('remarks')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ✅ SECTION 2 : Contact Person (Repeater) --}}
                        <div class="card shadow-sm mt-3">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-primary"><i class="bi bi-people me-2"></i>Contact Person Details</h5>
                            </div>
                            <div class="card-body p-0">
                                @include('partials.contact_person.create')
                            </div>
                        </div>
                        {{-- ✅ SECTION 3 : Address Details --}}
                        <div class="card shadow-sm mt-3">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-primary"><i class="bi bi-geo-alt me-2"></i>Address Information</h5>
                            </div>

                            <div class="card-body pt-4">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="address" class="form-label fw-bold">Full Address</label>
                                        <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="1"
                                            placeholder="Building, Street, Area">{{ old('address') }}</textarea>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="pincode" class="form-label fw-bold d-block">Pincode</label>
                                        <input type="text" name="pincode" id="pincode" oninput="for_pincode(this)"
                                            class="form-control @error('pincode') is-invalid @enderror"
                                            placeholder="Enter Pincode" maxlength="6" value="{{ old('pincode') }}">
                                        @error('pincode')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="delivery_state" class="form-label fw-bold d-block">State</label>
                                        <select name="state" id="delivery_state" onchange="get_city_list('delivery')"
                                            class="form-select select2 @error('state') is-invalid @enderror">
                                            <option value="">Select State</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->state }}"
                                                    {{ old('state') == $state->state ? 'selected' : '' }}>
                                                    {{ $state->state }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('state')
                                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="delivery_city" class="form-label fw-bold d-block">City</label>
                                        <select name="city" id="delivery_city"
                                            class="form-select select2 @error('city') is-invalid @enderror">
                                            <option value="">Select City</option>
                                            @if (old('city'))
                                                <option value="{{ old('city') }}" selected>{{ old('city') }}</option>
                                            @endif
                                        </select>
                                        @error('city')
                                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Form Actions --}}
                                <div class="col-12 text-center mt-4 mb-3">
                                    <a href="{{ route('customer.index') }}"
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

    <script>
        function get_city_list(type) {
            let state_id = $('#' + type + '_state').val();
            if (!state_id) {
                $('#' + type + '_city').html('<option value="">Select City</option>');
                return;
            }

            $.ajax({
                url: "{{ url('get_city_list') }}",
                method: "POST",
                data: {
                    state_id: state_id,
                    "_token": "{{ csrf_token() }}"
                },
                success: function(res) {
                    let data = JSON.parse(res);
                    let htmldata = '<option value="">Select City</option>';
                    if (data && Array.isArray(data)) {
                        data.forEach(item => {
                            htmldata += `<option value="${item.city}">${item.city}</option>`;
                        });
                    }
                    $('#' + type + '_city').html(htmldata);
                }
            });
        }
    </script>
@endsection
