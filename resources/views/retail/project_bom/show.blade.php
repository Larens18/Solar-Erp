@extends('layouts.main')
@php $eng = optional(optional($selection->task)->phase)->engagement; @endphp
@section('title', 'Project BOM — ' . (optional($eng)->name ?? '#' . $selection->id))

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Project BOM',
            'breadcrumbs' => [
                'Retail' => route('retail.dashboard'),
                'Project BOMs' => route('retail.project-boms.index'),
                (optional($eng)->name ?? ('#' . $selection->id)) => null,
            ],
            'back_url' => route('retail.project-boms.index'),
        ])

        <section class="section">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="small text-muted">Project</div>
                            <div class="fw-bold">{{ optional($eng)->name ?? '—' }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="small text-muted">BOM Task</div>
                            <div class="fw-bold">{{ optional(optional($selection->task)->taskMaster)->name ?? 'BOM Task' }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="small text-muted">From Template</div>
                            <div class="fw-bold">{{ optional($selection->bomMaster)->name ?? 'Built from scratch' }}</div>
                        </div>
                        <div class="col-md-2">
                            <div class="small text-muted">Lines</div>
                            <span class="badge bg-info-light text-info border border-info">{{ $selection->items->count() }}</span>
                        </div>
                        @if ($selection->notes)
                            <div class="col-12">
                                <div class="small text-muted">Notes</div>
                                <div>{{ $selection->notes }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold text-secondary"><i class="bi bi-list-ul me-1"></i> BOM Line Items</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th width="5%" class="text-center">#</th>
                                    <th>Item</th>
                                    <th>From Kit / Source</th>
                                    <th width="12%" class="text-end">Qty</th>
                                    <th>Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $n = 0; @endphp
                                @forelse ($groups as $groupKey => $lines)
                                    @php $first = $lines->first(); @endphp
                                    <tr class="{{ $groupKey === 'direct' ? 'table-light' : 'table-warning' }}">
                                        <td colspan="5" class="fw-bold small">
                                            @if ($groupKey === 'direct')
                                                <i class="bi bi-box me-1"></i> Direct Items
                                            @else
                                                <i class="bi bi-stack me-1"></i>
                                                Kit: {{ \Illuminate\Support\Str::before($first->source_path ?? 'Kit', '›') }}
                                                @if (str_contains((string) $first->source_path, '›'))
                                                    <span class="text-muted ms-2">({{ $first->source_path }})</span>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                    @foreach ($lines as $it)
                                        <tr>
                                            <td class="text-center text-muted small">{{ ++$n }}</td>
                                            <td>{{ $it->refLabel() }}</td>
                                            <td class="small text-muted">
                                                @if ($it->source_path)
                                                    <span class="badge bg-info-subtle text-info border border-info-subtle">
                                                        <i class="bi bi-diagram-3 me-1"></i>{{ $it->source_path }}
                                                    </span>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td class="text-end">{{ rtrim(rtrim(number_format($it->qty, 2), '0'), '.') }}</td>
                                            <td class="small text-muted">{{ $it->remark ?? '' }}</td>
                                        </tr>
                                    @endforeach
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">No line items.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
