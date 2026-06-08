@extends('layouts.main')

@section('title', 'View Inward')

@section('content')
<style>

    body {
        background: #f4f7fc;
    }

    .erp-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
    }

    .erp-card-header {
        background: linear-gradient(135deg, #0d6efd, #0056d2);
        color: white;
        padding: 18px 25px;
    }

    .erp-card-header-success {
        background: linear-gradient(135deg, #198754, #0f5132);
        color: white;
        padding: 18px 25px;
    }

    .info-box {
        background: #f8faff;
        border-radius: 14px;
        padding: 18px;
        height: 100%;
        border: 1px solid #edf2ff;
        transition: .3s;
    }

    .info-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 18px rgba(0,0,0,0.08);
    }

    .info-label {
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 700;
        color: #6c757d;
        letter-spacing: .7px;
    }

    .info-value {
        font-size: 16px;
        font-weight: 700;
        color: #212529;
        margin-top: 6px;
    }

    .summary-card {
        border-radius: 18px;
        overflow: hidden;
        border: none;
        color: white;
        transition: .3s;
    }

    .summary-card:hover {
        transform: translateY(-5px);
    }

    .gradient-blue {
        background: linear-gradient(135deg,#4e73df,#224abe);
    }

    .gradient-green {
        background: linear-gradient(135deg,#1cc88a,#13855c);
    }

    .gradient-orange {
        background: linear-gradient(135deg,#f6c23e,#dda20a);
    }

    .summary-icon {
        font-size: 45px;
        opacity: .25;
    }

    .table-modern thead th {
        background: #f8f9fc;
        border: none;
        padding: 16px;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: #495057;
    }

    .table-modern tbody td {
        padding: 16px;
        vertical-align: middle;
        border-color: #edf2f9;
    }

    .table-modern tbody tr {
        transition: .2s;
    }

    .table-modern tbody tr:hover {
        background: #f5f9ff;
    }

    .item-title {
        font-weight: 700;
        color: #0d6efd;
        font-size: 15px;
    }

    .amount-text {
        font-size: 15px;
        font-weight: 700;
        color: #198754;
    }

    .qty-badge {
        background: #e7f1ff;
        color: #0d6efd;
        padding: 8px 14px;
        border-radius: 30px;
        font-weight: 700;
    }

</style>
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Inward  Details',
            'breadcrumbs' => [
                'Inward' => route('inward.index'),
            ],
            'back_url' => route('inward.index'),
            // 'edit_url' => $dealer->deleted_at == null ? route('dealer.edit', $dealer->id) : null,
            // 'edit_label' => 'Edit Dealer'
        ])

        @include('partials.alert.index')
        <section class="section">
            <div class="row">
                {{-- PAGE HEADER --}}

                <div class="pagetitle mb-3">

                    <div class="d-flex justify-content-between align-items-center">

                        
                        <div>

                        </div>

                    </div>

                </div>


                <section class="section">

                    {{-- INWARD DETAILS CARD --}}

                    <div class="card shadow-sm border-0 rounded-4 mb-4">

                        <div class="card-header bg-primary text-white rounded-top-4">

                            <h5 class="mb-0 fw-bold">

                                <i class="bi bi-info-circle me-2"></i>

                                Inward Information

                            </h5>

                        </div>

                        <div class="card-body p-4">

                            <div class="row g-4">

                                <div class="col-md-3">

                                    <small class="text-muted fw-bold">
                                        Inward Number
                                    </small>

                                    <h6 class="mt-2">
                                        {{ $inward->inward_number }}
                                    </h6>

                                </div>

                                <div class="col-md-3">

                                    <small class="text-muted fw-bold">
                                        Inward Date
                                    </small>

                                    <h6 class="mt-2">
                                        {{ date('d-m-Y', strtotime($inward->inward_date)) }}
                                    </h6>

                                </div>

                                <div class="col-md-3">

                                    <small class="text-muted fw-bold">
                                        Bill Number
                                    </small>

                                    <h6 class="mt-2">
                                        {{ $inward->bill_no }}
                                    </h6>

                                </div>

                                <div class="col-md-3">

                                    <small class="text-muted fw-bold">
                                        Bill Date
                                    </small>

                                    <h6 class="mt-2">

                                        {{ $inward->bill_date ? date('d-m-Y', strtotime($inward->bill_date)) : 'N/A' }}

                                    </h6>

                                </div>

                                <div class="col-md-3">

                                    <small class="text-muted fw-bold">
                                        Supplier Name
                                    </small>

                                    <h6 class="mt-2">
                                        {{ $inward->supplier->name ?? 'N/A' }}
                                    </h6>

                                </div>

                                <div class="col-md-3">

                                    <small class="text-muted fw-bold">
                                        Vehicle Number
                                    </small>

                                    <h6 class="mt-2">
                                        {{ $inward->vehicle_number ?? 'N/A' }}
                                    </h6>

                                </div>

                                <div class="col-md-3">

                                    <small class="text-muted fw-bold">
                                        Unloading Supervisor
                                    </small>

                                    <h6 class="mt-2">

                                        {{ $inward->unloadingSupervisor->display_name ?? 'N/A' }}

                                    </h6>

                                </div>

                                <div class="col-md-3">

                                    <small class="text-muted fw-bold">
                                        Created By
                                    </small>

                                    <h6 class="mt-2">

                                        {{ $inward->createdBy->first_name ?? '' }}
                                        {{ $inward->createdBy->last_name ?? '' }}

                                    </h6>

                                </div>

                                <div class="col-md-12">

                                    <small class="text-muted fw-bold">
                                        Remarks
                                    </small>

                                    <div class="border rounded-3 p-3 bg-light mt-2">

                                        {{ $inward->remarks ?? 'No remarks available.' }}

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ITEM DETAILS CARD --}}

                    <div class="card shadow-sm border-0 rounded-4">

                        <div class="card-header bg-success text-white rounded-top-4">

                            <div class="d-flex justify-content-between align-items-center">

                                <h5 class="mb-0 fw-bold">

                                    <i class="bi bi-box2-fill me-2"></i>

                                    Item Details

                                </h5>

                                <span class="badge bg-light text-dark px-3 py-2">

                                    Total Items :
                                    {{ $inward->items->count() }}

                                </span>

                            </div>

                        </div>

                        <div class="card-body p-0">

                            <div class="table-responsive">

                                <table class="table table-bordered align-middle mb-0">

                                    <thead class="table-light">

                                        <tr>

                                            <th>#</th>
                                            <th>Item Name</th>
                                            <th>Category</th>
                                            <th>Brand</th>
                                            <th>Unit</th>
                                            <th>HSN</th>
                                            <th>Purchase Price</th>
                                            <th>Qty</th>
                                            <th>Total</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @php

                                            $grandTotal = 0;
                                            $totalQty = 0;

                                        @endphp

                                        @foreach ($inward->items as $item)
                                            @php

                                                $grandTotal += $item->total_amount;
                                                $totalQty += $item->qty;

                                            @endphp

                                            <tr>

                                                <td>
                                                    {{ $loop->iteration }}
                                                </td>

                                                <td>

                                                    <strong>
                                                        {{ $item->item_name }}
                                                    </strong>

                                                </td>

                                                <td>
                                                    {{ $item->category }}
                                                </td>

                                                <td>
                                                    {{ $item->brand }}
                                                </td>

                                                <td>
                                                    {{ $item->unit }}
                                                </td>

                                                <td>
                                                    {{ $item->hsn_code }}
                                                </td>

                                                <td>

                                                    ₹ {{ number_format($item->purchase_price, 2) }}

                                                </td>

                                              

                                                <td>

                                                    {{ number_format($item->qty, 2) }}

                                                </td>

                                                <td class="fw-bold text-primary">

                                                    ₹ {{ number_format($item->total_amount, 2) }}

                                                </td>

                                            </tr>
                                        @endforeach

                                    </tbody>

                                    <tfoot class="table-light">

                                        <tr>

                                            <th colspan="7" class="text-end">
                                                Grand Total
                                            </th>

                                            <th>

                                                {{ number_format($totalQty, 2) }}

                                            </th>

                                            <th class="text-success">

                                                ₹ {{ number_format($grandTotal, 2) }}

                                            </th>

                                        </tr>

                                    </tfoot>

                                </table>

                            </div>

                        </div>

                    </div>

                </section>

    </main>

@endsection
