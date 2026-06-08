@extends('layouts.main')
@section('title', 'Retail Contacts')

@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>Retail Contacts</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('retail.dashboard') }}">Retail</a></li>
                    <li class="breadcrumb-item active">Contacts</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-people me-2 text-primary"></i>Contacts
                        </h5>
                        @can('Retail-Contact-Create')
                            <a class="btn btn-primary px-4 shadow-sm" href="{{ route('retail.contacts.create') }}">
                                <i class="bi bi-plus-circle me-1"></i> Add New Contact
                            </a>
                        @endcan
                    </div>

                    @include('partials.alert.index')

                    <div class="table-responsive">
                        <table id="Retail_Contact_table" class="table table-hover align-middle w-100">
                            <thead class="bg-light">
                                <tr>
                                    <th width="4%" class="text-center">S.No</th>
                                    <th width="18%">Name</th>
                                    <th width="13%">Phone</th>
                                    <th width="17%">Email</th>
                                    <th width="13%">District / State</th>
                                    <th width="10%" class="text-center">Type</th>
                                    <th width="10%" class="text-center">Source</th>
                                    <th width="8%" class="text-center">Status</th>
                                    <th width="7%" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($contacts as $contact)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="{{ route('retail.contacts.show', $contact->id) }}"
                                                class="fw-bold text-primary text-decoration-none">
                                                {{ $contact->full_name }}
                                            </a>
                                            @if ($contact->company_name)
                                                <div class="small text-muted">{{ $contact->company_name }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $contact->phone }}
                                            @if ($contact->alternate_phone)
                                                <div class="small text-muted">{{ $contact->alternate_phone }}</div>
                                            @endif
                                        </td>
                                        <td>{{ $contact->email ?: '-' }}</td>
                                        <td>
                                            {{ $contact->district ?: '-' }}
                                            @if ($contact->state)
                                                <div class="small text-muted">{{ $contact->state }}</div>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span
                                                class="badge bg-light text-dark border">{{ $contact->contact_type }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info-light text-info border border-info">
                                                {{ $contact->source }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if ($contact->status === 'Active')
                                                <span
                                                    class="badge rounded-pill bg-success-light text-success border border-success px-3">Active</span>
                                            @else
                                                <span
                                                    class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <a class="icon" href="#" data-bs-toggle="dropdown">
                                                    <i class="bi bi-three-dots-vertical"></i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                    @can('Retail-Contact-View')
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('retail.contacts.show', $contact->id) }}">
                                                                <i class="bi bi-eye text-info me-2"></i> View
                                                            </a>
                                                        </li>
                                                    @endcan
                                                    @can('Retail-Contact-Edit')
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('retail.contacts.edit', $contact->id) }}">
                                                                <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                                                            </a>
                                                        </li>
                                                    @endcan
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('retail.contacts.status', $contact->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @if ($contact->status === 'Active')
                                                                @can('Retail-Contact-Inactive')
                                                                    <button type="button"
                                                                        class="dropdown-item text-danger inactive-button">
                                                                        <i class="bi bi-slash-circle me-2"></i> Inactive
                                                                    </button>
                                                                @endcan
                                                            @else
                                                                @can('Retail-Contact-Active')
                                                                    <button type="button"
                                                                        class="dropdown-item text-success activate-button">
                                                                        <i class="bi bi-check-circle me-2"></i> Active
                                                                    </button>
                                                                @endif
                                                            @endcan
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $(document).on('click', '.inactive-button', function() {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Set this Contact to Inactive?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Inactivate it!'
                }).then((r) => {
                    if (r.isConfirmed) form.submit();
                });
            });

            $(document).on('click', '.activate-button', function() {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Set this Contact to Active?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Activate it!'
                }).then((r) => {
                    if (r.isConfirmed) form.submit();
                });
            });

            $(document).on('click', '.delete-button', function() {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Delete this contact?',
                    text: "This action cannot be undone.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((r) => {
                    if (r.isConfirmed) form.submit();
                });
            });

            var $dropdownMenu;
            $(document).on('show.bs.dropdown', '.table-responsive', function(e) {
                $dropdownMenu = $(e.target).closest('.dropdown').find('.dropdown-menu');
                $('body').append($dropdownMenu.detach());
                var eOffset = $(e.target).offset();
                $dropdownMenu.css({
                    'display': 'block',
                    'top': eOffset.top + $(e.target).outerHeight(),
                    'left': eOffset.left - $dropdownMenu.outerWidth() + $(e.target).outerWidth(),
                    'right': 'auto',
                    'position': 'absolute',
                    'z-index': 9999,
                    'min-width': '160px'
                });
            });
            $(document).on('hide.bs.dropdown', '.table-responsive', function(e) {
                if ($dropdownMenu) {
                    $(e.target).closest('.dropdown').append($dropdownMenu.detach());
                    $dropdownMenu.hide();
                }
            });
            $(window).on('resize', function() {
                $('.dropdown-menu.show').removeClass('show').hide();
            });
        });
    </script>
@endpush
