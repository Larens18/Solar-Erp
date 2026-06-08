<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>@yield('title') - Yasham Solar Erp</title>
    <meta content="" name="description">
    <meta content="" name="keywords">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/yasham-logo.png') }}" rel="icon">
    <link href="{{ asset('assets/img/yasham-logo.png') }}" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- jQuery JS -->
    <script src="{{ asset('assets/js/jquery-3.7.1.js') }}"></script>


    <!-- for datatable CSS File -->
    <link href="https://cdn.datatables.net/2.1.2/css/dataTables.dataTables.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/searchpanes/2.3.1/css/searchPanes.dataTables.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/select/2.0.3/css/select.dataTables.css" rel="stylesheet" />
    <link href=" https://cdn.datatables.net/fixedcolumns/5.0.1/css/fixedColumns.dataTables.css" rel="stylesheet" />
    <link href=" https://cdn.datatables.net/buttons/3.1.0/css/buttons.dataTables.css" rel="stylesheet" />


    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    {{-- <link href="{{ asset('assets/vendor/simple-datatables/style.css') }}" rel="stylesheet"> --}}


    <!-- Template Main CSS File -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    {{-- link custome css --}}
    <link href="{{ asset('assets/css/custome.css') }}" rel="stylesheet">

    {{-- font-awesome --}}
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        integrity="..."> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Select2 CSS File -->
    <link href="{{ asset('select2/select2.min.css') }}" rel="stylesheet" />


    <!-- Additional Scripts -->
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script src="{{ asset('sweet_alert/sweetalert.js') }}"></script>
    <script src="{{ asset('assets/js/ajax.js') }}"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/emoji-picker-element@^1/index.min.css">
    <script type="module" src="https://cdn.jsdelivr.net/npm/emoji-picker-element@^1/index.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    {{-- for chart.js --}}
    <script src="{{ asset('assets/js/chart.min.js') }}"></script>
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    {{-- @vite(['resources/css/app.css']) --}}
    @vite(['resources/js/app.js'])

    @stack('styles')

    <style>
        /* Password eye toggle */
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-wrapper .form-control {
            width: 100%;
        }

        .password-eye-btn {
            position: absolute;
            right: 0.5rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 0.25rem 0.4rem;
            color: #6c757d;
            cursor: pointer;
            line-height: 1;
            z-index: 5;
        }

        .password-eye-btn:hover {
            color: #0d6efd;
        }

        .password-eye-btn:focus {
            outline: none;
        }

        #sidebar .nav-content.collapse.show {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            height: auto !important;
            overflow: visible !important;
        }

        #sidebar .nav-content {
            transition: none !important;
        }

        .select2-container--default .select2-selection--single {
            height: 38px;
            padding-top: 4px;
        }

        .footer {
            z-index: 9;
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #f8f9fa;
            border-top: 1px solid #ddd;
            font-size: 14px;
        }

        .footer img {
            vertical-align: middle;
        }
    </style>

</head>

