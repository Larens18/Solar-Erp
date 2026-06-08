@extends('layouts.main')
@section('title', 'Packing list')

@section('content')
    <main id="main" class="main">
        <style>
            td {
                white-space: nowrap;
                text-align: center;
            }

            th {
                white-space: nowrap;
                text-align: center !important;
            }
        </style>
        <div class="dashboard-header pagetitle">
            <h1>Packing list Management</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Packing list</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="border-0 shadow-sm card">
                        <div class="card-body">
                            {{-- Header Section --}}
                            <div class="pt-3 mb-4 d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 card-title">
                                    <i class="bi bi-file-earmark-text me-2 text-primary"></i>Packing list List
                                </h5>
                                @can('Packing-List-Create')
                                <a class="shadow-sm btn btn-primary" href="{{ route('dealer.packing-lists.create') }}"
                                    style="margin-right: 30px;">
                                    <i class="bi bi-plus-circle"></i> New Packing list
                                </a>
                                @endcan
                            </div>

                            <div class="table-responsive">
                                <table id="PackingList_table" class="table align-middle table-bordered ">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>#</th=>
                                            <th>Packing Number</th>
                                            <th>SO Number</th>
                                            <th>Type</th>
                                            <th>Item / Kit</th>
                                            <th>HSN</th>
                                            <th>Qty</th>
                                            <th >Unit</th>
                                            <th >Rate (₹)</th>
                                            <th>Taxable</th>
                                            <th >GST %</th>
                                            <th>Total</th>
                                            <th>Start Date </th>
                                            <th>End Date</th>
                                            <th class="">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($packinglists as $packinglist)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $packinglist->packing_number }}</td>
                                                <td>{{ $packinglist->packing_number }}</td>
                                                <td>{{ $packinglist->type }}</td>
                                                <td>{{ $packinglist->ref_id }} {{ $packinglist->category_capacity }}</td>
                                                <td>{{ $packinglist->hsn_code }}</td>
                                                <td>{{ $packinglist->qty }}</td>
                                                <td>{{ $packinglist->unit }}</td>
                                                <td>{{ $packinglist->so_price }}</td>
                                                <td>{{ $packinglist->sub_total }}</td>
                                                <td>{{ $packinglist->gst_percent }}</td>
                                                <td>{{ $packinglist->total_amount }}</td>
                                                <td>{{ $packinglist->statr_date }}</td>
                                                <td>{{ $packinglist->end_date }}</td>
                                                <td>{{ $packinglist->end_date }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div class="modal fade" id="itemsModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Enquiry Items</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" style="overflow-x: scroll;">
                    <div id="itemsLoader" class="text-center">Loading...</div>
                    <div id="itemsContent" style="display:none;"></div>
                </div>

            </div>
        </div>
    </div>
    <script>
        var $dropdownMenu;
        $(document).on('show.bs.dropdown', '.table-responsive', function(e) {
            $dropdownMenu = $(e.target).closest('.dropdown').find('.dropdown-menu');
            $('body').append($dropdownMenu.detach());
            var eOffset = $(e.target).offset();
            $dropdownMenu.css({
                'display': 'block',
                'top': eOffset.top + $(e.target).outerHeight(),
                'left': eOffset.left - $dropdownMenu.outerWidth() + $(e.target).outerWidth(),
                'right': 'auto',
                'position': 'absolute',
                'z-index': 9999,
                'min-width': '150px'
            });
        });

        $(document).on('hide.bs.dropdown', '.table-responsive', function(e) {
            if ($dropdownMenu) {
                $(e.target).closest('.dropdown').append($dropdownMenu.detach());
                $dropdownMenu.hide();
            }
        });

        $(window).on('resize', function() {
            $('.dropdown-menu.show').removeClass('show').hide();
        });
        $(document).on('click', '.open-items-modal', function() {

            let enquiryId = $(this).data('id');

            $('#itemsModal').modal('show');
            $('#itemsLoader').show();
            $('#itemsContent').hide().html('');

            $.ajax({
                url: '/enquiry/' + enquiryId + '/items',
                type: 'GET',
                success: function(data) {

                    let html = '';
                    let items = data.items;
                    let total = data.total ?? 0;

                    if (items.length > 0) {

                        html += `<table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Kit / Item</th>
                            <th>Category / Capacity</th>
                            <th>HSN Code</th>
                            <th>Qty</th>
                            <th>Unit</th>
                            <th>Approx Rate</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>`;

                        items.forEach(function(item) {
                            html += `<tr>
                        <td>${item.type}</td>
                        <td>${item.item_name}</td>
                        <td>${item.category_capacity ?? ''}</td>
                        <td>${item.hsn_code ?? ''}</td>
                        <td>${item.qty}</td>
                        <td>${item.unit}</td>
                        <td>${item.rate}</td>
                        <td>${item.amount}</td>
                    </tr>`;
                        });

                        // ✅ FOOTER TOTAL
                        html += `<tr>
                    <td colspan="7" class="text-end fw-bold">Total</td>
                    <td class="fw-bold">₹ ${parseFloat(total).toFixed(2)}</td>
                </tr>`;

                        html += `</tbody></table>`;
                    } else {
                        html = `<p class="text-center text-muted">No items found</p>`;
                    }

                    $('#itemsLoader').hide();
                    $('#itemsContent').html(html).show();
                },
                error: function() {
                    $('#itemsLoader').hide();
                    $('#itemsContent').html('<p class="text-danger">Failed to load data</p>').show();
                }
            });
        });
    </script>
    {{-- ===== FOLLOW UP MODAL ===== --}}
    <div class="modal fade" id="followUpModal" tabindex="-1" aria-labelledby="followUpModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 560px;">
            <div class="overflow-hidden border-0 shadow-lg modal-content rounded-4">

                {{-- Header --}}
                <div class="px-4 pt-4 pb-0 border-0 modal-header">
                    <div class="w-100">
                        <h5 class="modal-title fw-bold fs-5" id="followUpModalLabel">
                            Follow Up [<span id="fu_enq_no" class="text-primary"></span>]
                        </h5>
                        <hr class="mt-2 mb-0">
                    </div>
                    <button type="button" class="top-0 mt-3 btn-close position-absolute end-0 me-3" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                {{-- Body --}}
                <form id="followUpForm" method="POST">
                    @csrf
                    <div class="px-4 py-3 modal-body">

                        {{-- Dealer Name --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Dealer Name</label>
                            <input type="text" id="fu_dealer_name" class="text-center form-control bg-light fw-semibold"
                                readonly style="cursor:default; border: 1px solid #dee2e6;">
                        </div>

                        {{-- Follow-Up Date --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">
                                Follow-Up Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="followup_date" id="fu_date" class="form-control" required>
                        </div>

                        {{-- Next Follow-Up Date --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Next Follow-Up Date</label>
                            <input type="date" name="next_followup_date" id="fu_next_date" class="form-control">
                        </div>

                        {{-- Remarks --}}
                        <div class="mb-2">
                            <label class="form-label fw-semibold text-dark">Remarks</label>
                            <textarea name="remarks" id="fu_remarks" class="form-control" rows="4" placeholder="Enter remarks..."
                                style="resize:none;"></textarea>
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="gap-2 px-4 pb-4 border-0 modal-footer">
                        <button type="button" class="px-5 btn btn-outline-secondary fw-semibold"
                            data-bs-dismiss="modal">CLOSE</button>
                        <button type="submit" class="px-5 text-white btn fw-semibold"
                            style="background:#1a1a2e;">SUBMIT</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function openFollowUpModal(enquiryId, enqNo, dealerName) {
            document.getElementById('fu_enq_no').textContent = enqNo;
            document.getElementById('fu_dealer_name').value = dealerName;
            document.getElementById('fu_date').value = '';
            document.getElementById('fu_next_date').value = '';
            document.getElementById('fu_remarks').value = '';

            const form = document.getElementById('followUpForm');
            form.action = '/enquiry/' + enquiryId + '/followup';

            const modal = new bootstrap.Modal(document.getElementById('followUpModal'));
            modal.show();
        }
    </script>
@endpush
