@extends('layouts.main')

@section('title', 'Stock Adjustments')

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Stock Adjustments',
            'breadcrumbs' => [
                'Dashboard' => route('dashboard'),
                'Inventory' => null,
                'Adjustments' => null,
            ],
            'action_button' => [
                'url' => route('stock-adjustment.create'),
                'text' => 'New Adjustment',
                'icon' => 'bi-plus-circle',
            ],
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Adjustment Date</th>
                                        <th>Item Name</th>
                                        <th>Available Qty</th>
                                        <th>Type</th>
                                        <th>Qty</th>
                                        <th>Unit Name</th>
                                        <th>Remark</th>
                                        <th>Created By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $rowNum = 1; @endphp
                                    @forelse ($adjustments as $adjustment)
                                        @forelse ($adjustment->items as $item)
                                            <tr>
                                                <td>{{ $rowNum++ }}</td>
                                                <td>{{ $adjustment->adjustment_date?->format('d/m/Y h:i A') ?? 'N/A' }}</td>
                                                <td>{{ $item->item->name ?? 'N/A' }}</td>
                                                <td>{{ $item->item->itemStore->available_qty ?? 0 }}</td>
                                                <td>
                                                    @if ($item->adjustment_type === 'add')
                                                        <span class="badge bg-success">Add Stock (+)</span>
                                                    @else
                                                        <span class="badge bg-danger">Remove Stock (-)</span>
                                                    @endif
                                                </td>
                                                <td>{{ $item->qty }}</td>
                                                <td>{{ $item->item->unit->name ?? 'N/A' }}</td>
                                                <td>{{ $item->remark ?? 'N/A' }}</td>
                                                <td>{{ $adjustment->creator->name ?? 'N/A' }}</td>
                                            </tr>
                                        @empty
                                        @endforelse
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-4">
                                                No adjustments found. <a
                                                    href="{{ route('stock-adjustment.create') }}">Create one</a>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $adjustments->links() }}
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
