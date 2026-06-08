@extends('layouts.main')
@section('title', 'My Profile')
@section('content')
<main id="main" class="main pb-4">

    @if ($message = Session::get('update'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Page Header -->
    <div class="card shadow border-0 mb-4 rounded-4">
        <div class="card-body py-4 px-5">
            <h1 class="fw-bold mb-1">My Profile</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Profile</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row g-4">

        {{-- ── Left column: photo + edit form ── --}}
        <div class="col-xl-4">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body p-4 text-center">

                    {{-- Profile photo --}}
                    @php
                        // Photos uploaded via student-create are stored in Storage (path contains '/')
                        // Photos uploaded via profile-edit are stored in public/uploads/user_profile/{id}/
                        $profileSrc = null;
                        if ($user->profile) {
                            $profileSrc = str_contains($user->profile, '/')
                                ? Storage::url($user->profile)
                                : asset('uploads/user_profile/' . $user->id . '/' . $user->profile);
                        }
                    @endphp

                    <div class="mb-3">
                        <img src="{{ $profileSrc ?? asset('assets/img/profile-img.png') }}"
                             alt="Profile"
                             id="profilePreview"
                             class="rounded-circle shadow"
                             style="width:120px;height:120px;object-fit:cover;">
                    </div>

                    <h5 class="fw-bold mb-0">{{ $user->first_name }} {{ $user->last_name ?? '' }}</h5>
                    <small class="text-muted">{{ $user->email ?? '' }}</small>

                    <hr class="my-4">

                    <form action="{{ route('profile_update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3 text-start">
                            <label class="form-label fw-medium">First Name</label>
                            <input name="name" type="text" class="form-control" value="{{ $user->first_name }}" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label class="form-label fw-medium">Last Name</label>
                            <input name="last_name" type="text" class="form-control" value="{{ $user->last_name }}">
                        </div>
                        <div class="mb-3 text-start">
                            <label class="form-label fw-medium">Email</label>
                            <input name="email" type="email" class="form-control" value="{{ $user->email }}">
                        </div>
                        <div class="mb-4 text-start">
                            <label class="form-label fw-medium">Profile Photo</label>
                            <input name="profile" type="file" class="form-control" id="profileImage" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill">
                            <i class="bi bi-save me-1"></i> Save Changes
                        </button>
                    </form>

                </div>
            </div>
        </div>

        {{-- ── Right column: tabs ── --}}
        <div class="col-xl-8">
            <div class="card shadow border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-light border-0 py-0 px-0">
                    <ul class="nav nav-tabs border-0 px-4 pt-3 mb-0" role="tablist">

                        @if($user->hasRole('Hosteller') && $user->student)
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-details" type="button">
                                    My Details
                                </button>
                            </li>
                        @endif

                        <li class="nav-item">
                            <button class="nav-link {{ $user->hasRole('Hosteller') && $user->student ? '' : 'active' }}"
                                    data-bs-toggle="tab" data-bs-target="#tab-password" type="button">
                                Change Password
                            </button>
                        </li>

                    </ul>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="tab-content">

                        {{-- ── Student Details Tab ── --}}
                        @if($user->hasRole('Hosteller') && $user->student)
                        @php $st = $user->student; @endphp
                        <div class="tab-pane fade show active" id="tab-details">

                            {{-- Hostel / Bed summary --}}
                            <div class="d-flex flex-wrap gap-3 mb-4 p-3 bg-light rounded-3">
                                <div>
                                    <small class="text-muted d-block">Hostel</small>
                                    <span class="fw-semibold">{{ $user->hostel->name ?? '—' }}</span>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Room / Bed</small>
                                    @if($user->currentBed)
                                        <span class="fw-semibold">
                                            Room {{ $user->currentBed->room->room_number }} &bull; Bed {{ $user->currentBed->bed_number }}
                                        </span>
                                    @else
                                        <span class="text-muted">Not assigned</span>
                                    @endif
                                </div>
                                <div>
                                    <small class="text-muted d-block">Status</small>
                                    @php $s = $st->status ?? '' @endphp
                                    @if($s === 'active')
                                        <span class="badge bg-success px-2 py-1">Active</span>
                                    @elseif($s === 'inactive')
                                        <span class="badge bg-warning text-dark px-2 py-1">Inactive</span>
                                    @else
                                        <span class="badge bg-secondary px-2 py-1">{{ ucfirst($s ?: '—') }}</span>
                                    @endif
                                </div>
                                <div>
                                    <small class="text-muted d-block">Admitted</small>
                                    <span class="fw-semibold">{{ $st->admission_date?->format('d M Y') ?? '—' }}</span>
                                </div>
                            </div>

                            {{-- Personal --}}
                            <h6 class="fw-bold text-muted mb-3">Personal Information</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label class="form-label text-muted small mb-0">Mobile</label>
                                    <p class="mb-0 fw-medium">{{ $user->mobile ?? '—' }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-muted small mb-0">Date of Birth</label>
                                    <p class="mb-0 fw-medium">{{ $st->date_of_birth?->format('d M Y') ?? '—' }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-muted small mb-0">Aadhaar Number</label>
                                    <p class="mb-0 fw-medium">{{ $st->aadhar_number ?? '—' }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-muted small mb-0">Pin Code</label>
                                    <p class="mb-0 fw-medium">{{ $st->pin_code ?? '—' }}</p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted small mb-0">Permanent Address</label>
                                    <p class="mb-0 fw-medium">{{ $st->permanent_address ?? '—' }}</p>
                                </div>
                                @if($st->medical_history)
                                <div class="col-12">
                                    <label class="form-label text-muted small mb-0">Medical History</label>
                                    <p class="mb-0 fw-medium">{{ $st->medical_history }}</p>
                                </div>
                                @endif
                                @if($st->local_guardian_name)
                                <div class="col-sm-6">
                                    <label class="form-label text-muted small mb-0">Local Guardian</label>
                                    <p class="mb-0 fw-medium">{{ $st->local_guardian_name }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-muted small mb-0">Local Guardian Mobile</label>
                                    <p class="mb-0 fw-medium">{{ $st->local_guardian_mobile ?? '—' }}</p>
                                </div>
                                @endif
                            </div>

                            {{-- Academic --}}
                            <h6 class="fw-bold text-muted mb-3">Academic Information</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label class="form-label text-muted small mb-0">Institute</label>
                                    <p class="mb-0 fw-medium">{{ $st->educational_institute ?? '—' }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-muted small mb-0">Course</label>
                                    <p class="mb-0 fw-medium">{{ $st->course_name ?? '—' }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-muted small mb-0">Duration</label>
                                    <p class="mb-0 fw-medium">{{ $st->course_duration ?? '—' }}</p>
                                </div>
                            </div>

                            {{-- Guardians --}}
                            @if($user->student->guardians->isNotEmpty())
                            <h6 class="fw-bold text-muted mb-3">Guardians</h6>
                            <div class="row g-3 mb-4">
                                @foreach($user->student->guardians as $guardian)
                                <div class="col-sm-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <p class="fw-semibold text-capitalize mb-2">
                                            {{ $guardian->relation_type === 'local_guardian' ? 'Local Guardian' : ucfirst($guardian->relation_type) }}
                                        </p>
                                        <p class="mb-1 small">{{ $guardian->user->first_name }} {{ $guardian->user->last_name ?? '' }}</p>
                                        <p class="mb-0 small text-muted">{{ $guardian->user->mobile ?? '—' }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif

                            {{-- Aadhaar Docs --}}
                            @if($st->aadhaar_front || $st->aadhaar_back)
                            <h6 class="fw-bold text-muted mb-3">Aadhaar Card</h6>
                            <div class="row g-3">
                                @if($st->aadhaar_front)
                                <div class="col-sm-6">
                                    <label class="form-label text-muted small mb-1">Front</label><br>
                                    <a href="{{ Storage::url($st->aadhaar_front) }}" target="_blank">
                                        <img src="{{ Storage::url($st->aadhaar_front) }}"
                                             class="img-thumbnail rounded-3"
                                             style="max-height:130px;max-width:100%;object-fit:cover;">
                                    </a>
                                </div>
                                @endif
                                @if($st->aadhaar_back)
                                <div class="col-sm-6">
                                    <label class="form-label text-muted small mb-1">Back</label><br>
                                    <a href="{{ Storage::url($st->aadhaar_back) }}" target="_blank">
                                        <img src="{{ Storage::url($st->aadhaar_back) }}"
                                             class="img-thumbnail rounded-3"
                                             style="max-height:130px;max-width:100%;object-fit:cover;">
                                    </a>
                                </div>
                                @endif
                            </div>
                            @endif

                        </div>
                        @endif

                        {{-- ── Change Password Tab ── --}}
                        <div class="tab-pane fade {{ $user->hasRole('Hosteller') && $user->student ? '' : 'show active' }}" id="tab-password">
                            <form action="{{ route('pass_update', $user->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-medium">Current Password</label>
                                    <input name="old_password" type="password" class="form-control" id="currentPassword">
                                    @error('old_password')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-medium">New Password</label>
                                    <input name="password" type="password" class="form-control"
                                           id="newPassword" minlength="8" placeholder="Minimum 8 characters">
                                    @error('password')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-medium">Confirm New Password</label>
                                    <input name="password_confirmation" type="password" class="form-control"
                                           id="renewPassword" minlength="8">
                                </div>
                                <button type="submit" class="btn btn-primary rounded-pill px-4">
                                    <i class="bi bi-key me-1"></i> Change Password
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

</main>
@endsection

@push('styles')
<style>
    .nav-tabs .nav-link {
        border: none;
        border-bottom: 3px solid transparent;
        color: #6c757d;
        font-weight: 500;
        padding: 0.75rem 1.25rem;
        transition: all 0.2s;
    }
    .nav-tabs .nav-link:hover { border-bottom-color: #0d6efd40; color: #0d6efd; }
    .nav-tabs .nav-link.active { color: #0d6efd; border-bottom: 3px solid #0d6efd; background: transparent; }
</style>
@endpush

@push('scripts')
<script>
// Live preview when a new photo is picked
document.getElementById('profileImage')?.addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('profilePreview').src = e.target.result;
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
