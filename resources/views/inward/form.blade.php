<div class="row g-3">

    {{-- Supplier Name --}}
    <div class="col-md-6">

        <label for="supplier_id" class="form-label mb-0">
            <strong>
                Supplier Name <span class="text-danger">*</span>
            </strong>
        </label>

        <select name="supplier_id" id="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror"
            required>

            <option value="" disabled selected>
                Select Supplier
            </option>

            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}"
                    {{ old('supplier_id', isset($inward) ? $inward->supplier_id : '') == $supplier->id ? 'selected' : '' }}>

                    {{ $supplier->name }}

                </option>
            @endforeach

        </select>

        @error('supplier_id')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>


    {{-- Inward Date --}}
    <div class="col-md-6">

        <label for="inward_date" class="form-label mb-0">
            <strong>
                Inward Date <span class="text-danger">*</span>
            </strong>
        </label>

        <input type="date" name="inward_date" id="inward_date" required
            value="{{ old('inward_date', isset($inward) ? date('Y-m-d', strtotime($inward->inward_date)) : date('Y-m-d')) }}"
            class="form-control @error('inward_date') is-invalid @enderror">

        @error('inward_date')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>


    {{-- Bill Number --}}
    <div class="col-md-6">

        <label for="bill_no" class="form-label mb-0">
            <strong>
                Bill Number <span class="text-danger">*</span>
            </strong>
        </label>

        <input type="text" name="bill_no" id="bill_no" required
            value="{{ old('bill_no', isset($inward) ? $inward->bill_no : '') }}" placeholder="Enter Bill Number"
            class="form-control @error('bill_no') is-invalid @enderror">

        @error('bill_no')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>


    {{-- Bill Date --}}
    <div class="col-md-6">

        <label for="bill_date" class="form-label mb-0">
            <strong>Bill Date</strong>
        </label>

        <input type="date" name="bill_date" id="bill_date"
            value="{{ old(
                'bill_date',
                isset($inward) && $inward->bill_date ? date('Y-m-d', strtotime($inward->bill_date)) : date('Y-m-d'),
            ) }}"
            class="form-control @error('bill_date') is-invalid @enderror">

        @error('bill_date')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>


    {{-- Vehicle Number --}}
    <div class="col-md-6">

        <label for="vehicle_number" class="form-label mb-0">
            <strong>Vehicle Number</strong>
        </label>

        <input type="text" name="vehicle_number" id="vehicle_number"
            value="{{ old('vehicle_number', isset($inward) ? $inward->vehicle_number : '') }}"
            placeholder="Enter Vehicle Number" class="form-control @error('vehicle_number') is-invalid @enderror">

        @error('vehicle_number')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>


    {{-- Unloading Supervisor --}}
    <div class="col-md-6">

        <label for="unloading_supervisor" class="form-label mb-0">
            <strong>
                Unloading Supervisor <span class="text-danger">*</span>
            </strong>
        </label>

        <select name="unloading_supervisor" id="unloading_supervisor" required
            class="form-select @error('unloading_supervisor') is-invalid @enderror">

            <option value="" disabled selected>
                Select Unloading Supervisor
            </option>

            @foreach ($users as $u)
                <option value="{{ $u['id'] }}"
                    {{ old('unloading_supervisor', isset($inward) ? $inward->unloading_supervisor : '') == $u['id']
                        ? 'selected'
                        : '' }}>

                    {{ $u['display_name'] }}

                </option>
            @endforeach

        </select>

        @error('unloading_supervisor')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>


    {{-- Remarks --}}
    <div class="col-md-6">

        <label for="remarks" class="form-label mb-0">
            <strong>Remarks</strong>
        </label>

        <textarea name="remarks" id="remarks" rows="3" placeholder="Enter Remarks"
            class="form-control @error('remarks') is-invalid @enderror">{{ old('remarks', isset($inward) ? $inward->remarks : '') }}</textarea>

        @error('remarks')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

</div>
