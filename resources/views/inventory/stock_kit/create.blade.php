@extends('layouts.main')
@section('title', 'Add Opening Stock')
@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Add Opening Stock',
            'breadcrumbs' => [
                'inventory' => route('item-store.index'),
                'Add Opening Stock' => 'Add Opening Stock',
            ],
            'back_url' => route('item-store.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('item-store.store') }}" method="POST" id="passwordForm">
                @csrf
                <div class="row">
                    <div class="col-lg-12">

                        {{-- ✅ SECTION 1 :  Details --}}
                        <div class="shadow-sm card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0" style="color: #012970;"><i class="bi bi-person-badge me-2 fs-5 text-primary"></i>Add Opening Stock</h5>

                            </div>
                            <div class="pt-4 card-body">
                                <div class="row">
                                    <div class="row">

                                        <div class="mb-4 col-md-4">
                                            <label class="form-label fw-bold">
                                                Item Name <span class="text-danger">*</span>
                                            </label>

                                            <select name="item_id" class="form-select name-select" required>
                                                <option value="">Select Item</option>

                                                @foreach ($item_masters as $item)
                                                    <option value="{{ $item['id'] }}" data-name="{{ $item['name'] }}"
                                                        data-category="{{ $item['category_name'] }}"
                                                        data-brand="{{ $item['brand_name'] }}"
                                                        data-unit="{{ $item['unit'] }}" data-hsn="{{ $item['hsn_code'] }}"
                                                        data-gst="{{ $item['gst_percent'] }}"
                                                        data-purchase_price="{{ $item['purchase_price'] }}"
                                                        data-selling_price="{{ $item['selling_price'] }}">

                                                        {{ $item['name'] }}

                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-4 col-md-4">
                                            <label class="form-label fw-bold">Item Category</label>

                                            <input type="text" name="item_category" class="form-control item-category"
                                                readonly>
                                        </div>

                                        <div class="mb-4 col-md-4">
                                            <label class="form-label fw-bold">Brand</label>

                                            <input type="text" name="brand" class="form-control item-brand" readonly>
                                        </div>

                                        <div class="mb-4 col-md-4">
                                            <label class="form-label fw-bold">Unit</label>

                                            <input type="text" name="unit" class="form-control item-unit" readonly>
                                        </div>

                                        <div class="mb-4 col-md-4">
                                            <label class="form-label fw-bold">HSN Code</label>

                                            <input type="text" name="hsn_code" class="form-control item-hsn" readonly>
                                        </div>

                                        <div class="mb-4 col-md-4">
                                            <label class="form-label fw-bold">GST</label>

                                            <input type="text" name="gst" class="form-control item-gst" readonly>
                                        </div>

                                    </div>

                                    <h5 class="pb-2 mt-3 mb-4 border-bottom fw-bold">
                                        Stock Details
                                    </h5>

                                    <div class="row">

                                        <div class="mb-4 col-md-6">
                                            <label class="form-label fw-bold">
                                                Stock Entry Date <span class="text-danger">*</span>
                                            </label>

                                            <input type="date" name="stock_entry_date" class="form-control"
                                                value="{{ old('stock_entry_date', date('Y-m-d')) }}" required>
                                        </div>

                                        <div class="mb-4 col-md-6">
                                            <label class="form-label fw-bold">
                                                Opening Stock Qty <span class="text-danger">*</span>
                                            </label>

                                            <input type="text" step="0.01" name="opening_stock_qty"
                                                oninput="without_decimal(this)" class="form-control" required>

                                            <small class="text-primary fw-bold available-stock-text">
                                                Available Stock: 0
                                            </small>
                                        </div>

                                        <div class="mb-4 col-md-6">
                                            <label class="form-label fw-bold">
                                                Purchase Price / Qty <span class="text-danger">*</span>
                                            </label>

                                            <input type="text" step="0.01" name="purchase_price" id="purchase_price"
                                                oninput="two_decimal(this)" class="form-control  purchase-price" required>

                                            {{-- <small class="text-muted">
                                                Auto Fetch & Editable
                                            </small> --}}
                                        </div>
                                        <input type="text" name="margin_percentage" step="0.01" id="margin_percentage"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1'); calculateSellingPrice();"
                                            class="form-control" placeholder="Margin %"
                                            value="{{ $margin_percentage->item_master_margin }}" required
                                            style="display:none">

                                        <div class="mb-4 col-md-6">
                                            <label class="form-label fw-bold">
                                                Selling Price / Qty<span class="text-danger">*</span>
                                            </label>

                                            <input type="text" step="0.01" name="selling_price" id="selling_price"
                                                oninput="two_decimal(this)" class="form-control selling-price" required>

                                            {{-- <small class="text-muted">
                                                Auto Fetch & Editable
                                            </small> --}}
                                        </div>
                                        <div class="mb-4 col-md-6">
                                            <label class="form-label fw-bold">
                                                Total Purchase Amount
                                            </label>

                                            <input type="text" id="total_purchase_amount" name="total_purchase_amount"
                                                class="form-control bg-light" readonly>
                                        </div>

                                        <div class="mb-4 col-md-6">
                                            <label class="form-label fw-bold">
                                                Total Selling Amount
                                            </label>

                                            <input type="text" id="total_selling_amount" name="total_selling_amount"
                                                class="form-control bg-light" readonly>
                                        </div>

                                        <div class="mb-4 col-md-6">
                                            <label class="form-label fw-bold">
                                                Remarks
                                            </label>

                                            <textarea name="remarks" class="form-control"></textarea>
                                        </div>

                                    </div>

                                    <div class="mt-4 text-center">

                                        <a href="{{ route('item-store.index') }}" class="px-5 btn btn-outline-dark">
                                            Cancel
                                        </a>

                                        <button type="submit" class="px-5 btn btn-dark">
                                            SAVE
                                        </button>

                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
            </form>
        </section>
    </main>
    <script>
        $(document).on('change', '.name-select', function() {

            let selected = this.options[this.selectedIndex];
            let itemId = $(this).val();

            // DETAILS AUTO FILL

            $('.item-category').val(selected.dataset.category || '');

            $('.item-brand').val(selected.dataset.brand || '');

            $('.item-unit').val(selected.dataset.unit || '');

            $('.item-hsn').val(selected.dataset.hsn || '');

            $('.item-gst').val(selected.dataset.gst || '');

            $('.purchase-price').val(selected.dataset.purchase_price || 0);

            $('.selling-price').val(selected.dataset.selling_price || 0);


            // AVAILABLE STOCK AJAX

            if (itemId) {

                $.ajax({
                    url: '/get-item-stock/' + itemId,
                    type: 'GET',

                    success: function(response) {

                        $('.available-stock-text').html(
                            'Available Stock: ' + response.available_stock
                        );

                    }
                });

            }

        });
    </script>
    <script>
        function calculateSellingPrice() {

            let qty = parseFloat($('[name="opening_stock_qty"]').val()) || 0;

            let purchasePrice = parseFloat($('#purchase_price').val()) || 0;

            let margin = parseFloat($('#margin_percentage').val()) || 0;

            let sellingPriceInput = $('#selling_price');

            // SELLING PRICE CALCULATION

            let sellingPrice = purchasePrice + ((purchasePrice * margin) / 100);

            sellingPriceInput.val(sellingPrice.toFixed(2));

            // TOTALS

            let totalPurchase = qty * purchasePrice;

            let totalSelling = qty * sellingPrice;

            $('#total_purchase_amount').val(totalPurchase.toFixed(2));

            $('#total_selling_amount').val(totalSelling.toFixed(2));
        }


        // AUTO CALCULATE

        $(document).on('input',
            '#purchase_price, #margin_percentage, #selling_price, [name="opening_stock_qty"]',
            function() {

                calculateSellingPrice();

            });
    </script>
@endsection
