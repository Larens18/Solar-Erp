@php $i = $rIndex ?? 0; @endphp
{{--
    One kit component row. A row is either an ITEM (posts to
    category_id[i][...]) or a KIT (posts to sub_kits[i][...]). The
    KitMasterController already iterates both arrays, so this keeps the
    old single-grid "Item / Kit" picker working hand-in-hand with the
    BOM kit-expansion logic — no controller change needed.
--}}
<div class="row g-3 align-items-end item-row component-row mb-3 p-2 border rounded" data-rindex="{{ $i }}">

    {{-- TYPE --}}
    <div class="col-md-1">
        <label class="fw-bold">Type</label>
        <select class="form-select row-type">
            <option value="item" selected>Item</option>
            <option value="kit">Kit</option>
        </select>
    </div>

    {{-- ===================== ITEM FIELDS ===================== --}}
    <div class="col-md-2 fld-item">
        <label class="fw-bold">Item <span class="text-danger">*</span></label>
        <select name="category_id[{{ $i }}][item_id]" class="form-select select2 item" required>
            <option value="">Select Item</option>
            @foreach ($items as $item)
                <option value="{{ $item->id }}" data-category="{{ $item->category_id }}"
                    data-brand="{{ $item->brand_id }}" data-unit="{{ $item->unit_id }}"
                    data-purchaseprice="{{ $item->purchase_price }}" data-sellingprice="{{ $item->selling_price }}">
                    {{ $item->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2 fld-item">
        <label class="fw-bold">Category <span class="text-danger">*</span></label>
        <select name="category_id[{{ $i }}][category_id]" class="form-select select2 category-select"
            data-placeholder="Select Category" required>
            <option value="">Select Category</option>
        </select>
    </div>

    <div class="col-md-1 fld-item">
        <label class="fw-bold">Brand <span class="text-danger">*</span></label>
        <select name="category_id[{{ $i }}][brand_id]" class="form-select select2"
            data-placeholder="Select Brand" required>
            <option value="">Select Brand</option>
        </select>
    </div>

    <div class="col-md-1 fld-item">
        <label class="fw-bold">Qty <span class="text-danger">*</span></label>
        <input type="text" name="category_id[{{ $i }}][qty]" class="form-control"
            oninput="without_decimal(this)" placeholder="Enter Qty" required>
    </div>

    <div class="col-md-1 fld-item">
        <label class="fw-bold">Purchase Price<span class="text-danger">*</span></label>
        <input type="text" name="category_id[{{ $i }}][purchaseprice]"
            class="form-control purchaseprice" oninput="two_decimal(this)" placeholder="Enter Purchase Price" required>
    </div>

    <div class="col-md-1 fld-item">
        <label class="fw-bold">Selling Price<span class="text-danger">*</span></label>
        <input type="text" name="category_id[{{ $i }}][sellingprice]"
            class="form-control sellingprice" oninput="two_decimal(this)" placeholder="Enter Selling Price" required>
    </div>

    <div class="col-md-1 fld-item">
        <label class="fw-bold">Unit <span class="text-danger">*</span></label>
        <select name="category_id[{{ $i }}][unit_id]" class="form-select select2"
            data-placeholder="Select Unit" required>
            <option value="">Select Unit</option>
        </select>
    </div>

    <div class="col-md-1 fld-item">
        <label class="fw-bold">Remark</label>
        <input type="text" name="category_id[{{ $i }}][remark]" class="form-control">
    </div>

    {{-- ===================== KIT FIELDS (disabled until Type=Kit) ===================== --}}
    <div class="col-md-4 fld-kit d-none">
        <label class="fw-bold">Kit <span class="text-danger">*</span></label>
        <select name="sub_kits[{{ $i }}][kit_id]" class="form-select select2 subkit-select" disabled>
            <option value="">Select Kit</option>
            @foreach ($kits as $k)
                <option value="{{ $k->id }}">{{ $k->kit_name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2 fld-kit d-none">
        <label class="fw-bold">Qty <span class="text-danger">*</span></label>
        <input type="text" name="sub_kits[{{ $i }}][qty]" class="form-control"
            value="1" oninput="without_decimal(this)" disabled>
    </div>

    <div class="col-md-4 fld-kit d-none">
        <label class="fw-bold">Remark</label>
        <input type="text" name="sub_kits[{{ $i }}][remark]" class="form-control" disabled>
    </div>

    {{-- BUTTONS --}}
    <div class="col-md-1 d-flex gap-1">
        <button type="button" class="btn btn-success add-row">+</button>
        <button type="button" class="btn btn-danger remove-row">-</button>
    </div>
</div>
