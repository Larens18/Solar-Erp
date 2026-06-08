@extends('layouts.main')
@section('title', 'Edit Dealer Master')
@section('content')
    <main id="main" class="main">



        @include('partials.card_header', [
            'title' => 'Edit Dealer Master',
            'breadcrumbs' => [
                'Dealer' => route('dealer.index'),
                'Edit' => null,
            ],
            'back_url' => route('dealer.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('dealer.update', $dealer->id) }}" method="POST" id="passwordForm">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-lg-12">

                        {{-- ✅ SECTION 1 : Dealer Details --}}
                        <div class="card shadow-sm">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0" style="color: #012970;"><i class="bi bi-person-badge me-2 fs-5 text-primary"></i>Dealer Details
                                </h5>

                            </div>
                            <div class="card-body pt-4">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="name" class="form-label fw-bold">Dealer Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="name" id="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name', $dealer->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="mobile" class="form-label fw-bold">Mobile Number <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="mobile" id="mobile"
                                            class="form-control @error('mobile') is-invalid @enderror"
                                            oninput="for_mobile_no(this)" value="{{ old('mobile', $dealer->mobile) }}"
                                          required maxlength="10">
                                        @error('mobile')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="email" class="form-label fw-bold">Email Address</label>
                                        <input type="email" name="email" id="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email', $dealer->email) }}" >
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label small fw-bold">Password</label>

                                        <div class="input-group">
                                            <input type="password" id="password" name="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                placeholder="Enter password" >

                                            {{-- <button type="button" class="btn btn-outline-secondary toggle-password">
                                                <i class="bi bi-eye"></i>
                                            </button> --}}
                                            @error('password')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <div class="invalid-feedback d-block d-none" id="passwordError">
                                            Password and Confirm Password do not match.
                                        </div>
                                    </div>

                                    <!-- CONFIRM PASSWORD -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label small fw-bold">Confirm Password</label>

                                        <div class="input-group">
                                            <input type="password" id="confirm_password" name="password_confirmation"
                                                class="form-control" placeholder="Re-type password" >
                                            {{-- <button type="button" class="btn btn-outline-secondary toggle-password">
                                                <i class="bi bi-eye"></i>
                                            </button> --}}
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="gst_no" class="form-label fw-bold">GST Number</label>
                                        <input type="text" name="gst_no" id="gst_no"
                                            class="form-control text-uppercase @error('gst_no') is-invalid @enderror"
                                            value="{{ old('gst_no', $dealer->gst_no) }}" maxlength="15">
                                        @error('gst_no')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="pan" class="form-label fw-bold">PAN</label>
                                        <input type="text" name="pan" id="pan"
                                            value="{{ old('pan', $dealer->pan) }}"
                                            class="form-control text-uppercase @error('pan') is-invalid @enderror"
                                            placeholder="Enter PAN number" maxlength="10">
                                        @error('pan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="remarks" class="form-label fw-bold">Remarks</label>
                                        <input type="text" name="remarks" id="remarks"
                                            class="form-control @error('remarks') is-invalid @enderror"
                                            value="{{ old('remarks', $dealer->remarks) }}">
                                        @error('remarks')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- ✅ SECTION 2 : Contact Persons (Edit Mode) --}}
                        <div class="card shadow-sm mt-3">
                            <div class="card-header bg-light">
                                <h5 class="mb-0" style="color: #012970;">
                                    <i class="bi bi-people me-2 fs-5 text-primary"></i>Contact Person Details
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                @include('partials.contact_person.edit', [
                                    'contacts' => $persons,
                                ])
                            </div>
                        </div>
                        {{-- ✅ SECTION 3 : Address Details --}}
                        <div class="card shadow-sm mt-3">
                            <div class="card-header bg-light">
                                <h5 class="mb-0" style="color: #012970;">
                                    <i class="bi bi-geo-alt me-2 fs-5 text-primary"></i>Address Details
                                </h5>
                            </div>
                            <div class="card-body pt-4">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="address" class="form-label fw-bold">Full Address</label>
                                        <input type="text" name="address" id="address"
                                            class="form-control @error('address') is-invalid @enderror"
                                            value="{{ old('address', $dealer->address) }}">
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-2 mb-3">
                                        <label for="pincode" class="form-label fw-bold">Pincode</label>
                                        <input type="text" name="pincode" id="pincode" oninput="for_pincode(this)"
                                            class="form-control @error('pincode') is-invalid @enderror"
                                            value="{{ old('pincode', $dealer->pincode) }}" minlength="6" maxlength="6"
                                            pattern="\d{6}" title="Pincode must be Minimum 6 digits.">
                                        @error('pincode')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-2 mb-3">
                                        <label for="delivery_state" class="form-label fw-bold">State</label>
                                        <select name="state" id="delivery_state"
                                            class="form-select select2 @error('state') is-invalid @enderror">
                                            <option value="">Select State</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->name }}"
                                                    {{ old('state', $dealer->state) == $state->name ? 'selected' : '' }}>
                                                    {{ $state->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('state')
                                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-1">
                                        <label for="dealer_city" class="form-label fw-bold">City</label>
                                        <input type="text" name="city" id="city"
                                            class="form-control @error('city') is-invalid @enderror"
                                            value="{{ old('city', $dealer->city) }}" style="height: 40px;">
                                        @error('city')
                                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    {{-- Form Actions --}}
                                    <div class="col-12 text-center mt-4 mb-3">
                                        <a href="{{ route('dealer.index') }}"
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
                </div>
            </form>
        </section>
    </main>
  <script>
        document.addEventListener('DOMContentLoaded', function() {

            const form = document.getElementById('passwordForm');
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            const errorMsg = document.getElementById('passwordError');
            // const toggleButtons = document.querySelectorAll('.toggle-password');

            // SUBMIT BUTTON
            //const submitBtn = form.querySelector('button[type="submit"]');

            // Initially Disable Button
            //submitBtn.disabled = true;

            // PASSWORD TOGGLE
            // toggleButtons.forEach(button => {

            //     button.addEventListener('click', function() {

            //         const input = this.parentElement.querySelector('input');
            //         const icon = this.querySelector('i');

            //         if (input.type === 'password') {

            //             input.type = 'text';
            //             icon.classList.remove('bi-eye');
            //             icon.classList.add('bi-eye-slash');

            //         } else {

            //             input.type = 'password';
            //             icon.classList.remove('bi-eye-slash');
            //             icon.classList.add('bi-eye');
            //         }
            //     });
            // });

            // CHECK PASSWORD MATCH
            function validatePasswords() {

                if (
                    password.value !== '' &&
                    confirmPassword.value !== '' &&
                    password.value === confirmPassword.value
                ) {

                    errorMsg.classList.add('d-none');

                    confirmPassword.classList.remove('is-invalid');
                    confirmPassword.classList.add('is-valid');

                    // ENABLE BUTTON
                    submitBtn.disabled = false;

                } else {

                    errorMsg.classList.remove('d-none');

                    confirmPassword.classList.add('is-invalid');

                    // DISABLE BUTTON
                    submitBtn.disabled = true;
                }
            }

            // REAL TIME CHECK
            password.addEventListener('input', validatePasswords);
            confirmPassword.addEventListener('input', validatePasswords);

            // FORM SUBMIT
            form.addEventListener('submit', function(e) {

                if (password.value !== confirmPassword.value) {

                    e.preventDefault();

                    submitBtn.disabled = true;

                    confirmPassword.focus();
                }
            });

        });
    </script>
@endsection
