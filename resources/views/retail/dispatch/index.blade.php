@extends('layouts.main')
@section('title', 'Dispatches')

@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>Dispatches</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('retail.dashboard') }}">Retail</a></li>
                    <li class="breadcrumb-item active">Dispatches</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4 pt-3 flex-wrap gap-2">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-truck me-2 text-primary"></i> Dispatch Index
                        </h5>
                        <form method="GET" class="d-flex align-items-center gap-2">
                            <select name="engagement" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">All Projects</option>
                                @foreach ($engagements as $e)
                                    <option value="{{ $e->id }}"
                                        {{ (int) $engagementId === $e->id ? 'selected' : '' }}>
                                        {{ $e->name }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($engagementId)
                                <a href="{{ route('retail.dispatches.index') }}"
                                    class="btn btn-sm btn-outline-secondary">Clear</a>
                            @endif
                        </form>
                    </div>

                    @include('partials.alert.index')

                    <div class="table-responsive">
                        <table class="table table-hover align-middle w-100">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center" width="6%">S.No</th>
                                    <th width="10%">Dispatch #</th>
                                    <th>Project</th>
                                    <th>Dispatch Task</th>
                                    <th class="text-center" width="10%">Items</th>
                                    <th class="text-center" width="13%">Dispatched On</th>
                                    <th class="text-center" width="10%">Status</th>
                                    <th class="text-center" width="8%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($dispatches as $d)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td><span
                                                class="badge bg-primary-light text-primary border border-primary">#{{ $d->dispatch_no }}</span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ optional($d->engagement)->name ?? '—' }}</div>
                                            <div class="small text-muted">
                                                {{ optional(optional($d->engagement)->contact)->full_name ?? '' }}</div>
                                        </td>
                                        <td class="small">{{ optional(optional($d->task)->taskMaster)->name ?? '—' }}</td>
                                        <td class="text-center">
                                            <span
                                                class="badge bg-info-light text-info border border-info">{{ $d->items_count }}</span>
                                        </td>
                                        <td class="text-center">{{ optional($d->dispatched_at)->format('d M Y') ?? '—' }}
                                        </td>
                                        <td class="text-center">
                                            @if ($d->status === 'Approved')
                                                <span
                                                    class="badge rounded-pill bg-success-light text-success border border-success px-3">Approved</span>
                                            @elseif ($d->status === 'Pending')
                                                <span
                                                    class="badge rounded-pill bg-warning-light text-warning border border-warning px-3">Pending</span>
                                            @else
                                                <span
                                                    class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">{{ $d->status }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center text-nowrap">
                                            @can('Retail-Dispatch-View')
                                                <a class="btn btn-sm btn-outline-info"
                                                    href="{{ route('retail.dispatches.show', $d->id) }}">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            @endcan
                                            @can('Retail-Dispatch-PDF')
                                                <a class="btn btn-sm btn-outline-secondary" target="_blank"
                                                    href="{{ route('retail.dispatches.pdf', $d->id) }}">
                                                    <i class="bi bi-file-earmark-pdf"></i>
                                                </a>
                                            @endcan
                                            @if ($d->status === 'Pending')
                                                @can('Retail-Dispatch-Approve')
                                                    <button type="button" class="btn btn-sm btn-success disp-approve-idx"
                                                        data-id="{{ $d->id }}" data-no="{{ $d->dispatch_no }}">
                                                        <i class="bi bi-check2-circle"></i> Approve
                                                    </button>
                                                @endcan
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">No dispatches recorded yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        $(document).on('click', '.disp-approve-idx', function() {
            const id = $(this).data('id');
            const no = $(this).data('no');
            Swal.fire({
                title: 'Approve Dispatch #' + no + '?',
                text: 'Stock will be checked and inventory deducted.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                confirmButtonText: 'Yes, approve'
            }).then(function(r) {
                if (!r.isConfirmed) return;
                $.ajax({
                    url: '{{ url('retail/dispatches') }}/' + id + '/approve',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'json',
                }).done(function(resp) {
                    Swal.fire({
                            title: 'Approved',
                            text: resp.message,
                            icon: 'success'
                        })
                        .then(() => window.location.reload());
                }).fail(function(xhr) {
                    const j = xhr.responseJSON || {};
                    if (j.shortages && j.shortages.length) {
                        let rows = j.shortages.map(s =>
                            `<tr><td>${s.item}</td><td class="text-end">${s.required}</td>
                             <td class="text-end text-danger">${s.available}</td></tr>`).join('');
                        Swal.fire({
                            title: 'Insufficient Stock',
                            icon: 'error',
                            html: `<p>Not enough stock to approve:</p>
                            <table class="table table-sm table-bordered"><thead>
                            <tr><th>Item</th><th>Required</th><th>Available</th></tr></thead>
                            <tbody>${rows}</tbody></table>`,
                        });
                    } else {
                        Swal.fire({
                            title: 'Could not approve',
                            text: j.message || 'Error',
                            icon: 'error'
                        });
                    }
                });
            });
        });
    </script>
@endpush
