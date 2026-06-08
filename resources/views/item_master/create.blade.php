@extends('layouts.main')
@section('title', 'Create Item Master')

@section('content')
    <main id="main" class="main">


        {{-- <div class="dashboard-header pagetitle">
            <h1>Item Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('item-master.index') }}">Item Master</a></li>
                    <li class="breadcrumb-item active">New Item</li>
                </ol>
            </nav>
        </div> --}}

        @include('partials.card_header', [
            'title' => 'Add New Item',
            'breadcrumbs' => [
                'Item Master' => route('item-master.index'),
                'create' => null,
            ],
            'back_url' => route('item-master.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('item-master.store') }}" method="POST">
                @csrf

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <h5 class="mb-0" style="color: #012970;">
                            <i class="bi bi-plus-circle me-2 text-primary"></i>New Item Details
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
                                    value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Category --}}
                            <div class="col-md-4">
                                <label for="category_id" class="form-label fw-bold">Category <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <select name="category_id" id="category_id"
                                        class="form-select select2 @error('category_id') is-invalid @enderror" required>
                                        <option value="">Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#addCategoryModal" title="Add New Category" style="border-top-right-radius: 0.375rem; border-bottom-right-radius: 0.375rem;">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                                @error('category_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Brand --}}
                            <div class="col-md-4">
                                <label for="brand_id" class="form-label fw-bold">Brand <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <select name="brand_id" id="brand_id"
                                        class="form-select select2 @error('brand_id') is-invalid @enderror" required>
                                        <option value="">Select Brand</option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}"
                                                {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                                {{ $brand->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#addBrandModal" title="Add New Brand" style="border-top-right-radius: 0.375rem; border-bottom-right-radius: 0.375rem;">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                                @error('brand_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Unit --}}
                            <div class="col-md-4">
                                <label for="unit_id" class="form-label fw-bold">Unit <span
                                        class="text-danger">*</span></label>
                                <select name="unit_id" id="unit_id"
                                    class="form-select select2 @error('unit_id') is-invalid @enderror" required>
                                    <option value="">Select Unit</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}"
                                            {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                            {{ $unit->name }} ({{ $unit->code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('unit_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                           

                            {{-- HSN Code Dropdown --}}
                            <div class="col-md-4">
                                <label for="hsn_code" class="form-label fw-bold">HSN Code<span
                                        class="text-danger">*</span></label>
                                <select name="hsn_code" id="hsn_code"
                                    class="form-select select2 @error('hsn_code') is-invalid @enderror">

                                    <option value="">Select HSN Code</option>

                                    @foreach ($hsn_masters as $hsn)
                                        <option value="{{ $hsn->hsn_code }}"
                                            {{ old('hsn_code') == $hsn->hsn_code ? 'selected' : '' }}>
                                            {{ $hsn->hsn_code }}
                                        </option>
                                    @endforeach

                                </select>
                                @error('hsn_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                          
                            <div class="col-md-4">
                                <label for="gst" class="form-label mb-1"><strong>GST (%) <span
                                            class="text-danger">*</span></strong></label>
                                <input type="text" name="gst_percent" id="gst_get" step="0.01" min="0"
                                    max="100" readonly
                                    oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1');if(parseFloat(this.value) > 100){this.value = 100;}"
                                    class="form-control @error('gst')
                                        is-invalid
                                        @enderror" placeholder=""
                                    value="{{ old('gst') }}" required>
                                <small class="text-success d-block mt-1" id="effective_date"></small>
                                @error('gst')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <input type="text" name="effective_date" id="effective_date_h" hidden>
                            {{-- Remarks/Address (Changed to Remarks for better context in Inventory) --}}
                              <div class="col-md-4">
                                <label for="gst" class="form-label mb-1"><strong>Purchase Price <span
                                            class="text-danger">*</span></strong></label>
                                <input type="text" name="purchase_price" id="purchase_price" step="0.01"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1'); calculateSellingPrice();"
                                    class="form-control "  placeholder="Purchase Price "
                                    value="{{ old('purchase_price') }}" required>
                                @error('purchase_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                             <div class="col-md-4" >
                                        <label for="margin_percentage" class="form-label mb-1">
                                            <strong>Margin % <span class="text-danger">*</span></strong>
                                        </label>


                                        <input type="text" name="margin_percentage" step="0.01" id="margin_percentage"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1'); calculateSellingPrice();"
                                            class="form-control" placeholder="Margin %"
                                            value="{{ old('margin_percentage') }}" required>


                                        @error('selling_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                            <div class="col-md-4">
                                <label for="gst" class="form-label mb-1"><strong>Selling Price<span
                                            class="text-danger">*</span></strong></label>
                                <input type="text" name="selling_price" id="selling_price" step="0.01" 
                                    oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1');"
                                    class="form-control "  placeholder="Selling Price"
                                    value="{{ old('selling_price') }}" required>
                                @error('selling_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>



                            <div class="col-md-4">
                                <label for="remarks" class="form-label fw-bold">Remarks / Description</label>
                                <textarea name="remarks" id="remarks" class="form-control @error('remarks') is-invalid @enderror"
                                    placeholder="Enter remarks or description" rows="1">{{ old('remarks') }}</textarea>
                                @error('remarks')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- Form Actions --}}
                            <div class="col-12 text-center mt-4 mb-3">
                                <a href="{{ route('item-master.index') }}"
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

    <!-- Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="addCategoryModalLabel">
                        <i class="bi bi-folder-plus me-2"></i>Add New Category
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="ajaxAddCategoryForm">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="category_modal_name" class="form-label fw-bold">Category Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="category_modal_name" name="name" placeholder="Enter category name" required>
                            <div class="invalid-feedback" id="category_modal_name_error"></div>
                        </div>
                        <div class="mb-0">
                            <label for="category_modal_remark" class="form-label fw-bold">Remark</label>
                            <textarea class="form-control" id="category_modal_remark" name="remark" placeholder="Enter remark/description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary px-4 fw-bold shadow-sm" id="btn_save_category_ajax">
                            <span class="spinner-border spinner-border-sm d-none me-1" role="status" aria-hidden="true"></span>
                            Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Brand Modal -->
    <div class="modal fade" id="addBrandModal" tabindex="-1" aria-labelledby="addBrandModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="addBrandModalLabel">
                        <i class="bi bi-tag me-2"></i>Add New Brand
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="ajaxAddBrandForm">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="brand_modal_name" class="form-label fw-bold">Brand Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="brand_modal_name" name="name" placeholder="Enter brand name" required>
                            <div class="invalid-feedback" id="brand_modal_name_error"></div>
                        </div>
                        <div class="mb-0">
                            <label for="brand_modal_remark" class="form-label fw-bold">Remark</label>
                            <textarea class="form-control" id="brand_modal_remark" name="remark" placeholder="Enter remark/description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary px-4 fw-bold shadow-sm" id="btn_save_brand_ajax">
                            <span class="spinner-border spinner-border-sm d-none me-1" role="status" aria-hidden="true"></span>
                            Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Adjust select2 inside input-group to display perfectly with the plus button */
        .input-group .select2-container--default {
            flex: 1 1 auto;
            width: auto !important;
        }
        .input-group .select2-container--default .select2-selection--single {
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            height: 38px !important;
            padding-top: 5px !important;
        }
        .input-group .btn {
            border-color: #dee2e6; /* Matches bootstrap select border closely */
        }
    </style>

    <script>
        $(document).ready(function() {

            $('#hsn_code').on('change', function() {

                let hsn_code = $(this).val();

                if (hsn_code != '') {

                    $.ajax({
                        url: '/get-hsn-gst/' + hsn_code,
                        type: 'GET',

                        success: function(response) {

                            if (response.status) {

                                $('#gst_get').val(response.gst);
                                $('#effective_date_h').val(response.effective_date_h);
                                $('#effective_date').text(response.effective_date);

                            } else {

                                $('#gst_get').val('');
                                $('#effective_date_h').val('');
                                $('#effective_date').text('');
                            }

                        }
                    });

                } else {

                    $('#gst_get').val('');
                    $('#effective_date').text('');
                }

            });

            // Category form AJAX submission on button click
            $('#btn_save_category_ajax').on('click', function(e) {
                e.preventDefault();
                let $container = $('#ajaxAddCategoryForm');
                let $submitBtn = $(this);
                let $spinner = $submitBtn.find('.spinner-border');
                let name = $('#category_modal_name').val().trim();

                if (!name) {
                    $('#category_modal_name').addClass('is-invalid');
                    $('#category_modal_name_error').text('Category Name is required.');
                    return;
                }

                // Disable submit button and show spinner
                $submitBtn.prop('disabled', true);
                $spinner.removeClass('d-none');
                $('#category_modal_name').removeClass('is-invalid');
                $('#category_modal_name_error').text('');

                // Serialize only inputs inside the container
                let formData = $container.find('input, textarea, select').serialize();

                $.ajax({
                    url: "{{ route('categories.store') }}",
                    type: "POST",
                    data: formData,
                    success: function(response) {
                        if (response.status) {
                            // Add newly created category to select and select it
                            let newOption = new Option(response.data.name, response.data.id, true, true);
                            $('#category_id').append(newOption).trigger('change');

                            // Reset fields and close modal
                            $('#category_modal_name').val('');
                            $('#category_modal_remark').val('');
                            $('#addCategoryModal').modal('hide');

                            Swal.fire({
                                icon: 'success',
                                title: 'Category Added',
                                text: 'Category has been created successfully!',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            if (errors && errors.name) {
                                $('#category_modal_name').addClass('is-invalid');
                                $('#category_modal_name_error').text(errors.name[0]);
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Something went wrong. Please try again.',
                            });
                        }
                    },
                    complete: function() {
                        // Re-enable button and hide spinner
                        $submitBtn.prop('disabled', false);
                        $spinner.addClass('d-none');
                    }
                });
            });

            // Support Enter key inside category modal inputs
            $('#category_modal_name, #category_modal_remark').on('keypress', function(e) {
                if (e.which === 13) {
                    e.preventDefault();
                    $('#btn_save_category_ajax').click();
                }
            });

            // Brand form AJAX submission on button click
            $('#btn_save_brand_ajax').on('click', function(e) {
                e.preventDefault();
                let $container = $('#ajaxAddBrandForm');
                let $submitBtn = $(this);
                let $spinner = $submitBtn.find('.spinner-border');
                let name = $('#brand_modal_name').val().trim();

                if (!name) {
                    $('#brand_modal_name').addClass('is-invalid');
                    $('#brand_modal_name_error').text('Brand Name is required.');
                    return;
                }

                // Disable submit button and show spinner
                $submitBtn.prop('disabled', true);
                $spinner.removeClass('d-none');
                $('#brand_modal_name').removeClass('is-invalid');
                $('#brand_modal_name_error').text('');

                // Serialize only inputs inside the container
                let formData = $container.find('input, textarea, select').serialize();

                $.ajax({
                    url: "{{ route('brands.store') }}",
                    type: "POST",
                    data: formData,
                    success: function(response) {
                        if (response.status) {
                            // Add newly created brand to select and select it
                            let newOption = new Option(response.data.name, response.data.id, true, true);
                            $('#brand_id').append(newOption).trigger('change');

                            // Reset fields and close modal
                            $('#brand_modal_name').val('');
                            $('#brand_modal_remark').val('');
                            $('#addBrandModal').modal('hide');

                            Swal.fire({
                                icon: 'success',
                                title: 'Brand Added',
                                text: 'Brand has been created successfully!',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            if (errors && errors.name) {
                                $('#brand_modal_name').addClass('is-invalid');
                                $('#brand_modal_name_error').text(errors.name[0]);
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Something went wrong. Please try again.',
                            });
                        }
                    },
                    complete: function() {
                        // Re-enable button and hide spinner
                        $submitBtn.prop('disabled', false);
                        $spinner.addClass('d-none');
                    }
                });
            });

            // Support Enter key inside brand modal inputs
            $('#brand_modal_name, #brand_modal_remark').on('keypress', function(e) {
                if (e.which === 13) {
                    e.preventDefault();
                    $('#btn_save_brand_ajax').click();
                }
            });

        });
    </script>
    <script>
        function calculateSellingPrice() {

            let purchasePrice = parseFloat(document.getElementById('purchase_price').value) || 0;
            let margin = parseFloat(document.getElementById('margin_percentage').value) || 0;

            // Selling Price = Purchase Price + Margin %
            let sellingPrice = purchasePrice + ((purchasePrice * margin) / 100);

            document.getElementById('selling_price').value = sellingPrice.toFixed(2);
        }
    </script>
@endsection
