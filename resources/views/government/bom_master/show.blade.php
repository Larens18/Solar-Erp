@extends('layouts.main')
@section('title', 'Govt BOM')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'BOM Master',
            'breadcrumbs' => ['BOM Master' => route('government.bom-master.index'), 'Details' => null],
            'back_url' => route('government.bom-master.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0 text-primary fw-bold"><i class="bi bi-stack me-1"></i> {{ $bom->name }}</h5>
                        @if ($bom->description)<small class="text-muted">{{ $bom->description }}</small>@endif
                    </div>
                    <span class="badge px-3 py-2 {{ $bom->status === 'Active' ? 'bg-success' : 'bg-secondary' }}">{{ $bom->status }}</span>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle">
                            <thead class="bg-light">
                                <tr><th width="5%">#</th><th>Item</th><th width="18%">From Kit</th><th width="12%" class="text-end">Qty</th><th>Remark</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($bom->items as $i)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $i->refLabel() }}</td>
                                        <td class="small text-muted">{{ $i->source_path ?: '—' }}</td>
                                        <td class="text-end">{{ rtrim(rtrim(number_format($i->qty, 2, '.', ''), '0'), '.') }}</td>
                                        <td>{{ $i->remark ?: '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-3">No items.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
