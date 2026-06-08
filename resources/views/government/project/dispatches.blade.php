@extends('layouts.main')
@section('title', 'Project Dispatches')

@php
    $dispBadge = ['Pending' => 'bg-warning text-dark', 'Approved' => 'bg-success text-white', 'Cancelled' => 'bg-danger text-white'];
@endphp

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Dispatches',
            'breadcrumbs' => [
                'Projects' => route('government.projects.index'),
                $project->name => route('government.projects.show', $project->id),
                'Dispatches' => null,
            ],
            'back_url' => route('government.projects.show', $project->id),
        ])

        @include('partials.alert.index')

        <section class="section">
            <h5 class="text-primary fw-bold mb-1"><i class="bi bi-buildings me-1"></i> {{ $project->name }}</h5>
            <p class="text-muted small">Template: {{ optional($project->template)->name ?? '—' }}</p>

            @include('government.project._tabs', ['tab' => 'dispatches'])

            @if ($bySite->isEmpty())
                <div class="card border-0 shadow-sm"><div class="card-body text-center text-muted py-5">
                    <i class="bi bi-truck fs-1 d-block mb-2 opacity-50"></i>
                    No dispatches recorded on any site yet.
                </div></div>
            @else
                <div class="accordion" id="dispAcc">
                    @foreach ($bySite as $i => $group)
                        @php $site = $group['site']; $disps = $group['dispatches']; @endphp
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#disp{{ optional($site)->id }}">
                                    <i class="bi bi-geo-alt me-2 text-primary"></i>
                                    <strong>{{ optional($site)->name ?? 'Site' }}</strong>
                                    <span class="text-muted ms-2 small">{{ optional(optional($site)->district)->name }}
                                        @if (optional($site)->site_code) &middot; ID: {{ $site->site_code }} @endif</span>
                                    <span class="badge bg-primary ms-2">{{ $disps->count() }} dispatch{{ $disps->count() === 1 ? '' : 'es' }}</span>
                                </button>
                            </h2>
                            <div id="disp{{ optional($site)->id }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#dispAcc">
                                <div class="accordion-body p-0">
                                    <table class="table table-sm mb-0 align-middle">
                                        <thead class="bg-light"><tr><th>#</th><th>Date</th><th class="text-center">Items</th><th>Status</th><th>By</th><th width="80" class="text-end">PDF</th></tr></thead>
                                        <tbody>
                                            @foreach ($disps as $d)
                                                <tr>
                                                    <td class="fw-semibold">#{{ $d->dispatch_no }}</td>
                                                    <td class="small">{{ optional($d->dispatched_at)->format('d M Y') ?: '—' }}</td>
                                                    <td class="text-center">{{ $d->items->count() }}</td>
                                                    <td><span class="badge {{ $dispBadge[$d->status] ?? 'bg-secondary' }}">{{ $d->status }}</span></td>
                                                    <td class="small">{{ optional($d->creator) ? trim(($d->creator->first_name ?? '').' '.($d->creator->last_name ?? '')) : '—' }}</td>
                                                    <td class="text-end"><a href="{{ route('government.dispatches.pdf', $d->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-pdf"></i></a></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
@endsection
