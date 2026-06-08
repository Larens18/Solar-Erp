@extends('layouts.main')
@section('title', 'Contact Details')

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Contact Details',
            'breadcrumbs' => [
                'Contacts' => route('retail.contacts.index'),
                'Details' => null,
            ],
            'back_url' => route('retail.contacts.index'),
        ])

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h5 class="card-title mb-0 text-primary fw-bold">
                            <i class="bi bi-person-circle me-2"></i> {{ $contact->full_name }}
                        </h5>
                        @if ($contact->company_name)
                            <small class="text-muted">{{ $contact->company_name }}{{ $contact->designation ? ' • ' . $contact->designation : '' }}</small>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-light text-dark border">{{ $contact->contact_type }}</span>
                        @if ($contact->status === 'Active')
                            <span class="badge bg-success px-3 py-2">Active</span>
                        @else
                            <span class="badge bg-danger px-3 py-2">Inactive</span>
                        @endif
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Contact Information</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="40%">First Name</th><td>: {{ $contact->first_name }}</td></tr>
                                    <tr><th>Last Name</th><td>: {{ $contact->last_name ?: '-' }}</td></tr>
                                    <tr><th>Gender</th><td>: {{ $contact->gender ?: '-' }}</td></tr>
                                    <tr><th>Phone</th><td>: {{ $contact->phone }}</td></tr>
                                    <tr><th>Alternate Phone</th><td>: {{ $contact->alternate_phone ?: '-' }}</td></tr>
                                    <tr><th>Email</th><td>: {{ $contact->email ?: '-' }}</td></tr>
                                </table>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Address</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="40%">Address Line 1</th><td>: {{ $contact->address_line_1 ?: '-' }}</td></tr>
                                    <tr><th>Address Line 2</th><td>: {{ $contact->address_line_2 ?: '-' }}</td></tr>
                                    <tr><th>District</th><td>: {{ $contact->district ?: '-' }}</td></tr>
                                    <tr><th>State</th><td>: {{ $contact->state ?: '-' }}</td></tr>
                                    <tr><th>Pincode</th><td>: {{ $contact->pincode ?: '-' }}</td></tr>
                                    <tr><th>Country</th><td>: {{ $contact->country ?: '-' }}</td></tr>
                                </table>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Business / Lead</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="40%">Contact Type</th><td>: {{ $contact->contact_type }}</td></tr>
                                    <tr><th>Company</th><td>: {{ $contact->company_name ?: '-' }}</td></tr>
                                    <tr><th>Designation</th><td>: {{ $contact->designation ?: '-' }}</td></tr>
                                    <tr><th>Source</th><td>: {{ $contact->source }}</td></tr>
                                    <tr><th>Interested In</th><td>: {{ $contact->interest ?: '-' }}</td></tr>
                                </table>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Notes</h6>
                                <div class="text-dark" style="white-space: pre-wrap; line-height: 1.6;">
                                    {{ $contact->notes ?: 'No notes added.' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('retail.contacts.edit', $contact->id) }}"
                            class="btn btn-primary px-4">
                            <i class="bi bi-pencil-square me-1"></i> Edit Contact
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
