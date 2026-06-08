@extends('layouts.main')
@section('title', 'Supplier Master')
@section('content')
    <main id="main" class="main">

     

           @include('partials.card_header', [
            'title' => 'Create Supplier Master',
            'breadcrumbs' => [
                'Supplier' => route('supplier.index'),
                'Create' => null,
            ],
            'back_url' => route('supplier.index'),
        ])

        @include('partials.alert.index')
        <section class="section">
            <form action="{{ route('supplier.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        {{-- ✅ SECTION 1 : Supplier Details --}}
                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Supplier Details</h5>
                               
                            </div>
                            <div class="row card-body pt-4">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label mb-0"><strong>Supplier Name <span
                                                class="text-danger">*</span></strong></label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter Name"
                                        required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label mb-0"><strong>Mobile <span
                                                class="text-danger">*</span></strong></label>
                                    <input type="text" name="mobile" class="form-control" oninput="for_mobile_no(this)"
                                        placeholder="Enter Mobile" required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label mb-0"><strong>Email</strong></label>
                                    <input type="email" name="email" class="form-control" placeholder="Enter Email">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label mb-0"><strong>GST No</strong></label>
                                    <input type="text" name="gst_no" class="form-control" placeholder="Enter GST No"
                                        maxlength="15">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label mb-0"><strong>Remarks</strong></label>
                                    <input type="text" name="remarks" class="form-control" placeholder="Enter Remarks">
                                </div>
                            </div>
                        </div>

                        {{-- ✅ SECTION 2 : Contact Person Details (Repeater ready) --}}
                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Contact Person Details</h5>
                            </div>
                            <div class=" ">
                                @include('partials.contact_person.create')
                                {{-- Make sure your partial has Name, Mobile, Email and Add/Remove buttons --}}
                            </div>
                        </div>

                        {{-- ✅ SECTION 3 : Address Details (Pincode, State, City) --}}
                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Address Details</h5>
                            </div>
                            <div class="row card-body pt-4">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label mb-0"><strong>Address</strong></label>
                                    <input type="text" name="address" class="form-control" placeholder="Full Address">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="form-label mb-0"><strong>Pincode</strong></label>
                                    <input type="text" name="pincode" oninput="for_pincode(this)" class="form-control"
                                        placeholder="6 Digit Pincode">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="form-label mb-0"><strong>State</strong></label>
                                    <select name="state" onchange="get_city_list('delivery')" class="form-select select2"
                                        id="delivery_state">
                                        <option value="">Select State</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->state }}">{{ $state->state }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="form-label mb-0"><strong>City</strong></label>
                                    <select name="city" class="form-select select2" id="delivery_city">
                                        <option value="">Select City</option>
                                    </select>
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

    {{-- JS same rahega city list ke liye --}}
    <script>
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
                    if (data && Array.isArray(data)) {
                        data.forEach(item => {
                            htmldata += `<option value="${item.city}">${item.city}</option>`;
                        });
                    }
                    $('#' + type + '_city').html(htmldata);
                }
            });
        }
    </script>
@endsection
