@extends('layouts.main')

@section('title', 'Stock Transactions')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Stock Transaction History',
            'breadcrumbs' => [
                'Dashboard' => route('dashboard'),
                'Inventory' => null,
                'Transactions' => null,
            ],
            'back_url' => route('stock-adjustment.create'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-3" style="color: #012970;">
                                <i class="bi bi-funnel me-2"></i>Filters
                            </h5>

                            <form method="GET" action="{{ route('stock-adjustment.transactions') }}" class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Item Name</label>
                                    <select name="item_id" id="itemFilter" class="form-select">
                                        <option value="">-- All Items --</option>
                                        @foreach ($items as $item)
                                            <option value="{{ $item->id }}" {{ request('item_id') == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Transaction Type</label>
                                    <select name="transaction_type" class="form-select">
                                        <option value="">-- All Types --</option>
                                        @foreach ($transactionTypes as $type)
                                            <option value="{{ $type }}" {{ request('transaction_type') == $type ? 'selected' : '' }}>
                                                {{ $type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-search me-1"></i>Search
                                    </button>
                                    <a href="{{ route('stock-adjustment.transactions') }}" class="btn btn-secondary">
                                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0" style="color: #012970;">
                                <i class="bi bi-list-ul me-2 text-primary"></i>Transactions
                            </h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Transaction No</th>
                                        <th>Date</th>
                                        <th>Item Name</th>
                                        <th>Transaction Type</th>
                                        <th>Qty</th>
                                        <th>Before Stock</th>
                                        <th>After Stock</th>
                                        <th>Created By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $rowNum = 1; @endphp
                                    @forelse ($transactions as $transaction)
                                        <tr>
                                            <td>{{ $rowNum++ }}</td>
                                            <td><strong>{{ $transaction->transaction_no }}</strong></td>
                                            <td>{{ $transaction->transaction_date?->format('d-M-Y') ?? 'N/A' }}</td>
                                            <td>{{ $transaction->item_name }}</td>
                                            <td>
                                                @if (strpos($transaction->transaction_type, 'In') !== false)
                                                    <span class="badge bg-success">{{ $transaction->transaction_type }}</span>
                                                @elseif (strpos($transaction->transaction_type, 'Out') !== false)
                                                    <span class="badge bg-danger">{{ $transaction->transaction_type }}</span>
                                                @else
                                                    <span class="badge bg-info">{{ $transaction->transaction_type }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $transaction->qty }}</td>
                                            <td><span class="badge bg-light text-dark">{{ $transaction->before_stock }}</span></td>
                                            <td><span class="badge bg-light text-dark">{{ $transaction->after_stock }}</span></td>
                                            <td>{{ $transaction->createdBy->name ?? 'N/A' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-4">
                                                No transactions found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $transactions->links() }}
                    </div>
                </div>
            </div>
        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#itemFilter').select2({
                width: '100%',
                placeholder: 'Search item...',
                allowClear: true
            });
        });
    </script>
@endsection
