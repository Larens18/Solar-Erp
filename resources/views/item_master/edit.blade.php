@extends('layouts.main')
@section('title', 'Edit Item Master')

@section('content')
    <main id="main" class="main">
        {{-- 
        <div class="dashboard-header pagetitle">
            <h1>Item Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('item-master.index') }}">Item Master</a></li>
                    <li class="breadcrumb-item active">Edit Item</li>
                </ol>
            </nav>
        </div> --}}


        @include('partials.card_header', [
            'title' => 'Edit Item Details',
            'breadcrumbs' => [
                'Item Master' => route('item-master.index'),
                'Edit' => null,
            ],
            'back_url' => route('item-master.index'),
        ])

        @include('partials.alert.index')


        <section class="section">
            <form action="{{ route('item-master.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <h5 class="mb-0" style="color: #012970;">
                            <i class="bi bi-pencil-square me-2 text-primary"></i>Item Details
                        </h5>
                        {{-- <a href="{{ route('item-master.index') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
                            <i class="bi bi-arrow-left"></i> BACK
                        </a> --}}
                    </div>

                    <div class="card-body p-4">
                        <div class="row g-4">
                            {{-- Item Name --}}
                            <div class="col-md-4">
                                <label for="name" class="form-label fw-bold">Item Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror" placeholder="Enter item name"
                                    value="{{ old('name', $item->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Category --}}
                            <div class="col-md-4">
                                <label for="category_id" class="form-label fw-bold">Category <span
                                        class="text-danger">*</span></label>
                                <select name="category_id" id="category_id"
                                    class="form-select select2 @error('category_id') is-invalid @enderror" required>
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Brand --}}
                            <div class="col-md-4">
                                <label for="brand_id" class="form-label fw-bold">Brand <span
                                        class="text-danger">*</span></label>
                                <select name="brand_id" id="brand_id"
                                    class="form-select select2 @error('brand_id') is-invalid @enderror" required>
                                    <option value="">Select Brand</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}"
                                            {{ old('brand_id', $item->brand_id) == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('brand_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Unit --}}
                            {{-- <div class="col-md-4">
                                <label for="unit_id" class="form-label fw-bold">Unit <span
                                        class="text-danger">*</span></label>
                                <select name="unit_id" id="unit_id"
                                    class="form-select select2 @error('unit_id') is-invalid @enderror" required>
                                    <option value="">Select Unit</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}"
                                            {{ old('unit_id', $item->unit_id) == $unit->id ? 'selected' : '' }}>
                                            {{ $unit->name }} ({{ $unit->short_name ?? $unit->name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('unit_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div> --}}
                            <div class="col-md-4">
                                <label for="unit_id" class="form-label fw-bold">Unit <span
                                        class="text-danger">*</span></label>
                                <select name="unit_id" id="unit_id"
                                    class="form-select select2 @error('unit_id') is-invalid @enderror" required>
                                    <option value="">Select Unit</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}"
                                            {{ old('unit_id', $item->unit_id) == $unit->id ? 'selected' : '' }}>
                                            {{ $unit->name }} ({{ $unit->short_name ?? $unit->name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('unit_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- HSN Code Dropdown  --}}
                            <div class="col-md-4">
                                <label for="hsn_code" class="form-label fw-bold">HSN Code</label>
                                <select name="hsn_code" id="hsn_code"
                                    class="form-select select2 @error('hsn_code') is-invalid @enderror">
                                    <option value="">Select HSN Code</option>
                                    @foreach ($hsnCodes as $hsn)
                                        <option value="{{ $hsn->hsn_code }}" data-gst="{{ $hsn->gst }}"
                                            {{ old('hsn_code', $item->hsn_code) == $hsn->hsn_code ? 'selected' : '' }}>
                                            {{ $hsn->hsn_code }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('hsn_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <script>
                                $(document).ready(function() {

                                    $('#hsn_code').on('change', function() {

                                        let selecteds = $(this).find(':selected');
                                        let stateCodes = selecteds.data('gst') || '';

                                        $('#gst_get').val(stateCodes);
                                    });

                                });
                            </script>
                            <div class="col-md-4">
                                <label for="gst" class="form-label mb-1"><strong>GST (%) <span
                                            class="text-danger">*</span></strong></label>
                                <input type="text" name="gst_percent" id="gst_get" step="0.01" min="0"
                                    max="100" value="{{ $item->getHsnGstDetails()['gst'] ?? '' }}"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1');if(parseFloat(this.value) > 100){this.value = 100;}"
                                    class="form-control @error('gst')
is-invalid
@enderror" placeholder=""
                                    value="{{ old('gst') }}" required>
                                @error('gst')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="purchase_price" class="form-label mb-1"><strong>Purchase Price <span
                                            class="text-danger">*</span></strong></label>
                                <input type="text" name="purchase_price" id="purchase_price" step="0.01"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1'); calculateSellingPrice();"
                                    class="form-control " value="{{ $item->purchase_price }}" placeholder="Purchase Price "
                                    required>
                                @error('purchase_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="margin_percentage" class="form-label mb-1"><strong>Margin % <span
                                            class="text-danger">*</span></strong></label>
                                <input type="text" name="margin_percentage" id="margin_percentage" step="0.01"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1'); calculateSellingPrice();"
                                    class="form-control " value="{{ $item->margin_percentage }}" placeholder="Margin %"
                                    required>
                                @error('margin_percentage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="selling_price" class="form-label mb-1"><strong>Selling Price<span
                                            class="text-danger">*</span></strong></label>
                                <input type="text" name="selling_price" id="selling_price" step="0.01"
                                    class="form-control " value="{{ $item->selling_price }}" placeholder="Selling Price"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1');"
                                    required>
                                @error('selling_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- Remarks --}}
                            <div class="col-md-4">
                                <label for="remarks" class="form-label fw-bold">Remarks / Description</label>
                                <textarea name="remarks" id="remarks" class="form-control @error('remarks') is-invalid @enderror"
                                    placeholder="Enter remarks or description" rows="1">{{ old('remarks', $item->remarks) }}</textarea>
                                @error('remarks')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- Form Actions --}}
                            <div class="col-12 text-center mt-4 mb-3">
                                <a href="{{ route('item-master.index') }}"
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
    <script>
        function calculateSellingPrice() {
            let purchasePrice = parseFloat(document.getElementById('purchase_price').value) || 0;
            let marginPercentage = parseFloat(document.getElementById('margin_percentage').value) || 0;
            let marginAmount = purchasePrice * (marginPercentage / 100);
            let sellingPrice = purchasePrice + marginAmount;
            document.getElementById('selling_price').value = sellingPrice.toFixed(2);
        }
    </script>
@endsection
