@extends('layouts.main')
@section('title', 'Project BOMs')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'BOMs',
            'breadcrumbs' => [
                'Projects' => route('government.projects.index'),
                $project->name => route('government.projects.show', $project->id),
                'BOMs' => null,
            ],
            'back_url' => route('government.projects.show', $project->id),
        ])

        @include('partials.alert.index')

        <section class="section">
            <h5 class="text-primary fw-bold mb-1"><i class="bi bi-buildings me-1"></i> {{ $project->name }}</h5>
            <p class="text-muted small">Template: {{ optional($project->template)->name ?? '—' }}</p>

            @include('government.project._tabs', ['tab' => 'boms'])

            @if ($bySite->isEmpty())
                <div class="card border-0 shadow-sm"><div class="card-body text-center text-muted py-5">
                    <i class="bi bi-stack fs-1 d-block mb-2 opacity-50"></i>
                    No BOM has been created on any site yet.
                </div></div>
            @else
                <div class="accordion" id="bomAcc">
                    @foreach ($bySite as $i => $group)
                        @php $site = $group['site']; $sel = $group['selection']; $items = $sel ? $sel->items : collect(); @endphp
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#bom{{ optional($site)->id }}">
                                    <i class="bi bi-geo-alt me-2 text-primary"></i>
                                    <strong>{{ optional($site)->name ?? 'Site' }}</strong>
                                    <span class="text-muted ms-2 small">{{ optional(optional($site)->district)->name }}
                                        @if (optional($site)->site_code) &middot; ID: {{ $site->site_code }} @endif</span>
                                    <span class="badge bg-info ms-2">{{ $items->count() }} item{{ $items->count() === 1 ? '' : 's' }}</span>
                                    @if (optional($sel)->bomMaster)<span class="badge bg-light text-dark border ms-1">{{ $sel->bomMaster->name }}</span>@endif
                                </button>
                            </h2>
                            <div id="bom{{ optional($site)->id }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#bomAcc">
                                <div class="accordion-body p-0">
                                    @if ($items->isEmpty())
                                        <p class="text-muted small p-3 mb-0">No items.</p>
                                    @else
                                        <table class="table table-sm mb-0 align-middle">
                                            <thead class="bg-light"><tr><th width="5%">#</th><th>Item</th><th width="18%">From Kit</th><th width="12%" class="text-end">Qty</th><th>Remark</th></tr></thead>
                                            <tbody>
                                                @foreach ($items as $it)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $it->refLabel() }}</td>
                                                        <td class="small text-muted">{{ $it->source_path ?: '—' }}</td>
                                                        <td class="text-end">{{ rtrim(rtrim(number_format($it->qty, 2, '.', ''), '0'), '.') }}</td>
                                                        <td class="small">{{ $it->remark ?: '—' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                    @if (optional($sel)->notes)<div class="px-3 py-2 small text-muted border-top">Notes: {{ $sel->notes }}</div>@endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
@endsection
