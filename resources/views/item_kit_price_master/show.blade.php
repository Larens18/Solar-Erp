@extends('layouts.main')

@section('title', 'Item Price Master')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Item Price Master',
            'breadcrumbs' => [
                'Item Price  Master' => route('item_kit_price_master.index'),
                'Details' => null,
            ],
            'back_url' => route('item_kit_price_master.index'),
            // 'edit_url' => $brand->deleted_at == null ? route('brands.edit', $brand->id) : null,
            // 'edit_label' => 'Edit Brand'
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0">Item Price Master Information</h4>
                                <div>
                                   
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th style="width: 35%; background-color: #f8f9fa;">Item Name</th>
                                            <td><strong>{{ $brand->item->name }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 35%; background-color: #f8f9fa;">Purchase Price</th>
                                            <td><strong>{{ $brand->purchase_price }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 35%; background-color: #f8f9fa;">Selling Price</th>
                                            <td><strong>{{ $brand->selling_price }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Remark</th>
                                            <td>{!! nl2br(e($brand->remark ?? 'N/A')) !!}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created By</th>
                                            <td>
                                                {{ $brand->creator->first_name ?? 'System' }}
                                                {{ $brand->creator->last_name ?? '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $brand->created_at ? $brand->created_at->format('d M, Y | h:i A') : 'N/A' }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
