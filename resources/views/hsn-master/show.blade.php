@extends('layouts.main')

@section('title', 'HSN Details')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'HSN Details',
            'breadcrumbs' => [
                'HSN Master' => route('hsn-masters.index'),
                'Details' => null,
            ],
            'back_url' => route('hsn-masters.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0">HSN Information</h4>
                                <div>
                                    @if ($hsnMaster->deleted_at == null)
                                        <span class="badge rounded-pill bg-success-light text-success border border-success px-3">Active</span>
                                    @else
                                        <span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">Inactive</span>
                                    @endif
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th style="width: 35%; background-color: #f8f9fa;">HSN Code</th>
                                            <td><strong>{{ $hsnMaster->hsn_code }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">GST (%)</th>
                                            <td>
                                                <span class="badge border-primary border text-primary px-3 py-1">
                                                    {{ number_format($hsnMaster->gst, 2) }}%
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Effective Date</th>
                                            <td>
                                                {{-- <span class="badge border-primary border text-primary px-3 py-1"> --}}
                                                    <strong>{{ \Carbon\Carbon::parse($hsnMaster->effective_date)->format('d-M-y') }}</strong>

                                                {{-- </span> --}}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Remark</th>
                                            <td>
                                                @if($hsnMaster->remark)
                                                    {!! nl2br(e($hsnMaster->remark)) !!}
                                                @else
                                                    <span class="text-muted">No remark provided</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created By</th>
                                            <td>
                                                {{ $hsnMaster->creator->first_name ?? 'N/A' }}
                                                {{ $hsnMaster->creator->last_name ?? '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $hsnMaster->created_at ? $hsnMaster->created_at->format('d M, Y | h:i A') : 'N/A' }}</td>
                                        </tr>
                                        @if($hsnMaster->updated_at && $hsnMaster->updated_at != $hsnMaster->created_at)
                                            <tr>
                                                <th style="background-color: #f8f9fa;">Last Updated</th>
                                                <td>{{ $hsnMaster->updated_at->format('d M, Y | h:i A') }}</td>
                                            </tr>
                                        @endif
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
