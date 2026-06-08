@extends('layouts.main')

@section('title', 'Dispatch View')

@section('content')

    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Dispatch #' . $dispatch->dispatch_no,
            'breadcrumbs' => [
                'Dispatch' => route('dispatch.index'),
                'View' => null,
            ],
            'back_url' => route('dispatch.index'),
            'edit_url' => null,
        ])

        @include('partials.alert.index')

        {{-- PAGE HEADER --}}
        <div class="pagetitle mb-3">
            <div class="d-flex justify-content-between align-items-center">

                <div>



                </div>

                <div>

                </div>

            </div>
        </div>


        <section class="section">

            <div class="row">

                {{-- LEFT SIDE --}}
                <div class="col-lg-9">

                    {{-- DISPATCH INFO --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-4">

                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-start mb-4">

                                <div>
                                    <h4 class="fw-bold text-primary mb-1">
                                        {{ $dispatch->vehicle_number }}
                                    </h4>

                                    <span class="badge bg-success px-3 py-2">
                                        Completed
                                    </span>
                                </div>

                                <div class="text-end">
                                    <small class="text-muted">
                                        Dispatch Date
                                    </small>

                                    <h6 class="fw-bold mb-0">
                                        {{ date('d M, Y', strtotime($dispatch->dispatch_date)) }}
                                    </h6>
                                </div>

                            </div>


                            <div class="row g-4">

                                <div class="col-md-3">
                                    <small class="text-muted d-block">
                                        Vehicle Number
                                    </small>

                                    <strong>
                                        {{ $dispatch->vehicle_number }}
                                    </strong>
                                </div>

                                <div class="col-md-3">
                                    <small class="text-muted d-block">
                                        Driver Name
                                    </small>

                                    <strong>
                                        {{ $dispatch->driver_name ?? '-' }}
                                    </strong>
                                </div>

                                <div class="col-md-3">
                                    <small class="text-muted d-block">
                                        Driver Phone
                                    </small>

                                    <strong>
                                        {{ $dispatch->driver_phone ?? '-' }}
                                    </strong>
                                </div>

                                <div class="col-md-3">
                                    <small class="text-muted d-block">
                                        LR Number
                                    </small>

                                    <strong>
                                        {{ $dispatch->lr_docket_number ?? '-' }}
                                    </strong>
                                </div>

                                <div class="col-md-3">
                                    <small class="text-muted d-block">
                                        Expected Delivery
                                    </small>

                                    <strong>
                                        {{ $dispatch->expected_delivery_date ? date('d M, Y', strtotime($dispatch->expected_delivery_date)) : '-' }}
                                    </strong>
                                </div>

                                <div class="col-md-3">
                                    <small class="text-muted d-block">
                                        Dispatched By
                                    </small>

                                    <strong>
                                        {{ $dispatch->dispatchedBy->display_name ?? '-' }}
                                    </strong>
                                </div>

                                <div class="col-md-3">
                                    <small class="text-muted d-block">
                                        Created By
                                    </small>

                                    <strong>
                                        {{ $dispatch->user->display_name ?? '-' }}
                                    </strong>
                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- ITEM DETAILS --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-4">

                        <div class="card-header bg-white border-0 pt-4">

                            <div class="d-flex justify-content-between align-items-center">

                                <h5 class="fw-bold mb-0">
                                    <i class="bi bi-box-seam text-primary me-2"></i>
                                    Dispatch Items
                                </h5>

                                <span class="badge bg-primary px-3 py-2">
                                    Items / Kits
                                </span>

                            </div>

                        </div>

                        <div class="card-body">

                            <div class="table-responsive">

                                <table class="table align-middle">

                                    <thead class="table-light">

                                        <tr>
                                            <th>#</th>
                                            <th>Item</th>
                                            <th>Kit</th>
                                            <th>BOM Qty</th>
                                            <th>Dispatch Qty</th>
                                            <th>Remark</th>
                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach ($dispatch->items as $key => $item)
                                            <tr>

                                                <td>
                                                    {{ $loop->iteration }}
                                                </td>

                                                <td>

                                                    <div class="fw-bold">
                                                        {{ $item->item_name }}
                                                    </div>

                                                </td>

                                                <td>

                                                    @if ($item->kit_id)
                                                        <span class="badge bg-info">
                                                            {{ $item->kit->name ?? 'Kit' }}
                                                        </span>
                                                    @else
                                                        —
                                                    @endif

                                                </td>

                                                <td>
                                                    {{ $item->bom_qty }}
                                                </td>

                                                <td>

                                                    <span class="fw-bold text-primary">
                                                        {{ $item->dispatch_qty }}
                                                    </span>

                                                </td>

                                                <td>
                                                    {{ $item->remark ?? 'N/A' }}
                                                </td>

                                            </tr>
                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>



                    {{-- REMARKS --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-4">

                        <div class="card-header bg-white border-0">

                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-chat-left-text text-primary me-2"></i>
                                Remarks
                            </h5>

                        </div>

                        <div class="card-body">

                            @if ($dispatch->remarks)
                                {{ $dispatch->remarks }}
                            @else
                                <span class="text-muted">
                                    No remarks available.
                                </span>
                            @endif

                        </div>

                    </div>


                    {{-- ATTACHMENTS --}}
                    <div class="card border-0 shadow-sm rounded-4">

                        <div class="card-header bg-white border-0">

                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-paperclip text-primary me-2"></i>
                                Attachments
                            </h5>
                            @if (isset($dispatch->attachments) && $dispatch->attachments->count())
                                <div class="d-flex flex-column gap-3">
                                    @foreach ($dispatch->attachments as $attachment)
                                        <div
                                            class="d-flex align-items-center p-3 border rounded-3 hover-bg-light shadow-sm transition-all bg-white">
                                            <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle me-3">
                                                <i class="bi bi-file-earmark-pdf fs-4"></i>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <a href="{{ asset($attachment->file_path ?? '') }}" target="_blank"
                                                    class="text-dark small fw-bold text-decoration-none text-truncate d-block"
                                                    title="{{ $attachment->real_file_name ?? '' }}">
                                                    {{ $attachment->real_file_name ?? '' }}
                                                </a>
                                                <div class="text-muted x-small mt-1"
                                                    style="white-space: normal; word-break: break-word;"
                                                    title="{{ $attachment->remark ?? '' }}">
                                                    {{ $attachment->remark ?? 'No description' }}</div>
                                            </div>
                                            <a href="{{ asset($attachment->file_path ?? '') }}" target="_blank"
                                                class="btn btn-sm btn-light border btn-icon rounded-circle ms-2 flex-shrink-0"
                                                title="View">
                                                <i class="bi bi-eye text-primary"></i>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div
                                    class="text-center py-4 border rounded-3 bg-light text-muted h-100 d-flex flex-column justify-content-center">
                                    <i class="bi bi-folder-x fs-1 d-block mb-2 opacity-50"></i>
                                    <span class="small">No attachments available</span>
                                </div>
                            @endif
                        </div>

                        {{-- <div class="card-body text-center py-5">

                            <i class="bi bi-folder2-open display-5 text-muted"></i>

                            <p class="text-muted mt-3 mb-0">
                                No attachments available
                            </p>

                        </div> --}}

                    </div>

                </div>



                {{-- RIGHT SIDE SUMMARY --}}
                <div class="col-lg-3">

                    <div class="card border-0 shadow rounded-4 overflow-hidden">

                        <div class="card-header text-white border-0"
                            style="background: linear-gradient(135deg,#4e73df,#224abe);">

                            <h5 class="mb-0 fw-bold">
                                DISPATCH SUMMARY
                            </h5>

                        </div>

                        <div class="card-body">

                            <div class="d-flex justify-content-between mb-3">
                                <span>Total Items</span>

                                <strong>
                                    {{ $dispatch->items->count() }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span>Total Qty</span>

                                <strong>
                                    {{ $dispatch->items->sum('dispatch_qty') }}
                                </strong>
                            </div>

                            <hr>

                            {{-- <div class="d-flex justify-content-between mb-3">
                                <span>Status</span>

                                <span class="badge bg-success">
                                    Completed
                                </span>
                            </div> --}}

                            <div class="d-flex justify-content-between">
                                <span>Dispatch Date</span>

                                <strong>
                                    {{ date('d M, Y', strtotime($dispatch->dispatch_date)) }}
                                </strong>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>

@endsection
