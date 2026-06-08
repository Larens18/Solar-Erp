@extends('layouts.main')
@section('title', 'Edit Employee Attendance')
@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Edit Employee Attendance',
            'breadcrumbs' => [
                'Employee Management' => null,
                'Attendance' => route('employee-attendance.index'),
                'Edit Attendance' => null,
            ],
            'back_url' => route('employee-attendance.index'),
        ])

        @include('partials.alert.index')

        @php
            $currentHour = date('h'); // 12-hour format default for new punches
            $currentMinute = date('i');
            $currentAmpm = date('A'); // AM/PM default
        @endphp

        <section class="section">
            <div class="row">
                <form action="{{ route('employee-attendance.update', $employee->id) }}" method="POST" autocomplete="off">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="punch_date" value="{{ $date->format('Y-m-d') }}">
                    <input type="hidden" name="latitude" id="lat-input">
                    <input type="hidden" name="longitude" id="lng-input">
                    <input type="hidden" name="location" id="location-input">

                    <div class="col-lg-12">

                        <!-- Card 1: Attendance Details -->
                        <div class="card shadow-sm border-0 mb-3">
                            <div class="card-header bg-light py-3">
                                <h5 class="mb-0 fw-bold text-dark">Attendance Information</h5>
                            </div>
                            <div class="card-body pt-3 pb-4">
                                <div class="row">
                                    <div class="col-md-4 mt-2">
                                        <label class="form-label mb-0 fw-bold">Employee Name</label>
                                        <input type="text" class="form-control bg-light"
                                            value="{{ $employee->full_name }} ({{ $employee->mobile }})" readonly>
                                    </div>
                                    <div class="col-md-4 mt-2">
                                        <label class="form-label mb-0 fw-bold">Designation / Department</label>
                                        <input type="text" class="form-control bg-light"
                                            value="{{ $employee->designation ?? 'N/A' }} / {{ $employee->department->name ?? 'N/A' }}"
                                            readonly>
                                    </div>
                                    <div class="col-md-4 mt-2">
                                        <label class="form-label mb-0 fw-bold">Attendance Date</label>
                                        <input type="text" class="form-control bg-light"
                                            value="{{ $date->format('d F Y') }} ({{ $date->format('l') }})" readonly>
                                    </div>
                                    <div class="col-md-4 mt-3">
                                        <label class="form-label mb-0 fw-bold">Attendance Status <span
                                                class="text-danger">*</span></label>
                                        <select name="status" id="status-select"
                                            class="form-select @error('status') is-invalid @enderror" required>
                                            <option value="Present"
                                                {{ old('status', $status) === 'Present' ? 'selected' : '' }}>Present
                                            </option>
                                            <option value="Absent"
                                                {{ old('status', $status) === 'Absent' ? 'selected' : '' }}>Absent</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Attendance Entries -->
                        <div class="card shadow-sm border-0" id="punches-card"
                            style="{{ old('status', $status) === 'Absent' ? 'display: none;' : '' }}">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center py-3">
                                <h5 class="mb-0 fw-bold text-dark">Punches Details</h5>
                                <button type="button" class="btn btn-sm btn-primary px-3" id="btn-add-entry">
                                    <i class="bi bi-plus-circle me-1"></i> Add Punch Time
                                </button>
                            </div>
                            <div class="card-body pt-3">

                                <!-- Entries Container -->
                                <div id="entries-container">
                                    @if (old('entries'))
                                        @foreach (old('entries') as $index => $oldEntry)
                                            <div class="attendance-entry-row mb-3 pb-3 border-bottom"
                                                id="entry-row-{{ $index }}">
                                                <input type="hidden" name="entries[{{ $index }}][id]"
                                                    value="{{ $oldEntry['id'] ?? '' }}">
                                                <div class="row align-items-end">

                                                    <!-- Time Selector -->
                                                    <div class="col-md-4 mt-3">
                                                        <label class="form-label mb-0 fw-bold">Punch Time <span
                                                                class="text-danger">*</span></label>
                                                        <div class="d-flex align-items-center gap-1">
                                                            <select name="entries[{{ $index }}][time_hour]"
                                                                class="form-control text-center" style="width: 75px;"
                                                                required>
                                                                @for ($h = 1; $h <= 12; $h++)
                                                                    <option value="{{ $h }}"
                                                                        {{ ($oldEntry['time_hour'] ?? 12) == $h ? 'selected' : '' }}>
                                                                        {{ sprintf('%02d', $h) }}</option>
                                                                @endfor
                                                            </select>
                                                            <span class="fw-bold">:</span>
                                                            <select name="entries[{{ $index }}][time_minute]"
                                                                class="form-control text-center" style="width: 75px;"
                                                                required>
                                                                @for ($m = 0; $m <= 59; $m++)
                                                                    <option value="{{ $m }}"
                                                                        {{ ($oldEntry['time_minute'] ?? 0) == $m ? 'selected' : '' }}>
                                                                        {{ sprintf('%02d', $m) }}</option>
                                                                @endfor
                                                            </select>

                                                            <div class="btn-group ampm-group ms-2" role="group">
                                                                <button type="button"
                                                                    class="btn btn-outline-success {{ ($oldEntry['time_ampm'] ?? 'AM') == 'AM' ? 'active btn-success text-white' : '' }} am-btn"
                                                                    data-value="AM">AM</button>
                                                                <button type="button"
                                                                    class="btn btn-outline-success {{ ($oldEntry['time_ampm'] ?? 'AM') == 'PM' ? 'active btn-success text-white' : '' }} pm-btn"
                                                                    data-value="PM">PM</button>
                                                                <input type="hidden"
                                                                    name="entries[{{ $index }}][time_ampm]"
                                                                    value="{{ $oldEntry['time_ampm'] ?? 'AM' }}"
                                                                    class="ampm-input">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Attendance From -->
                                                    <div class="col-md-2 mt-3">
                                                        <label class="form-label mb-0 fw-bold">Attendance From <span
                                                                class="text-danger">*</span></label>
                                                        <select name="entries[{{ $index }}][attendance_from]"
                                                            class="form-select @error("entries.{$index}.attendance_from") is-invalid @enderror"
                                                            required>
                                                            <option value="in_office"
                                                                {{ ($oldEntry['attendance_from'] ?? 'in_office') == 'in_office' ? 'selected' : '' }}>
                                                                In Office</option>
                                                            <option value="out_office"
                                                                {{ ($oldEntry['attendance_from'] ?? 'in_office') == 'out_office' ? 'selected' : '' }}>
                                                                Out Office</option>
                                                        </select>
                                                        @error("entries.{$index}.attendance_from")
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <!-- Remarks -->
                                                    <div class="col-md-4 mt-3">
                                                        <label class="form-label mb-0 fw-bold">Remarks (Optional)</label>
                                                        <input type="text" name="entries[{{ $index }}][remarks]"
                                                            class="form-control" value="{{ $oldEntry['remarks'] ?? '' }}"
                                                            placeholder="Lunch break, Out punch, etc.">
                                                    </div>

                                                    <!-- Delete Button -->
                                                    <div class="col-md-2 text-center mt-3">
                                                        <button type="button"
                                                            class="btn btn-danger rounded-circle btn-delete-row shadow-sm"
                                                            style="height: 38px; width: 38px; display: inline-flex; align-items: center; justify-content: center;">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>

                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        @forelse($logs as $index => $log)
                                            @php
                                                $punchTime = Carbon\Carbon::parse($log->punch_time);
                                                $h = (int) $punchTime->format('h');
                                                $m = (int) $punchTime->format('i');
                                                $ampm = $punchTime->format('A');
                                            @endphp
                                            <div class="attendance-entry-row mb-3 pb-3 border-bottom"
                                                id="entry-row-{{ $index }}">
                                                <input type="hidden" name="entries[{{ $index }}][id]"
                                                    value="{{ $log->id }}">
                                                <div class="row align-items-end">

                                                    <!-- Time Selector -->
                                                    <div class="col-md-4 mt-3">
                                                        <label class="form-label mb-0 fw-bold">Punch Time <span
                                                                class="text-danger">*</span></label>
                                                        <div class="d-flex align-items-center gap-1">
                                                            <select name="entries[{{ $index }}][time_hour]"
                                                                class="form-control text-center" style="width: 75px;"
                                                                required>
                                                                @for ($hour = 1; $hour <= 12; $hour++)
                                                                    <option value="{{ $hour }}"
                                                                        {{ $h === $hour ? 'selected' : '' }}>
                                                                        {{ sprintf('%02d', $hour) }}</option>
                                                                @endfor
                                                            </select>
                                                            <span class="fw-bold">:</span>
                                                            <select name="entries[{{ $index }}][time_minute]"
                                                                class="form-control text-center" style="width: 75px;"
                                                                required>
                                                                @for ($minute = 0; $minute <= 59; $minute++)
                                                                    <option value="{{ $minute }}"
                                                                        {{ $m === $minute ? 'selected' : '' }}>
                                                                        {{ sprintf('%02d', $minute) }}</option>
                                                                @endfor
                                                            </select>

                                                            <div class="btn-group ampm-group ms-2" role="group">
                                                                <button type="button"
                                                                    class="btn btn-outline-success {{ $ampm === 'AM' ? 'active btn-success text-white' : '' }} am-btn"
                                                                    data-value="AM">AM</button>
                                                                <button type="button"
                                                                    class="btn btn-outline-success {{ $ampm === 'PM' ? 'active btn-success text-white' : '' }} pm-btn"
                                                                    data-value="PM">PM</button>
                                                                <input type="hidden"
                                                                    name="entries[{{ $index }}][time_ampm]"
                                                                    value="{{ $ampm }}" class="ampm-input">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Attendance From -->
                                                    <div class="col-md-2 mt-3">
                                                        <label class="form-label mb-0 fw-bold">Attendance From <span
                                                                class="text-danger">*</span></label>
                                                        <select name="entries[{{ $index }}][attendance_from]"
                                                            class="form-select" required>
                                                            <option value="in_office"
                                                                {{ $log->attendance_from == 'in_office' ? 'selected' : '' }}>
                                                                In Office</option>
                                                            <option value="out_office"
                                                                {{ $log->attendance_from == 'out_office' ? 'selected' : '' }}>
                                                                Out Office</option>
                                                        </select>
                                                    </div>

                                                    <!-- Remarks -->
                                                    <div class="col-md-4 mt-3">
                                                        <label class="form-label mb-0 fw-bold">Remarks (Optional)</label>
                                                        <input type="text"
                                                            name="entries[{{ $index }}][remarks]"
                                                            class="form-control" value="{{ $log->remarks }}"
                                                            placeholder="Lunch break, Out punch, etc.">
                                                    </div>

                                                    <!-- Delete Button -->
                                                    <div class="col-md-2 text-center mt-3">
                                                        <button type="button"
                                                            class="btn btn-danger rounded-circle btn-delete-row shadow-sm"
                                                            style="height: 38px; width: 38px; display: inline-flex; align-items: center; justify-content: center;">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>

                                                </div>
                                            </div>
                                        @empty
                                            <!-- Empty state triggers when initial status is Absent -->
                                        @endforelse
                                    @endif
                                </div>

                                <!-- Empty State Prompt -->
                                <div id="empty-state" class="text-center py-4 text-muted"
                                    style="{{ old('status', $status) === 'Present' && (!old('entries') && $logs->isEmpty()) ? '' : 'display: none;' }}">
                                    <i class="bi bi-clock-history fs-1 mb-2 d-block"></i>
                                    No punch times entered. Click "Add Punch Time" above to record a punch.
                                </div>
                            </div>
                      

                        <!-- Card 3: Form Actions -->
                         {{-- Form Actions (aligned to other create pages) --}}
                                <div class="col-12 text-center mt-5 mb-3 border-top pt-4">
                                    <a href="{{ route('employee-attendance.index') }}"
                                        class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                                    <button type="submit"
                                        class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                        SAVE CHNAGES
                                    </button>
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
        $(document).ready(function() {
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

            // Keep track of index for newly added rows
            let rowIndex = {{ old('entries') ? count(old('entries')) : ($logs->count() ?: 0) }};

            // Toggle AM/PM buttons
            $(document).on('click', '.am-btn, .pm-btn', function() {
                var $parent = $(this).closest('.ampm-group');
                $parent.find('.btn').removeClass('active btn-success text-white').addClass(
                    'btn-outline-success');
                $(this).addClass('active btn-success text-white').removeClass('btn-outline-success');
                $parent.find('.ampm-input').val($(this).data('value'));
            });

            // Toggle punches card visibility based on Status select
            $('#status-select').on('change', function() {
                let val = $(this).val();
                if (val === 'Absent') {
                    $('#punches-card').slideUp();
                    $('.attendance-entry-row select, .attendance-entry-row input').prop('required', false);
                } else {
                    $('#punches-card').slideDown();
                    $('.attendance-entry-row select, .attendance-entry-row input:not([name*="[remarks]"]):not([type="hidden"])').prop('required', true);

                    // If showing and container is empty, automatically add one row
                    if ($('.attendance-entry-row').length === 0) {
                        $('#btn-add-entry').trigger('click');
                    }
                }
            });

            // If Present but empty rows on load, add one
            if ($('#status-select').val() === 'Present' && $('.attendance-entry-row').length === 0) {
                $('#btn-add-entry').trigger('click');
            }

            // Dynamic Row Addition
            $('#btn-add-entry').on('click', function() {
                let template = `
                <div class="attendance-entry-row mb-3 pb-3 border-bottom" id="entry-row-${rowIndex}">
                    <input type="hidden" name="entries[${rowIndex}][id]" value="">
                    <div class="row align-items-end">
                        
                        <div class="col-md-4 mt-3">
                            <label class="form-label mb-0 fw-bold">Punch Time <span class="text-danger">*</span></label>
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

                        <div class="col-md-4 mt-3">
                            <label class="form-label mb-0 fw-bold">Remarks (Optional)</label>
                            <input type="text" name="entries[${rowIndex}][remarks]" class="form-control" placeholder="Lunch break, Out punch, etc.">
                        </div>

                        <div class="col-md-2 text-center mt-3">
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
                        if (typeof buildSelect2Opts === 'function') {
                            $(this).select2(buildSelect2Opts(this));
                        } else {
                            $(this).select2({
                                width: '100%'
                            });
                        }
                    }
                });

                rowIndex++;
                updateEmptyStateVisibility();
            });

            // Delete Row
            $(document).on('click', '.btn-delete-row', function() {
                $(this).closest('.attendance-entry-row').remove();
                updateEmptyStateVisibility();
            });

            // Helper to toggle visibility of empty state prompt
            function updateEmptyStateVisibility() {
                let rows = $('.attendance-entry-row');
                if (rows.length === 0) {
                    $('#empty-state').show();
                } else {
                    $('#empty-state').hide();
                }
            }

            // Run initial empty state check
            updateEmptyStateVisibility();
        });
    </script>
@endpush
