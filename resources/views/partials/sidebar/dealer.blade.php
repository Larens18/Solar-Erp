<!-- ======= Retail Sidebar ======= -->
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

        @can('DealerDashboard-Dashboard')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dealer.dashboard.dealer') ? '' : 'collapsed' }}"
                    href="{{ route('dealer.dashboard.dealer') }}"
                    onclick="localStorage.removeItem('dealer_dashboard_active_tab')">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>
        @endcan


        @can('DealerMaster-Index')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dealer.index') || request()->routeIs('dealer.create') || request()->routeIs('dealer.edit') || request()->routeIs('dealer.show') ? '' : 'collapsed' }}"
                    href="{{ route('dealer.index') }}">
                    <i class="fa fa-users"></i>
                    <span>Dealer Master</span>
                </a>
            </li>
        @endcan





        @php
            $retailProjectActive =
                request()->routeIs('retail.project-master.*') ||
                request()->routeIs('retail.phase-master.*') ||
                request()->routeIs('retail.task-master.*');
            request()->routeIs('item-store.*');
            request()->routeIs('item_kit_price_master.*');
        @endphp

        @php
            $salesActive =
                request()->routeIs('enquiry.*') ||
                request()->routeIs('follow_up.*') ||
                request()->routeIs('quotation.*');
        @endphp

        @canany(['Enquiry-Index', 'Quotation-Index', 'Follow-up-Index'])

            <li class="nav-item">
                <a class="nav-link {{ $salesActive ? '' : 'collapsed' }}" data-bs-target="#sales-nav"
                    data-bs-toggle="collapse" href="#">

                    <i class="bi bi-cart"></i>
                    <span>Sales Funnel</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>

                <ul id="sales-nav" class="nav-content collapse {{ $salesActive ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">

                    @can('Enquiry-Index')
                        {{-- Enquiry --}}
                        <li>
                            <a class="{{ request()->routeIs('enquiry.*') ? 'active' : '' }}"
                                href="{{ route('enquiry.index') }}">
                                <i class="bi bi-circle"></i>
                                <span>Enquiry</span>
                            </a>
                        </li>
                    @endcan

                    @can('Quotation-Index')
                        {{-- Quotation --}}
                        <li>
                            <a class="{{ request()->routeIs('quotation.*') ? 'active' : '' }}"
                                href="{{ route('quotation.index') }}">
                                <i class="bi bi-circle"></i>
                                <span>Quotation</span>
                            </a>
                        </li>
                    @endcan
                    {{-- Quotation --}}
                    {{-- <li>
                    <a class="{{ request()->routeIs('stock-transactions.*') ? 'active' : '' }}"
                        href="{{ route('sales-order.index') }}">
                        <i class="bi bi-circle"></i>
                        <span>Sales Order</span>
                    </a>
                </li> --}}
                    {{-- Quotation --}}
                    @can('Follow-up-Index')
                        <li>
                            <a class="{{ request()->routeIs('follow_up.*') ? 'active' : '' }}"
                                href="{{ route('follow_up.index') }}">
                                <i class="bi bi-circle"></i>
                                <span>Follow-up</span>
                            </a>
                        </li>
                    @endcan

                </ul>
            </li>
        @endcanany


        @can('Sales-Order-Index')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('sales-order.*') ? '' : 'collapsed' }}"
                    href="{{ route('sales-order.index') }}">
                    <i class="fa fa-file-invoice"></i>
                    <span>Sales Order</span>
                </a>
            </li>
        @endcan


        @can('Payment-Index')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dealer.sales-payment.*') ? '' : 'collapsed' }}"
                    href="{{ route('dealer.sales-payment.index') }}">
                    <i class="fa fa-wallet"></i>
                    <span>Payment</span>
                </a>
            </li>
        @endcan

        {{-- @can('Packing-List-Index')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dealer.packing-lists.*') ? '' : 'collapsed' }}"
                    href="{{ route('dealer.packing-lists.index') }}">
                    <i class="fa fa-box-open"></i>
                    <span>Packing List</span>
                </a>
            </li>
        @endcan --}}

        @can('Inward-Index')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('inward.*') ? '' : 'collapsed' }}"
                    href="{{ route('inward.index') }}">
                    <i class="fa fa-dolly"></i>
                    <span>Inward</span>
                </a>
            </li>
        @endcan

        @can('Dealer-BOM-Index')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dealer.bom.*') ? '' : 'collapsed' }}"
                    href="{{ route('dealer.bom.index') }}">
                    <i class="fa fa-cubes"></i>
                    <span>BOM</span>
                </a>
            </li>
        @endcan

        @can('Dispatch-Index')
            <li class="nav-item">
                <a class="nav-link collapsed {{ request()->routeIs('dispatch.*') ? '' : 'collapsed' }}" href="{{ route('dispatch.index') }}">
                    <i class="fa fa-truck"></i>
                    <span>Dispatch</span>
                </a>
            </li>
        @endcan



        @can(['Report-Sales_Dispatch'])
            <li class="nav-heading">Reports</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dealer.reports.sales-dispatch') ? '' : 'collapsed' }}"
                    href="{{ route('dealer.reports.sales-dispatch') }}">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Sales Dispatch Report</span>
                </a>
            </li>
        @endcan

    </ul>
</aside><!-- End Sidebar-->
