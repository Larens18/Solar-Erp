@extends('layouts.main')
@section('title', 'Supplier Details')
@section('content')
    <main id="main" class="main">


        @include('partials.card_header', [
            'title' => 'Supplier Details',
            'breadcrumbs' => [
                'Supplier' => route('supplier.index'),
                'Details' => null,
            ],
            'back_url' => route('supplier.index'),
            // 'edit_url' => $category->deleted_at == null ? route('categories.edit', $category->id) : null,
            // 'edit_label' => 'Edit Category'
        ])

        {{-- Left Side: Basic Info --}}
        <div class="col-lg-12">
            <div class="card pt-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title p-0">Supplier Information</h4>
                        <div>
                            @if ($supplier->deleted_at == null)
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
                                    <th style="width: 35%; background-color: #f8f9fa;">Supplier Name</th>
                                    <td class="fw-bold">{{ $supplier->name }}</td>
                                </tr>
                                <tr>
                                    <th style="background-color: #f8f9fa;">Mobile No.</th>
                                    <td>{{ $supplier->mobile }}</td>
                                </tr>
                                <tr>
                                    <th style="background-color: #f8f9fa;">Email</th>
                                    <td>{{ $supplier->email ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th style="background-color: #f8f9fa;">GST Number</th>
                                    <td>{{ $supplier->gst_no ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th style="background-color: #f8f9fa;">City / State</th>
                                    <td>{{ $supplier->city ?? 'N/A' }} / {{ $supplier->state ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th style="background-color: #f8f9fa;">Pincode</th>
                                    <td>{{ $supplier->pincode ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th style="background-color: #f8f9fa;">Full Address</th>
                                    <td>{{ $supplier->address ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th style="background-color: #f8f9fa;">Created Date</th>
                                    <td>{{ $supplier->created_at ? $supplier->created_at->format('d M, Y | h:i A') : 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 p-3 bg-light rounded">
                        <h6><strong>Remarks:</strong></h6>
                        <p class="mb-0 text-muted">{{ $supplier->remarks ?? 'No remarks available' }}</p>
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
                                @forelse($supplier->contactPersons as $person)
                                    <tr>
                                        <td class='text-center'>{{ $loop->iteration }}</td>
                                        <td class='text-center'>{{ $person->contact_name }}</td>
                                        <td class='text-center'>{{ $person->contact_mobile ?? 'N/A' }}</td>
                                        <td class='text-center'>{{ $person->contact_email ?? 'N/A' }}</td>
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

                </div>
            </div>
        </div>


        </div>
        </section>
    </main>
@endsection
