@extends('layouts.main')
@section('title', 'Contractor Details')

@section('content')
    <main id="main" class="main">
        {{-- <div class="dashboard-header pagetitle">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1>Contractor Details</h1>
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('contractor.index') }}">Contractor Master</a></li>
                            <li class="breadcrumb-item active">Details</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('contractor.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>


                </div>
            </div>
        </div> --}}


           @include('partials.card_header', [
            'title' => 'Contractor Details',
            'breadcrumbs' => [
                'Contractor Master' => route('contractor.index'),
                'Details' => null,
            ],
            'back_url' => route('contractor.index'),
            // 'edit_url' => $category->deleted_at == null ? route('categories.edit', $category->id) : null,
            // 'edit_label' => 'Edit Category'
        ])

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0 text-primary">Contractor Information</h4>
                                <div>
                                    @if ($contractor->deleted_at == null)
                                        <span class="badge rounded-pill bg-success-light text-success border border-success px-3">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">
                                            Inactive
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <tbody>
                                        <tr>
                                            <th style="width: 30%; background-color: #f8f9fa;">Contractor Name</th>
                                            <td class="fw-bold">{{ $contractor->name }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Mobile</th>
                                            <td>{{ $contractor->mobile }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Email</th>
                                            <td>{{ $contractor->email ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">GST No</th>
                                            <td>{{ $contractor->gst_no ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Specialization</th>
                                            <td>
                                                @forelse($specializationNames as $name)
                                                    <span class="badge rounded-pill bg-warning-light text-warning border border-warning px-3">{{ $name }}</span>
                                                @empty
                                                    <span class="text-muted">None</span>
                                                @endforelse
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Area of Operation</th>
                                            <td>
                                                @forelse($areaOfOperationNames as $name)
                                                    <span class="badge rounded-pill bg-info-light text-info border border-info px-3">{{ $name }}</span>
                                                @empty
                                                    <span class="text-muted">None</span>
                                                @endforelse
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">City / State</th>
                                            <td>{{ $contractor->city ?? 'N/A' }} / {{ $contractor->state ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Pincode</th>
                                            <td>{{ $contractor->pincode ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Address</th>
                                            <td>{{ $contractor->address ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created By</th>
                                            <td>
                                                {{ $contractor->creator->first_name ?? 'System' }}
                                                {{ $contractor->creator->last_name ?? '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $contractor->created_at ? $contractor->created_at->format('d M, Y | h:i A') : 'N/A' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            @if($contractor->contactPersons->count() > 0)
                                <h5 class="mt-4 mb-3 text-primary">Contact Persons</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="bg-light">
                                            <tr>
                                                <th>S.No</th>
                                                <th>Name</th>
                                                <th>Mobile</th>
                                                <th>Email</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($contractor->contactPersons as $person)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $person->contact_name }}</td>
                                                    <td>{{ $person->contact_mobile ?? 'N/A' }}</td>
                                                    <td>{{ $person->contact_email ?? 'N/A' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            {{-- Remarks Section --}}
                            <div class="mt-4 p-3 bg-light rounded border-start border-4 border-primary">
                                <h6 class="fw-bold"><i class="bi bi-info-circle me-2"></i>Remarks:</h6>
                                <p class="mb-0 text-dark">{{ $contractor->remarks ?? 'No remarks available' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
