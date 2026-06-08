@extends('layouts.main')
@section('title', 'Kit Details')

@section('content')
    <main id="main" class="main">
        <div class="dashboard-header pagetitle">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1>Kit Details</h1>
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('kit-master.index') }}">Kit Master</a></li>
                            <li class="breadcrumb-item active">Details</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('kit-master.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                    {{-- @if ($kit->deleted_at == null)
                        <a href="{{ route('kit-master.edit', $kit->id) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil-square"></i> Edit Kit
                        </a>
                    @endif --}}
                </div>
            </div>
        </div>

        <section class="section">
            <div class="row">
                {{-- Kit Information Card --}}
                <div class="col-lg-12">
                    <div class="card pt-4 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0 text-primary">Kit Information</h4>
                                <div>
                                    @if ($kit->deleted_at == null)
                                        <span
                                            class="badge rounded-pill bg-success-light text-success border border-success px-3">
                                            Active
                                        </span>
                                    @else
                                        <span
                                            class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">
                                            Inactive
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <tbody>
                                        <tr>
                                            <th style="width: 30%; background-color: #f8f9fa;">Kit Name</th>
                                            <td class="fw-bold">{{ $kit->kit_name }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Capacity</th>
                                            <td>{{ $kit->capacity ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">HSN Code</th>
                                            <td>{{ $kit->hsn_code ?? 'N/A' }}</td>
                                        </tr>

                                        <tr>
                                            <th style="background-color: #f8f9fa;">Qty</th>
                                            <td>{{ $kit->qty ?? '1' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">GST %</th>
                                            <td> {{ $kit->getHsnGstDetails()['gst'] ?? '0' }} % <br><samp
                                                    class="text-success">Effective From
                                                    {{ $kit->getHsnGstDetails()['effective_date_formatted'] ?? '' }}</samp>
                                            </td>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Unit</th>
                                            <td>{{ $kit->unit->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Kit Price</th>
                                            <td> {{ number_format($kit->kit_price, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Purchase Price</th>
                                            <td>{{ $kit->purchase_price ?? '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Selling Price</th>
                                            <td>{{ $kit->selling_price ?? '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Remark</th>
                                            <td>{{ $kit->remark ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $kit->created_at ? $kit->created_at->format('d M, Y | h:i A') : 'N/A' }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="mt-4 mb-3 text-primary">Kit Items</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>S.No</th>
                                            <th>Category</th>
                                            <th>Item Name</th>
                                            <th>Brand</th>
                                            <th>Unit</th>
                                            <th class="text-center">Qty</th>
                                            <th>Purchase Price</th>
                                            <th>Selling Price</th>
                                            <th>Remark</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kit->items as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                @if ($item->child_kit_id && $item->childKit)
                                                    <td><span class="badge bg-info-light text-info border border-info px-2">Sub-Kit</span></td>
                                                    <td><strong>{{ $item->childKit->kit_name }}</strong></td>
                                                    <td>-</td>
                                                    <td>{{ $item->childKit->unit->name ?? '-' }}</td>
                                                    <td class="text-center">{{ $item->qty }}</td>
                                                    <td>{{ $item->childKit->purchase_price ?? '-' }}</td>
                                                    <td>{{ $item->childKit->selling_price ?? '-' }}</td>
                                                @else
                                                    <td>{{ $item->category->name ?? '-' }}</td>
                                                    <td>{{ $item->item->name ?? '-' }}</td>
                                                    <td>{{ $item->brand->name ?? '-' }}</td>
                                                    <td>{{ $item->unit->name ?? '-' }}</td>
                                                    <td class="text-center">{{ $item->qty }}</td>
                                                    <td>{{ $item->purchaseprice ?? '-' }}</td>
                                                    <td>{{ $item->sellingprice ?? '-' }}</td>
                                                @endif
                                                <td>{{ $item->remark ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- Remarks Section --}}
                            <div class="mt-4 p-3 bg-light rounded border-start border-4 border-primary">
                                <h6 class="fw-bold"><i class="bi bi-info-circle me-2"></i>Description:</h6>
                                <p class="mb-0 text-dark">{{ $kit->description ?? 'No description available' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
