@extends('layouts.main')
@section('title', 'BOM Details')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'BOM - ' . $bom->bom_number,
            'breadcrumbs' => [
                'BOM' => route('dealer.bom.index'),
                'Details' => null,
            ],
            'back_url' => route('dealer.bom.index'),
        ])

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="bi bi-boxes me-2"></i>BOM Information
                    </h5>
                    <span class="badge bg-info px-3 py-2 fs-6">{{ $bom->bom_number }}</span>
                </div>

                <div class="card-body p-4">
                    {{-- BOM HEADER INFO --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="fw-bold text-muted mb-1">Sales Order</label>
                            <div class="form-control bg-light">{{ $bom->salesOrder->sales_order_number ?? 'N/A' }}</div>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold text-muted mb-1">Dealer</label>
                            <div class="form-control bg-light">{{ $bom->salesOrder->dealer->name ?? 'N/A' }}</div>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold text-muted mb-1">Created By</label>
                            <div class="form-control bg-light">{{ $bom->creator->first_name ?? 'Admin' }}</div>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold text-muted mb-1">Created Date</label>
                            <div class="form-control bg-light">{{ $bom->created_at ? $bom->created_at->format('d-M-Y H:i') : 'N/A' }}</div>
                        </div>
                    </div>

                    {{-- ITEMS TABLE --}}
                    <h6 class="fw-bold border-bottom pb-2 mb-3">BOM Items</h6>

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 3%;">#</th>
                                    <th style="width: 25%;">Item / Kit Name</th>
                                    <th style="width: 12%;">HSN Code</th>
                                    <th style="width: 8%;">Type</th>
                                    <th style="width: 10%;">Quantity</th>
                                    <th style="width: 30%;">Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bom->items as $key => $item)
                                    @php
                                        // Get HSN from ItemMaster or KitMaster
                                        $hsn = '';
                                        if ($item->item_type === 'item') {
                                            $itemMaster = \App\Models\ItemMaster::find($item->item_id);
                                            $hsn = $itemMaster?->hsn_code ?? 'N/A';
                                        } else {
                                            $kitMaster = \App\Models\KitMaster::find($item->item_id);
                                            $hsn = $kitMaster?->hsn_code ?? 'N/A';
                                        }
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ $key + 1 }}</td>
                                        <td>
                                            <strong>{{ $item->item_name }}</strong>
                                            <br><small class="text-muted">ID: {{ $item->item_id }}</small>
                                        </td>
                                        <td class="text-center">
                                            <code>{{ $hsn }}</code>
                                        </td>
                                        <td class="text-center"><span class="badge bg-info">{{ ucfirst($item->item_type) }}</span></td>
                                        <td class="text-center fw-bold">{{ $item->qty }}</td>
                                        <td>{{ $item->remark ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No items in this BOM</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- NOTES --}}
                    @if($bom->notes)
                        <div class="mt-4">
                            <label class="fw-bold text-muted mb-1">Notes</label>
                            <div class="form-control bg-light" style="min-height: 60px; resize: none;">{{ $bom->notes }}</div>
                        </div>
                    @endif

                    {{-- BUTTONS --}}
                    <div class="text-center mt-5">
                        <a href="{{ route('dealer.bom.index') }}" class="btn btn-outline-dark px-5 py-2 fw-bold me-2">
                            Back
                        </a>
                        @can('Dealer-BOM-Edit')
                        <a href="{{ route('dealer.bom.edit', $bom->id) }}" class="btn btn-primary px-5 py-2 fw-bold shadow">
                            <i class="bi bi-pencil me-1"></i> Edit BOM
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
