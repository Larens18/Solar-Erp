@extends('layouts.main')
@section('title', ' Role Update- BMS')
@section('content')
    <main id="main" class="main">
        {{-- <div class="dashboard-header pagetitle">
            <h1>Update Role Management</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('roles.index') }}"> Role Management</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
         --}}

        @include('partials.card_header', [
            'title' => 'Edit Role',
            'breadcrumbs' => [
                'Role' => route('roles.index'),
                'edit' => null,
            ],
            'back_url' => route('roles.index'),
        ])

        @include('partials.alert.index')<!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card pt-4">
                        <div class="card-body">
                            <h4 class="card-title">Update Role</h4>
                            <small class="d-block mb-4">
                                <span
                                    style="color: red; font-weight: bold; background-color: #fff3cd; padding: 6px 12px; border-radius: 4px;"
                                    class="p-2">
                                    ⚠️ Give the <u>Index</u> permission first, then Create, View and Edit
                                </span>
                            </small>


                            @php
                                // Sirf do tabs ki configuration (Same as create page)
                                $tabs = [
                                    'Tab' => ['Tab'],
                                    'MAIN DASHBOARD' => [
                                        'Dashboard',
                                        'Contractor',
                                        'Supplier',
                                        'Customer',
                                        'UserManagement',
                                        'AccessManagement',
                                        'Warehouse',
                                        'Godown',
                                         'ItemStore',
                                        // 'KitStore',
                                        'StockAdjustment',
                                        'StockTransactionHistory',
                                        'ItemMaster',
                                        'KitMaster',
                                        'Brand',
                                        'Unit',
                                        'HSNCode',
                                        'ItemCategory',
                                        'State',
                                        'CompanySetting',
                                        'District',
                                        'Specialization',
                                        'LocationLatLongMaster',
                                        'LeadSource',
                                    ],
                                    'EMPLOYEE MANAGEMENT' => [
                                        'EmployeeDashboard',
                                        'EmployeeMaster',
                                        'Employee-DepartmentMaster',
                                        'EmployeeTaskMgmt',
                                        'EmployeeAttendance',
                                        'Employee-TaskInbox',
                                    ],
                                    'DEALER' => [
                                        'DealerDashboard',
                                        'DealerMaster',
                                        'Enquiry',
                                        'Quotation',
                                        'Follow-up',
                                        'Sales-Order',
                                        'Payment',
                                        'Inward',
                                        'Dealer-BOM',
                                        'Dispatch',
                                       
                                        'Report',
                                    ],
                                    'RETAIL & COMMERCIAL' => [
                                        'Retail',
                                        'Retail-Enquiry',
                                        'Retail-Quotation',
                                        'Retail-Follow-up',
                                        'Retail-Sales-Order',
                                        'Retail-SalesOrder-Payment',
                                        'Retail-Project-Templates',
                                        'Retail-Phase-Master',
                                        'Retail-Task-Master',
                                        'Retail-BOM-Master',
                                        'Retail-Contact',
                                        'Retail-Project',
                                        'Retail-Inbox',
                                        'Retail-Project-BOM',
                                        'Retail-Dispatch',
                                    ],
                                    'GOVT' => [],
                                ];

                                $groupedPermissions = [];
                                foreach ($permission as $value) {
                                    $parts = explode('-', $value->name);
                                    if (count($parts) > 1) {
                                        $action = array_pop($parts);
                                        $groupName = implode('-', $parts);
                                    } else {
                                        $groupName = 'Dashboard';
                                        $action = $value->name;
                                    }
                                    $groupedPermissions[$groupName][] = $value;
                                }
                            @endphp

                            <!-- Form -->
                            <form action="{{ route('roles.update', $role->id) }}" method="POST">
                                @csrf
                                @method('Put')
                                <div class="row g-3 mb-4">
                                    <div class="col-md-4">
                                        <label for="name"><strong>Name <span
                                                    class="required-classes">*</span></strong></label>
                                        <input type="text" name="name" class="form-control mt-2" id="inputName5"
                                            value="{{ $role->name }}" readonly>
                                    </div>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label class="mb-3"><strong>Permissions Configuration <span
                                                class="required-classes">*</span></strong></label>

                                    <!-- Tabs Navigation -->
                                    <ul class="nav nav-tabs nav-tabs-bordered mb-3" id="permissionsTab" role="tablist">
                                        @php $tabIndex = 0; @endphp
                                        @foreach ($tabs as $tabName => $modules)
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link {{ $tabIndex === 0 ? 'active' : '' }}"
                                                    id="tab-{{ \Illuminate\Support\Str::slug($tabName) }}"
                                                    data-bs-toggle="tab"
                                                    data-bs-target="#pane-{{ \Illuminate\Support\Str::slug($tabName) }}"
                                                    type="button" role="tab">
                                                    {{ $tabName }}
                                                </button>
                                            </li>
                                            @php $tabIndex++; @endphp
                                        @endforeach
                                    </ul>

                                    <!-- Tabs Content -->
                                    <div class="tab-content" id="permissionsTabContent">
                                        @php $paneIndex = 0; @endphp
                                        @foreach ($tabs as $tabName => $modules)
                                            <div class="tab-pane fade {{ $paneIndex === 0 ? 'show active' : '' }}"
                                                id="pane-{{ \Illuminate\Support\Str::slug($tabName) }}" role="tabpanel">

                                                <div class="row g-3 pt-2">
                                                    @foreach ($modules as $moduleName)
                                                        @if (isset($groupedPermissions[$moduleName]))
                                                            <div class="col-md-6 col-lg-4">
                                                                <div class="card border shadow-sm h-100 mb-0">
                                                                    <div
                                                                        class="card-header bg-light d-flex justify-content-between align-items-center py-2 px-3">
                                                                        <span
                                                                            class="fw-bold text-dark">{{ $moduleName }}</span>
                                                                        <div class="form-check mb-0">
                                                                            <input class="form-check-input select-all-group"
                                                                                type="checkbox"
                                                                                id="select-all-{{ \Illuminate\Support\Str::slug($moduleName) }}"
                                                                                onclick="toggleGroup('{{ \Illuminate\Support\Str::slug($moduleName) }}', this)">
                                                                            <label
                                                                                class="form-check-label text-muted small fw-normal"
                                                                                for="select-all-{{ \Illuminate\Support\Str::slug($moduleName) }}">Select
                                                                                All</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="card-body p-3">
                                                                        <div class="row g-2">
                                                                            @foreach ($groupedPermissions[$moduleName] as $perm)
                                                                                <div class="col-6">
                                                                                    <div class="form-check">
                                                                                        <input type="checkbox"
                                                                                            name="permission[]"
                                                                                            value="{{ $perm->name }}"
                                                                                            class="form-check-input group-checkbox-{{ \Illuminate\Support\Str::slug($moduleName) }}"
                                                                                            id="perm-{{ $perm->id }}"
                                                                                            {{ in_array($perm->id, $rolePermissions) ? 'checked' : '' }}>
                                                                                        <label
                                                                                            class="form-check-label small"
                                                                                            for="perm-{{ $perm->id }}">
                                                                                            {{ strpos($perm->name, '-') !== false ? substr($perm->name, strrpos($perm->name, '-') + 1) : $perm->name }}
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                            @php $paneIndex++; @endphp
                                        @endforeach
                                    </div>
                                </div>
                                <div class="text-center mt-4 mb-5">
                                    <a href="{{ route('roles.index') }}"
                                        class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                                    <button type="submit" id="submitBtn"
                                        class="btn btn-primary text-white px-5 py-2 fw-bold shadow">
                                        Update
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        function toggleGroup(groupSlug, masterCheckbox) {
            const checkboxes = document.querySelectorAll('.group-checkbox-' + groupSlug);
            checkboxes.forEach(cb => {
                cb.checked = masterCheckbox.checked;
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            // Edit screen par existing status ke hisab se "Select All" toggle tick/untick karein
            updateSelectAllStates();

            // Individual checkbox ke change event ko listen karein
            document.querySelectorAll('.form-check-input[name="permission[]"]').forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    const groupClass = Array.from(this.classList).find(cls => cls.startsWith(
                        'group-checkbox-'));
                    if (groupClass) {
                        const groupSlug = groupClass.replace('group-checkbox-', '');
                        const master = document.getElementById('select-all-' + groupSlug);
                        if (master) {
                            const checkboxes = document.querySelectorAll('.' + groupClass);
                            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
                            master.checked = allChecked;
                        }
                    }
                });
            });
        });

        function updateSelectAllStates() {
            document.querySelectorAll('.select-all-group').forEach(function(master) {
                const groupSlug = master.id.replace('select-all-', '');
                const checkboxes = document.querySelectorAll('.group-checkbox-' + groupSlug);
                if (checkboxes.length > 0) {
                    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
                    master.checked = allChecked;
                }
            });
        }
    </script>
@endsection
