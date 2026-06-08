 @php
     $companysetting = \App\Models\CompanySetting::first();
 @endphp
 <title>@yield('title') - {{ $companysetting->name ?? 'Yasham Solar Erp' }}</title>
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
 {{--
<link href="{{ asset('assets/vendor/simple-datatables/style.css') }}" rel="stylesheet"> --}}


 <!-- Template Main CSS File -->
 <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

 {{-- link custome css --}}
 <link href="{{ asset('assets/css/custome.css') }}" rel="stylesheet">

 {{-- font-awesome --}}
 {{--
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="...">
--}}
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
     .note-editor .note-editable,
     .note-editor .note-editable * {
         caret-color: black !important;
         cursor: text !important;
         user-select: text !important;
     }

     /* Admin template override fix */
     [contenteditable="true"] {
         caret-color: black !important;
     }
 </style>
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

     input.form-control,
     select.form-select {
         height: 38px;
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
 <style>
     /* Unique Full Screen Button Styling */
     .full-screen-btn {
         width: 40px;
         height: 40px;
         display: flex !important;
         align-items: center;
         justify-content: center;
         border-radius: 50%;
         background: #f6f9ff;
         /* Light gray/blue bg */
         color: #012970;
         transition: all 0.3s ease;
         border: 1px solid rgba(1, 41, 112, 0.1);
     }

     .full-screen-btn:hover {
         background: #012970;
         color: #fff;
         transform: scale(1.1);
         box-shadow: 0 4px 10px rgba(1, 41, 112, 0.2);
     }

     .full-screen-btn i {
         font-size: 1.1rem;
     }

     /* ==============================  Header Tabs Styles ========================== */
     .header-tabs {
         display: flex;
         align-items: center;
         gap: 10px;
         margin-left: 30px;
     }

     .header-tab-item {
         font-size: 13px;
         font-weight: 700;
         color: #3075ba;
         text-decoration: none;
         padding: 6px 15px;
         border-radius: 5px;
         transition: all 0.2s ease-in-out;
         text-transform: uppercase;
         white-space: nowrap;
     }

     .header-tab-item:hover {
         background-color: #eef5ff;
         color: #3075ba;
     }

     .header-tab-item.active {
         background-color: #eef5ff;
         color: #3075ba;
     }

     @media (max-width: 991px) {
         .header-tabs {
             display: none !important;
         }
     }
 </style>

 <!-- ======= Header ======= -->
 <header id="header" class="header fixed-top d-flex align-items-center">

     <div class="d-flex align-items-center justify-content-between">
         <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center">
             <img src="{{ asset('assets/img/yasham-logo.png') }}" alt="">
             <span class="d-none d-lg-block ">{{ $companysetting->name ?? 'Yasham Solar Erp' }}</span>

         </a>
         <i class="bi bi-list toggle-sidebar-btn"></i>

     </div><!-- End Logo -->

     @php
         // Dynamically track active section based on dashboard navigation
         if (
             request()->routeIs('dashboard') ||
             request()->routeIs('contractor.*') ||
             request()->routeIs('supplier.*') ||
             request()->routeIs('customer.*') ||
             request()->routeIs('users.*') ||
             request()->routeIs('roles.*') ||
             request()->routeIs('warehouse.*') ||
             request()->routeIs('godowns.*') ||
             request()->routeIs('states.*') ||
             request()->routeIs('setting.*') ||
             request()->routeIs('specializations.*') ||
             request()->routeIs('districts.*') ||
             request()->routeIs('scheme-master.*') ||
             request()->routeIs('project-name-master.*') ||
             request()->routeIs('project-type.*') ||
             request()->routeIs('campaign-group-contacts.*') ||
             request()->routeIs('campaigns.*') ||
             request()->routeIs('campaign.*') ||
             request()->routeIs('whatsapp-setting.*') ||
             request()->routeIs('item-store.*') ||
             request()->routeIs('stock-kit.*') ||
             request()->routeIs('stock-transactions.*') ||
             request()->routeIs('stock-adjustment.*') ||
             request()->routeIs('item-master.*') ||
             request()->routeIs('kit-master.*') ||
             request()->routeIs('brands.*') ||
             request()->routeIs('dealer-whatsapp-log.report') ||
             request()->routeIs('units.*') ||
             request()->routeIs('hsn-masters.*') ||
             request()->routeIs('categories.*') ||
             request()->routeIs('campaign-schedule-reminders.index') ||
             request()->routeIs('campaign-schedule-reminders.*') ||
             request()->routeIs('phase-master.*')
         ) {
             session(['active_section' => 'main']);
         } elseif (
             request()->routeIs('dealer.dashboard.dealer') ||
             request()->is('new-dealer/*') ||
             request()->is('dealer') ||
             request()->is('dealer/*') ||
             request()->routeIs('dealer.*') ||
             request()->routeIs('enquiry.*') ||
             request()->routeIs('quotation.*') ||
             request()->routeIs('follow_up.*') ||
             request()->routeIs('inward.*') ||
             request()->routeIs('dispatch.*') ||
             request()->routeIs('sales-order.*') ||
             request()->routeIs('dealer.sales-payment.*') ||
             request()->routeIs('dealer.packing-lists.*')
         ) {
             session(['active_section' => 'dealer']);
         } elseif (
             request()->is('retail') ||
             request()->is('retail/*') ||
             request()->is('stock-transactions/*') ||
             request()->routeIs('retail.*') ||
             request()->routeIs('retail.sales-payment.*')
         ) {
             session(['active_section' => 'retail']);
         } elseif (
             request()->routeIs('employee.dashboard') ||
             request()->routeIs('employees.*') ||
             request()->routeIs('department.*') ||
             request()->routeIs('employee.tasks.*')
         ) {
             session(['active_section' => 'employee']);
         } elseif (request()->routeIs('government.*')) {
             session(['active_section' => 'government']);
         }

         // Get the currently active section, defaulting to 'main'
         $activeSection = session('active_section', 'main');

         $isRetailSection = $activeSection === 'retail';
         $isDealerSection = $activeSection === 'dealer';
         $isEmployeeSection = $activeSection === 'employee';
         $isGovernmentSection = $activeSection === 'government';
         $isMainSection = $activeSection === 'main';

     @endphp
     <div class="header-tabs d-flex align-items-center">
         @can('Tab-MainDashboard')
             <a href="{{ route('dashboard') }}" class="header-tab-item {{ $isMainSection ? 'active' : '' }}">MAIN
                 DASHBOARD</a>
         @endcan
         @can('Tab-EmployeeManagement')
             <a href="{{ route('employee.dashboard') }}"
                 class="header-tab-item {{ $isEmployeeSection ? 'active' : '' }}">EMPLOYEE MANAGEMENT</a>
         @endcan
         @can('Tab-Dealer')
             <a href="{{ route('dealer.dashboard.dealer') }}"
                 class="header-tab-item {{ $isDealerSection ? 'active' : '' }}"
                 onclick="localStorage.removeItem('dealer_dashboard_active_tab')">DEALER</a>
         @endcan
         @can('Tab-Retail&Commercial')
             <a href="{{ route('retail.dashboard') }}"
                 class="header-tab-item {{ $isRetailSection ? 'active' : '' }}">RETAIL & COMMERCIAL</a>
         @endcan
         @can('Tab-Govt')
             <a href="{{ route('government.dashboard') }}"
                 class="header-tab-item {{ $isGovernmentSection ? 'active' : '' }}">GOVT</a>
         @endcan
     </div>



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
             <!-- Unique Full Screen Toggle -->

             {{-- <div class="dropdown nxl-h-item">
                <li class="nav-item dropdown" style="margin-right: 40px;">


                    @hasanyrole('Global Admin|Hostel Manager|Warden')
                    <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-bell"></i>
                        @if ($notification_count > 0)
                        <span class="top-0 position-absolute start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $notification_count > 99 ? '99+' : $notification_count }}
                        </span>
                        @endif
                    </a>
                    @endhasanyrole

                    <ul class="p-0 border-0 shadow dropdown-menu dropdown-menu-end" style="width:360px;">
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
                                        <div class="mb-1 d-flex justify-content-between align-items-center">
                                            <strong class="text-dark small fw-bold">{{ $notification->title }}</strong>
                                            <small class="text-muted" style="font-size: 0.75rem;">
                                                {{ $notification->created_at->diffForHumans(null, true) }}
                                            </small>
                                        </div>
                                        <div class="text-secondary small text-truncate" style="max-width: 250px;">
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

                        <li class="py-2 text-center">
                            <a href="{{ route('notifications.index') }}" class="fw-semibold text-decoration-none small">
                                View all notifications
                            </a>
                        </li>
                    </ul>
                </li>

            </div> --}}

             <div id="pageLoader"
                 style="
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255,255,255,0.8);
    display: none;
    z-index: 9999;
    align-items: center;
    justify-content: center;
