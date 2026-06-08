@extends('layouts.main')
@section('title', 'Employee Details')

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Employee Details',
            'breadcrumbs' => [
                'Employee Management' => null,
                'Employees' => route('employees.index'),
                'Details' => null,
            ],
            'back_url' => route('employees.index'),
        ])

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="card-title mb-0 text-primary fw-bold">
                        <i class="bi bi-info-circle me-1"></i> {{ $employee->first_name }} {{ $employee->last_name }} ({{ $employee->employee_id }})
                    </h5>
                    <span class="badge {{ $employee->status === 'Active' ? 'bg-success' : 'bg-danger' }}">{{ $employee->status }}</span>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Personal Information</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="40%">Employee ID</th><td>: {{ $employee->employee_id }}</td></tr>
                                    <tr><th>First Name</th><td>: {{ $employee->first_name }}</td></tr>
                                    <tr><th>Last Name</th><td>: {{ $employee->last_name ?? '-' }}</td></tr>
                                    <tr><th>Mobile</th><td>: {{ $employee->mobile }}</td></tr>
                                    <tr><th>Email</th><td>: {{ $employee->email }}</td></tr>
                                    <tr><th>Gender</th><td>: {{ $employee->gender ?? '-' }}</td></tr>
                                    <tr><th>Date of Birth</th><td>: {{ $employee->dob ? $employee->dob->format('d M Y') : '-' }}</td></tr>
                                </table>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Organisation</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="40%">Department</th><td>: {{ $employee->department->name ?? '-' }}</td></tr>
                                    <tr><th>Designation</th><td>: {{ $employee->designation ?? '-' }}</td></tr>
                                    <tr>
                                        <th>Role</th>
                                        <td>:
                                            @if ($employee->user && !empty($employee->user->getRoleNames()))
                                                @foreach ($employee->user->getRoleNames() as $v)
                                                    <span class="badge bg-success">{{ $v }}</span>
                                                @endforeach
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                    <tr><th>Linked User</th><td>: {{ $employee->user ? '#'.$employee->user->id.' '.$employee->user->email : '-' }}</td></tr>
                                </table>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Address</h6>
                                <p class="mb-0">{{ $employee->address ?? 'No address provided.' }}</p>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Remark</h6>
                                <p class="mb-0">{{ $employee->remark ?? 'No remarks provided.' }}</p>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">System Metadata</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <th width="20%">Created By</th>
                                        <td>: {{ $employee->creator->first_name ?? 'N/A' }} {{ $employee->creator->last_name ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Created At</th>
                                        <td>: {{ $employee->created_at ? $employee->created_at->format('d M Y, h:i A') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Last Updated</th>
                                        <td>: {{ $employee->updated_at ? $employee->updated_at->format('d M Y, h:i A') : '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
