@extends('layouts.main')
@section('title', 'Project Name Details')
@section('content')
    <main id="main" class="main">
         @include('partials.card_header', [
            'title' => 'Project Name Details',
            'breadcrumbs' => [
                'Project Name Master' => route('project-name-master.index'),
                'Details' => null,
            ],
            'back_url' => route('project-name-master.index'),
            'edit_url' => null,
            'edit_label' => 'Edit Project Name'
        ])

        @include('partials.alert.index')

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0">Project Name Information</h4>
                                <div>
                                    @if ($project->deleted_at == null)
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
                                            <th style="width: 30%; background-color: #f8f9fa;">Project Name</th>
                                            <td><strong>{{ $project->name }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Project Name Code</th>
                                            <td>{{ $project->project_name_code }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Scheme Name</th>
                                            <td>{{ $project->scheme_name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Project Type</th>
                                            <td>{{ $project->project_type ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Remark</th>
                                            <td>{{ $project->remark ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created By</th>
                                            <td>{{ $project->creator->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $project->created_at ? $project->created_at->format('d M, Y | h:i A') : 'N/A' }}</td>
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
