@extends('layouts.main')

@section('title', 'Category Details')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Category Details',
            'breadcrumbs' => [
                'Item Category Master' => route('categories.index'),
                'Details' => null,
            ],
            'back_url' => route('categories.index'),
            // 'edit_url' => $category->deleted_at == null ? route('categories.edit', $category->id) : null,
            // 'edit_label' => 'Edit Category'
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0">Category Information</h4>
                                <div>
                                    @if ($category->deleted_at == null)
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
                                            <th style="width: 35%; background-color: #f8f9fa;">Category Name</th>
                                            <td><strong>{{ $category->name }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Category Code</th>
                                            <td><span class="badge border-primary border text-primary">{{ $category->category_code }}</span></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Remark</th>
                                            <td>{!! nl2br(e($category->remark ?? 'N/A')) !!}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created By</th>
                                            <td>
                                                {{ $category->creator->first_name ?? 'System' }}
                                                {{ $category->creator->last_name ?? '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $category->created_at ? $category->created_at->format('d M, Y | h:i A') : 'N/A' }}</td>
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
