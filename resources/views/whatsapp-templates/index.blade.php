@extends('layouts.main')
@section('title', 'WhatsApp Templates')
@section('content')
    <main id="main" class="main">

        @include('partials.alert.index')

        <div class="dashboard-header pagetitle">
            <h1>WhatsApp Templates Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">WhatsApp Templates</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">

                            <div class="row pt-2 mb-3">
                                <div class="col-md-6 col-sm-12">
                                    <h4 class="text-primary h4">WhatsApp Templates List</h4>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end">
                                    @can('WhatsAppTemplate-Create')
                                        <a class="btn btn-primary" href="{{ route('whatsapp-templates.create') }}">
                                            <i class="bi bi-plus-circle"></i> Add New Template
                                        </a>
                                        {{-- <a class="btn btn-primary"
                                            href="{{ route('whatsapp-templates.sync-message-templates') }}">
                                            <i class="bi bi-plus-circle"></i> Template Sync
                                        </a> --}}
                                    @endcan
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="User_Management_table" class="table table-bordered table-hover align-middle"
                                    style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">S.No</th>
                                            <th class="text-center">Name</th>
                                            <th class="text-center">Message</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $key => $template)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td><strong>{{ $template->name }}</strong></td>
                                                <td>{{ substr($template->body, 0, 100) }}...</td>
                                                <td class="text-center">
                                                    @if ($template->is_active)
                                                        <span
                                                            class="badge rounded-pill bg-success-light text-success border border-success px-3">
                                                            Active
                                                        </span>
                                                    @else
                                                        <span
                                                            class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">
                                                            Inactive
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @canany(['WhatsAppTemplate-View', 'WhatsAppTemplate-Edit',
                                                        'WhatsAppTemplate-Active', 'WhatsAppTemplate-Inactive',
                                                        'WhatsAppTemplate-Delete'])
                                                        <div class="dropdown">
                                                            <a class="btn btn-light btn-sm shadow-none" href="#"
                                                                data-bs-toggle="dropdown" data-bs-boundary="viewport">
                                                                <i class="bi bi-three-dots-vertical"></i>
                                                            </a>
                                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                                @can('WhatsAppTemplate-View')
                                                                    <li>
                                                                        <a class="dropdown-item"
                                                                            href="{{ route('whatsapp-templates.show', $template->id) }}">
                                                                            <i class="bi bi-eye text-info me-2"></i> View
                                                                        </a>
                                                                    </li>
                                                                @endcan

                                                                @can('WhatsAppTemplate-Edit')
                                                                    <li>
                                                                        <a class="dropdown-item"
                                                                            href="{{ route('whatsapp-templates.edit', $template->id) }}">
                                                                            <i class="bi bi-pencil-square text-primary me-2"></i>
                                                                            Edit
                                                                        </a>
                                                                    </li>
                                                                @endcan

                                                                @canany(['WhatsAppTemplate-Active',
                                                                    'WhatsAppTemplate-Inactive'])
                                                                    <li>
                                                                        <hr class="dropdown-divider">
                                                                    </li>
                                                                    <li
                                                                        @if ($template->name === 'quotation' || $template->name === 'sales_order') style="display: none;" @endif>
                                                                        @if ($template->is_active)
                                                                            @can('WhatsAppTemplate-Inactive')
                                                                                <form method="POST"
                                                                                    action="{{ route('whatsapp-templates.toggle-status', $template->id) }}"
                                                                                    class="d-inline">
                                                                                    @csrf
                                                                                    <button type="submit"
                                                                                        class="dropdown-item text-danger">
                                                                                        <i class="bi bi-slash-circle me-2"></i> Inactive
                                                                                    </button>
                                                                                </form>
                                                                            @endcan
                                                                        @else
                                                                            @can('WhatsAppTemplate-Active')
                                                                                <form method="POST"
                                                                                    action="{{ route('whatsapp-templates.toggle-status', $template->id) }}"
                                                                                    class="d-inline">
                                                                                    @csrf
                                                                                    <button type="submit"
                                                                                        class="dropdown-item text-success">
                                                                                        <i
                                                                                            class="bi bi-arrow-counterclockwise me-2"></i>
                                                                                        Activate
                                                                                    </button>
                                                                                </form>
                                                                            @endcan
                                                                        @endif
                                                                    </li>
                                                                @endcanany

                                                                @can('WhatsAppTemplate-Delete')
                                                                    <li>
                                                                        <hr class="dropdown-divider">
                                                                    </li>

                                                                    <li
                                                                        @if ($template->name === 'quotation' || $template->name === 'sales_order') style="display: none;" @endif>

                                                                        <form
                                                                            action="{{ route('whatsapp-templates.destroy', $template->id) }}"
                                                                            method="POST" class="d-inline">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="submit" class="dropdown-item text-danger"
                                                                                onclick="return confirm('Are you sure?')">
                                                                                <i class="bi bi-trash text-danger me-2"></i> Delete
                                                                            </button>
                                                                        </form>
                                                                    </li>
                                                                @endcan
                                                            </ul>
                                                        </div>
                                                    @endcanany
                                                </td>
                                            </tr>
                                        @endforeach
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
