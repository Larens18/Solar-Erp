@extends('layouts.main')
@section('title', 'Edit Contractor Master')
@section('content')
    <main id="main" class="main">


         @include('partials.card_header', [
            'title' => 'Edit Contractor Master',
            'breadcrumbs' => [
                'Contractor' => route('contractor.index'),
                'Edit' => null,
            ],
            'back_url' => route('contractor.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                <form action="{{ route('contractor.update', $contractor->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Contractor Details</h5>
                                {{-- <a href="{{ route('contractor.index') }}" class="btn btn-outline-dark btn-sm">
                                    <i class="bi bi-arrow-left"></i> Back
                                </a> --}}
                            </div>
                            <div class="row card-body pt-4">
                                {{-- Contractor Name --}}
                                <div class="col-md-4 mt-3">
                                    <label class="form-label mb-0 fw-bold">Contractor Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $contractor->name) }}" placeholder="Enter Name" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Mobile --}}
                                <div class="col-md-4 mt-3">
                                    <label class="form-label mb-0 fw-bold">Mobile <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="mobile"
                                        class="form-control @error('mobile') is-invalid @enderror"
                                        oninput="for_mobile_no(this)" value="{{ old('mobile', $contractor->mobile) }}"
                                        placeholder="Enter Mobile" required>
                                    @error('mobile')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div class="col-md-4 mt-3">
                                    <label class="form-label mb-0 fw-bold">Email</label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $contractor->email) }}" placeholder="Enter Email">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- GST No --}}
                                <div class="col-md-4 mt-3">
                                    <label class="form-label mb-0 fw-bold">GST No</label>
                                    <input type="text" name="gst_no"
                                        class="form-control @error('gst_no') is-invalid @enderror"
                                        value="{{ old('gst_no', $contractor->gst_no) }}" placeholder="Enter GST No"
                                        maxlength="15">
                                    @error('gst_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Specialization --}}
                                <div class="col-md-4 mt-3">
                                    <label class="form-label mb-0 fw-bold">Specialization</label>
                                    @php
                                        $selectedSpecs = old('specializations', $contractor->specializations ?? []);
                                        $selectedSpecs = is_array($selectedSpecs) ? $selectedSpecs : [];
                                    @endphp
                                    <select name="specializations[]"
                                        class="form-control select2 @error('specializations') is-invalid @enderror"
                                        multiple="multiple" data-placeholder="Search Specializations...">
                                        @foreach ($specializations as $spec)
                                            <option value="{{ $spec->id }}"
                                                {{ in_array($spec->id, $selectedSpecs) ? 'selected' : '' }}>
                                                {{ $spec->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('specializations')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Area of Operation --}}
                                <div class="col-md-4 mt-3">
                                    <label class="form-label mb-0 fw-bold">Area of Operation</label>
                                    @php
                                        $selectedAreas = old('areas_of_operation', $contractor->areas_of_operation ?? []);
                                        $selectedAreas = is_array($selectedAreas) ? $selectedAreas : [];
                                    @endphp
                                    <select name="areas_of_operation[]"
                                        class="form-control select2 @error('areas_of_operation') is-invalid @enderror"
                                        multiple="multiple" data-placeholder="Search Districts...">
                                        @foreach ($districts as $district)
                                            <option value="{{ $district->id }}"
                                                {{ in_array($district->id, $selectedAreas) ? 'selected' : '' }}>
                                                {{ $district->name }} ({{ $district->state->name }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('areas_of_operation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Remarks --}}
                                <div class="col-md-4 mt-3">
                                    <label class="form-label mb-0 fw-bold">Remarks</label>
                                    <textarea name="remarks" class="form-control" rows="1" placeholder="Enter Remarks" maxlength="400">{{ old('remarks', $contractor->remarks) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Contact Person Details</h5>
                            </div>
                            {{-- Section 2: Contact Person (Edit partial usually handles its own binding) --}}
                            @include('partials.contact_person.edit')
                        </div>

                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Address Details</h5>
                            </div>
                            <div class="row card-body pt-4">
                                {{-- Address --}}
                                <div class="col-md-6 mt-3">
                                    <label class="form-label mb-0 fw-bold">Address </label>
                                    <textarea name="address" class="form-control" rows="1" placeholder="Enter Address">{{ old('address', $contractor->address) }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Pincode --}}
                                <div class="col-md-6 mt-3">
                                    <label class="form-label mb-0 fw-bold">Pincode </label>
                                    <input type="text" name="pincode" oninput="for_pincode(this)"
                                        class="form-control @error('pincode') is-invalid @enderror"
                                        value="{{ old('pincode', $contractor->pincode) }}" placeholder="Enter Pincode">
                                    @error('pincode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- State --}}
                                <div class="col-md-6 mt-3">
                                    <label class="form-label mb-0 fw-bold">State</label>
                                    <select name="state" onchange="get_city_list('delivery')" class="form-control select2 @error('state') is-invalid @enderror"
                                        id="delivery_state" data-placeholder="Search State...">
                                        <option value="">Search State...</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->state }}"
                                                {{ old('state', $contractor->state) == $state->state ? 'selected' : '' }}>
                                                {{ $state->state }}</option>
                                        @endforeach
                                    </select>
                                    
                                    @error('state')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- City --}}
                                <div class="col-md-6 mt-3">
                                    <label class="form-label mb-0 fw-bold">City</label>
                                    <select name="city" class="form-control select2 @error('city') is-invalid @enderror" id="delivery_city" data-placeholder="Search City...">
                                        <option value="">Search City...</option>
                                        <option value="{{ old('city', $contractor->city) }}" selected>
                                            {{ old('city', $contractor->city) }}</option>
                                    </select>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Form Actions --}}
                                <div class="col-12 text-center mt-4 mb-3">
                                    <a href="{{ route('contractor.index') }}"
                                        class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                                    <button type="submit" class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                        SAVE
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>

@push('scripts')
    <script>
        function get_city_list(type) {
            let state_id = $('#' + type + '_state').val();
            if (!state_id) {
                $('#' + type + '_city').html('<option value="">Search City...</option>');
                if (window.reinitSelect2) {
                    window.reinitSelect2('#' + type + '_city');
                } else {
                    $('#' + type + '_city').trigger('change');
                }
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
                    try {
                        let data = JSON.parse(res);
                        let htmldata = '<option value="">Search City...</option>';
                        let currentCity = "{{ $contractor->city }}";
                        if (data && Array.isArray(data)) {
                            data.forEach(item => {
                                let selected = (item.city == currentCity) ? 'selected' : '';
                                htmldata +=
                                    `<option value="${item.city}" ${selected}>${item.city}</option>`;
                            });
                        }
                        $('#' + type + '_city').html(htmldata);
                        if (window.reinitSelect2) {
                            window.reinitSelect2('#' + type + '_city');
                        } else {
                            $('#' + type + '_city').trigger('change');
                        }
                    } catch (error) {
                        $('#' + type + '_city').html('<option value="">Search City...</option>');
                        if (window.reinitSelect2) {
                            window.reinitSelect2('#' + type + '_city');
                        } else {
                            $('#' + type + '_city').trigger('change');
                        }
                    }
                },
                error: function(xhr, status, error) {
                    $('#' + type + '_city').html('<option value="">Search City...</option>');
                    if (window.reinitSelect2) {
                        window.reinitSelect2('#' + type + '_city');
                    } else {
                        $('#' + type + '_city').trigger('change');
                    }
                }
            });
        }
    </script>
@endpush
@endsection
