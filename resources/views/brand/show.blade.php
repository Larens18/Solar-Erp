@extends('layouts.main')

@section('title', 'Brand Details')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Brand Details',
            'breadcrumbs' => [
                'Brand Master' => route('brands.index'),
                'Details' => null,
            ],
            'back_url' => route('brands.index'),
            // 'edit_url' => $brand->deleted_at == null ? route('brands.edit', $brand->id) : null,
            // 'edit_label' => 'Edit Brand'
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0">Brand Information</h4>
                                <div>
                                    @if ($brand->deleted_at == null)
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
                                            <th style="width: 35%; background-color: #f8f9fa;">Brand Name</th>
                                            <td><strong>{{ $brand->name }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Remark</th>
                                            <td>{!! nl2br(e($brand->remark ?? 'N/A')) !!}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created By</th>
                                            <td>
                                                {{ $brand->creator->first_name ?? 'System' }}
                                                {{ $brand->creator->last_name ?? '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $brand->created_at ? $brand->created_at->format('d M, Y | h:i A') : 'N/A' }}</td>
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
