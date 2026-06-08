@extends('layouts.main')
@section('title', ' Users Create- BMS')
@section('content')
    <main id="main" class="main">
        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                {{ $message }}
            </div>
        @endif
        {{-- <div class="dashboard-header pagetitle">
            <h1>Add New User</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('users.index') }}"> User Management</a></li>
                    <li class="breadcrumb-item active">Add</li>
                </ol>
            </nav>
        </div> --}}
        
        

           @include('partials.card_header', [
            'title' => 'Create New User ',
            'breadcrumbs' => [
                'User' => route('users.index'),
                'Create' => null,
            ],
            'back_url' => route('users.index'),
        ])

        @include('partials.alert.index')
        
        <!-- End Page Title -->
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <h4 class="card-title">Create New User</h4>

                            <!-- Multi Columns Form -->
                            <form class="row g-3" action="{{ route('users.store') }}" method="POST">
                                @csrf
                                <div class="col-md-6">
                                    <label for="name"><strong>First Name <span
                                                class="required-classes">*</span></strong></label>
                                    <input type="text" name="name" class="form-control" id="inputName5"
                                        placeholder="Enter First Name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="last_name"><strong>Last Name <span
                                                class="required-classes">*</span></strong></label>
                                    <input type="text" name="last_name" class="form-control" id="inputLastName"
                                        placeholder="Enter Last Name" value="{{ old('last_name') }}" required>
                                    @error('last_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="mobile"><strong>Mobile <span
                                                class="required-classes">*</span></strong></label>
                                    <input type="text" name="mobile" class="form-control" id="inputMobile"
                                        placeholder="Enter Mobile Number"
                                        maxlength="10" inputmode="numeric" pattern="[0-9]{10}"
                                        value="{{ old('mobile') }}" required>
                                    @error('mobile')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="email"><strong>Email <span
                                                class="required-classes">*</span></strong></label>
                                    <input type="text" name="email" class="form-control" id="inputEmail"
                                        placeholder="Enter Email Address" value="{{ old('email') }}" required>
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>



                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="roles[]"><strong>Role <span
                                                    class="required-classes">*</span></strong></label>
                                        <select name="roles[]" class="form-control select2" id="role__" required>
                                            <option value="" disabled selected>Select
                                                Role</option>
                                            @foreach ($roles as $id => $name)
                                                <option value="{{ $id }}">{{ $name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('roles[]')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label for="password"><strong>Password <span
                                                class="required-classes">*</span></strong></label>
                                    <label for="password">The password field must be at least 8 characters.</label>
                                    <input type="password" name="password" class="form-control" placeholder="Minimum 8 characters"
                                        minlength="8" required>
                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="confirm-password"><strong>Confirm Password <span
                                                class="required-classes">*</span></strong></label>
                                    <input type="password" name="confirm-password" class="form-control"
                                        placeholder="Confirm Password" minlength="8" required>
                                    @error('confirm-password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>



                                 <div class="text-center mt-4 mb-5">
                            <a href="{{ route('users.index') }}"
                                class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" id="submitBtn"
                                class="btn btn-primary text-white px-5 py-2 fw-bold shadow" >
                                SAVE
                            </button>
                        </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main><!-- End #main -->

@endsection

@push('scripts')
<script>
    $('#role__').select2({ width: '100%' });
</script>
@endpush
