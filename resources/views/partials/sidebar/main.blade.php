<!-- ======= Main Sidebar ======= -->
<style>
    table thead th {
        text-align: center !important;
    }

    table tbody td {
        text-align: left !important;
        vertical-align: middle !important;
    }
</style>
<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">

        @can('Dashboard')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? '' : 'collapsed' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>
        @endcan
        {{-- /Sales --}}


        @php
            $partnerActive =
                request()->routeIs('contractor.*') ||
                request()->routeIs('supplier.*') ||
                // request()->routeIs('dealer.*') ||
                request()->routeIs('customer.*');
        @endphp
        @canany(['Contractor-Index', 'Supplier-Index', 'Customer-Index'])
            <li class="nav-item">
                <a class="nav-link {{ $partnerActive ? '' : 'collapsed' }}" data-bs-toggle="collapse"
                    data-bs-target="#partner-nav" href="#">
                    <i class="bi bi-people"></i>
                    <span>Partner Master</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>

                <ul id="partner-nav" class="nav-content collapse {{ $partnerActive ? 'show' : '' }}">
                    @can('Contractor-Index')
                        <li><a class="{{ request()->routeIs('contractor.*') ? 'active' : '' }}"
                                href="{{ route('contractor.index') }}"><i class="bi bi-circle"></i> Contractor</a></li>
                    @endcan
                    @can('Supplier-Index')
                        <li><a class="{{ request()->routeIs('supplier.*') ? 'active' : '' }}"
                                href="{{ route('supplier.index') }}"><i class="bi bi-circle"></i> Supplier</a></li>
                    @endcan
                    {{-- <li></li> --}}
                    @can('Customer-Index')
                        <li><a class="{{ request()->routeIs('customer.*') ? 'active' : '' }}"
                                href="{{ route('customer.index') }}"><i class="bi bi-circle"></i> Customer</a></li>
                    @endcan
                </ul>
            </li>
        @endcan

        @canany(['UserManagement-Index', 'AccessManagement-Index'])
            @php
                $userActive = request()->routeIs('users.*') || request()->routeIs('roles.*');
            @endphp

            <li class="nav-item">
                <a class="nav-link {{ $userActive ? '' : 'collapsed' }}" data-bs-toggle="collapse"
                    data-bs-target="#user-nav" href="#">
                    <i class="bi bi-person-gear"></i>
                    <span>Users</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>

                <ul id="user-nav" class="nav-content collapse {{ $userActive ? 'show' : '' }}">
                    @can('UserManagement-Index')
                        <li><a href="{{ route('users.index') }}"><i class="bi bi-circle"></i> User Management</a></li>
                    @endcan
                    @can('AccessManagement-Index')
                        <li><a href="{{ route('roles.index') }}"><i class="bi bi-circle"></i> Role & Permission</a></li>
                    @endcan
                </ul>
            </li>
        @endcanany

        @php
            $CampaignActive =
                request()->routeIs('whatsapp-templates.*') ||
                request()->routeIs('campaign-group-contacts.*') ||
                request()->routeIs('campaigns.*') ||
                request()->routeIs('campaign-schedules.*') ||
                request()->routeIs('whatsapp.setting') ||
                request()->routeIs('campaign-schedule-reminders.*') ||
                request()->routeIs('whatsapp-templates.*') ||
                request()->routeIs('dealer-whatsapp-log.report') ||
                request()->routeIs('dealer-whatsapp-log.report.*') ||
                request()->routeIs('campaigns.report') ||
                request()->routeIs('campaigns.report.*');
        @endphp

        @can('WhatsAppTemplate-Index')
            <li class="nav-item">
                <a class="nav-link {{ $CampaignActive ? '' : 'collapsed' }}" data-bs-toggle="collapse"
                    data-bs-target="#Campaign-nav" href="#">
                    <i class="micon fas fa-envelope"></i>
                    <span> Campaign </span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>

                <ul id="Campaign-nav" class="nav-content collapse {{ $CampaignActive ? 'show' : '' }}">

                    <li>
                        <a class="{{ request()->routeIs('campaign-group-contacts.*') ? 'active' : '' }}"
                            href="{{ route('campaign-group-contacts.index') }}">
                            <i class="bi bi-megaphone"></i>
                            <span>Group Contacts</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('whatsapp-templates.*') ? 'active' : '' }}"
                            href="{{ route('whatsapp-templates.index') }}">
                            <i class="bi bi-chat-square-text"></i>
                            <span>WhatsApp Templates</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('campaigns.*') ? 'active' : '' }}"
                            href="{{ route('campaigns.index') }}">

                            <i class="bi bi-megaphone"></i>
                            <span>Create Campaign</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('campaign-schedule-reminders.*') ? 'active' : '' }}"
                             href="{{ route('campaign-schedule-reminders.index') }}">
                            <i class="bi bi-calendar-check"></i>
                            <span>Schedule & Reminder</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('campaigns.report') ? 'active' : '' }}"
                            href="{{ route('campaigns.report') }}">
                            <i class="bi bi-bar-chart"></i>
                            <span>Campaigns Reports </span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('dealer-whatsapp-log.report') ? 'active' : '' }}"
                            href="{{ route('dealer-whatsapp-log.report') }}">
                            <i class="bi bi-bar-chart"></i>
                            <span>Dealer Logs Reports  </span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('whatsapp.setting') ? 'active' : '' }}"
                            href="{{ route('whatsapp.setting') }}">
                            <i class="bi bi-bar-chart"></i>
                            <span>WhatsApp Setting</span>
                        </a>
                    </li>
                </ul>
            </li>
        @endcan




        {{-- @php
            $projectActive =
                request()->routeIs('project-type.*') ||
                request()->routeIs('scheme-master.*') ||
                request()->routeIs('project-name-master.*') ||
                request()->routeIs('phase-master.*') ||
                request()->routeIs('task-master.*');
        @endphp

        <li class="nav-item">
            <a class="nav-link {{ $projectActive ? '' : 'collapsed' }}" data-bs-toggle="collapse"
                data-bs-target="#project-nav" href="#">
                <i class="bi bi-kanban"></i>
                <span>Project Master</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>



            <ul id="project-nav" class="nav-content collapse {{ $projectActive ? 'show' : '' }}">
                <li>
                    <a class="{{ request()->routeIs('project-type.*') ? 'active' : '' }}"
                        href="{{ route('project-type.index') }}">
                        <i class="bi bi-circle"></i>
                        <span>Project Type Master</span>
                    </a>
                </li>

                <li>
                    <a class="{{ request()->routeIs('scheme-master.*') ? 'active' : '' }}"
                        href="{{ route('scheme-master.index') }}">
                        <i class="bi bi-circle"></i>
                        <span>Scheme Master</span>
                    </a>
                </li>

                <li>
                    <a class="{{ request()->routeIs('project-name-master.*') ? 'active' : '' }}"
                        href="{{ route('project-name-master.index') }}">
                        <i class="bi bi-circle"></i>
                        <span>Project Name Master</span>
                    </a>
                </li>

                <li>
                    <a class="{{ request()->routeIs('phase-master.*') ? 'active' : '' }}"
                        href="{{ route('phase-master.index') }}">
                        <i class="bi bi-circle"></i>
                        <span>Phase Master</span>
                    </a>
                </li>

                <li>
                    <a class="{{ request()->routeIs('task-master.*') ? 'active' : '' }}"
                        href="{{ route('task-master.index') }}">
                        <i class="bi bi-circle"></i>
                        <span>Task Master</span>
                    </a>
                </li>
            </ul>
        </li> --}}
        @canany(['Warehouse-Index', 'Godown-Index'])

            @php
                $storageActive = request()->routeIs('warehouse.*') || request()->routeIs('godowns.*');
            @endphp

            <li class="nav-item">
                <a class="nav-link {{ $storageActive ? '' : 'collapsed' }}" data-bs-toggle="collapse"
                    data-bs-target="#storage-nav" href="#">

                    <i class="bi bi-building"></i>
                    <span>Storage Master</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>

                <ul id="storage-nav" class="nav-content collapse {{ $storageActive ? 'show' : '' }}">
                    @can('Warehouse-Index')
                        <li>
                            <a class="{{ request()->routeIs('warehouse.*') ? 'active' : '' }}"
                                href="{{ route('warehouse.index') }}">
                                <i class="bi bi-circle"></i>
                                <span>Warehouse Master</span>
                            </a>
                        </li>
                    @endcan

                    @can('Godown-Index')
                        <li>
                            <a class="{{ request()->routeIs('godowns.*') ? 'active' : '' }}"
                                href="{{ route('godowns.index') }}">
                                <i class="bi bi-circle"></i> <span>Godown Master</span>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcanany

        {{-- ------------------HSN Master----------------- --}}
        {{-- @can('HSNCode-Index')
        @php
            $hsnActive = request()->routeIs('hsn-masters.*') ;
        @endphp

        <li class="nav-item">
            <a class="nav-link {{ $hsnActive ? '' : 'collapsed' }}"
                href="{{ route('hsn-masters.index') }}">
                <i class="bi bi-percent"></i>
                <span>HSN Master</span>
            </a>
        </li>
        @endcan --}}

        @php
            $Inventory =
                request()->routeIs('item-store.*') ||
                request()->routeIs('stock-kit.*') ||
                request()->routeIs('stock-adjustment.*') ||
                request()->routeIs('stock-transactions.*');
        @endphp

        @canany(['ItemStore-Index', 'KitStore-Index', 'StockAdjustment-Index', 'StockTransactionHistory-Index'])
            <li class="nav-item">
                <a class="nav-link {{ $Inventory ? '' : 'collapsed' }}" data-bs-target="#dealer-inventory-nav"
                    data-bs-toggle="collapse" href="#">

                    <i class="fa-solid fa-arrow-trend-up"></i>
                    <span>Inventory</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>

                <ul id="dealer-inventory-nav" class="nav-content collapse {{ $Inventory ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    @can('ItemStore-Index')
                        {{-- item store --}}
                        <li>
                            <a class="{{ request()->routeIs('item-store.*') ? 'active' : '' }}"
                                href="{{ route('item-store.index') }}">
                                <i class="bi bi-circle"></i>
                                <span>Item Store</span>
                            </a>
                        </li>
                    @endcan
                    {{-- @can('KitStore-Index')
                        <li>
                            <a class="{{ request()->routeIs('stock-kit.*') ? 'active' : '' }}"
                                href="{{ route('stock-kit.index') }}">
                                <i class="bi bi-circle"></i>
                                <span>Kit Store</span>
                            </a>
                        </li>
                    @endcan --}}


                    @can('StockAdjustment-Index')
                        <li>
                            <a class="{{ request()->routeIs('stock-adjustment.*') ? 'active' : '' }}" href="{{ route('stock-adjustment.create') }}">
                                <i class="bi bi-circle"></i>
                                <span>Stock Adjustment</span>
                            </a>
                        </li>
                    @endcan


                    @can('StockTransactionHistory-Index')
                        <li>
                            <a class="{{ request()->routeIs('stock-transactions.*') ? 'active' : '' }}"
                                href="{{ route('stock-transactions.index') }}">
                                <i class="bi bi-circle"></i>
                                <span>Stock Transactions History</span>
                            </a>
                        </li>
                    @endcan

                </ul>
            </li>
        @endcanany

        @php
            $inventoryActive =
                request()->routeIs('kit-master.*') ||
                request()->routeIs('item-master.*') ||
                request()->routeIs('categories.*') ||
                request()->routeIs('brands.*') ||
                request()->routeIs('item_kit_price_master.*') ||
                request()->routeIs('hsn-masters.*') ||
                request()->routeIs('units.*');
        @endphp


        @canany(['ItemMaster-Index', 'KitMaster-Index', 'HSNCode-Index', 'ItemCategory-Index', 'Brand-Index',
            'Unit-Index'])
            <li class="nav-item">
                <a class="nav-link {{ $inventoryActive ? '' : 'collapsed' }}" data-bs-toggle="collapse"
                    data-bs-target="#inventory-master-nav" href="#">
                    <i class="bi bi-box-seam"></i>
                    <span>Inventory Master</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>

                <ul id="inventory-master-nav" class="nav-content collapse {{ $inventoryActive ? 'show' : '' }}">
                    @can('ItemMaster-Index')
                        <li><a class="{{ request()->routeIs('item-master.*') ? 'active' : '' }}"
                                href="{{ route('item-master.index') }}"><i class="bi bi-circle"></i> Item Master</a></li>
                    @endcan
                    {{-- <li><a class="{{ request()->routeIs('item_kit_price_master.*') ? 'active' : '' }}"
                        href="{{ route('item_kit_price_master.index') }}"><i class="bi bi-circle"></i> Item Price
                        Master</a></li> --}}

                    @can('KitMaster-Index')
                        <li><a class="{{ request()->routeIs('kit-master.*') ? 'active' : '' }}"
                                href="{{ route('kit-master.index') }}"><i class="bi bi-circle"></i> Kit Master</a></li>
                    @endcan
                    @can('HSNCode-Index')
                        <li><a class="{{ request()->routeIs('hsn-masters.*') ? 'active' : '' }}"
                                href="{{ route('hsn-masters.index') }}"><i class="bi bi-circle"></i> HSN Code Master</a></li>
                    @endcan
                    @can('ItemCategory-Index')
                        <li><a class="{{ request()->routeIs('categories.*') ? 'active' : '' }}"
                                href="{{ route('categories.index') }}"><i class="bi bi-circle"></i> Item Category</a></li>
                    @endcan
                    @can('Brand-Index')
                        <li><a class="{{ request()->routeIs('brands.*') ? 'active' : '' }}"
                                href="{{ route('brands.index') }}"><i class="bi bi-circle"></i> Brand Master</a></li>
                    @endcan
                    @can('Unit-Index')
                        <li><a class="{{ request()->routeIs('units.*') ? 'active' : '' }}"
                                href="{{ route('units.index') }}"><i class="bi bi-circle"></i> Unit Master</a></li>
                    @endcan
                </ul>
            </li>
        @endcanany

        {{-- ------------------Setting----------------- --}}
        @canany(['Company-Index', 'State-Index', 'District-Index', 'Specialization-Index','LocationLatLongMaster-Index', 'LeadSource-Index'])
            @php
                $settingControlActive =
                    request()->routeIs('setting.company_create') ||
                    request()->routeIs('states.*') ||
                    request()->routeIs('districts.*') ||
                    request()->routeIs('specializations.*') ||
                    request()->routeIs('location-lat-long-master.*') ||
                    request()->routeIs('lead-source-master.*') ||
                    request()->routeIs('gst-setting.index');
            @endphp

            @if (
                (auth()->check() && auth()->user()->can('Company-Index')) ||
                    auth()->user()->can('Email-Index') ||
                    auth()->user()->can('Warehouse-Index') ||
                    true)
                <li class="nav-item">
                    <a class="nav-link  {{ $settingControlActive ? '' : 'collapsed' }}" data-bs-target="#settings-nav"
                        data-bs-toggle="collapse" href="#">
                        <i class="fa-solid fa-gear"></i><span>Settings</span><i class="bi bi-chevron-down ms-auto"></i>
                    </a>
                    <ul id="settings-nav" class="nav-content collapse {{ $settingControlActive ? 'show' : '' }}"
                        data-bs-parent="#sidebar-nav">
                        @can('CompanySetting-Index')
                            <li>
                                <a class="{{ request()->routeIs('setting.company_create') ? 'active' : '' }}"
                                    href="{{ route('setting.company_create') }}">
                                    <i class="bi bi-circle"></i><span>Company Setting</span>
                                </a>
                            </li>
                        @endcan

                        @can('State-Index')
                            <li>
                                <a class="{{ request()->routeIs('states.*') ? 'active' : '' }}"
                                    href="{{ route('states.index') }}">
                                    <i class="bi bi-circle"></i><span>State Master</span>
                                </a>
                            </li>
                        @endcan

                        @can('District-Index')
                            <li>
                                <a class="{{ request()->routeIs('districts.*') ? 'active' : '' }}"
                                    href="{{ route('districts.index') }}">
                                    <i class="bi bi-circle"></i><span>District Master</span>
                                </a>
                            </li>
                        @endcan

                        @can('Specialization-Index')
                            <li>
                                <a class="{{ request()->routeIs('specializations.*') ? 'active' : '' }}"
                                    href="{{ route('specializations.index') }}">
                                    <i class="bi bi-circle"></i><span>Specialization Master</span>
                                </a>
                            </li>
                        @endcan

                        @can('LocationLatLongMaster-Index')
                            <li>
                                <a class="{{ request()->routeIs('location-lat-long-master.*') ? 'active' : '' }}"
                                    href="{{ route('location-lat-long-master.index') }}">
                                    <i class="bi bi-circle"></i><span>Location Lat & Long Master</span>
                                </a>
                            </li>
                        @endcan

                        @can('LeadSource-Index')
                            <li>
                                <a class="{{ request()->routeIs('lead-source-master.*') ? 'active' : '' }}"
                                    href="{{ route('lead-source-master.index') }}">
                                    <i class="bi bi-circle"></i><span>Lead Source Master</span>
                                </a>
                            </li>
                        @endcan

                    </ul>
                </li>
            @endif
        @endcanany
    </ul>
</aside><!-- End Sidebar-->
