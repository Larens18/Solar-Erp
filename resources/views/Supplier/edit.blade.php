@extends('layouts.main')
@section('title', 'Edit Supplier Master')
@section('content')
    <main id="main" class="main">



        @include('partials.card_header', [
            'title' => 'Edit Supplier',
            'breadcrumbs' => [
                'Supplier' => route('supplier.index'),
                'Edit' => null,
            ],
            'back_url' => route('supplier.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            {{-- Update route aur Method PUT ka dhyaan rakhein --}}
            <form action="{{ route('supplier.update', $supplier->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-lg-12">
                        {{-- ✅ SECTION 1 : Supplier Details --}}
                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Supplier DETAILS</h5>

                            </div>
                            <div class="row card-body pt-4">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label mb-0"><strong>Supplier Name <span
                                                class="text-danger">*</span></strong></label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', $supplier->name) }}" required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label mb-0"><strong>Mobile <span
                                                class="text-danger">*</span></strong></label>
                                    <input type="text" name="mobile" class="form-control" oninput="for_mobile_no(this)"
                                        value="{{ old('mobile', $supplier->mobile) }}" required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label mb-0"><strong>Email</strong></label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email', $supplier->email) }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label mb-0"><strong>GST No</strong></label>
                                    <input type="text" name="gst_no" class="form-control"
                                        value="{{ old('gst_no', $supplier->gst_no) }}" maxlength="15">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label mb-0"><strong>Address</strong></label>
                                    <input type="text" name="main_address" class="form-control"
                                        value="{{ old('main_address', $supplier->main_address) }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label mb-0"><strong>Remarks</strong></label>
                                    <input type="text" name="remarks" class="form-control"
                                        value="{{ old('remarks', $supplier->remarks) }}">
                                </div>
                            </div>
                        </div>

                        {{-- ✅ SECTION 2 : Contact Person Details (Edit mode) --}}
                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Contact Person DETAILS</h5>
                            </div>
                            <div class=" ">
                                {{-- Edit partial mein purana data load hona chahiye --}}
                                @include('partials.contact_person.edit', [
                                    'contacts' => $supplier->contacts,
                                ])
                            </div>
                        </div>

                        {{-- ✅ SECTION 3 : Address Details --}}
                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Address Details</h5>
                            </div>
                            <div class="row card-body pt-4">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label mb-0"><strong>Address</strong></label>
                                    <input type="text" name="address" class="form-control"
                                        value="{{ old('address', $supplier->address) }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="form-label mb-0"><strong>Pincode</strong></label>
                                    <input type="text" name="pincode" oninput="for_pincode(this)" class="form-control"
                                        value="{{ old('pincode', $supplier->pincode) }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="form-label mb-0"><strong>State</strong></label>
                                    <select name="state" onchange="get_city_list('delivery')" class="form-select select2"
                                        id="delivery_state">
                                        <option value="">Select State</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->state }}"
                                                {{ $supplier->state == $state->state ? 'selected' : '' }}>
                                                {{ $state->state }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="form-label mb-0"><strong>City</strong></label>
                                    <select name="city" class="form-select select2" id="delivery_city">
                                        <option value="{{ $supplier->city }}">{{ $supplier->city }}</option>
                                        {{-- AJAX se baki cities load hongi --}}
                                    </select>
                                </div>
                            </div>

                            {{-- Form Actions --}}
                            <div class="col-12 text-center mt-4 mb-3">
                                <a href="{{ route('supplier.index') }}"
                                    class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                                <button type="submit" class="btn btn-black bg-primary text-white px-5 py-2 fw-bold shadow">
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
        // City list logic same rahegi
        function get_city_list(type) {
            let state_id = $('#' + type + '_state').val();
            if (!state_id) {
                $('#' + type + '_city').html('<option value="">Select City</option>');
                return;
            }
            $.ajax({
                url: "{{ url('get_city_list') }}",
                method: "POST",
                data: {
                    state_id: state_id,
                    "_token": "{{ csrf_token() }}"
                },
                success: function(res) {
                    let data = JSON.parse(res);
                    let htmldata = '<option value="">Select City</option>';
                    data.forEach(item => {
                        htmldata += `<option value="${item.city}">${item.city}</option>`;
                    });
                    $('#' + type + '_city').html(htmldata);
                }
            });
        }
    </script>
@endsection
