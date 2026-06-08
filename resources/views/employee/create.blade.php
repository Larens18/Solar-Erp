@extends('layouts.main')
@section('title', 'Create Employee')

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Create Employee',
            'breadcrumbs' => [
                'Employee Management' => null,
                'Employees' => route('employees.index'),
                'Create' => null,
            ],
            'back_url' => route('employees.index'),
        ])

        @include('partials.alert.index')

        <section class="section">

            <form action="{{ route('employees.store') }}" method="POST" autocomplete="off">
                @csrf

                {{-- PERSONAL DETAILS --}}
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold">
                            <i class="bi bi-person-circle me-1"></i> Personal Details
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Employee ID</label>
                                <input type="text" class="form-control bg-light" value="{{ $nextEmployeeId }}" readonly>
                                <small class="text-muted">Auto-generated</small>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                                    value="{{ old('first_name') }}" placeholder="Enter first name" required>
                                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">Last Name</label>
                                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                                    value="{{ old('last_name') }}" placeholder="Enter last name">
                                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">Gender</label>
                                <select name="gender" class="form-select select2 @error('gender') is-invalid @enderror">
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">Mobile <span class="text-danger">*</span></label>
                                <input type="text" name="mobile" maxlength="10" inputmode="numeric" pattern="[0-9]{10}"
                                    class="form-control @error('mobile') is-invalid @enderror"
                                    value="{{ old('mobile') }}" placeholder="10-digit number" required>
                                @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" placeholder="email@example.com" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">Date of Birth</label>
                                <input type="date" name="dob" class="form-control @error('dob') is-invalid @enderror"
                                    value="{{ old('dob') }}">
                                @error('dob')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Address</label>
                                <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Enter address">{{ old('address') }}</textarea>
                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Remark</label>
                                <textarea name="remark" rows="2" class="form-control @error('remark') is-invalid @enderror"
                                    placeholder="Optional remark">{{ old('remark') }}</textarea>
                                @error('remark')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ORGANISATION DETAILS --}}
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold">
                            <i class="bi bi-building me-1"></i> Organisation Details
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Department <span class="text-danger">*</span></label>
                                <select name="department_id" class="form-select select2 @error('department_id') is-invalid @enderror" required>
                                    <option value="">Select Department</option>
                                    @foreach ($departments as $d)
                                        <option value="{{ $d->id }}" {{ old('department_id') == $d->id ? 'selected' : '' }}>
                                            {{ $d->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Designation <span class="text-danger">*</span></label>
                                <input type="text" name="designation" autocomplete="off"
                                    class="form-control @error('designation') is-invalid @enderror"
                                    value="{{ old('designation') }}" placeholder="e.g. Sales Executive" required>
                                @error('designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Role <span class="text-danger">*</span></label>
                                <select name="role" class="form-select select2 @error('role') is-invalid @enderror" required>
                                    <option value="">Select Role</option>
                                    @foreach ($roles as $id => $name)
                                        <option value="{{ $name }}" {{ old('role') === $name ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                                @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-12">
                                <div class="form-check form-switch border rounded p-3 ps-5 bg-light">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                        id="task_enabled" name="task_enabled" value="1"
                                        {{ old('task_enabled') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="task_enabled">
                                        Enable Task Management for this employee
                                    </label>
                                    <div class="small text-muted mt-1">
                                        When enabled, this employee gets a task board/card and can be
                                        <code>@mention</code>ed in chats. If left off, they have no task
                                        management and won't appear in mention suggestions.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PASSWORD --}}
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary fw-bold">
                            <i class="bi bi-shield-lock me-1"></i> Login Credentials
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" minlength="8"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Minimum 8 characters" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" name="confirm_password" minlength="8"
                                    class="form-control @error('confirm_password') is-invalid @enderror"
                                    placeholder="Confirm password" required>
                                @error('confirm_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4 mb-3">
                    <a href="{{ route('employees.index') }}"
                        class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">
                        SAVE
                    </button>
                </div>

            </form>

        </section>

    </main>
@endsection

@push('scripts')
    <script>
        $(function() {
            $('.select2').select2({ width: '100%' });
        });
    </script>
@endpush
