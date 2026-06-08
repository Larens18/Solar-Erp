@extends('layouts.main')

@section('title', 'View Group Contacts')

@section('content')
    <style>
        table thead th {
            text-align: left !important;
        }
    </style>
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'View Group Contacts',
            'breadcrumbs' => [
                'Group Contacts' => route('campaign-group-contacts.index'),
                'View' => null,
            ],
            'back_url' => route('campaign-group-contacts.index'),
        ])

        <section class="section">

            <!-- GROUP DETAILS -->
            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        Group Details
                    </h5>
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="text-muted">
                                Group Name
                            </label>

                            <div class="fw-bold">
                                {{ $campaignGroupContacts->group_name ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="text-muted">
                                Created By
                            </label>

                            <div class="fw-bold">
                                {{ $campaignGroupContacts->user->first_name ?? '-' }}
                                {{ $campaignGroupContacts->user->last_name ?? '-' }}
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="text-muted">
                                Created Date
                            </label>

                            <div class="fw-bold">
                                {{ $campaignGroupContacts->created_at ? $campaignGroupContacts->created_at->format('d-m-Y') : '-' }}
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="text-muted">
                                Total Contacts
                            </label>

                            <div class="fw-bold">
                                {{ $campaignGroupContacts->contactsitem->count() }}
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <!-- CONTACT LIST -->
            <div class="card shadow-sm border-0">

                <div class="card-header bg-white d-flex justify-content-between align-items-center">

                    <h5 class="mb-0">
                        Contact List
                    </h5>



                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle">

                            <thead class="table-light">

                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>District</th>
                                    <th>Source</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse ($campaignGroupContacts->contactsitem as $key => $item)
                                    <tr>

                                        <td>
                                            {{ $key + 1 }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $item->contact->first_name ?? '' }}
                                                {{ $item->contact->last_name ?? '' }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $item->contact->phone ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $item->contact->email ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $item->contact->district ?? '-' }}
                                        </td>

                                        <td>
                                            <span class="badge bg-info">
                                                {{ $item->contact->source ?? '-' }}
                                            </span>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            No Contacts Found
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </section>

    </main>

@endsection
