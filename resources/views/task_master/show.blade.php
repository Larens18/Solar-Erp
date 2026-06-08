@extends('layouts.main')
@section('title', 'Task Master Details')
@section('content')
    <main id="main" class="main">
        {{-- <div class="dashboard-header pagetitle">
            <h1>Task Master Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('task-master.index') }}">Task Master</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ol>
            </nav>
        </div> --}}
 @include('partials.card_header', [
            'title' => 'Task Master Details',
            'breadcrumbs' => [
                'Task Master' => route('task-master.index'),
                'Details' => null,
            ],
            'back_url' => route('task-master.index'),
            // 'edit_url' => $taskMaster->deleted_at == null ? route('task-master.edit', $taskMaster->id) : null,
            // 'edit_label' => 'Edit Task'
        ])

        @include('partials.alert.index')
        {{-- <section class="section">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body d-flex justify-content-end py-3">
                            <a href="{{ route('task-master.index') }}" class="btn btn-secondary me-2">
                                <i class="bi bi-arrow-left"></i> Back to List
                            </a>
                            @if ($taskMaster->deleted_at == null)
                                <a href="{{ route('task-master.edit', $taskMaster->id) }}" class="btn btn-primary">
                                    <i class="bi bi-pencil-square"></i> Edit Task
                                </a>
                            @endif
                        </div>
                    </div>
                </div> --}}

                {{-- Left Side: Basic Info --}}
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title p-0">Task Master Information</h4>
                                <div>
                                    @if ($taskMaster->deleted_at == null)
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
                                            <th style="width: 35%; background-color: #f8f9fa;">Project Type</th>
                                            <td><strong>{{ $taskMaster->projectType->name ?? 'N/A' }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Project Name</th>
                                            <td>{{ $taskMaster->projectType->project->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Phase Name</th>
                                            <td>{{ $taskMaster->phase->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #f8f9fa;">Created Date</th>
                                            <td>{{ $taskMaster->created_at ? $taskMaster->created_at->format('d M, Y | h:i A') : 'N/A' }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4 p-3 bg-light rounded">
                                <h6><strong>Remarks:</strong></h6>
                                <p class="mb-0 text-muted">{{ $taskMaster->remark ?? 'No remarks available' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sub Tasks List --}}
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <h4 class="card-title p-0 mb-4">Task Details (Sub-tasks)</h4>
                            <div class="table-responsive">
                                <table class="table table-sm table-striped border">
                                    <thead class="bg-light">
                                        <tr>
                                            <th width="5%">S.No</th>
                                            <th width="30%">Task Name</th>
                                            <th>Description</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($taskMaster->details as $detail)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td><strong>{{ $detail->task_name }}</strong></td>
                                                <td>{{ $detail->description ?? 'N/A' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center text-muted">No task details found
                                                </td>
                                            </tr>
                                        @endforelse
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
