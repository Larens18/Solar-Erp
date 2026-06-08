@extends('layouts.main')
@section('title', ' User Management- BMS')
@section('content')
    <main id="main" class="main">

        @include('partials.alert.index')

        <div class="dashboard-header pagetitle">
            <h1>User Management Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">User Management</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            
                            <div class="row pt-2 mb-3">
                                <div class="col-md-6 col-sm-12">
                                    <h4 class="text-primary h4">User Management List</h4>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end">
                                    @can('UserManagement-Create')
                                        <a class="btn btn-primary" href="{{ route('users.create') }}">
                                            <i class="bi bi-plus-circle"></i> Add New User
                                        </a>
                                    @endcan
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="User_Management_table" class="table table-bordered table-hover align-middle"
                                    style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">S.No</th>
                                            <th class="text-center">Name</th>
                                            <th class="text-center">Role</th>
                                            <th class="text-center">Mobile No.</th>
                                            <th class="text-center">Email</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $key => $user)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td><strong>{{ $user->first_name }} {{ $user->last_name }}</strong></td>
                                                <td >
                                                    @if (!empty($user->getRoleNames()))
                                                        @foreach ($user->getRoleNames() as $v)
                                                            <span class="badge rounded-pill bg-primary-light text-primary border border-primary px-2">{{ $v }}</span>
                                                        @endforeach
                                                    @endif
                                                </td>
                                                <td>{{ $user->mobile }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td class="text-center">
                                                    @if ($user->deleted_at == null)
                                                        <span class="badge rounded-pill bg-success-light text-success border border-success px-3">
                                                            Active
                                                        </span>
                                                    @else
                                                        <span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">
                                                            Inactive
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="dropdown">
                                                        <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown" data-bs-boundary="viewport">
                                                            <i class="bi bi-three-dots-vertical"></i>
                                                        </a>
                                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                            @can('UserManagement-View')
                                                                <li> 
                                                                    <a class="dropdown-item" href="{{ route('users.show', $user->id) }}">
                                                                        <i class="bi bi-eye text-info me-2"></i> View
                                                                    </a>
                                                                </li>
                                                            @endcan

                                                            @can('UserManagement-Edit')
                                                                @if ($user->id != 1 && $user->deleted_at == null)
                                                                    <li>
                                                                        <a class="dropdown-item" href="{{ route('users.edit', $user->id) }}">
                                                                            <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                                                                        </a>
                                                                    </li>
                                                                @endif
                                                            @endcan

                                                            @if ($user->id != 1)
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    @if ($user->deleted_at != null)
                                                                        @can('UserManagement-Active')
                                                                            <form method="POST" action="{{ route('users.resoter', $user->id) }}" class="d-inline">
                                                                                @csrf @method('DELETE')
                                                                                <button type="button" class="dropdown-item text-success activate-button">
                                                                                    <i class="bi bi-arrow-counterclockwise me-2"></i> Activate
                                                                                </button>
                                                                            </form>
                                                                        @endcan
                                                                    @else
                                                                        @can('UserManagement-Inactive')
                                                                            <form method="POST" action="{{ route('users.destroy', $user->id) }}" class="d-inline">
                                                                                @csrf @method('DELETE')
                                                                                <button type="button" class="dropdown-item text-danger inactive-button">
                                                                                    <i class="bi bi-slash-circle me-2"></i> Inactive
                                                                                </button>
                                                                            </form>
                                                                        @endcan
                                                                    @endif
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </td>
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
@endsection
