@extends('layouts.main')

@section('title', 'State Details')

@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'State Details',
            'breadcrumbs' => [
                'State Master' => route('states.index'),
                'Details' => null,
            ],
            'back_url' => route('states.index'),
            // 'edit_url' => $state->deleted_at == null ? route('states.edit', $state->id) : null,
            // 'edit_label' => 'Edit State'
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0">State Information</h4>
                                <div>
                                    @if ($state->deleted_at == null)
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Active</span>
                                    @else
                                        <span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i> Inactive</span>
                                    @endif
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th style="width: 35%; background-color: #f8f9fa;">Country</th>
                                            <td><strong>{{ $state->country }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">State Name</th>
                                            <td><strong>{{ $state->name }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">State Code</th>
                                            <td>{{ $state->state_code }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">GST State Code</th>
                                            <td><span class="badge border-primary border text-primary">{{ $state->gst_state_code }}</span></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Remark</th>
                                            <td>{!! nl2br(e($state->remark ?? 'N/A')) !!}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created By</th>
                                            <td>
                                                {{ $state->creator->first_name ?? 'N/A' }}
                                                {{ $state->creator->last_name ?? '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $state->created_at ? $state->created_at->format('d M, Y | h:i A') : 'N/A' }}</td>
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
