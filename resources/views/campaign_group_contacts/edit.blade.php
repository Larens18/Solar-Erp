@extends('layouts.main')
@section('title', 'Brand Master Create')
@section('content')
    <style>
        table thead th {
            text-align: left !important;
        }
    </style>
    <main id="main" class="main">
        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($message = Session::get('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- <div class="dashboard-header pagetitle">
            <h1>Add New Brand Master </h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('brands.index') }}">Brand Master </a></li>
                    <li class="breadcrumb-item active">Add</li>
                </ol>
            </nav>
        </div> --}}
        @include('partials.card_header', [
            'title' => 'Update Group Contacts',
            'breadcrumbs' => [
                'Group Contacts' => route('campaign-group-contacts.index'),
                'Update' => null,
            ],
            'back_url' => route('campaign-group-contacts.index'),
        ])

        {{-- @include('partials.alert.index') --}}

        <section class="section">
            <form action="{{ route('campaign-group-contacts.update', $campaignGroupContacts->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Create Contact Group</h5>
                    </div>
                    @include('campaign_group_contacts.form')
                </div>

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-white d-flex justify-content-between">

                        <h5 class="mb-0">Select Contacts</h5>

                        <button type="submit" class="btn btn-primary">
                            Update Group
                        </button>

                    </div>

                    <div class="card-body">

                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>District</th>
                                    <th>Source</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($contacts as $contact)
                                    @php
                                        $isChecked = in_array(
                                            $contact->id,
                                            $campaignGroupContacts->contactsitem->pluck('contact_id')->toArray(),
                                        );
                                    @endphp
                                    <tr>

                                        <td>
                                            <input type="checkbox" name="contacts[]" value="{{ $contact->id }}"
                                                {{ $isChecked ? 'checked' : '' }}>
                                        </td>

                                        <td>
                                            <strong>{{ $contact->first_name }}</strong>
                                            <strong>{{ $contact->last_name }}</strong>
                                        </td>

                                        <td>{{ $contact->phone }}</td>

                                        <td>{{ $contact->email }}</td>

                                        <td>{{ $contact->district }}</td>

                                        <td>
                                            <span class="badge bg-info">
                                                {{ $contact->source }}
                                            </span>
                                        </td>



                                    </tr>
                                @endforeach

                            </tbody>
                        </table>

                    </div>
                </div>

            </form>
        </section>
    </main>

    </div>
    <script>
        $('#selectAll').on('click', function() {

            $('input[name="contacts[]"]').prop(
                'checked',
                $(this).prop('checked')
            );
        });
    </script>
@endsection
