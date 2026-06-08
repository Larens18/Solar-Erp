@extends('layouts.main')
@section('title', 'Inward Create')
@section('content')
    <main id="main" class="main">



        @include('partials.card_header', [
            'title' => 'Add New Inward',
            'breadcrumbs' => [
                'Inward' => route('inward.index'),
                'Add' => null,
            ],
            'back_url' => route('inward.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('inward.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0" style="color: #012970;"><i
                                        class="bi bi-tags-fill me-2 text-primary"></i>Inward Details</h5>

                            </div>
                            <div class="card-body pt-4">
                                @include('inward.form')
                            </div>
                            {{-- <h5 class="pb-2 mt-3 mb-4 border-bottom fw-bold" style="margin-left:15px;">
                                Item Details
                            </h5>
                            <div class="">
                                <button type="button" class="btn btn-success btn-sm text-align">
                                    <i class="bi bi-plus-circle"></i> Add Item
                                </button>
                            </div> --}}
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0" style="color: #012970;">
                                    <i class="bi bi-box-seam me-2 text-primary fs-5"></i>Item Details
                                </h5>
                                <div class="text-end">
                                    <button type="button" class="px-5 btn btn-success" id="add-row">
                                        Add New Row
                                    </button>
                                </div>
                            </div>
                            <div class="col-12 text-center mt-4 mb-3">



                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="table-secondary">
                                            <th style="width: 250px; !important;">Item Name<span
                                                    class="text-danger">*</span></th>
                                            <th>Category </th>
                                            <th>Brand </th>
                                            <th>Unit </th>
                                            <th>HSN Code</th>
                                            <th>Purchase Price<span class="text-danger">*</span></th>
                                            {{-- <th style="display: none;">Selling Price<span class="text-danger">*</span></th> --}}
                                            <th>Qty<span class="text-danger">*</span></th>
                                            <th>Total Amount<span class="text-danger">*</span></th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="items-table-body">
                                        <tr>
                                            
                                            <td><select name="items[0][item_id]" class="form-select name-select" required>
                                                    <option value="">Select Item</option>

                                                    @foreach ($items as $item)
                                                        <option value="{{ $item['id'] }}" data-name="{{ $item['name'] }}"
                                                            data-category="{{ $item['category_name'] }}"
                                                            data-brand="{{ $item['brand_name'] }}"
                                                            data-unit="{{ $item['unit'] }}"
                                                            data-hsn="{{ $item['hsn_code'] }}"
                                                            data-gst="{{ $item['gst_percent'] }}"
                                                            data-purchase_price="{{ $item['purchase_price'] }}"
                                                            data-selling_price="{{ $item['selling_price'] }}">

                                                            {{ $item['name'] }}

                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="items[0][category]"
                                                    class="form-control item-category" readonly>
                                            </td>

                                            <td>
                                                <input type="text" name="items[0][brand]" class="form-control item-brand"
                                                    readonly>
                                            </td>

                                            <td>
                                                <input type="text" name="items[0][unit]" class="form-control item-unit"
                                                    readonly>
                                            </td>

                                            <td>
                                                <input type="text" name="items[0][hsn_code]"
                                                    class="form-control item-hsn" readonly>
                                            </td>

                                            <td >
                                                <input type="text" name="items[0][purchase_price]"
                                                    oninput="two_decimal(this)" class="form-control purchase-price"
                                                    step="0.01" required>
                                            </td>
                                            {{-- <td>
                                                <input type="text" name="items[0][selling_price]"
                                                    oninput="two_decimal(this)" class="form-control selling-price"
                                                    step="0.01" required>
                                            </td> --}}

                                            <td>
                                                <input type="text" name="items[0][qty]" class="form-control qty"
                                                    oninput="without_decimal(this)" required>
                                            </td>

                                            <td>
                                                <input type="text" name="items[0][total_amount]"
                                                    oninput="two_decimal(this)" class="form-control total-amount"
                                                    step="0.01" readonly>
                                            </td>
                                            <td>
                                                {{-- <button type="button" class="btn btn-danger btn-sm"
                                                    onclick="removeItem(this)">
                                                    <i class="bi bi-trash"></i>
                                                </button> --}}
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" class="text-center"></td>
                                            <td class="text-center">
                                                <strong>Total</strong>
                                            </td>
                                            <td>
                                                <input type="number" id="footer-purchase-price" class="form-control"
                                                    readonly>
                                            </td>
                                           

                                            <td>
                                                <input type="number" id="footer-qty" class="form-control" readonly>
                                            </td>

                                            <td>
                                                <input type="number" id="footer-grand-total" class="form-control" readonly>
                                            </td>
                                            <td colspan="5"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="col-12 text-center mt-4 mb-3">
                                <a href="{{ route('inward.index') }}"
                                    class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                                <button type="submit" class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                    SAVE
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
    @include('inward.js')

@endsection
