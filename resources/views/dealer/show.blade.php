@extends('layouts.main')
@section('title', 'Dealer Details')
@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Dealer Details',
            'breadcrumbs' => [
                'Dealer' => route('dealer.index'),
                'Details' => null,
            ],
            'back_url' => route('dealer.index'),
            // 'edit_url' => $dealer->deleted_at == null ? route('dealer.edit', $dealer->id) : null,
            // 'edit_label' => 'Edit Dealer'
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">


                {{-- Left Side: Basic Info --}}
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0">Dealer Information</h4>
                                <div>
                                    @if ($dealer->deleted_at == null)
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
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th style="width: 35%; background-color: #f8f9fa;">Dealer Name</th>
                                            <td class="fw-bold">{{ $dealer->name }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Mobile No.</th>
                                            <td>{{ $dealer->mobile }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Email</th>
                                            <td>{{ $dealer->email ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">GST Number</th>
                                            <td>{{ $dealer->gst_no ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">PAN Number</th>
                                            <td>{{ $dealer->pan ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">City / State</th>
                                            <td>{{ $dealer->city ?? 'N/A' }} / {{ $dealer->state ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Pincode</th>
                                            <td>{{ $dealer->pincode ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Full Address</th>
                                            <td>{{ $dealer->address ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $dealer->created_at ? $dealer->created_at->format('d M, Y | h:i A') : 'N/A' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4 p-3 bg-light rounded">
                                <h6><strong>Remarks:</strong></h6>
                                <p class="mb-0 text-muted">{{ $dealer->remarks ?? 'No remarks available' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Side: Contact Persons List --}}
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <h4 class="card-title p-0 mb-4">Contact Persons</h4>
                            <div class="table-responsive">
                                <table class="table table-sm table-striped border">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>S.No</th>
                                            <th>Name</th>
                                            <th>Mobile</th>
                                            <th>Email</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($dealer->contactPersons as $person)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $person->contact_name }}</td>
                                                <td>{{ $person->contact_mobile ?? 'N/A' }}</td>
                                                <td>{{ $person->contact_email ?? 'N/A' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center text-muted">No contact persons found
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- <div class="card-body d-flex justify-content-end py-3">
                                <a href="{{ route('dealer.index') }}" class="btn btn-secondary me-2">
                                    <i class="bi bi-arrow-left"></i> Back to List
                                </a>
                                @if ($dealer->deleted_at == null)
                                    <a href="{{ route('dealer.edit', $dealer->id) }}" class="btn btn-primary">
                                        <i class="bi bi-pencil-square"></i> Edit Dealer
                                    </a>
                                @endif
                            </div> --}}
                        </div>
                    </div>
                </div>


            </div>
        </section>
    </main>
@endsection
