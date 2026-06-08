@extends('layouts.main')
@section('title', 'Item Details')

@section('content')
    <main id="main" class="main">
        {{-- <div class="dashboard-header pagetitle">
            <h1>Item Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('item-master.index') }}">Item Master</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ol>
            </nav>
        </div> --}}


         @include('partials.card_header', [
            'title' => 'Item Details',
            'breadcrumbs' => [
                'Item Master' => route('item-master.index'),
                'Details' => null,
            ],
            'back_url' => route('item-master.index'),
            // 'edit_url' => $item->deleted_at == null ? route('item-master.edit',$item->id) : null,
            // 'edit_label' => 'Edit Item'
        ])

        @include('partials.alert.index')

        {{-- <section class="section">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body d-flex justify-content-end py-3">
                            <a href="{{ route('item-master.index') }}" class="btn btn-secondary me-2 shadow-sm">
                                <i class="bi bi-arrow-left"></i> Back to List
                            </a>
                            @if ($item->deleted_at == null)
                                <a href="{{ route('item-master.edit', $item->id) }}" class="btn btn-primary shadow-sm">
                                    <i class="bi bi-pencil-square"></i> Edit Item
                                </a>
                            @endif
                        </div>
                    </div>
                </div> --}}

                {{-- Item Information Card --}}
                <div class="col-lg-12">
                    <div class="card pt-4 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0 text-primary">Item Information</h4>
                                <div>
                                    @if ($item->deleted_at == null)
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
                                <table class="table table-bordered align-middle">
                                    <tbody>
                                        <tr>
                                            <th style="width: 30%; background-color: #f8f9fa;">Item Name</th>
                                            <td class="fw-bold">{{ $item->name }}</td>
                                        </tr>

                                        <tr>
                                            <th style="background-color: #f8f9fa;">Category</th>
                                            <td>{{ $item->category->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Brand</th>
                                            <td>{{ $item->brand->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Unit of Measure</th>
                                            <td>
                                                @if ($item->unit)
                                                    {{ $item->unit->name }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">HSN Code</th>
                                            <td>
                                                <span class="badge border-primary border text-primary">
                                                    {{ $item->hsn_code ?? 'N/A' }}
                                                </span>
                                            </td>
                                        </tr>
                                          <tr>
                                           
                                                 <tr>
                                            <th style="background-color: #f8f9fa;">GST %</th>
                                            <td> {{ $item->getHsnGstDetails()['gst'] ?? '0' }}  %  <br><samp class="text-success">Effective From  {{ $item->getHsnGstDetails()['effective_date_formatted'] ?? '' }}</samp> </td>
                                        </tr>
                                               
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Purchase Price</th>
                                            <td>{{ $item->purchase_price ?? ''  }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Margin %</th>
                                            <td>{{ $item->margin_percentage ?? ''  }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Selling Price</th>
                                            <td>{{ $item->selling_price ?? ''  }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $item->created_at ? $item->created_at->format('d M, Y | h:i A') : 'N/A' }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- Remarks Section --}}
                            <div class="mt-4 p-3 bg-light rounded border-start border-4 border-primary">
                                <h6 class="fw-bold"><i class="bi bi-info-circle me-2"></i>Remarks / Description:</h6>
                                <p class="mb-0 text-dark">{{ $item->remarks ?? 'No specific description available' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
