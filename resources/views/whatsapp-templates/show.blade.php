@extends('layouts.main')
@section('title', 'View WhatsApp Template')
@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'View WhatsApp Template',
            'breadcrumbs' => [
                'WhatsApp Templates' => route('whatsapp-templates.index'),
                'View' => null,
            ],
            'back_url' => route('whatsapp-templates.index'),
        ])

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                            <h5 class="mb-0" style="color: #012970;"><i class="bi bi-chat-left-text me-2 text-primary"></i>Template Details</h5>
                            @canany(['WhatsAppTemplate-Edit', 'WhatsAppTemplate-Delete'])
                                <div class="dropdown">
                                    <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown" data-bs-boundary="viewport">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                        @can('WhatsAppTemplate-Edit')
                                            <li>
                                                <a class="dropdown-item" href="{{ route('whatsapp-templates.edit', $template->id) }}">
                                                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                                                </a>
                                            </li>
                                        @endcan
                                        @can('WhatsAppTemplate-Delete')
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('whatsapp-templates.destroy', $template->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure?')">
                                                        <i class="bi bi-trash text-danger me-2"></i> Delete
                                                    </button>
                                                </form>
                                            </li>
                                        @endcan
                                    </ul>
                                </div>
                            @endcanany
                        </div>
                        <div class="card-body pt-4">
                            <div class="row">
                                <div class="col-md-3">
                                    <p class="text-muted mb-3"><strong>Template Name</strong></p>
                                </div>
                                <div class="col-md-9">
                                    <p class="mb-4">{{ $template->name }}</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <p class="text-muted mb-3"><strong>Message Content</strong></p>
                                </div>
                                <div class="col-md-9">
                                    <div class="bg-light p-3 rounded mb-3" style="border-left: 4px solid #0d6efd; min-height: 150px; white-space: pre-wrap; font-family: monospace;">{{ $template->body }}</div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <p class="text-muted mb-3"><strong>Status</strong></p>
                                </div>
                                <div class="col-md-9">
                                    <p class="mb-3">
                                        @if ($template->is_active)
                                            <span class="badge rounded-pill bg-success-light text-success border border-success px-3">Active</span>
                                        @else
                                            <span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">Inactive</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            @if ($template->attachment)
                                <div class="row">
                                    <div class="col-md-3">
                                        <p class="text-muted mb-3"><strong>Attachment</strong></p>
                                    </div>
                                    <div class="col-md-9">
                                        <p class="mb-3">{{ $template->attachment }}</p>
                                    </div>
                                </div>
                            @endif

                            <div class="row">
                                <div class="col-md-3">
                                    <p class="text-muted mb-3"><strong>Created</strong></p>
                                </div>
                                <div class="col-md-9">
                                    <p class="mb-3">{{ $template->created_at->format('d M Y, H:i A') }}</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <p class="text-muted mb-0"><strong>Last Updated</strong></p>
                                </div>
                                <div class="col-md-9">
                                    <p class="mb-0">{{ $template->updated_at->format('d M Y, H:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
