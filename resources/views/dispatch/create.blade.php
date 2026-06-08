@extends('layouts.main')
@section('title', 'Dispatch Create')
@section('content')
    <main id="main" class="main">



        @include('partials.card_header', [
            'title' => 'Add New Dispatch',
            'breadcrumbs' => [
                'Dispatch' => route('dispatch.index'),
                'Add' => null,
            ],
            'back_url' => route('dispatch.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('dispatch.store') }}" method="POST" enctype="multipart/form-data"
                novalidate>
                @csrf
                <div class="row">
                    @include('dispatch.card')
                    <div class="col-lg-12">
                        <div class="card">

                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0" style="color: #012970;"><i
                                        class="bi bi-tags-fill me-2 text-primary"></i>Dispatch Details</h5>

                            </div>



                            <div class="card-body pt-4">
                                @include('dispatch.form')
                            </div>

                            {{-- <h5 class="pb-2 mt-3 mb-4 border-bottom fw-bold" style="margin-left:15px;">
                                Item Details
                            </h5>
                            <div class="">
                                <button type="button" class="btn btn-success btn-sm text-align">
                                    <i class="bi bi-plus-circle"></i> Add Item
                                </button>
                            </div> --}}
                            <input type="hidden" name="bom_id" value="{{ $dom_details->id }}">
                            <input type="hidden" name="sale_order_id" value="{{ $dom_details->sales_order_id }}">

                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0" style="color: #012970;">
                                    <i class="bi bi-box-seam me-2 text-primary fs-5"></i>Item Details
                                </h5>
                                {{-- <div class="text-end">
                                    <button type="button" class="px-5 btn btn-success" id="add-row">
                                        Add New Row
                                    </button>
                                </div> --}}
                            </div>
                            <div class="col-12 text-center mt-4 mb-3">

                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Item</th>
                                                <th>From Kit</th>
                                                <th>BOM Qty</th>
                                                <th>Dispatched</th>
                                                <th>Pending</th>

                                                {{-- ADD THIS --}}
                                                <th>Stock Qty</th>

                                                <th>Dispatch Now</th>
                                                <th>Remark</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @php $sr = 1; @endphp

                                            @foreach ($groupedItems as $groupKey => $items)
                                                {{-- KIT HEADER --}}
                                                @if ($groupKey != 'direct_items')
                                                    @php
                                                        $kitName = $items->first()->kit_name;
                                                        $kitId = $items->first()->kit_id;
                                                    @endphp

                                                    <tr class="table-warning kit-header">

                                                        <td width="40">

                                                            <input type="checkbox" class="form-check-input kit-checkbox"
                                                                data-kit="{{ $kitId }}">

                                                        </td>

                                                        <td colspan="8">

                                                            <strong>
                                                                <i class="bi bi-box-seam-fill me-1"></i>

                                                                Kit : {{ $kitName }}
                                                            </strong>

                                                            <small class="text-muted ms-3">
                                                                Check the kit to dispatch all its pending items
                                                            </small>

                                                        </td>

                                                    </tr>
                                                @else
                                                    {{-- DIRECT ITEMS HEADER --}}
                                                    <tr class="table-secondary">

                                                        <td width="40">

                                                            <input type="checkbox" class="form-check-input direct-checkbox">

                                                        </td>

                                                        <td colspan="8">

                                                            <strong>
                                                                <i class="bi bi-box me-1"></i>
                                                                Direct Items
                                                            </strong>

                                                        </td>

                                                    </tr>
                                                @endif



                                                {{-- ITEMS --}}
                                                @foreach ($items as $index => $item)
                                                    @php

                                                        $pending = $item->qty - $item->dispatched_qty;

                                                        $stockQty = $itemStocks[$item->item_id]->available_qty ?? 0;

                                                        // FINAL ALLOWED QTY
                                                        $allowedQty = min($pending, $stockQty);

                                                    @endphp

                                                    <tr>

                                                        <td>{{ $sr++ }}</td>

                                                        <td>{{ $item->item_name }}
                                                            <input type="hidden"
                                                                name="items[{{ $groupKey }}][{{ $index }}][item_name]"
                                                                value="{{ $item->item_name }}">

                                                            <input type="hidden"
                                                                name="items[{{ $groupKey }}][{{ $index }}][bom_item_id]"
                                                                value="{{ $item->id }}">

                                                            <input type="hidden"
                                                                name="items[{{ $groupKey }}][{{ $index }}][item_id]"
                                                                value="{{ $item->item_id }}">

                                                            <input type="hidden"
                                                                name="items[{{ $groupKey }}][{{ $index }}][kit_id]"
                                                                value="{{ $item->kit_id ?? 0 }}">
                                                        </td>

                                                        <td>

                                                            @if ($item->kit_id)
                                                                <span class="badge bg-info">
                                                                    {{ $item->kit_name }}
                                                                </span>
                                                            @else
                                                                —
                                                            @endif

                                                        </td>

                                                        <td>{{ $item->qty }}</td>

                                                        <td>

                                                            <span class="text-primary fw-bold">
                                                                {{ $item->dispatched_qty }}
                                                            </span>

                                                        </td>

                                                        <td>

                                                            <span class="text-danger fw-bold">
                                                                {{ $pending }}
                                                            </span>

                                                        </td>

                                                        {{-- STOCK --}}
                                                        <td>

                                                            <span class="badge bg-success">
                                                                {{ $stockQty }}
                                                            </span>

                                                        </td>


                                                        {{-- DISPATCH --}}
                                                        <td width="180">
                                                            <input type="text"
                                                                name="items[{{ $groupKey }}][{{ $index }}][dispatch_qty]"
                                                                class="form-control dispatch-qty" value="0"
                                                                min="0" max="{{ $allowedQty }}"
                                                                data-pending="{{ $pending }}"
                                                                data-stock="{{ $stockQty }}"
                                                                data-kit="{{ $item->kit_id }}"
                                                                {{ $pending <= 0 ? 'disabled' : '' }}
                                                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)">
                                                            @if ($pending > 0)
                                                                <small class="text-danger d-none qty-error">
                                                                    Qty exceeds Pending / Stock Qty
                                                                </small>
                                                            @else
                                                                <span class="badge bg-success">
                                                                    Completed
                                                                </span>
                                                            @endif


                                                        </td>


                                                        {{-- REMARK --}}
                                                        <td>

                                                            <input type="text"
                                                                name="items[{{ $groupKey }}][{{ $index }}][remark]"
                                                                class="form-control" placeholder="optional">

                                                        </td>

                                                    </tr>
                                                @endforeach
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>

                            </div>



                        </div>
                    </div>
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                            <h5 class="mb-0" style="color: #012970;">
                                <i class="bi bi-file-earmark me-2 text-primary fs-5"></i>Attachment
                            </h5>
                        </div>
                        <div class="card-body p-4">

                            <div id="attachmentContainer">

                                <!-- HEADER -->
                                <div class="mb-2 row">
                                    <div class="col-md-6"><b>Document</b></div>
                                    <div class="col-md-5"><b>Remark</b></div>
                                    <div class="col-md-1"><b>Actions</b></div>
                                </div>

                                <!-- DEFAULT EMPTY ROW -->
                                <div id="attachment-wrapper">

                                    <div class="mb-2 row g-2 attachment-row">

                                        <div class="col-md-6">
                                            <input type="file" name="attachments[0][file]" class="form-control">
                                        </div>

                                        <div class="col-md-5">
                                            <textarea name="attachments[0][remark]" class="form-control" rows="1" style="height: 38px; resize: vertical;"
                                                placeholder="Remark"></textarea>
                                        </div>

                                        <div class="gap-2 col-md-1 d-flex">
                                            <button type="button" class="btn btn-success addAttachment">+</button>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>
                    <div class="card shadow-sm border-0 mb-4">

                        <div class="card-body p-4">

                            <div class="col-12 text-center mt-4 mb-3">

                                <a href="{{ route('dispatch.index') }}"
                                    class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">
                                    Cancel
                                </a>

                                <button type="submit" id="saveBtn"
                                    class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                    SAVE
                                </button>

                            </div>

                        </div>
                    </div>
            </form>
        </section>
    </main>
    @include('dispatch.js')

@endsection
