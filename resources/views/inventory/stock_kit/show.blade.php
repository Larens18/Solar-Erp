@extends('layouts.main')
@section('title', 'Stock Details')
@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Stock Details',
            'breadcrumbs' => [
                'Stock Details' => route('dealer.index'),
                'Stock Details' => null,
            ],
            'back_url' => route('dealer.index'),
            // 'edit_url' => $dealer->deleted_at == null ? route('dealer.edit', $dealer->id) : null,
            // 'edit_label' => 'Edit Dealer'
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">


                {{-- Left Side: Basic Info --}}
                {{-- <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0">Stock Details</h4>
                                <div>

                                </div>
                            </div>

                            <div class="table-responsive">

                            </div>


                        </div>
                    </div>
                </div> --}}

                {{-- Right Side: Contact Persons List --}}
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <h4 class="card-title p-0 mb-4">Stock Details</h4>
                            <div class="table-responsive">

                                <table id="stockTable" class="table table-bordered table-hover align-middle">

                                    <thead class="table-light">

                                        <tr>

                                            <th>S.No</th>
                                             <th>Stock Date</th>
                                            <th>Item Name</th>

                                            <th>Category</th>

                                            <th>Brand</th>

                                            <th>Unit</th>

                                            <th>HSN Code</th>

                                            <th>GST %</th>

                                          

                                            <th>Opening Qty</th>

                                            <th>Purchase Price</th>

                                            <th>Margin %</th>

                                            <th>Selling Price</th>

                                            <th>Total Purchase</th>

                                            <th>Total Selling</th>

                                            <th>Remarks</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse($stocks as $key => $row)
                                            <tr>

                                                <td>{{ $key + 1 }}</td>

                                                <td>
                                                    {{ \Carbon\Carbon::parse($row->stock_entry_date)->format('d-M-Y') }}
                                                </td>
                                                <td>
                                                    <div class="fw-semibold text-dark">
                                                        {{ $row->item_name }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <span class="badge bg-light text-dark border">
                                                        {{ $row->item_category }}
                                                    </span>
                                                </td>

                                                <td>{{ $row->brand }}</td>

                                                <td>{{ $row->unit }}</td>

                                                <td>
                                                    <span class="badge bg-success">
                                                        {{ $row->hsn_code }}
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="badge bg-primary">
                                                        {{ $row->gst }} %
                                                    </span>
                                                </td>



                                                <td class="text-center">

                                                    <span class="badge rounded-pill bg-success fs-6 px-3 py-2">
                                                        {{ $row->opening_stock_qty }}
                                                    </span>

                                                </td>

                                                <td class="text-end fw-semibold text-danger">

                                                    ₹ {{ number_format($row->purchase_price, 2) }}

                                                </td>

                                                <td class="text-center">

                                                    <span class="badge bg-warning text-dark">
                                                        {{ $row->margin_percentage }} %
                                                    </span>

                                                </td>

                                                <td class="text-end fw-bold text-success">

                                                    ₹ {{ number_format($row->selling_price, 2) }}

                                                </td>

                                                <td class="text-end fw-semibold">

                                                    ₹ {{ number_format($row->total_purchase_amount, 2) }}

                                                </td>

                                                <td class="text-end fw-bold text-success">

                                                    ₹ {{ number_format($row->total_selling_amount, 2) }}

                                                </td>

                                                <td>

                                                    {{ $row->remarks ?? '-' }}

                                                </td>

                                            </tr>

                                        @empty

                                            <tr>

                                                <td colspan="15" class="text-center text-muted">

                                                    No Stock Data Found

                                                </td>

                                            </tr>
                                        @endforelse

                                    </tbody>

                                </table>

                            </div>
                            {{-- <div class="card-body d-flex justify-content-end py-3">
                                <a href="{{ route('dealer.index') }}" class="btn btn-secondary me-2">
                                    <i class="bi bi-arrow-left"></i> Back to List
                                </a>
                                @if ($dealer->deleted_at == null)
                                    <a href="{{ route('dealer.edit', $dealer->id) }}" class="btn btn-primary">
                                        <i class="bi bi-pencil-square"></i> Edit Dealer
                                    </a>
                                @endif
                            </div> --}}
                        </div>
                    </div>
                </div>


            </div>
        </section>
    </main>
@endsection