<body>


    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">

        <div class="d-flex align-items-center justify-content-between">
            <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center">
                <img src="{{ asset('assets/img/yasham-logo.png') }}" alt="">
                <span class="d-none d-lg-block ">Yasham Solar Erp</span>

            </a>
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div><!-- End Logo -->

        {{-- @php
            use App\Models\Notifications;
            $user = auth()->user();
            $query = Notifications::query();

            // 1. Role identified karke correct columns select karein
            if ($user->hasAnyRole(['Global Admin', 'Hostel Manager'])) {
                $viewColumn = 'is_view_admin';
                $deleteColumn = 'is_deleted_admin';

                if (!$user->hasRole('Global Admin')) {
                    $query->where('hostel_id', $user->hostel_id);
                }
            } else {
                $viewColumn = 'is_view_warden';
                $deleteColumn = 'is_deleted_warden';
                $query->where('hostel_id', $user->hostel_id);
            }

            // 2. Filter: Jo user ne delete nahi kiya hai (is_deleted = 0)
            // Ye line important hai list ke liye bhi!
            $query->where($deleteColumn, 0);

            // 3. Count: Jo abhi tak read nahi kiya (is_view = 0)
            $notification_count = (clone $query)->where($viewColumn, 0)->count();

            // 4. List: Latest 5 notifications
            $notifications = $query->orderByDesc('id')->take(5)->get();
            // Dropdown ke liye paginate ki jagah take(5)->get() better hai
        @endphp --}}
        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">
                {{-- <div class="dropdown nxl-h-item">
                    <li class="nav-item dropdown" style="margin-right: 40px;">
                     

                        @hasanyrole('Global Admin|Hostel Manager|Warden')
                            <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="fa-solid fa-bell"></i>
                                @if ($notification_count > 0)
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ $notification_count > 99 ? '99+' : $notification_count }}
                                    </span>
                                @endif
                            </a>
                        @endhasanyrole

                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-0" style="width:360px;">
                            <li class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                                <strong>Notifications</strong>
                                <a href="{{ route('notifications.mark-as-read-all') }}"
                                    class="text-success small text-decoration-none">
                                    <i class="fa-solid fa-check me-1"></i>Mark all read
                                </a>
                            </li>

                            @forelse ($notifications as $notification)
                                <li
                                    class="px-3 py-3 border-bottom notification-item {{ $notification->$viewColumn ? '' : 'bg-light' }} transition-all">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm d-flex align-items-center justify-content-center rounded-circle bg-primary-soft text-primary"
                                                style="width: 35px; height: 35px; background: #eef2ff;">
                                                <i class="{{ $notification->icon }}"></i>
                                            </div>
                                        </div>

                                        <div class="flex-grow-1">
                                            <a href="{{ route('notifications.index') }}" class="text-decoration-none">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <strong
                                                        class="text-dark small fw-bold">{{ $notification->title }}</strong>
                                                    <small class="text-muted" style="font-size: 0.75rem;">
                                                        {{ $notification->created_at->diffForHumans(null, true) }}
                                                    </small>
                                                </div>
                                                <div class="text-secondary small text-truncate"
                                                    style="max-width: 250px;">
                                                    {{ $notification->name }}
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="px-3 py-4 text-center text-muted">
                                    <small>No new notifications</small>
                                </li>
                            @endforelse

                            <li class="text-center py-2">
                                <a href="{{ route('notifications.index') }}"
                                    class="fw-semibold text-decoration-none small">
                                    View all notifications
                                </a>
                            </li>
                        </ul>
                    </li>

                </div> --}}

                <li class="nav-item dropdown pe-3">

                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#"
                        data-bs-toggle="dropdown">
                        @if (Auth::user()->profile)
                            <img src="{{ asset('uploads/user_profile/' . Auth::user()->id . '/' . Auth::user()->profile) }}"
                                alt="Profile">
                        @else
                            <img src="{{ asset('assets/img/profile-img.png') }}" alt="Profile">
                        @endif
                        <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->first_name }}
                            {{ Auth::user()->last_name }}</span>
                    </a>


                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('profile_edit') }}">
                                <i class="bi bi-person"></i>
                                <span>Profile</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Sign Out</span>
                            </a>
                        </li>

                    </ul><!-- End Profile Dropdown Items -->
                </li><!-- End Profile Nav -->

            </ul>
        </nav><!-- End Icons Navigation -->

    </header><!-- End Header -->



    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar">
        <ul class="sidebar-nav" id="sidebar-nav">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? '' : 'collapsed' }}"
                    href="{{ route('dashboard') }}">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- ENQUIRY --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('enquiry.*') ? '' : 'collapsed' }}"
                    href="{{ route('enquiry.index') }}">
                    <i class="bi bi-grid"></i>
                    <span>Enquiry</span>
                </a>
            </li>

            {{-- Quotation --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('quotation.*') ? '' : 'collapsed' }}"
                    href="{{ route('quotation.index') }}">
                    <i class="bi bi-grid"></i>
                    <span>Quotation</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('brands.*') ? '' : 'collapsed' }}"
                    href="{{ route('brands.index') }}">
                    <i class="bi bi-patch-check"></i>
                    <span>Brand Master</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('units.*') ? '' : 'collapsed' }}"
                    href="{{ route('units.index') }}">
                    <i class="bi bi-layers"></i>
                    <span>Unit Master</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('categories.*') ? '' : 'collapsed' }}"
                    href="{{ route('categories.index') }}">
                    <i class="bi bi-tags"></i>
                    <span>Category Master</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('contractor.*') ? '' : 'collapsed' }}"
                    href="{{ route('contractor.index') }}">
                    <i class="bi bi-person-workspace"></i> <span>Contractor Master</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('godowns.*') ? '' : 'collapsed' }}"
                    href="{{ route('godowns.index') }}">
                    <i class="bi bi-houses"></i> <span>Godown Master</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('supplier.*') ? '' : 'collapsed' }}"
                    href="{{ route('supplier.index') }}">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Supplier Master</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('customer.*') ? '' : 'collapsed' }}"
                    href="{{ route('customer.index') }}">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Customer Master</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dealer.*') ? '' : 'collapsed' }}"
                    href="{{ route('dealer.index') }}">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Dealer Master</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('warehouse.*') ? '' : 'collapsed' }}"
                    href="{{ route('warehouse.index') }}">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Warehouse Master</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('item-master.*') ? '' : 'collapsed' }}"
                    href="{{ route('item-master.index') }}">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Item Master</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('project-type.*') ? '' : 'collapsed' }}"
                    href="{{ route('project-type.index') }}">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Project Type Master</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('phase-master.*') ? '' : 'collapsed' }}"
                    href="{{ route('phase-master.index') }}">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Phase Master</span>
                </a>
            </li>

            {{-- ------------------User Control----------------- --}}

            @php
                $userControlActive =
                    request()->routeIs('users.index') ||
                    request()->routeIs('users.create') ||
                    request()->routeIs('users.edit') ||
                    request()->routeIs('users.show') ||
                    request()->routeIs('roles.index') ||
                    request()->routeIs('roles.create') ||
                    request()->routeIs('roles.edit') ||
                    request()->routeIs('roles.show');
            @endphp
            @if (
                (auth()->check() && auth()->user()->can('UserManagement-Index')) ||
                    auth()->user()->can('AccessManagement-Index') ||
                    auth()->user()->can('AppUserMgmt-Index'))
                <li class="nav-item">
                    <a class="nav-link  {{ $userControlActive ? '' : 'collapsed' }}" data-bs-target="#icons-nav"
                        data-bs-toggle="collapse" href="#">
                        <i class="fa-solid fa-user-lock"></i><span>Users Control</span><i
                            class="bi bi-chevron-down ms-auto"></i>
                    </a>
                    <ul id="icons-nav" class="nav-content collapse {{ $userControlActive ? 'show' : '' }}"
                        data-bs-parent="#sidebar-nav">
                        @can('UserManagement-Index')
                            <li>
                                <a class="{{ request()->routeIs('users.index', 'users.create', 'users.edit', 'users.show') ? 'active' : '' }}"
                                    href="{{ route('users.index') }}">
                                    <i class="bi bi-circle"></i><span>User Management</span>
                                </a>
                            </li>
                        @endcan
                        {{-- @can('AccessManagement-Index')
                            <li>
                                <a class="{{ request()->routeIs('roles.index', 'roles.create', 'roles.edit', 'roles.show') ? 'active' : '' }}"
                                    href="{{ route('roles.index') }}">
                                    <i class="bi bi-circle"></i><span>Access Management</span>
                                </a>
                            </li>
                        @endcan --}}
                    </ul>
                </li>
            @endif


            @php
                $settingControlActive = request()->routeIs('hostel-notice-board.index');
                // request()->routeIs('company');
            @endphp



            {{-- ------------------Setting----------------- --}}
            {{-- @php
                $settingControlActive =
                    request()->routeIs('email_setting.index') ||
                    request()->routeIs('gst-setting.index');
                    // request()->routeIs('company');
            @endphp

            @if ((auth()->check() && auth()->user()->can('Company-Index')) || auth()->user()->can('Email-Index') || auth()->user()->can('Warehouse-Index'))
                <li class="nav-item">
                    <a class="nav-link  {{ $settingControlActive ? '' : 'collapsed' }}"
                        data-bs-target="#settings-nav" data-bs-toggle="collapse" href="#">
                        <i class="fa-solid fa-gear"></i><span>Settings</span><i
                            class="bi bi-chevron-down ms-auto"></i>
                    </a>
                    <ul id="settings-nav" class="nav-content collapse {{ $settingControlActive ? 'show' : '' }}"
                        data-bs-parent="#sidebar-nav">
                        @can('Company-Index')
                            <li>
                                <a class="{{ request()->routeIs('company') ? 'active' : '' }}"
                                    href="{{ route('company') }}">
                                    <i class="bi bi-circle"></i><span>Company Setting</span>
                                </a>
                            </li>
                        @endcan
                        @can('Email-Index')
                            <li>
                                <a class="{{ request()->routeIs('email_setting.index') ? 'active' : '' }}"
                                    href="{{ route('email_setting.index') }}">
                                    <i class="bi bi-circle"></i><span>Email</span>
                                </a>
                            </li>
                        @endcan
                        @can('GST-Index')
                            <li>
                                <a class="{{ request()->routeIs('gst-setting.index') ? 'active' : '' }}"
                                    href="{{ route('gst-setting.index') }}">
                                    <i class="bi bi-circle"></i><span>GST Settings</span>
                                </a>
                            </li>
                        @endcan

                    </ul>
                </li>
            @endif --}}

        </ul>
    </aside><!-- End Sidebar-->
