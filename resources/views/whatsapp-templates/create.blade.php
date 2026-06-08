@extends('layouts.main')
@section('title', 'Add WhatsApp Template')
@section('content')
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

        @include('partials.card_header', [
            'title' => 'Add New WhatsApp Template',
            'breadcrumbs' => [
                'WhatsApp Templates' => route('whatsapp-templates.index'),
                'Add' => null,
            ],
            'back_url' => route('whatsapp-templates.index'),
        ])

        <section class="section">
            <form action="{{ route('whatsapp-templates.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0" style="color: #012970;"><i class="bi bi-chat-left-text me-2 text-primary"></i>Template Details</h5>
                            </div>
                            <div class="card-body pt-4">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="name" class="form-label mb-0"><strong>Template Name <span class="text-danger">*</span></strong></label>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                               id="name" placeholder="Enter Template Name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="body" class="form-label mb-0"><strong>Message Body <span class="text-danger">*</span></strong></label>
                                        <textarea name="body" id="body" rows="6" class="form-control @error('body') is-invalid @enderror"
                                                  placeholder="Enter your message here..." required>{{ old('body') }}</textarea>
                                        <small class="form-text text-muted d-block mt-2">
                                            Click on placeholders below to insert them into your message:
                                        </small>

                                        <div class="mt-3 mb-3">
                                            @foreach($placeholders as $placeholder)
                                                <button type="button" class="btn btn-outline-primary btn-sm me-2 mb-2 placeholder-btn"
                                                        data-placeholder="{{ $placeholder->name }}">
                                                    {{ $placeholder->name }}
                                                </button>
                                            @endforeach
                                        </div>

                                        @error('body')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12 text-center mt-4 mb-3">
                                        <a href="{{ route('whatsapp-templates.index') }}" class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                                        <button type="submit" class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">SAVE</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>

    <script>
        document.querySelectorAll('.placeholder-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const placeholder = this.getAttribute('data-placeholder');
                const textarea = document.getElementById('body');

                // Get current cursor position
                const start = textarea.selectionStart;
                const end = textarea.selectionEnd;
                const text = textarea.value;

                // Insert placeholder at cursor position
                const newText = text.substring(0, start) + placeholder + text.substring(end);
                textarea.value = newText;

                // Move cursor after inserted text
                textarea.selectionStart = textarea.selectionEnd = start + placeholder.length;
                textarea.focus();
            });
        });
    </script>
@endsection
