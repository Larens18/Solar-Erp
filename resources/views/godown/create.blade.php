@extends('layouts.main')
@section('title', 'Create Godown')
@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Godown Master Details',
            'breadcrumbs' => [
                'Godown Master' => route('godowns.index'),
                'create' => null,
            ],
            'back_url' => route('godowns.index'),
        ])

        @include('partials.alert.index')
        <section class="section">
            <div class="card">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Godown Details</h5>
                </div>
                <div class="row card-body pt-4">
                    <form action="{{ route('godowns.store') }}" method="POST" class="row g-3">
                        @csrf

                        {{-- Godown Name --}}
                        <div class="col-md-4">
                            <label class="form-label mb-0"><strong>Godown Name <span
                                        class="text-danger">*</span></strong></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" placeholder="Enter Godown Name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Contractor (Select2) --}}
                        <div class="col-md-4">
                            <label class="form-label mb-0"><strong>Contractor <span
                                        class="text-danger">*</span></strong></label>
                            <select name="contractor_id" id="contractor_id" class="form-select select2" required>
                                <option value="">Select Contractor</option>
                                @foreach ($contractors as $contractor)
                                    <option value="{{ $contractor->id }}">{{ $contractor->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Address --}}
                        <div class="col-md-4">
                            <label class="form-label mb-0"><strong>Address</strong></label>
                            <textarea name="address" class="form-control" rows="1" placeholder="Enter Address" maxlength="400">{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Pincode --}}
                        <div class="col-md-4">
                            <label class="form-label mb-0"><strong>Pincode</strong></label>
                            <input type="text" name="pincode" class="form-control" oninput="for_pincode(this)"
                                value="{{ old('pincode') }}" placeholder="6 Digit Pincode">
                            @error('pincode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- State --}}
                        <div class="col-md-4">
                            <label class="form-label mb-0"><strong>State</strong></label>
                            <select name="state" onchange="get_city_list('delivery')" class="form-control"
                                id="delivery_state">
                                <option value="">Select State</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->state }}"
                                        {{ old('state') == $state->state ? 'selected' : '' }}>
                                        {{ $state->state }}</option>
                                @endforeach
                            </select>
                            @error('state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- City --}}
                        <div class="col-md-4">
                            <label class="form-label mb-0"><strong>City</strong></label>
                            <select name="city" class="form-control" id="delivery_city">
                                <option value="{{ old('city') }}">
                                    {{ old('city') ?: 'Select City' }}
                                </option>
                            </select>
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Remark --}}
                        <div class="col-md-12">
                            <label class="form-label mb-0"><strong>Remark</strong></label>
                            <textarea name="remark" class="form-control" rows="2" placeholder="Enter Remark" maxlength="1000">{{ old('remark') }}</textarea>
                            @error('remark')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Form Actions --}}
                        <div class="col-12 text-center mt-4 mb-3">
                            <a href="{{ route('godowns.index') }}"
                                class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                SAVE
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <script>
        function get_city_list(type) {
            let state_id = $('#' + type + '_state').val();

            if (!state_id) {
                // Clear city dropdown if no state is selected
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
                    try {
                        let data = JSON.parse(res);
                        let htmldata = '<option value="">Select City</option>';
                        if (data && Array.isArray(data)) {
                            data.forEach(item => {
                                htmldata += `<option value="${item.city}">${item.city}</option>`;
                            });
                        }
                        $('#' + type + '_city').html(htmldata);
                    } catch (error) {
                        console.error('Error parsing response:', error);
                        $('#' + type + '_city').html('<option value="">Select City</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                    $('#' + type + '_city').html('<option value="">Select City</option>');
                }
            });
        }
    </script>

@endsection