">
                 <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;"></div>
             </div>
             <style>
                 #pageLoader {
                     display: none;
                 }
             </style>
             <script>
                 function showLoader() {
                     document.getElementById('pageLoader').style.display = 'flex';
                 }

                 function hideLoader() {
                     document.getElementById('pageLoader').style.display = 'none';
                 }

                 document.addEventListener('DOMContentLoaded', function() {

                     // ✅ FORM SUBMIT LOADER
                     document.querySelectorAll('form').forEach(function(form) {
                         form.addEventListener('submit', function() {
                             showLoader();
                         });
                     });

                     // ✅ OPTIONAL: link click loader
                     // document.querySelectorAll('a').forEach(function(link) {
                     //     link.addEventListener('click', function() {
                     //         if (link.hostname === window.location.hostname) {
                     //             showLoader();
                     //         }
                     //     });
                     // });

                     // hide loader after load
                     hideLoader();
                 });
             </script>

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



 @if ($isRetailSection)
     @include('partials.sidebar.retail')
 @elseif($isDealerSection)
     @include('partials.sidebar.dealer')
 @elseif($isEmployeeSection)
     @include('partials.sidebar.employee')
 @elseif($isGovernmentSection)
     @include('partials.sidebar.government')
 @else
     @include('partials.sidebar.main')
 @endif
