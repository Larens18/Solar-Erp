@extends('layouts.main')
@section('title', 'Create Kit')

@section('content')

    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Create Kit',
            'breadcrumbs' => [
                'Kit Master' => route('kit-master.index'),
                'Create' => null,
            ],
            'back_url' => route('kit-master.index'),
        ])

        @include('partials.alert.index')
        <style>
            #kit_price:focus {
                box-shadow: none !important;
                border: 1px solid #198754 !important;
                background: #fff !important;
            }

            .input-group {
                border: 1px solid #dbe3ec;
                transition: all 0.3s ease;
            }

            .input-group:focus-within {
                border-color: #198754;
                box-shadow: 0 0 0 0.15rem rgba(25, 135, 84, 0.15);
            }
            
            .component-row {
                transition: all 0.3s ease;
                border: 1px solid #e2e8f0 !important;
            }
            .component-row.row-item-selected {
                background-color: #f8fafc !important;
                border-color: #cbd5e1 !important;
            }
            .component-row.row-kit-selected {
                background-color: #f5f3ff !important;
                border-color: #ddd6fe !important;
            }
        </style>
        <section class="section">

            <form action="{{ route('kit-master.store') }}" method="POST">
                @csrf

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <h5 class="mb-0" style="color: #012970;">
                            <i class="bi bi-plus-circle me-2 text-primary"></i>New Kit Details
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        {{-- ================= KIT DETAILS ================= --}}
                        <h5 class="fw-bold border-bottom pb-2 mb-3 text-secondary" style="font-size: 1rem;">KIT
                            SPECIFICATIONS</h5>

                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Kit Name <span class="text-danger">*</span></label>
                                <input type="text" name="kit_name"
                                    class="form-control @error('kit_name') is-invalid @enderror"
                                    value="{{ old('kit_name', $kit->kit_name ?? '') }}" required>
                                @error('kit_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Capacity <span class="text-danger">*</span></label>
                                <input type="text" name="capacity" class="form-control" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Description</label>
                                <input type="text" name="description" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Qty</label>
                                <input type="number" name="qty" class="form-control" value="1" min="1"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            </div>
                            <div class="col-md-4">
                                <label for="hsn_code" class="form-label fw-bold">HSN Code<span
                                        class="text-danger">*</span></label>
                                <select name="hsn_code" id="hsn_code" required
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


                            <div class="col-md-4">
                                <label class="form-label fw-bold">Unit</label>
                                <select name="unit_id" class="form-select select2">
                                    <option value="">Select Unit</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}" {{ $unit->name == 'Set' ? 'selected' : '' }}>
                                            {{ $unit->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="col-md-4">
                                <label for="gst" class="form-label mb-1"><strong>Purchase Price <span
                                            class="text-danger">*</span></strong></label>
                                <input type="text" name="purchase_price" step="0.01" id="total_purchase_price"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1');"
                                    class="form-control " placeholder="Purchase Price " value="{{ old('purchase_price') }}"
                                    required>
                                @error('purchase_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="gst" class="form-label mb-1"><strong>Selling Price<span
                                            class="text-danger">*</span></strong></label>
                                <input type="text" name="selling_price" step="0.01" id="total_selling_price"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1');"
                                    class="form-control " placeholder="Selling Price" value="{{ old('selling_price') }}"
                                    required>
                                @error('selling_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="kit_price" class="form-label fw-bold text-dark mb-2">
                                    Kit Price <span class="text-danger">*</span>
                                </label>

                                <div class="input-group shadow-sm rounded-3 overflow-hidden">

                                    <span class="input-group-text bg-success text-white border-0 px-3">
                                        ₹
                                    </span>

                                    <input type="text" name="kit_price" id="kit_price"
                                        value="{{ old('kit_price') }}"
                                        class="form-control border-0 px-3 py-2 @error('kit_price') is-invalid @enderror"
                                        placeholder="Enter Kit Price"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/^(\d*\.\d{0,2}).*$/,'$1');"
                                        required
                                                                style="
                                        font-size: 15px;
                                        font-weight: 600;
                                        background: #f8fafc;
                                    ">
                                </div>

                                @error('kit_price')
                                    <div class="text-danger small mt-1 fw-semibold">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Remark</label>
                                <textarea name="remark" class="form-control" rows="2" placeholder="Enter remark"></textarea>
                            </div>

                        </div>

                        {{-- ================= KIT COMPONENTS (ITEM / KIT) ================= --}}
                        <h5 class="fw-bold border-bottom pb-2 mt-4 mb-3 text-primary">
                            KIT COMPONENTS
                            <small class="text-muted fw-normal">(pick <strong>Item</strong> or <strong>Kit</strong> per row — kits expand to their items in BOM)</small>
                        </h5>

                        <div id="item-wrapper">
                            @include('kit.partials.component_row', ['rIndex' => 0, 'items' => $items, 'kits' => $kits])
                        </div>


                        {{-- ================= BUTTONS ================= --}}
                        <div class="text-center mt-5 mb-3">
                            <a href="{{ route('kit-master.index') }}"
                                class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
                                SAVE
                            </button>
                        </div>

                    </div>
                </div>
                <script>
                    $(document).ready(function() {
                        $('.select2').select2({
                            placeholder: "Select Item...",
                            allowClear: true,
                            width: '100%'
                        });
                    });
                </script>

                {{-- ================= JS ================= --}}
                <script>
                    let index = 1; // 0 already used

                    // OPTIONS (blade se lena padega)
                    const items = @json($items);

                    let itemOptions = items.map(item =>
                        `<option value="${item.id}" data-category="${item.category_id}" data-brand="${item.brand_id}" data-unit="${item.unit_id}" data-purchaseprice="${item.purchase_price}" data-sellingprice="${item.selling_price}">${item.name}</option>`
                    ).join('');

                    const categories = @json($categories);
                    let categoryOptions = `@foreach ($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach`;

                    const brands = @json($brands);
                    let brandOptions = brands.map(brand =>
                        `<option value="${brand.id}">${brand.name}</option>`
                    ).join('');

                    const units = @json($units);
                    let unitOptions = units.map(unit =>
                        `<option value="${unit.id}">${unit.name}</option>`
                    ).join('');


                    // ➕ ADD ROW
                    document.addEventListener("click", function(e) {

                        if (e.target.classList.contains("add-row")) {

                            let row = `
                        <div class="row g-3 align-items-end item-row component-row mb-3 p-2 border rounded" data-rindex="${index}">

                            <div class="col-md-1">
                                <select class="form-select row-type">
                                    <option value="item" selected>Item</option>
                                    <option value="kit">Kit</option>
                                </select>
                            </div>

                            <div class="col-md-2 fld-item">
                              
                                <select name="category_id[${index}][item_id]" class="form-select select2 item" required>
                                    <option value="">Select Item</option>
                                    ${itemOptions}
                                </select>
                            </div>

                            <div class="col-md-2 fld-item">
                               
                                <select name="category_id[${index}][category_id]" class="form-select select2 category-select" data-placeholder="Select Category" required>
                                    <option value="">Select Category</option>
                                </select>
                            </div>

                            <div class="col-md-1 fld-item">
                                
                                <select name="category_id[${index}][brand_id]" class="form-select select2" data-placeholder="Select Brand" required>
                                    <option value="">Select Brand</option>
                                </select>
                            </div>

                            <div class="col-md-1 fld-item">
                              
                                <input type="text" name="category_id[${index}][qty]" class="form-control" oninput="without_decimal(this)" placeholder="Enter Qty" required>
                            </div>

                            <div class="col-md-1 fld-item">
                              
                                <input type="text" name="category_id[${index}][purchaseprice]" class="form-control purchaseprice" oninput="two_decimal(this)" placeholder="Enter Purchase Price" required>
                            </div>

                            <div class="col-md-1 fld-item">
                               
                                <input type="text" name="category_id[${index}][sellingprice]" class="form-control sellingprice" oninput="two_decimal(this)" placeholder="Enter Selling Price" required>
                            </div>

                            <div class="col-md-1 fld-item">
                              
                                <select name="category_id[${index}][unit_id]" class="form-select select2" data-placeholder="Select Unit" required>
                                    <option value="">Select Unit</option>
                                </select>
                            </div>

                            <div class="col-md-1 fld-item">
                              
                                <input type="text" name="category_id[${index}][remark]" class="form-control">
                            </div>

                            <div class="col-md-4 fld-kit d-none">
                             
                                <select name="sub_kits[${index}][kit_id]" class="form-select select subkit-select" disabled>
                                    <option value="">Select Kit</option>
                                    ${kitOptions}
                                </select>
                            </div>

                            <div class="col-md-2 fld-kit d-none">
                              
                                <input type="text" name="sub_kits[${index}][qty]" class="form-control" value="1" oninput="without_decimal(this)" placeholder="Enter Qty" disabled>
                            </div>

                            <div class="col-md-4 fld-kit d-none">
                              
                                <input type="text" name="sub_kits[${index}][remark]" class="form-control" placeholder="Enter Remark" disabled>
                            </div>

                            <div class="col-md-1 d-flex gap-1">
                                <button type="button" class="btn btn-success add-row">+</button>
                                <button type="button" class="btn btn-danger remove-row">-</button>
                            </div>

                        </div>
                        `;

                            document.getElementById("item-wrapper").insertAdjacentHTML('beforeend', row);

                            const $newRow = $('#item-wrapper .component-row').last();
                            applyRowType($newRow);
                            $newRow.find('.select2').select2({
                                placeholder: "Select Item...",
                                allowClear: true,
                                width: '100%'
                            });
                              $newRow.find('.subkit-select').select2({
                                placeholder: "Select Kit...",
                                allowClear: true,
                                width: '100%'
                            });

                            index++;
                            updateDropdowns();
                        }
                    });


                    // ➖ REMOVE
                    document.addEventListener("click", function(e) {

                        if (e.target.classList.contains("remove-row")) {
                            let rows = document.querySelectorAll(".item-row");
                            if (rows.length > 1) {
                                e.target.closest(".item-row").remove();
                                updateDropdowns();
                            }
                        }

                    });

                    // 🔀 ITEM / KIT TYPE TOGGLE
                    // Item rows post to category_id[i][...]; Kit rows post to
                    // sub_kits[i][...]. The hidden side is disabled so its
                    // (required) fields neither block submit nor get posted.
                    function applyRowType($row) {
                        const isKit = $row.find('.row-type').val() === 'kit';

                        $row.find('.fld-item').toggleClass('d-none', isKit);
                        $row.find('.fld-kit').toggleClass('d-none', !isKit);

                        $row.find('.fld-item').find('input, select').prop('disabled', isKit);
                        $row.find('.fld-kit').find('input, select').prop('disabled', !isKit);

                        if (isKit) {
                            $row.addClass('row-kit-selected').removeClass('row-item-selected');
                        } else {
                            $row.addClass('row-item-selected').removeClass('row-kit-selected');
                        }
                    }

                    $(document).on('change', '.row-type', function () {
                        applyRowType($(this).closest('.component-row'));
                    });

                    // Normalise any server-rendered rows on load.
                    $(function () {
                        $('.component-row').each(function () { applyRowType($(this)); });
                    });


                    // 🔁 DUPLICATE BLOCK
                    function updateDropdowns() {

                        let selected = [];

                        document.querySelectorAll(".item").forEach(el => {
                            if (el.value) selected.push(el.value);
                        });

                        document.querySelectorAll(".item").forEach(select => {

                            let current = select.value;

                            select.querySelectorAll("option").forEach(option => {

                                if (option.value === "") return;

                                if (selected.includes(option.value) && option.value !== current) {
                                    option.disabled = true;
                                } else {
                                    option.disabled = false;
                                }

                            });

                        });
                    }

                    $(document).on("change", ".item", function(e, params) {
                        let row = $(this).closest(".item-row");
                        let selectedOption = $(this).find(':selected');
                        let categoryId = selectedOption.data('category');
                        let brandId = selectedOption.data('brand');
                        let unitId = selectedOption.data('unit');
                        let sellingprice = selectedOption.data('sellingprice');
                        let purchaseprice = selectedOption.data('purchaseprice');
                        let itemId = $(this).val();

                        let categorySelect = row.find(".category-select");
                        let brandSelect = row.find('select[name*="[brand_id]"]');
                        let unitSelect = row.find('select[name*="[unit_id]"]');

                        if (itemId) {

                            row.find('.purchaseprice').val(purchaseprice || 0);
                            row.find('.sellingprice').val(sellingprice || 0);
                            // Populate Category
                            if (categoryId) {
                                let cat = categories.find(c => c.id == categoryId);
                                if (cat) {
                                    categorySelect.html(`<option value="${cat.id}">${cat.name}</option>`);
                                    if (window.reinitSelect2) window.reinitSelect2(categorySelect);
                                    categorySelect.val(categoryId).trigger('change', [{
                                        fromItem: true
                                    }]);
                                }
                            } else {
                                categorySelect.html('<option value="">Select Category</option>');
                                if (window.reinitSelect2) window.reinitSelect2(categorySelect);
                                categorySelect.val("").trigger('change', [{
                                    fromItem: true
                                }]);
                            }

                            // Populate Brand
                            if (brandId) {
                                let brand = brands.find(b => b.id == brandId);
                                if (brand) {
                                    brandSelect.html(`<option value="${brand.id}">${brand.name}</option>`);
                                    if (window.reinitSelect2) window.reinitSelect2(brandSelect);
                                    brandSelect.val(brandId).trigger('change');
                                }
                            } else {
                                brandSelect.html('<option value="">Select Brand</option>');
                                if (window.reinitSelect2) window.reinitSelect2(brandSelect);
                                brandSelect.val("").trigger('change');
                            }

                            // Populate Unit
                            if (unitId) {
                                let unit = units.find(u => u.id == unitId);
                                if (unit) {
                                    unitSelect.html(`<option value="${unit.id}">${unit.name}</option>`);
                                    if (window.reinitSelect2) window.reinitSelect2(unitSelect);
                                    unitSelect.val(unitId).trigger('change');
                                }
                            } else {
                                unitSelect.html('<option value="">Select Unit</option>');
                                if (window.reinitSelect2) window.reinitSelect2(unitSelect);
                                unitSelect.val("").trigger('change');
                            }
                        } else {
                            // Clear everything
                            categorySelect.html('<option value="">Select Category</option>');
                            if (window.reinitSelect2) window.reinitSelect2(categorySelect);
                            categorySelect.val("").trigger('change', [{
                                fromItem: true
                            }]);

                            brandSelect.html('<option value="">Select Brand</option>');
                            if (window.reinitSelect2) window.reinitSelect2(brandSelect);
                            brandSelect.val("").trigger('change');

                            unitSelect.html('<option value="">Select Unit</option>');
                            if (window.reinitSelect2) window.reinitSelect2(unitSelect);
                            unitSelect.val("").trigger('change');

                            row.find('input[name*="[qty]"]').val("");
                            row.find('input[name*="[remark]"]').val("");
                        }

                        updateDropdowns();
                    });

                    // Kit <option> list used by the "Kit" rows in the unified
                    // component grid above (Item / Kit are now one repeater).
                    const kitOptions = `@foreach ($kits as $k)<option value="{{ $k->id }}">{{ $k->kit_name }}</option>@endforeach`;

                    // Prevent Double Click on Form Submit
                    $(document).on('submit', 'form', function() {
                        $(this).find('button[type="submit"]').prop('disabled', true).html(
                            '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> SAVING...'
                        );
                    });
                </script>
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

                    });
                </script>

                <script>
                    function calculateTotals() {

                        let totalPurchase = 0;
                        let totalSelling = 0;

                        $('.item-row').each(function() {

                            let qty = parseFloat($(this).find('input[name*="[qty]"]').val()) || 0;

                            let purchasePrice = parseFloat($(this).find('.purchaseprice').val()) || 0;

                            let sellingPrice = parseFloat($(this).find('.sellingprice').val()) || 0;

                            totalPurchase += qty * purchasePrice;
                            totalSelling += qty * sellingPrice;

                        });

                        $('#total_purchase_price').val(totalPurchase.toFixed(2));
                        $('#total_selling_price').val(totalSelling.toFixed(2));
                        $('#kit_price').val(totalSelling.toFixed(2));
                    }

                    // qty / price change
                    $(document).on('keyup change', '.purchaseprice, .sellingprice, input[name*="[qty]"]', function() {
                        calculateTotals();
                    });

                    // item ajax load ke baad
                    $(document).on('change', '.item', function() {

                        let item_id = $(this).val();
                        let row = $(this).closest('.item-row');

                        if (item_id != '') {

                            $.ajax({
                                url: '/get-itemkitpricemaster/' + item_id,
                                type: 'GET',

                                success: function(response) {

                                    row.find('.sellingprice').val(response.selling_price);
                                    row.find('.purchaseprice').val(response.purchase_price);

                                    calculateTotals();
                                },

                                error: function() {

                                    row.find('.sellingprice').val('');
                                    row.find('.purchaseprice').val('');

                                    calculateTotals();
                                }
                            });

                        } else {

                            row.find('.sellingprice').val('');
                            row.find('.purchaseprice').val('');

                            calculateTotals();
                        }

                    });

                    // row remove
                    $(document).on('click', '.remove-row', function() {
                        setTimeout(() => {
                            calculateTotals();
                        }, 100);
                    });
                </script>
            </form>

        </section>

    </main>


@endsection
