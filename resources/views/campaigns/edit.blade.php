@extends('layouts.main')
@section('title', 'Update Campaign')

@section('content')
    <style>
        table thead th {
            text-align: left !important;
        }
    </style>

    <main id="main" class="main">
        {{-- Flash Messages --}}
        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle me-2"></i> {{ $message }}
                <button type="button" class="btn-close" data-bs-alert="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($message = Session::get('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i> {{ $message }}
                <button type="button" class="btn-close" data-bs-alert="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Card Header Component --}}
        @include('partials.card_header', [
            'title' => 'Update Campaign',
            'breadcrumbs' => [
                'campaigns' => route('campaigns.index'),
                'Update' => null,
            ],
            'back_url' => route('campaigns.index'),
        ])

        <section class="section mt-4">
            <form action="{{ route('campaigns.store') }}" method="POST">
                @csrf

                {{-- Campaign Details Card --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body pt-4">
                        <div class="row g-3">

                            {{-- Campaign Name --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-secondary">Group Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" value="{{ $campaign_groups->group_name ?? '' }}" class="form-control"
                                    required placeholder="Enter Group Name" readonly required>
                                <input type="text" name="group_id" value="{{ $campaign_groups->id ?? '' }}"
                                    class="form-control" required placeholder="Enter Group Name" hidden required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-secondary">Campaign Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="campaign_name" value="{{ $campaigns->campaign_name ?? '' }}"
                                    class="form-control" required placeholder="Enter Campaign Name" required>
                            </div>

                            {{-- Campaign Type (Added & Fixed) --}}
                            <div class="col-md-4" style="display:none;">
                                <label class="form-label fw-semibold text-secondary">Campaign Type</label>
                                <select name="campaign_type" id="campaignType" class="form-select" required>
                                    <option value="group" {{ request('type') == 'group' ? 'selected' : '' }}>Group Contacts
                                    </option>
                                </select>
                            </div>

                            {{-- WhatsApp Template --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-secondary">WhatsApp Template <span
                                        class="text-danger">*</span></label>
                                <select name="template_id" id="templateSelect" class="form-select select2" required>
                                    <option value="">Select Template</option>
                                    @foreach ($templates as $template)
                                        <option value="{{ $template->id }}"
                                            {{ $campaigns->template_id == $template->id ? 'selected' : '' }}
                                            data-message="{{ $template->body }}">
                                            {{ $template->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Message Preview Box --}}
                            <div class="col-md-12">
                                <label class="form-label fw-semibold text-secondary">Message <span
                                        class="text-danger">*</span></label>
                                <textarea name="message" id="messageBox" rows="4" class="form-control bg-light"
                                    placeholder="Message content will auto-populate here or type dynamic content..."required>{{ $campaigns->message }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DIRECT CONTACTS SECTION --}}
                <div id="directContactsSection">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-dark">Select Group Contacts</h5>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3">Group Mode</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light text-secondary">
                                        <tr>
                                            <th width="50" class="ps-4">
                                                <input type="checkbox" id="selectAll" class="form-check-input">
                                            </th>
                                            <th>Name <span class="text-danger">*</span></th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>District</th>
                                            <th class="pe-4">Source</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($campaign_groups->contactsitem as $contactItem)
                                            <tr>
                                                @php
                                                    $isChecked = in_array($contactItem->contact_id, $selectedContacts);
                                                @endphp
                                                <td class="ps-4">

                                                    <input type="checkbox" name="contacts[]"
                                                        value="{{ $contactItem->contact->id }}"
                                                        {{ $isChecked ? 'checked' : '' }}
                                                        class="form-check-input contact-checkbox">

                                                </td>
                                                <td>
                                                    <div class="fw-semibold text-dark">
                                                        {{ $contactItem->contact->first_name }}
                                                        {{ $contactItem->contact->last_name }}</div>
                                                </td>
                                                <td><i class="bi bi-telephone text-muted me-1"></i>
                                                    {{ $contactItem->contact->phone }}
                                                </td>
                                                <td><i class="bi bi-envelope text-muted me-1"></i>
                                                    {{ $contactItem->contact->email }}
                                                </td>
                                                <td><span
                                                        class="text-secondary">{{ $contactItem->contact->district ?? 'N/A' }}</span>
                                                </td>
                                                <td class="pe-4">
                                                    <span
                                                        class="badge bg-info-subtle text-info rounded-pill px-2">{{ $contactItem->contact->source }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- GROUP CONTACTS SECTION --}}
                <div id="groupContactsSection" style="display:none;">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-dark">Select Group</h5>
                            <span class="badge bg-info-subtle text-info rounded-pill px-3">Group Mode</span>
                        </div>
                        <div class="card-body py-4">
                            <p class="text-muted mb-0">Group selection content elements yahan aayenge.</p>
                        </div>
                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="d-flex justify-content-end gap-2 mb-5">
                    <a href="{{ route('campaigns.index') }}" class="btn btn-light px-4 border">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-send-fill me-2"></i> Update Campaign
                    </button>
                </div>

            </form>
        </section>
    </main>

    {{-- Scripts Section --}}
    <script>
        $(document).ready(function() {
            // Select2 Initializer
            if ($.fn.select2) {
                $('.select2').select2({
                    width: '100%'
                });
            }

            // Select/Deselect All Contacts Logic Fix
            $('#selectAll').on('click', function() {
                $('.contact-checkbox').prop('checked', $(this).prop('checked'));
            });

            // Template auto-fill Textarea logic
            $('#templateSelect').on('change', function() {
                let message = $(this).find(':selected').data('message') || '';
                $('#messageBox').val(message);
            });

            // Re-usable Toggle function for Section Display


            // Trigger change event on load to sync with dropdown routing parameters
            $('#campaignType').on('change', function() {

            }).trigger('change');
        });
    </script>
@endsection
