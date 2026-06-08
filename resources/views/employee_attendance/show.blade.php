@extends('layouts.main')
@section('title', 'Attendance Details')

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Attendance Details',
            'breadcrumbs' => [
                'Employee Management' => null,
                'Attendance' => route('employee-attendance.index'),
                'Details' => null,
            ],
            'back_url' => route('employee-attendance.index'),
        ])

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0 text-primary">Attendance Information for {{ $date->format('d M Y') }}</h4>
                                <div class="d-flex align-items-center gap-2">
                                    @if($status === 'Present')
                                        <span class="badge rounded-pill bg-success-light text-success border border-success px-3 py-2">
                                            Present
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3 py-2">
                                            Absent
                                        </span>
                                    @endif
                                    
                                    <a href="{{ route('employee-attendance.edit', [$employee->id, 'date' => $date->format('Y-m-d')]) }}" class="btn btn-outline-success btn-sm px-3 shadow-sm d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-pencil-square"></i> Edit Attendance
                                    </a>
                                </div>
                            </div>

                            <div class="table-responsive mb-4">
                                <table class="table table-bordered align-middle">
                                    <tbody>
                                        <tr>
                                            <th style="width: 30%; background-color: #f8f9fa;">Employee Name</th>
                                            <td class="fw-bold">{{ $employee->full_name }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Mobile</th>
                                            <td>{{ $employee->mobile }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Designation</th>
                                            <td>{{ $employee->designation ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Department</th>
                                            <td>{{ $employee->department->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Date</th>
                                            <td class="fw-bold">{{ $date->format('d F Y') }} ({{ $date->format('l') }})</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Total Punches Logged</th>
                                            <td><span class="badge bg-info-light text-info border border-info">{{ $logs->count() }} Punches</span></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Attendance From</th>
                                            <td>
                                                @php
                                                    $modes = $logs->pluck('attendance_from')->unique()->filter()->toArray();
                                                @endphp
                                                @if(empty($modes))
                                                    <span class="text-muted">N/A</span>
                                                @else
                                                    @foreach($modes as $mode)
                                                        @if($mode === 'in_office')
                                                            <span class="badge bg-success-light text-success border border-success px-2 py-1">In Office</span>
                                                        @elseif($mode === 'out_office')
                                                            <span class="badge bg-warning-light text-warning border border-warning px-2 py-1">Out Office</span>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="mt-4 mb-3 text-primary">Punches Detail Log</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="text-center" style="width: 80px;">S.No</th>
                                            <th class="text-center">Attendance ID</th>
                                            <th class="text-center">Punch Time</th>
                                            <th class="text-center">Type</th>
                                            <th class="text-center">Attendance From</th>
                                            <th>Location</th>
                                            <th>Remarks</th>
                                            <th class="text-center">Logged By</th>
                                            <th class="text-center">Logged At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($logs as $log)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td class="text-center fw-bold">{{ $log->attendance_id }}</td>
                                                <td class="text-center">
                                                    <span class="badge bg-primary-light text-primary border border-primary">
                                                        {{ date('h:i A', strtotime($log->punch_time)) }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    @if($log->attendance_type === 'App')
                                                        <span class="badge bg-success text-white">App</span>
                                                    @else
                                                        <span class="badge bg-warning-light text-warning border border-warning">Manual</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($log->attendance_from === 'in_office')
                                                        <span class="badge bg-success-light text-success border border-success">In Office</span>
                                                    @elseif($log->attendance_from === 'out_office')
                                                        <span class="badge bg-warning-light text-warning border border-warning">Out Office</span>
                                                    @else
                                                        <span class="text-muted">N/A</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($log->location)
                                                        @if($log->latitude && $log->longitude)
                                                            <a href="https://www.google.com/maps?q={{ $log->latitude }},{{ $log->longitude }}" target="_blank" class="text-decoration-none text-danger fw-semibold">
                                                                <i class="bi bi-geo-alt-fill me-1"></i>{{ $log->location }}
                                                            </a>
                                                        @else
                                                            <i class="bi bi-geo-alt me-1 text-muted"></i>{{ $log->location }}
                                                        @endif
                                                    @else
                                                        <span class="text-muted">N/A</span>
                                                    @endif
                                                </td>
                                                <td>{{ $log->remarks ?? 'N/A' }}</td>
                                                <td class="text-center">
                                                    {{ $log->creator ? $log->creator->first_name . ' ' . $log->creator->last_name : 'System' }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $log->created_at ? $log->created_at->format('d M, Y | h:i A') : 'N/A' }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center py-4 text-muted">
                                                    <i class="bi bi-info-circle me-1"></i> No punch records logged for this day.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
