@extends('layouts.main')
@section('title', 'Inward Edit')
@section('content')
    <main id="main" class="main">



        @include('partials.card_header', [
            'title' => 'Edit Inward',
            'breadcrumbs' => [
                'Inward' => route('inward.index'),
                'Edit' => null,
            ],
            'back_url' => route('inward.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('inward.update', $inward->id) }}" method="POST">
                @csrf
                @method('PUT')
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
                                            <th>Qty<span class="text-danger">*</span></th>
                                            <th>Total Amount<span class="text-danger">*</span></th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="items-table-body">
                                        @foreach ($inward->items as $index => $item)
                                            <tr>
                                                <td>
                                                    <select name="items[{{ $index }}][item_id]"
                                                        class="form-select name-select" required>
                                                        <option value="">Select Item</option>

                                                        @foreach ($items as $itm)
                                                            <option value="{{ $itm['id'] }}"
                                                                data-name="{{ $itm['name'] }}"
                                                                data-category="{{ $itm['category_name'] }}"
                                                                data-brand="{{ $itm['brand_name'] }}"
                                                                data-unit="{{ $itm['unit'] }}"
                                                                data-hsn="{{ $itm['hsn_code'] }}"
                                                                data-gst="{{ $itm['gst_percent'] }}"
                                                                data-purchase_price="{{ $itm['purchase_price'] }}"
                                                                data-selling_price="{{ $itm['selling_price'] }}"
                                                                {{ old("items.$index.item_id", $item->item_id) == $itm['id'] ? 'selected' : '' }}>

                                                                {{ $itm['name'] }}

                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" name="items[{{ $index }}][category]"
                                                        class="form-control item-category" readonly
                                                        value="{{ old("items.$index.category", $item->category) }}">
                                                </td>

                                                <td>
                                                    <input type="text" name="items[{{ $index }}][brand]"
                                                        class="form-control item-brand" readonly
                                                        value="{{ old("items.$index.brand", $item->brand) }}">
                                                </td>

                                                <td>
                                                    <input type="text" name="items[{{ $index }}][unit]"
                                                        class="form-control item-unit" readonly
                                                        value="{{ old("items.$index.unit", $item->unit) }}">
                                                </td>

                                                <td>
                                                    <input type="text" name="items[{{ $index }}][hsn_code]"
                                                        class="form-control item-hsn" readonly
                                                        value="{{ old("items.$index.hsn_code", $item->hsn_code) }}">
                                                </td>

                                                <td>
                                                    <input type="number" step="0.01"
                                                        name="items[{{ $index }}][purchase_price]"
                                                        class="form-control purchase-price" required
                                                        value="{{ old("items.$index.purchase_price", $item->purchase_price) }}">
                                                </td>
                                               
                                                <td>
                                                    <input type="number" step="0.01"
                                                        name="items[{{ $index }}][qty]" class="form-control qty"
                                                        required value="{{ old("items.$index.qty", $item->qty) }}">
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01"
                                                        name="items[{{ $index }}][total_amount]"
                                                        class="form-control total-amount" readonly
                                                        value="{{ old("items.$index.total_amount", $item->total_amount) }}">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-danger remove-row">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" class="text-center"></td>
                                            <td class="text-center">
                                                <strong>Total</strong>
                                            </td>
                                            <td>
                                                <input type="number" id="footer-purchase-price" class="form-control"
                                                   value="{{ $inward->items->sum('purchase_price') }}" readonly>
                                            </td>
                                          

                                            <td>
                                                <input type="number" id="footer-qty" class="form-control"   value="{{ $inward->items->sum('qty') }}" readonly>
                                            </td>

                                            <td>
                                                <input type="number" id="footer-grand-total" class="form-control"   value="{{ $inward->items->sum('total_amount') }}" readonly>
                                            </td>
                                            <td colspan="5"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="col-12 text-center mt-4 mb-3">
                                <a href="{{ route('inward.index') }}"
                                    class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                                <button type="submit"
                                    class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                    SAVE
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
    @include('inward.js');
@endsection
