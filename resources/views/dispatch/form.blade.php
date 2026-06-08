<div class="row g-3">

    {{-- Dispatch Date --}}
    <div class="col-md-4">
        <label for="dispatch_date" class="form-label mb-0">
            <strong>
                Dispatch Date <span class="text-danger">*</span>
            </strong>
        </label>

        <input type="date" name="dispatch_date" id="dispatch_date" required
            value="{{ old('dispatch_date', isset($dispatch) ? date('Y-m-d', strtotime($dispatch->dispatch_date)) : date('Y-m-d')) }}"
            class="form-control @error('dispatch_date') is-invalid @enderror">

        @error('dispatch_date')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>


    {{-- Vehicle Number --}}
    <div class="col-md-4">
        <label for="vehicle_number" class="form-label mb-0">
            <strong>
                Vehicle Number <span class="text-danger">*</span>
            </strong>
        </label>

        <input type="text" name="vehicle_number" id="vehicle_number" required
            value="{{ old('vehicle_number', isset($dispatch) ? $dispatch->vehicle_number : '') }}"
            placeholder="Enter Vehicle Number" class="form-control @error('vehicle_number') is-invalid @enderror">

        @error('vehicle_number')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>


    {{-- Driver Name --}}
    <div class="col-md-4">
        <label for="driver_name" class="form-label mb-0">
            <strong>Driver Name</strong>
        </label>

        <input type="text" name="driver_name" id="driver_name"
            value="{{ old('driver_name', isset($dispatch) ? $dispatch->driver_name : '') }}"
            placeholder="Enter Driver Name" class="form-control @error('driver_name') is-invalid @enderror">

        @error('driver_name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>


    {{-- Driver Phone --}}
    <div class="col-md-4">
        <label for="driver_phone" class="form-label mb-0">
            <strong>Driver Phone</strong>
        </label>

        <input type="text" name="driver_phone" id="driver_phone"
            value="{{ old('driver_phone', isset($dispatch) ? $dispatch->driver_phone : '') }}"
            placeholder="Enter Driver Phone" class="form-control @error('driver_phone') is-invalid @enderror">

        @error('driver_phone')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>


    {{-- LR / Docket Number --}}
    <div class="col-md-4">
        <label for="lr_docket_number" class="form-label mb-0">
            <strong>LR / Docket Number</strong>
        </label>

        <input type="text" name="lr_docket_number" id="lr_docket_number"
            value="{{ old('lr_docket_number', isset($dispatch) ? $dispatch->lr_docket_number : '') }}"
            placeholder="Enter LR / Docket Number" class="form-control @error('lr_docket_number') is-invalid @enderror">

        @error('lr_docket_number')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>


    {{-- Expected Delivery Date --}}
    <div class="col-md-4">
        <label for="expected_delivery_date" class="form-label mb-0">
            <strong>Expected Delivery Date</strong>
        </label>

        <input type="date" name="expected_delivery_date" id="expected_delivery_date"
            value="{{ old(
                'expected_delivery_date',
                isset($dispatch) && $dispatch->expected_delivery_date
                    ? date('Y-m-d', strtotime($dispatch->expected_delivery_date))
                    : '',
            ) }}"
            class="form-control @error('expected_delivery_date') is-invalid @enderror">

        @error('expected_delivery_date')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>


    {{-- Dispatched By --}}
    <div class="col-md-4">
        <label for="dispatched_by" class="form-label mb-0">
            <strong>Dispatched By<span class="text-danger">*</span></strong>
        </label>

        <select name="dispatched_by" id="dispatched_by" class="form-select @error('dispatched_by') is-invalid @enderror"
            required>

            <option value="">Select Dispatched By</option>

            @foreach ($users as $u)
                <option value="{{ $u['id'] }}"
                    {{ old('dispatched_by', isset($dispatch) ? $dispatch->dispatched_by : '') == $u['id'] ? 'selected' : '' }}>

                    {{ $u['display_name'] }}

                </option>
            @endforeach

        </select>

        @error('dispatched_by')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror


        {{-- Dispatch Notes --}}
        <div class="col-md-6">
            <label for="dispatch_notes" class="form-label mb-0">
                <strong>Remarks</strong>
            </label>

            <textarea name="remarks" id="dispatch_notes" rows="3" placeholder="Enter Remarks"
                class="form-control @error('remarks') is-invalid @enderror">{{ old('remarks', isset($dispatch) ? $dispatch->remarks : '') }}</textarea>

            @error('remarks')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

    </div>
