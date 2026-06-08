@extends('layouts.main')
@section('title', 'Employee Attendance Entry')
@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Employee Attendance Entry',
            'breadcrumbs' => [
                'Employee Management' => null,
                'Attendance' => route('employee-attendance.index'),
                'Add Attendance' => null,
            ],
            'back_url' => route('employee-attendance.index'),
        ])

        @include('partials.alert.index')

        @php
            $currentDate = date('Y-m-d');
            $currentHour = date('h'); // 12-hour format
            $currentMinute = date('i');
            $currentAmpm = date('A'); // AM/PM
        @endphp

        <section class="section">
            <div class="row">
                <form action="{{ route('employee-attendance.store') }}" method="POST" autocomplete="off">
                    @csrf
                    <input type="hidden" name="latitude" id="lat-input">
                    <input type="hidden" name="longitude" id="lng-input">
                    <input type="hidden" name="location" id="location-input">

                    <div class="col-lg-12">
                        
                        <!-- Card 1: Attendance Date -->
                        <div class="card shadow-sm border-0 mb-3">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center py-3">
                                <h5 class="mb-0 fw-bold text-dark">Attendance Date</h5>
                            </div>
                            <div class="row card-body pt-3 pb-4">
                                <div class="col-md-4 mt-2">
                                    <label class="form-label mb-0 fw-bold">Attendance Date <span class="text-danger">*</span></label>
                                    <input type="date" name="punch_date" class="form-control @error('punch_date') is-invalid @enderror" 
                                        value="{{ old('punch_date', $currentDate) }}" required>
                                    @error('punch_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Attendance Entries -->
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center py-3">
                                <h5 class="mb-0 fw-bold text-dark">Employee Attendance Entries</h5>
                            </div>
                            <div class="card-body pt-3">
                                
                                <!-- Entries Container -->
                                <div id="entries-container">
                                    @if(old('entries'))
                                        @foreach(old('entries') as $index => $oldEntry)
                                            <div class="attendance-entry-row mb-3 pb-3 border-bottom" id="entry-row-{{ $index }}">
                                                <div class="row align-items-end">
                                                    
                                                    <!-- Employee Name Selection -->
                                                    <div class="col-md-3 mt-3">
                                                        <label class="form-label mb-0 fw-bold">Employee Name <span class="text-danger">*</span></label>
                                                        <select name="entries[{{ $index }}][employee_id]" class="form-control select2-employee @error("entries.{$index}.employee_id") is-invalid @enderror" required>
                                                            <option value="">-- Select Employee --</option>
                                                            @foreach ($employees as $employee)
                                                                <option value="{{ $employee->id }}" {{ $oldEntry['employee_id'] == $employee->id ? 'selected' : '' }}>
                                                                    {{ $employee->full_name }} ({{ $employee->mobile }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error("entries.{$index}.employee_id")
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <!-- Time Selector -->
                                                    <div class="col-md-3 mt-3">
                                                        <label class="form-label mb-0 fw-bold">Time <span class="text-danger">*</span></label>
                                                        <div class="d-flex align-items-center gap-1">
                                                            <select name="entries[{{ $index }}][time_hour]" class="form-control text-center" style="width: 75px;" required>
                                                                @for ($h = 1; $h <= 12; $h++)
                                                                    <option value="{{ $h }}" {{ ($oldEntry['time_hour'] ?? 12) == $h ? 'selected' : '' }}>{{ sprintf('%02d', $h) }}</option>
                                                                @endfor
                                                            </select>
                                                            <span class="fw-bold">:</span>
                                                            <select name="entries[{{ $index }}][time_minute]" class="form-control text-center" style="width: 75px;" required>
                                                                @for ($m = 0; $m <= 59; $m++)
                                                                    <option value="{{ $m }}" {{ ($oldEntry['time_minute'] ?? 0) == $m ? 'selected' : '' }}>{{ sprintf('%02d', $m) }}</option>
                                                                @endfor
                                                            </select>

                                                            <div class="btn-group ampm-group ms-2" role="group">
                                                                <button type="button" class="btn btn-outline-success {{ ($oldEntry['time_ampm'] ?? 'AM') == 'AM' ? 'active btn-success text-white' : '' }} am-btn" data-value="AM">AM</button>
                                                                <button type="button" class="btn btn-outline-success {{ ($oldEntry['time_ampm'] ?? 'AM') == 'PM' ? 'active btn-success text-white' : '' }} pm-btn" data-value="PM">PM</button>
                                                                <input type="hidden" name="entries[{{ $index }}][time_ampm]" value="{{ $oldEntry['time_ampm'] ?? 'AM' }}" class="ampm-input">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Attendance From -->
                                                    <div class="col-md-2 mt-3">
                                                        <label class="form-label mb-0 fw-bold">Attendance From <span class="text-danger">*</span></label>
                                                        <select name="entries[{{ $index }}][attendance_from]" class="form-select @error("entries.{$index}.attendance_from") is-invalid @enderror" required>
                                                            <option value="in_office" {{ ($oldEntry['attendance_from'] ?? 'in_office') == 'in_office' ? 'selected' : '' }}>In Office</option>
                                                            <option value="out_office" {{ ($oldEntry['attendance_from'] ?? 'in_office') == 'out_office' ? 'selected' : '' }}>Out Office</option>
                                                        </select>
                                                        @error("entries.{$index}.attendance_from")
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <!-- Remarks -->
                                                    <div class="col-md-3 mt-3">
                                                        <label class="form-label mb-0 fw-bold">Remarks (Optional)</label>
                                                        <input type="text" name="entries[{{ $index }}][remarks]" class="form-control" 
                                                            value="{{ $oldEntry['remarks'] ?? '' }}" placeholder="Lunch break, etc.">
                                                    </div>

                                                    <!-- Delete Button -->
                                                    <div class="col-md-1 text-center mt-3">
                                                        <button type="button" class="btn btn-danger rounded-circle btn-delete-row shadow-sm" style="height: 38px; width: 38px; display: inline-flex; align-items: center; justify-content: center;">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>

                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <!-- Default First Row -->
                                        <div class="attendance-entry-row mb-3 pb-3 border-bottom" id="entry-row-0">
                                            <div class="row align-items-end">
                                                
                                                <!-- Employee Name Selection -->
                                                <div class="col-md-3 mt-3">
                                                    <label class="form-label mb-0 fw-bold">Employee Name <span class="text-danger">*</span></label>
                                                    <select name="entries[0][employee_id]" class="form-control select2-employee" required>
                                                        <option value="">-- Select Employee --</option>
                                                        @foreach ($employees as $employee)
                                                            <option value="{{ $employee->id }}">
                                                                {{ $employee->full_name }} ({{ $employee->mobile }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- Time Selector -->
                                                <div class="col-md-3 mt-3">
                                                    <label class="form-label mb-0 fw-bold">Time <span class="text-danger">*</span></label>
                                                    <div class="d-flex align-items-center gap-1">
                                                        <select name="entries[0][time_hour]" class="form-control text-center" style="width: 75px;" required>
                                                            @for ($h = 1; $h <= 12; $h++)
                                                                <option value="{{ $h }}" {{ $h == intval($currentHour) ? 'selected' : '' }}>{{ sprintf('%02d', $h) }}</option>
                                                            @endfor
                                                        </select>
                                                        <span class="fw-bold">:</span>
                                                        <select name="entries[0][time_minute]" class="form-control text-center" style="width: 75px;" required>
                                                            @for ($m = 0; $m <= 59; $m++)
                                                                <option value="{{ $m }}" {{ $m == intval($currentMinute) ? 'selected' : '' }}>{{ sprintf('%02d', $m) }}</option>
                                                            @endfor
                                                        </select>

                                                        <div class="btn-group ampm-group ms-2" role="group">
                                                            <button type="button" class="btn btn-outline-success {{ $currentAmpm == 'AM' ? 'active btn-success text-white' : '' }} am-btn" data-value="AM">AM</button>
                                                            <button type="button" class="btn btn-outline-success {{ $currentAmpm == 'PM' ? 'active btn-success text-white' : '' }} pm-btn" data-value="PM">PM</button>
                                                            <input type="hidden" name="entries[0][time_ampm]" value="{{ $currentAmpm }}" class="ampm-input">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Attendance From -->
                                                <div class="col-md-2 mt-3">
                                                    <label class="form-label mb-0 fw-bold">Attendance From <span class="text-danger">*</span></label>
                                                    <select name="entries[0][attendance_from]" class="form-select" required>
                                                        <option value="in_office" selected>In Office</option>
                                                        <option value="out_office">Out Office</option>
                                                    </select>
                                                </div>

                                                <!-- Remarks -->
                                                <div class="col-md-3 mt-3">
                                                    <label class="form-label mb-0 fw-bold">Remarks (Optional)</label>
                                                    <input type="text" name="entries[0][remarks]" class="form-control" placeholder="Lunch break, etc.">
                                                </div>

                                                <!-- Delete Button -->
                                                <div class="col-md-1 text-center mt-3">
                                                    <button type="button" class="btn btn-danger rounded-circle btn-delete-row shadow-sm" style="height: 38px; width: 38px; display: inline-flex; align-items: center; justify-content: center;">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>

                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Add Row Button -->
                                <div class="mt-4">
                                    <button type="button" id="btn-add-entry" class="btn btn-primary px-4 shadow-sm" >
                                        <i class="bi bi-plus-lg me-1"></i> Add Another Entry
                                    </button>
                                </div>

                                {{-- Form Actions (aligned to other create pages) --}}
                                <div class="col-12 text-center mt-5 mb-3 border-top pt-4">
                                    <a href="{{ route('employee-attendance.index') }}"
                                        class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                                    <button type="submit"
                                        class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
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
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Geolocation and Nominatim Reverse Geocoding
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function (position) {
                    let lat = position.coords.latitude;
                    let lng = position.coords.longitude;
                    $('#lat-input').val(lat);
                    $('#lng-input').val(lng);

                    // Fetch location details
                    let url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1`;
                    fetch(url, {
                        headers: {
                            'User-Agent': 'GuptaAgroWeb/1.0'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.display_name) {
                            $('#location-input').val(data.display_name);
                        }
                    })
                    .catch(err => {
                        console.error('Nominatim Geocoding Error: ', err);
                    });
                }, function (error) {
                    console.warn('Geolocation Permission/Access denied or failed: ', error.message);
                });
            }

            // Initialize Select2 on page load
            $('.select2-employee').select2({
                width: '100%',
                placeholder: '-- Select Employee --'
            });

            // Keep track of index for newly added rows
            let rowIndex = {{ old('entries') ? count(old('entries')) : 1 }};

            // Toggle AM/PM buttons
            $(document).on('click', '.am-btn, .pm-btn', function () {
                var $parent = $(this).closest('.ampm-group');
                $parent.find('.btn').removeClass('active btn-success text-white').addClass('btn-outline-success');
                $(this).addClass('active btn-success text-white').removeClass('btn-outline-success');
                $parent.find('.ampm-input').val($(this).data('value'));
            });

            // Dynamic Row Addition
            $('#btn-add-entry').on('click', function () {
                let template = `
                <div class="attendance-entry-row mb-3 pb-3 border-bottom" id="entry-row-${rowIndex}">
                    <div class="row align-items-end">
                        
                        <div class="col-md-3 mt-3">
                            <label class="form-label mb-0 fw-bold">Employee Name <span class="text-danger">*</span></label>
                            <select name="entries[${rowIndex}][employee_id]" class="form-control select2-employee" required>
                                <option value="">-- Select Employee --</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}">
                                        {{ $employee->full_name }} ({{ $employee->mobile }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 mt-3">
                            <label class="form-label mb-0 fw-bold">Time <span class="text-danger">*</span></label>
                            <div class="d-flex align-items-center gap-1">
                                <select name="entries[${rowIndex}][time_hour]" class="form-control text-center" style="width: 75px;" required>
                                    @for ($h = 1; $h <= 12; $h++)
                                        <option value="{{ $h }}" ${'{{ $h }}' == '{{ intval($currentHour) }}' ? 'selected' : ''}>{{ sprintf('%02d', $h) }}</option>
                                    @endfor
                                </select>
                                <span class="fw-bold">:</span>
                                <select name="entries[${rowIndex}][time_minute]" class="form-control text-center" style="width: 75px;" required>
                                    @for ($m = 0; $m <= 59; $m++)
                                        <option value="{{ $m }}" ${'{{ $m }}' == '{{ intval($currentMinute) }}' ? 'selected' : ''}>{{ sprintf('%02d', $m) }}</option>
                                    @endfor
                                </select>

                                <div class="btn-group ampm-group ms-2" role="group">
                                    <button type="button" class="btn btn-outline-success ${'{{ $currentAmpm }}' == 'AM' ? 'active btn-success text-white' : ''} am-btn" data-value="AM">AM</button>
                                    <button type="button" class="btn btn-outline-success ${'{{ $currentAmpm }}' == 'PM' ? 'active btn-success text-white' : ''} pm-btn" data-value="PM">PM</button>
                                    <input type="hidden" name="entries[${rowIndex}][time_ampm]" value="{{ $currentAmpm }}" class="ampm-input">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2 mt-3">
                            <label class="form-label mb-0 fw-bold">Attendance From <span class="text-danger">*</span></label>
                            <select name="entries[${rowIndex}][attendance_from]" class="form-select" required>
                                <option value="in_office" selected>In Office</option>
                                <option value="out_office">Out Office</option>
                            </select>
                        </div>

                        <div class="col-md-3 mt-3">
                            <label class="form-label mb-0 fw-bold">Remarks (Optional)</label>
                            <input type="text" name="entries[${rowIndex}][remarks]" class="form-control" placeholder="Lunch break, etc.">
                        </div>

                        <div class="col-md-1 text-center mt-3">
                            <button type="button" class="btn btn-danger rounded-circle btn-delete-row shadow-sm" style="height: 38px; width: 38px; display: inline-flex; align-items: center; justify-content: center;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>

                    </div>
                </div>
                `;

                $('#entries-container').append(template);

                // Initialize select2 on all select elements inside the new row
                $('#entry-row-' + rowIndex + ' select').each(function() {
                    if (!$(this).hasClass('no-select2') && !$(this).hasClass('select2-hidden-accessible')) {
                        if ($(this).hasClass('select2-employee')) {
                            $(this).select2({
                                width: '100%',
                                placeholder: '-- Select Employee --'
                            });
                        } else if (typeof buildSelect2Opts === 'function') {
                            $(this).select2(buildSelect2Opts(this));
                        } else {
                            $(this).select2({
                                width: '100%'
                            });
                        }
                    }
                });

                rowIndex++;
                updateDeleteButtonsVisibility();
            });

            // Delete Row
            $(document).on('click', '.btn-delete-row', function () {
                $(this).closest('.attendance-entry-row').remove();
                updateDeleteButtonsVisibility();
            });

            // Helper to toggle visibility of delete buttons (at least one row must remain)
            function updateDeleteButtonsVisibility() {
                let rows = $('.attendance-entry-row');
                if (rows.length <= 1) {
                    rows.find('.btn-delete-row').prop('disabled', true).addClass('opacity-50');
                } else {
                    rows.find('.btn-delete-row').prop('disabled', false).removeClass('opacity-50');
                }
            }

            // Run initial visibility check
            updateDeleteButtonsVisibility();
        });
    </script>
@endpush
