@extends('layouts.main')
@section('title', 'BOM Details')

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'BOM Details',
            'breadcrumbs' => [
                'BOM Master' => route('retail.bom-master.index'),
                'Details' => null,
            ],
            'back_url' => route('retail.bom-master.index'),
        ])

        <section class="section">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="card-title mb-0 text-primary fw-bold">
                        <i class="bi bi-info-circle me-1"></i> {{ $bom->name }}
                    </h5>
                    @if ($bom->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </div>
                <div class="card-body p-4">
                    <table class="table table-sm table-borderless mb-0">
                        <tr><th width="25%">BOM Name</th><td>: {{ $bom->name }}</td></tr>
                        <tr><th>Description</th><td>: {{ $bom->description ?: '—' }}</td></tr>
                        <tr><th>Items Count</th><td>: {{ $bom->items->count() }}</td></tr>
                        <tr><th>Created By</th><td>: {{ $bom->creator->first_name ?? 'N/A' }} {{ $bom->creator->last_name ?? '' }}</td></tr>
                        <tr><th>Created At</th><td>: {{ $bom->created_at?->format('d M Y, h:i A') }}</td></tr>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold text-secondary">
                        <i class="bi bi-list-ul me-1"></i> Line Items
                    </h6>
                </div>
                <div class="card-body p-0">
                    @if ($bom->items->isEmpty())
                        <div class="text-center text-muted py-4">No line items.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width:50px;" class="text-center">#</th>
                                        <th style="width:80px;">Type</th>
                                        <th>Item / Kit</th>
                                        <th style="width:120px;" class="text-end">Qty</th>
                                        <th>Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bom->items as $i => $row)
                                        <tr>
                                            <td class="text-center">{{ $i + 1 }}</td>
                                            <td>
                                                @if ($row->ref_type === 'kit')
                                                    <span class="badge bg-warning-light text-warning border border-warning">Kit</span>
                                                @else
                                                    <span class="badge bg-primary-light text-primary border border-primary">Item</span>
                                                @endif
                                            </td>
                                            <td>{{ $row->refLabel() }}</td>
                                            <td class="text-end">{{ rtrim(rtrim(number_format($row->qty, 2, '.', ''), '0'), '.') }}</td>
                                            <td class="small text-muted">{{ $row->remark ?: '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </main>
@endsection
