@php
    /** @var bool $isEdit */
    $isEdit = $isEdit ?? false;
    $contact = $contact ?? null;
    $projectTemplates = $projectTemplates ?? collect();
    $states = $states ?? collect();

    $sourceOptions = [
        'Walk-in', 'Reference', 'Website', 'Social Media',
        'Advertisement', 'Cold Call', 'Exhibition', 'Other',
    ];
@endphp

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 border-bottom">
        <h5 class="card-title mb-0 text-primary fw-bold">
            <i class="bi bi-{{ $isEdit ? 'pencil-square' : 'person-plus' }} me-1"></i>
            {{ $isEdit ? 'Edit Contact' : 'New Contact' }}
        </h5>
    </div>

    <div class="card-body p-4">
        {{-- Basic Info --}}
        <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">PERSONAL DETAILS</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-bold">First Name <span class="text-danger">*</span></label>
                <input type="text" name="first_name"
                    class="form-control @error('first_name') is-invalid @enderror"
                    value="{{ old('first_name', $contact->first_name ?? '') }}" required>
                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Last Name</label>
                <input type="text" name="last_name"
                    class="form-control @error('last_name') is-invalid @enderror"
                    value="{{ old('last_name', $contact->last_name ?? '') }}">
                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Gender</label>
                <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                    <option value="">Select Gender</option>
                    @foreach (['Male', 'Female', 'Other'] as $g)
                        <option value="{{ $g }}"
                            {{ old('gender', $contact->gender ?? '') === $g ? 'selected' : '' }}>{{ $g }}</option>
                    @endforeach
                </select>
                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Contact Info --}}
        <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">CONTACT INFORMATION</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-bold">Phone <span class="text-danger">*</span></label>
                <input type="text" name="phone"
                    class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone', $contact->phone ?? '') }}"
                    placeholder="e.g. 9876543210" required>
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Alternate Phone</label>
                <input type="text" name="alternate_phone"
                    class="form-control @error('alternate_phone') is-invalid @enderror"
                    value="{{ old('alternate_phone', $contact->alternate_phone ?? '') }}">
                @error('alternate_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $contact->email ?? '') }}"
                    placeholder="e.g. name@example.com">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Type & Company --}}
        <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">CONTACT TYPE</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-bold">Contact Type <span class="text-danger">*</span></label>
                <select name="contact_type"
                    class="form-select @error('contact_type') is-invalid @enderror" required>
                    @foreach (['Individual', 'Business'] as $ct)
                        <option value="{{ $ct }}"
                            {{ old('contact_type', $contact->contact_type ?? 'Individual') === $ct ? 'selected' : '' }}>
                            {{ $ct }}
                        </option>
                    @endforeach
                </select>
                @error('contact_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Company Name</label>
                <input type="text" name="company_name"
                    class="form-control @error('company_name') is-invalid @enderror"
                    value="{{ old('company_name', $contact->company_name ?? '') }}">
                @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Designation</label>
                <input type="text" name="designation"
                    class="form-control @error('designation') is-invalid @enderror"
                    value="{{ old('designation', $contact->designation ?? '') }}">
                @error('designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Address --}}
        <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">ADDRESS</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-bold">Address Line 1</label>
                <input type="text" name="address_line_1"
                    class="form-control @error('address_line_1') is-invalid @enderror"
                    value="{{ old('address_line_1', $contact->address_line_1 ?? '') }}">
                @error('address_line_1')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Address Line 2</label>
                <input type="text" name="address_line_2"
                    class="form-control @error('address_line_2') is-invalid @enderror"
                    value="{{ old('address_line_2', $contact->address_line_2 ?? '') }}">
                @error('address_line_2')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">District</label>
                <input type="text" name="district"
                    class="form-control @error('district') is-invalid @enderror"
                    value="{{ old('district', $contact->district ?? '') }}">
                @error('district')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">State</label>
                <select name="state"
                    class="form-select select2-state @error('state') is-invalid @enderror">
                    <option value="">-- Select State --</option>
                    @foreach ($states as $st)
                        <option value="{{ $st->name }}"
                            {{ old('state', $contact->state ?? '') === $st->name ? 'selected' : '' }}>
                            {{ $st->name }}
                        </option>
                    @endforeach
                </select>
                @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Pincode</label>
                <input type="text" name="pincode"
                    class="form-control @error('pincode') is-invalid @enderror"
                    value="{{ old('pincode', $contact->pincode ?? '') }}">
                @error('pincode')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Country</label>
                <input type="text" name="country"
                    class="form-control @error('country') is-invalid @enderror"
                    value="{{ old('country', $contact->country ?? 'India') }}">
                @error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Lead Info --}}
        <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">LEAD INFORMATION</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-bold">Source <span class="text-danger">*</span></label>
                <select name="source"
                    class="form-select @error('source') is-invalid @enderror" required>
                    @foreach ($sourceOptions as $src)
                        <option value="{{ $src }}"
                            {{ old('source', $contact->source ?? 'Walk-in') === $src ? 'selected' : '' }}>{{ $src }}</option>
                    @endforeach
                </select>
                @error('source')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
                <label class="form-label fw-bold">Interested In</label>
                <select name="interest"
                    class="form-select select2-interest @error('interest') is-invalid @enderror">
                    <option value="">-- Select Project Template --</option>
                    @foreach ($projectTemplates as $tpl)
                        <option value="{{ $tpl->name }}"
                            {{ old('interest', $contact->interest ?? '') === $tpl->name ? 'selected' : '' }}>
                            {{ $tpl->name }}
                        </option>
                    @endforeach
                </select>
                @error('interest')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-12">
                <label class="form-label fw-bold">Notes</label>
                <textarea name="notes" rows="3"
                    class="form-control @error('notes') is-invalid @enderror"
                    placeholder="Any extra details about the contact / requirement">{{ old('notes', $contact->notes ?? '') }}</textarea>
                @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="text-center mt-5 mb-3">
            <a href="{{ route('retail.contacts.index') }}"
                class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
            <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">
                {{ $isEdit ? 'UPDATE' : 'SAVE' }}
            </button>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function () {
            $('.select2-interest').select2({
                width: '100%',
                placeholder: '-- Select Project Template --',
                allowClear: true,
            });

            $('.select2-state').select2({
                width: '100%',
                placeholder: '-- Select State --',
                allowClear: true,
            });
        });
    </script>
@endpush
