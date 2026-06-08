@extends('layouts.main')
@section('title', 'Location Lat & Long Master')
@section('content')
    <main id="main" class="main">
        @if ($message = Session::get('update'))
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

        @if ($errors->any())
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-xmark-circle error"></i>
                    <div class="message">
                        <span class="text text-1">Error</span>
                        <span class="text text-2">Location Operation Failed</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif

        <div class="dashboard-header pagetitle">
            <h1>Location Latitude & Longitude Master</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Location Latitude & Longitude Master</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="shadow-sm card mt-3">
                        <div class="card-header bg-light py-3 d-flex align-items-center justify-content-between">
                            <h5 class="mb-0 text-primary fw-bold"><i class="bi bi-geo-alt-fill me-2 fs-5"></i>Office Locations</h5>
                            @can('LocationLatLongMaster-Create')
                            <a class="btn btn-primary btn-sm fw-bold shadow-sm" href="{{ route('location-lat-long-master.create') }}">
                                <i class="bi bi-plus-circle"></i> Add Office Location
                            </a>
                            @endcan
                        </div>
                        <div class="card-body pt-4">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle" style="width: 100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width: 70px;">S.No</th>
                                            <th>Office Name</th>
                                            <th class="text-center">Latitude</th>
                                            <th class="text-center">Longitude</th>
                                            <th class="text-center">Radius</th>
                                            <th>Remark</th>
                                            <th class="text-center" style="width: 150px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($locations as $index => $loc)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td><strong class="text-dark">{{ $loc->office_name }}</strong></td>
                                                <td class="text-center">{{ $loc->latitude }}</td>
                                                <td class="text-center">{{ $loc->longitude }}</td>
                                                <td class="text-center"><span class="badge bg-primary">{{ (int)$loc->radius }} m</span></td>
                                                <td>{{ $loc->description ?? '-' }}</td>
                                                <td class="text-center">
                                                    <div class="dropdown">
                                                        <a class="btn btn-light btn-sm shadow-none" href="#" data-bs-toggle="dropdown">
                                                            <i class="bi bi-three-dots-vertical"></i>
                                                        </a>
                                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                            @can('LocationLatLongMaster-Edit')
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('location-lat-long-master.edit', $loc->id) }}">
                                                                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit
                                                                </a>
                                                            </li>
                                                            @endcan
                                                            <li><hr class="dropdown-divider"></li>
                                                            @can('LocationLatLongMaster-Delete')
                                                            <li>
                                                                <form action="{{ route('location-lat-long-master.destroy', $loc->id) }}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button" class="dropdown-item text-danger delete-btn">
                                                                        <i class="bi bi-trash3-fill text-danger me-2"></i> Delete
                                                                    </button>
                                                                </form>
                                                            </li>
                                                            @endcan
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4 text-muted">
                                                    <i class="bi bi-geo-alt fs-2 d-block mb-2"></i>
                                                    No locations found. Click "Add Office Location" to create one.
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
    </main><!-- End #main -->
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Delete confirmation with SweetAlert
            $(document).on('click', '.delete-btn', function(e) {
                e.preventDefault();
                const form = $(this).closest('form');
                
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to delete this office location?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // Robust fix: move dropdown to body to avoid ANY clipping by table containers
            var $dropdownMenu;
            $(document).on('show.bs.dropdown', '.table-responsive', function(e) {
                $dropdownMenu = $(e.target).closest('.dropdown').find('.dropdown-menu');
                $('body').append($dropdownMenu.detach());
                var eOffset = $(e.target).offset();
                $dropdownMenu.css({
                    'display': 'block',
                    'top': eOffset.top + $(e.target).outerHeight(),
                    'left': eOffset.left - $dropdownMenu.outerWidth() + $(e.target).outerWidth(),
                    'right': 'auto',
                    'position': 'absolute',
                    'z-index': 9999,
                    'min-width': '150px'
                });
            });

            $(document).on('hide.bs.dropdown', '.table-responsive', function(e) {
                if ($dropdownMenu) {
                    $(e.target).closest('.dropdown').append($dropdownMenu.detach());
                    $dropdownMenu.hide();
                }
            });

            $(window).on('resize', function() {
                $('.dropdown-menu.show').removeClass('show').hide();
            });
        });
    </script>
@endpush