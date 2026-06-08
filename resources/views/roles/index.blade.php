@extends('layouts.main')
@section('title', ' Role Management- BMS')
@section('content')
    <main id="main" class="main">



        @if ($message = Session::get('success'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-check check"></i>
                    <div class="message">
                        <span class="text text-1">Success</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif

        @if ($message = Session::get('update'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-check check"></i>
                    <div class="message">
                        <span class="text text-1">Update</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif

        @if ($message = Session::get('delete'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-exclamation exclamation update"></i>
                    <div class="message">
                        <span class="text text-1">Delete</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif

        <div class="dashboard-header pagetitle">
            <h1>Role Management</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Role Management</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">


            <div class="row">

                <div class="col-lg-12">

                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="row ">
                                <div class="col-md-6 col-sm-12">
                                    <div class="pd-20">
                                        <h4 class="text-blue h4">Role Management</h4>

                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end ">

                                    <div class="btn-group">
                                        @can('AccessManagement-Create')
                                            <a class="btn btn-primary mb-4 mr-3 "href="{{ route('roles.create') }}">Add New
                                                Role</a>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                             <!-- Table with stripped rows -->
                             <div class="table-responsive">
                                 <table id="Role_Management_table" class="table table-bordered table-hover align-middle w-100">
                                     <thead class="table-light">
                                         <tr>
                                             <th class="text-center">S.No</th>
                                             <th class="text-center">Name</th>
                                             <th class="text-center">Action</th>
                                         </tr>
                                     </thead>
                                     <tbody>
                                         @foreach ($roles as $role)
                                             <tr id="role_table_td_{{ $role->id }}">
                                                 <td>{{ $loop->iteration }}</td>
                                                 <td>{{ $role->name }}</td>
                                                 <td class="text-center">
                                                     <div class="dropdown">
                                                         <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
                                                             <i class="bi bi-three-dots-vertical"></i>
                                                         </a>
                                                         <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                             @can('AccessManagement-View')
                                                                 <li>
                                                                     <a class="dropdown-item"
                                                                         href="{{ route('roles.show', $role->id) }}">
                                                                         <i class="bi bi-eye text-info me-2"></i> View
                                                                     </a>
                                                                 </li>
                                                             @endcan
                                                             @can('AccessManagement-Edit')
                                                                 @if ($role->id != 1)
                                                                     <li>
                                                                         <a class="dropdown-item"
                                                                             href="{{ route('roles.edit', $role->id) }}">
                                                                             <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                                                                         </a>
                                                                     </li>
                                                                 @endif
                                                             @endcan
                                                             @can('AccessManagement-Delete')
                                                                 @if ($role->id != 1)
                                                                     <li>
                                                                         <form method="POST"
                                                                             action="{{ route('roles.destroy', $role->id) }}">
                                                                             @csrf
                                                                             @method('GET')
                                                                             <button type="button"
                                                                                 class="dropdown-item text-danger delete-button">
                                                                                 <i class="bi bi-trash3-fill me-2"></i> Delete
                                                                             </button>
                                                                         </form>
                                                                     </li>
                                                                 @endif
                                                             @endcan
                                                         </ul>
                                                     </div>
                                                 </td>
                                             </tr>
                                         @endforeach
                                     </tbody>
                                 </table>
                             </div>
                            <!-- End Table with stripped rows -->

                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main><!-- End #main -->


@endsection
