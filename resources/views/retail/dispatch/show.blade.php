@extends('layouts.main')
@section('title', 'Dispatch #' . $dispatch->dispatch_no)

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Dispatch #' . $dispatch->dispatch_no,
            'breadcrumbs' => [
                'Retail' => route('retail.dashboard'),
                'Dispatches' => route('retail.dispatches.index'),
                'Dispatch #' . $dispatch->dispatch_no => null,
            ],
            'back_url' => route('retail.dispatches.index'),
        ])

        <section class="section">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="small text-muted">Project</div>
                            <div class="fw-bold">{{ optional($dispatch->engagement)->name ?? '—' }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="small text-muted">Dispatch Task</div>
                            <div class="fw-bold">{{ optional(optional($dispatch->task)->taskMaster)->name ?? '—' }}</div>
                        </div>
                        <div class="col-md-2">
                            <div class="small text-muted">Dispatched On</div>
                            <div class="fw-bold">{{ optional($dispatch->dispatched_at)->format('d M Y') ?? '—' }}</div>
                        </div>
                        <div class="col-md-2">
                            <div class="small text-muted">Status</div>
                            @if ($dispatch->status === 'Approved')
                                <span class="badge bg-success-light text-success border border-success">Approved</span>
                            @elseif ($dispatch->status === 'Pending')
                                <span class="badge bg-warning-light text-warning border border-warning">Pending</span>
                            @else
                                <span class="badge bg-danger-light text-danger border border-danger">{{ $dispatch->status }}</span>
                            @endif
                        </div>
                        <div class="col-md-2">
                            <div class="small text-muted">Recorded By</div>
                            <div class="fw-bold">
                                {{ optional($dispatch->creator)->first_name ?? '' }} {{ optional($dispatch->creator)->last_name ?? '' }}
                            </div>
                        </div>
                        @if ($dispatch->approved_at)
                            <div class="col-md-3">
                                <div class="small text-muted">Approved By</div>
                                <div class="fw-bold">
                                    {{ optional($dispatch->approver)->first_name ?? '' }} {{ optional($dispatch->approver)->last_name ?? '' }}
                                    <span class="text-muted">· {{ $dispatch->approved_at->format('d M Y') }}</span>
                                </div>
                            </div>
                        @endif
                        <div class="col-12">
                            <a href="{{ route('retail.dispatches.pdf', $dispatch->id) }}" target="_blank"
                                class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-file-earmark-pdf"></i> Download PDF (items merged)
                            </a>
                        </div>
                        @if ($dispatch->notes)
                            <div class="col-12">
                                <div class="small text-muted">Notes</div>
                                <div>{{ $dispatch->notes }}</div>
                            </div>
                        @endif
                        @if (!empty($schema) && !empty($dispatch->data))
                            <div class="col-12">
                                <div class="small text-muted mb-1">Dispatch Details</div>
                                <div class="row g-2">
                                    @foreach ($schema as $f)
                                        @php $k = $f['key'] ?? null; @endphp
                                        @if ($k && isset($dispatch->data[$k]) && $dispatch->data[$k] !== '' && $dispatch->data[$k] !== null)
                                            <div class="col-md-4">
                                                <div class="small text-muted">{{ $f['label'] ?? $k }}</div>
                                                <div>{{ is_array($dispatch->data[$k]) ? implode(', ', $dispatch->data[$k]) : $dispatch->data[$k] }}</div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold text-secondary"><i class="bi bi-box-seam me-1"></i> Dispatched Items</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th width="5%" class="text-center">#</th>
                                    <th>Item</th>
                                    <th>From Kit</th>
                                    <th width="12%" class="text-end">Qty</th>
                                    <th>Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dispatch->items as $it)
                                    <tr>
                                        <td class="text-center text-muted small">{{ $loop->iteration }}</td>
                                        <td>{{ $it->refLabel() }}</td>
                                        <td class="small text-muted">{{ $it->source_path ?? '—' }}</td>
                                        <td class="text-end">{{ rtrim(rtrim(number_format($it->qty, 2), '0'), '.') }}</td>
                                        <td class="small text-muted">{{ $it->remark ?? '' }}</td>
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
