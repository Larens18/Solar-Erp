@extends('layouts.main')

@section('title', 'Stock Adjustment #' . $adjustment->id)

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Stock Adjustment #' . $adjustment->id,
            'breadcrumbs' => [
                'Dashboard' => route('dashboard'),
                'Adjustments' => route('stock-adjustment.index'),
                'Detail' => null,
            ],
            'back_url' => route('stock-adjustment.index'),
        ])

        <section class="section">
            <div class="row">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title text-muted">Adjustment Date</h6>
                            <p class="h5 mb-0">{{ $adjustment->adjustment_date?->format('d-M-Y') ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title text-muted">Created By</h6>
                            <p class="h6 mb-0">{{ $adjustment->creator->name ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title text-muted">Total Items</h6>
                            <p class="h5 mb-0">
                                <span class="badge bg-primary">{{ $adjustment->items->count() }}</span>
                            </p>
                        </div>
                    </div>

                    @if ($adjustment->remarks)
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title text-muted">Remarks</h6>
                                <p class="small">{{ $adjustment->remarks }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0" style="color: #012970;">
                                <i class="bi bi-box-seam me-2 text-primary"></i>Adjustment Items
                            </h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Item Name</th>
                                        <th style="width: 100px;">Qty</th>
                                        <th style="width: 100px;">Type</th>
                                        <th>Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($adjustment->items as $item)
                                        <tr>
                                            <td>
                                                <strong>{{ $item->item->name ?? 'N/A' }}</strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">{{ $item->qty }}</span>
                                            </td>
                                            <td>
                                                @if ($item->adjustment_type === 'add')
                                                    <span class="badge bg-success">Add Stock (+)</span>
                                                @else
                                                    <span class="badge bg-danger">Remove Stock (-)</span>
                                                @endif
                                            </td>
                                            <td>
                                                <small>{{ $item->remark ?? '-' }}</small>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">No items added</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="card-footer d-flex justify-content-end gap-2">
                            <a href="{{ route('stock-adjustment.index') }}" class="btn btn-secondary btn-sm">
                                <i class="bi bi-arrow-left me-1"></i>Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
