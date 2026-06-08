@extends('layouts.main')
@section('title', 'Edit Warehouse')
@section('content')
    <main id="main" class="main">

        {{-- <div class="dashboard-header pagetitle">
            <h1>Edit Warehouse Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('warehouse.index') }}">Warehouse Master</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div> --}}

          @include('partials.card_header', [
            'title' => 'Edit Warehouse Master',
            'breadcrumbs' => [
                'Warehouse Master' => route('warehouse.index'),
                'Edit' => null,
            ],
            'back_url' => route('warehouse.index'),
         ])

        <section class="section">
            {{-- Updated Action to Update and added @method('PUT') --}}
            <form action="{{ route('warehouse.update', $warehouse->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-12">

                        <div class="card shadow-sm">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-dark fw-bold">Warehouse Detail</h5>
                                {{-- <a href="{{ route('warehouse.index') }}" class="btn btn-outline-dark btn-sm fw-bold">
                                    <i class="bi bi-arrow-left"></i> BACK
                                </a> --}}
                            </div>
                            <div class="card-body pt-4">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="name" class="form-label fw-bold">Warehouse Name: <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="name" id="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name', $warehouse->name) }}">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="incharge_id" class="form-label fw-bold">Incharge Name: <span
                                                class="text-danger">*</span></label>
                                        <select name="incharge_id" id="incharge_id"
                                            class="form-select select2 @error('incharge_id') is-invalid @enderror">
                                            <option value="">Select Employee</option>
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->id }}"
                                                    {{ old('incharge_id', $warehouse->incharge_id) == $employee->id ? 'selected' : '' }}>
                                                    {{ $employee->first_name }} {{ $employee->last_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('incharge_id')
                                            <div class="invalid-feedback" style="display:block;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="mobile" class="form-label fw-bold">Incharge Mobile No: <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="mobile" id="mobile"
                                            class="form-control @error('mobile') is-invalid @enderror"
                                            oninput="for_mobile_no(this)" maxlength="10"
                                            value="{{ old('mobile', $warehouse->incharge_mobile_no) }}">
                                        @error('mobile')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="gst_no" class="form-label fw-bold">GST No.</label>
                                        <input type="text" name="gst_no" id="gst_no"
                                            class="form-control text-uppercase @error('gst_no') is-invalid @enderror"
                                            maxlength="15" value="{{ old('gst_no', $warehouse->gst_no) }}">
                                        @error('gst_no')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="pan" class="form-label fw-bold">PAN</label>
                                        <input type="text" name="pan" id="pan"
                                            class="form-control text-uppercase @error('pan') is-invalid @enderror"
                                            maxlength="10" value="{{ old('pan', $warehouse->pan) }}">
                                        @error('pan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="address" class="form-label fw-bold">Address</label>
                                        <textarea name="address" id="address"
                                            class="form-control @error('address') is-invalid @enderror"
                                            rows="1">{{ old('address', $warehouse->address) }}</textarea>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="delivery_state" class="form-label fw-bold">State: <span
                                                class="text-danger">*</span></label>
                                        <select name="state" id="delivery_state"
                                            class="form-select select2 @error('state') is-invalid @enderror" required>
                                            <option value="">Select State</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->name }}"
                                                    {{ old('state', $warehouse->state) == $state->name ? 'selected' : '' }}>
                                                    {{ $state->name }} ({{ $state->state_code }} - {{ $state->gst_state_code }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('state')
                                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="city" class="form-label fw-bold">City: <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="city" id="city"
                                            class="form-control @error('city') is-invalid @enderror"
                                            placeholder="Enter City" value="{{ old('city', $warehouse->city) }}" required>
                                        @error('city')
                                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="pincode" class="form-label fw-bold">Pincode: <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="pincode" id="pincode" oninput="for_pincode(this)"
                                            class="form-control @error('pincode') is-invalid @enderror" maxlength="6"
                                            value="{{ old('pincode', $warehouse->pincode) }}">
                                        @error('pincode')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="remarks" class="form-label fw-bold">Remarks</label>
                                        <textarea name="remarks" id="remarks"
                                            class="form-control @error('remarks') is-invalid @enderror"
                                            placeholder="Enter Remarks" rows="2">{{ old('remarks', $warehouse->remarks) }}</textarea>
                                        @error('remarks')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Form Actions --}}
                                    <div class="col-12 text-center mt-4 mb-3">
                                        <a href="{{ route('warehouse.index') }}"
                                            class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                                        <button type="submit" class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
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

@endsection
