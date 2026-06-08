@extends('layouts.main')
@section('title', 'Item Price Master Create')
@section('content')
    <main id="main" class="main">
        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($message = Session::get('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- <div class="dashboard-header pagetitle">
            <h1>Add New Item Price  Master </h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('brands.index') }}">Item Price  Master </a></li>
                    <li class="breadcrumb-item active">Add</li>
                </ol>
            </nav>
        </div> --}}
        @include('partials.card_header', [
            'title' => 'Edit Item Price  Master',
            'breadcrumbs' => [
                'Brand' => route('item_kit_price_master.index'),
                'Add' => null,
            ],
            'back_url' => route('item_kit_price_master.index'),
        ])

        {{-- @include('partials.alert.index') --}}

        <section class="section">
            <form action="{{ route('item_kit_price_master.update', $ItemKitPriceMaster->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0" style="color: #012970;"><i class="bi bi-currency-rupee me-2 text-primary"></i>Item Price Master</h5>
                                {{-- <a href="{{ route('brands.index') }}" class="btn btn-outline-dark btn-sm">
                                    <i class="bi bi-arrow-left"></i> Back
                                </a> --}}
                            </div>
                            <div class="card-body pt-4">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="name" class="form-label  mb-0 "><strong>Item Name <span
                                                    class="text-danger">*</span></strong></label>
                                        <select name="item_id" class="form-select select2 item" required>
                                            <option value="">Select Item</option>
                                            @foreach ($item_master as $item)
                                                <option value="{{ $item->id }}" data-category="{{ $item->category_id }}"
                                                    {{ $item->id == $ItemKitPriceMaster->item_id ? 'selected' : '' }}
                                                    data-brand="{{ $item->brand_id }}" data-unit="{{ $item->unit_id }}">
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="purchase_price" class="form-label mb-1">
                                            <strong>Purchase Price <span class="text-danger">*</span></strong>
                                        </label>

                                        <input type="text" name="purchase_price" step="0.01" id="purchase_price"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1'); calculateSellingPrice();"
                                            class="form-control" placeholder="Purchase Price"
                                            value="{{ old('purchase_price', $ItemKitPriceMaster->purchase_price) }}"
                                            required>

                                        @error('purchase_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4" style="display:none">
                                        <label for="margin_percentage" class="form-label mb-1">
                                            <strong>Margin % <span class="text-danger">*</span></strong>
                                        </label>


                                        <input type="text" name="margin_percentage" step="0.01" id="margin_percentage"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1'); calculateSellingPrice();"
                                            class="form-control" placeholder="Margin %"
                                            value="{{ $margin_percentage->item_master_margin }}" required>


                                        @error('selling_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="selling_price" class="form-label mb-1">
                                            <strong>Selling Price <span class="text-danger">*</span></strong>
                                        </label>

                                        <input type="text" name="selling_price" step="0.01" id="selling_price"
                                            class="form-control" placeholder="Selling Price" oninput="two_decimal(this)"
                                            value="{{ old('selling_price', $ItemKitPriceMaster->selling_price) }}">

                                        @error('selling_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="col-md-6">
                                        <label for="remark" class="form-label  mb-0 "><strong>Remark</strong></label>
                                        <textarea name="remark" id="remark" rows="1" class="form-control @error('remark') is-invalid @enderror"
                                            placeholder="Enter Remark">{{ old('remark') }}</textarea>
                                        @error('remark')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Form Actions --}}
                                    <div class="col-12 text-center mt-4 mb-3">
                                        <a href="{{ route('item_kit_price_master.index') }}"
                                            class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                                        <button type="submit"
                                            class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                            SAVE
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
    <script>
        let shouldUpdateSellingPrice = null;

        function calculateSellingPrice() {

            let purchasePrice = parseFloat(document.getElementById('purchase_price').value) || 0;
            let margin = parseFloat(document.getElementById('margin_percentage').value) || 0;
            let sellingPriceInput = document.getElementById('selling_price');

            if (!purchasePrice) {
                return;
            }

            // if (sellingPriceInput.value && shouldUpdateSellingPrice === null) {

            //     Swal.fire({
            //         title: 'Update Selling Price?',
            //         text: 'Do you want to update the selling price based on the margin and purchase price calculation?',
            //         icon: 'question',
            //         showCancelButton: true,
            //         confirmButtonText: 'Yes, Update',
            //         cancelButtonText: 'No',
            //         reverseButtons: true
            //     }).then((result) => {

            //         if (result.isConfirmed) {

            //             shouldUpdateSellingPrice = true;

            //             // your calculation code
            //             updateSellingPrice();

            //         } else {

            //             shouldUpdateSellingPrice = false;
            //         }
            //     });

            //     return;
            // }

            if (shouldUpdateSellingPrice === false) {
                return;
            }

            // Selling Price = Purchase Price + Margin %
            let sellingPrice = purchasePrice + ((purchasePrice * margin) / 100);

            sellingPriceInput.value = sellingPrice.toFixed(2);
        }
    </script>
@endsection
