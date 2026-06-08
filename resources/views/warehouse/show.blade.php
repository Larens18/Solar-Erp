@extends('layouts.main')
@section('title', 'Warehouse Details')
@section('content')
    <main id="main" class="main">
        {{-- <div class="dashboard-header pagetitle">
            <h1>Warehouse Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('warehouse.index') }}">Warehouse Master</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ol>
            </nav>
        </div> --}}
         @include('partials.card_header', [
            'title' => 'Warehouse Details',
            'breadcrumbs' => [
                'Warehouse Master' => route('warehouse.index'),
                'Details' => null,
            ],
            'back_url' => route('warehouse.index'),
            // 'edit_url' => $warehouse->deleted_at == null ? route('warehouse.edit', $warehouse->id) : null,
            // 'edit_label' => 'Edit Warehouse'
        ])

        @include('partials.alert.index')

        {{-- <section class="section">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body d-flex justify-content-end py-3">
                            <a href="{{ route('warehouse.index') }}" class="btn btn-secondary me-2">
                                <i class="bi bi-arrow-left"></i> Back to List
                            </a> --}}
                            {{-- @if ($warehouse->deleted_at == null)
                                <a href="{{ route('warehouse.edit', $warehouse->id) }}" class="btn btn-primary">
                                    <i class="bi bi-pencil-square"></i> Edit Warehouse
                                </a>
                            @endif --}}
                        {{-- </div>
                    </div>
                </div> --}}

                {{-- Left Side: Basic Info --}}
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0">Warehouse Information</h4>
                                <div>
                                    @if ($warehouse->deleted_at == null)
                                       <span class="badge rounded-pill bg-success-light text-success border border-success px-3">
                                                           Active
                                                        </span>
                                                    @else
                                                        <span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">
                                                          Inactive
                                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th style="width: 30%; background-color: #f8f9fa;">Warehouse Name</th>
                                            <td><strong>{{ $warehouse->name }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 30%; background-color: #f8f9fa;">Incharge Name</th>
                                            <td><strong>{{ $warehouse->incharge->first_name }}
                                                    {{ $warehouse->incharge->last_name }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Incharge Mobile No</th>
                                            <td>{{ $warehouse->incharge_mobile_no }}</td>
                                        {{-- </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Warehouse Email</th>
                                            <td>{{ $warehouse->email ?? 'N/A' }}</td>
                                        </tr> --}}
                                        <tr>
                                            <th style="background-color: #f8f9fa;">GST Number</th>
                                            <td><span
                                                    class="badge border-primary border text-primary">{{ $warehouse->gst_no ?? 'N/A' }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">PAN Number</th>
                                            <td>{{ $warehouse->pan ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Address</th>
                                            <td>{{ $warehouse->address }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">City</th>
                                            <td>{{ $warehouse->city }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">State</th>
                                            <td>{{ $warehouse->state }} 
                                                @if($warehouse->stateDetails)
                                                    ({{ $warehouse->stateDetails->state_code }} - {{ $warehouse->stateDetails->gst_state_code }})
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Pincode</th>
                                            <td>{{ $warehouse->pincode }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Remarks</th>
                                            <td>{{ $warehouse->remarks ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created By</th>
                                            <td>{{ $warehouse->creator->first_name ?? 'N/A' }} {{ $warehouse->creator->last_name ?? '' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $warehouse->created_at ? $warehouse->created_at->format('d M, Y | h:i A') : 'N/A' }}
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
@endsection
