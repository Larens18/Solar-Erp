@extends('layouts.main')
@section('title', 'Kit Store')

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
            <h1>Kit Store</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Kit Store</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="border-0 shadow-sm card">
                        <div class="card-body">
                            {{-- Header Section --}}
                            <div class="pt-3 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <h5 class="mb-0 card-title">
                                    <i class="bi bi-box-seam me-2 fs-3 text-primary"></i>Kit Store
                                </h5>

                                <!-- ACTION BUTTONS -->
                                <div class="flex-wrap gap-2 d-flex">
                                    <a href="#" class="shadow-sm btn btn-primary rounded-pill px-4">
                                        <i class="bi bi-arrow-repeat me-1"></i>
                                        Kit Disband to Items
                                    </a>

                                    <a href="#"
                                        class="shadow-sm btn btn-warning rounded-pill px-4 text-dark fw-semibold">
                                        <i class="bi bi-sliders me-1"></i>
                                        Stock Adjustment
                                    </a>

                                    <a href="{{ route('stock-kit.create') }}"
                                        class="shadow-sm btn btn-success rounded-pill px-4">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        Convert Items To Kit
                                    </a>
                                </div>
                            </div>

                            <!-- TABLE -->
                            <div class="table-responsive">

                                <table class="table table-bordered align-middle text-center table-hover">

                                    <thead class="table-light">

                                        <tr>

                                            <th width="70">S.No</th>

                                            <th>Kit Name</th>

                                            <th>Capacity</th>

                                            <th>HSN</th>

                                            <th>GST (%)</th>

                                            <th>Total Items</th>

                                            <th>Available Kits</th>

                                            <th>Stock Value<br>(Kit Price)</th>

                                            <th>Stock Value<br>(Purchase Price)</th>

                                            <th>Stock Value<br>(Selling Price)</th>

                                            <th>Status</th>

                                            <th width="220">Actions</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        <tr>

                                            <td>1</td>

                                            <td>
                                                <div class="fw-semibold">
                                                    Solar Pump Kit 1HP
                                                </div>
                                            </td>

                                            <td>1HP</td>

                                            <td>
                                                <span class="badge bg-success">
                                                    8413
                                                </span>
                                            </td>

                                            <td>
                                                <span class="badge bg-primary">
                                                    18%
                                                </span>
                                            </td>

                                            <td>6</td>

                                            <td class="p-0">

                                                <div class="py-4 text-white fw-bold" style="background:#6d97bf;">

                                                    10

                                                </div>

                                            </td>

                                            <td class="fw-semibold">
                                                ₹ 1,25,000
                                            </td>

                                            <td class="text-danger fw-semibold">
                                                ₹ 1,05,000
                                            </td>

                                            <td class="text-success fw-bold">
                                                ₹ 1,35,000
                                            </td>

                                            <td>
                                                <span class="badge bg-success px-3 py-2">
                                                    Active
                                                </span>
                                            </td>

                                            <td>

                                                <div class="d-grid gap-2">

                                                    <a href="#" class="btn btn-sm btn-outline-primary">

                                                        <i class="bi bi-eye"></i>
                                                        View

                                                    </a>

                                                    <a href="#" class="btn btn-sm btn-outline-warning">

                                                        <i class="bi bi-pencil-square"></i>
                                                        Stock Adjust

                                                    </a>

                                                    <a href="#" class="btn btn-sm btn-outline-danger">

                                                        <i class="bi bi-box-arrow-right"></i>
                                                        Disband to Items

                                                    </a>

                                                </div>

                                            </td>

                                        </tr>

                                        <tr>

                                            <td>2</td>

                                            <td>
                                                <div class="fw-semibold">
                                                    Agriculture Drip Kit
                                                </div>
                                            </td>

                                            <td>3KW</td>

                                            <td>
                                                <span class="badge bg-success">
                                                    8424
                                                </span>
                                            </td>

                                            <td>
                                                <span class="badge bg-primary">
                                                    12%
                                                </span>
                                            </td>

                                            <td>8</td>

                                            <td class="p-0">

                                                <div class="py-4 text-white fw-bold" style="background:#6d97bf;">

                                                    25

                                                </div>

                                            </td>

                                            <td class="fw-semibold">
                                                ₹ 45,000
                                            </td>

                                            <td class="text-danger fw-semibold">
                                                ₹ 39,000
                                            </td>

                                            <td class="text-success fw-bold">
                                                ₹ 52,000
                                            </td>

                                            <td>
                                                <span class="badge bg-success px-3 py-2">
                                                    Active
                                                </span>
                                            </td>

                                            <td>

                                                <div class="d-grid gap-2">

                                                    <a href="#" class="btn btn-sm btn-outline-primary">

                                                        <i class="bi bi-eye"></i>
                                                        View

                                                    </a>

                                                    <a href="#" class="btn btn-sm btn-outline-warning">

                                                        <i class="bi bi-pencil-square"></i>
                                                        Stock Adjust

                                                    </a>

                                                    <a href="#" class="btn btn-sm btn-outline-danger">

                                                        <i class="bi bi-box-arrow-right"></i>
                                                        Disband to Items

                                                    </a>

                                                </div>

                                            </td>

                                        </tr>

                                        <tr>

                                            <td>3</td>

                                            <td>
                                                <div class="fw-semibold">
                                                    Street Light Kit
                                                </div>
                                            </td>

                                            <td>5KW</td>

                                            <td>
                                                <span class="badge bg-success">
                                                    9405
                                                </span>
                                            </td>

                                            <td>
                                                <span class="badge bg-primary">
                                                    18%
                                                </span>
                                            </td>

                                            <td>5</td>

                                            <td class="p-0">

                                                <div class="py-4 text-white fw-bold" style="background:#6d97bf;">

                                                    14

                                                </div>

                                            </td>

                                            <td class="fw-semibold">
                                                ₹ 28,000
                                            </td>

                                            <td class="text-danger fw-semibold">
                                                ₹ 24,000
                                            </td>

                                            <td class="text-success fw-bold">
                                                ₹ 32,000
                                            </td>

                                            <td>
                                                <span class="badge bg-success px-3 py-2">
                                                    Active
                                                </span>
                                            </td>

                                            <td>

                                                <div class="d-grid gap-2">

                                                    <a href="#" class="btn btn-sm btn-outline-primary">

                                                        <i class="bi bi-eye"></i>
                                                        View

                                                    </a>

                                                    <a href="#" class="btn btn-sm btn-outline-warning">

                                                        <i class="bi bi-pencil-square"></i>
                                                        Stock Adjust

                                                    </a>

                                                    <a href="#" class="btn btn-sm btn-outline-danger">

                                                        <i class="bi bi-box-arrow-right"></i>
                                                        Disband to Items

                                                    </a>

                                                </div>

                                            </td>

                                        </tr>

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
                    <h5 class="modal-title">Kit StoreItems</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" style="overflow-x: scroll;">
                    <div id="itemsLoader" class="text-center">Loading...</div>
                    <div id="itemsContent" style="display:none;"></div>
                </div>

            </div>
        </div>
    </div>

    {{-- ===== FOLLOW UP MODAL ===== --}}
    <script>
        $(document).ready(function() {

            $('#stock_item_store_table').DataTable({

                processing: true,

                serverSide: true,

                ajax: "{{ route('item-store.index') }}",

                columns: [

                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },

                    {
                        data: 'item_name',
                        name: 'item_name'
                    },

                    {
                        data: 'category',
                        name: 'category'
                    },

                    {
                        data: 'unit',
                        name: 'unit'
                    },

                    {
                        data: 'hsn',
                        name: 'hsn'
                    },

                    {
                        data: 'available_qty',
                        name: 'available_qty',
                        className: 'text-center'
                    },

                    {
                        data: 'purchase_value',
                        name: 'purchase_value',
                        className: 'text-end'
                    },

                    {
                        data: 'selling_value',
                        name: 'selling_value',
                        className: 'text-end'
                    },

                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }

                ]

            });

        });
    </script>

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
