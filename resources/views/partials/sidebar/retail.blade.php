@php
    $inboxUnread = \App\Http\Controllers\Retail\RetailEngagementInboxController::unreadBadgeCount();
@endphp
<!-- ======= Retail Sidebar ======= -->
<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
        <li class="nav-item">
            @can('Retail-Dashboard')
            <a class="nav-link {{ request()->routeIs('retail.dashboard') ? '' : 'collapsed' }}"
                href="{{ route('retail.dashboard') }}">
                <i class="bi bi-grid"></i>
                <span>Retail Dashboard</span>
            </a>
            @endcan
        </li>

       @php
    $retialSalesActive =
        request()->routeIs('retail.enquiry.*') ||
        request()->routeIs('retail.quotation.*') ||
        request()->routeIs('retail.follow-up.*');
@endphp

@canany(['Retail-Enquiry-Index', 'Retail-Quotation-Index', 'Retail-Follow-up-Index'])

    <li class="nav-item">
        <a class="nav-link {{ $retialSalesActive ? '' : 'collapsed' }}"
            data-bs-target="#retail-sales-nav"
            data-bs-toggle="collapse"
            href="#">

            <i class="bi bi-cart"></i>
            <span>Sales Funnel</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>

        <ul id="retail-sales-nav"
            class="nav-content collapse {{ $retialSalesActive ? 'show' : '' }}"
            data-bs-parent="#sidebar-nav">

            @can('Retail-Enquiry-Index')
                <li>
                    <a class="{{ request()->routeIs('retail.enquiry.*') ? 'active' : '' }}"
                        href="{{ route('retail.enquiry.index') }}">

                        <i class="bi bi-circle"></i>
                        <span>Enquiry</span>
                    </a>
                </li>
            @endcan

            @can('Retail-Quotation-Index')
                <li>
                    <a class="{{ request()->routeIs('retail.quotation.*') ? 'active' : '' }}"
                        href="{{ route('retail.quotation.index') }}">

                        <i class="bi bi-circle"></i>
                        <span>Quotation</span>
                    </a>
                </li>
            @endcan

            @can('Retail-Follow-up-Index')
                <li>
                    <a class="{{ request()->routeIs('retail.follow-up.*') ? 'active' : '' }}"
                        href="{{ route('retail.follow-up.index') }}">

                        <i class="bi bi-circle"></i>
                        <span>Follow-up</span>
                    </a>
                </li>
            @endcan

        </ul>
    </li>

@endcanany

@can('Retail-Sales-Order-Index')
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('retail.sales-order.*') ? '' : 'collapsed' }}"
            href="{{ route('retail.sales-order.index') }}">
            <i class="bi bi-file-earmark-text"></i>
            <span>Sales Order</span>
        </a>
    </li>
@endcan

@can('Retail-SalesOrder-Payment-Index')
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('retail.sales-payment.*') ? '' : 'collapsed' }}"
            href="{{ route('retail.sales-payment.index') }}">
            <i class="bi bi-credit-card"></i>
            <span>Payment</span>
        </a>
    </li>
@endcan

        @php
            $retailProjectActive = request()->routeIs('retail.project-master.*')
                || request()->routeIs('retail.phase-master.*')
                || request()->routeIs('retail.task-master.*')
                || request()->routeIs('retail.bom-master.*');
        @endphp

        <li class="nav-item">
            <a class="nav-link {{ $retailProjectActive ? '' : 'collapsed' }}" data-bs-toggle="collapse"
                data-bs-target="#retail-project-nav" href="#">
                <i class="bi bi-kanban"></i>
                <span>Project Master</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>

            <ul id="retail-project-nav" class="nav-content collapse {{ $retailProjectActive ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">
                <li>
                    <a class="{{ request()->routeIs('retail.project-master.*') ? 'active' : '' }}"
                        href="{{ route('retail.project-master.index') }}">
                        <i class="bi bi-circle"></i>
                        <span>Project Templates</span>
                    </a>
                </li>
                <li>
                    <a class="{{ request()->routeIs('retail.phase-master.*') ? 'active' : '' }}"
                        href="{{ route('retail.phase-master.index') }}">
                        <i class="bi bi-circle"></i>
                        <span>Phase Master</span>
                    </a>
                </li>
                <li>
                    <a class="{{ request()->routeIs('retail.task-master.*') ? 'active' : '' }}"
                        href="{{ route('retail.task-master.index') }}">
                        <i class="bi bi-circle"></i>
                        <span>Task Master</span>
                    </a>
                </li>
                <li>
                    <a class="{{ request()->routeIs('retail.bom-master.*') ? 'active' : '' }}"
                        href="{{ route('retail.bom-master.index') }}">
                        <i class="bi bi-circle"></i>
                        <span>BOM Master</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('retail.contacts.*') ? '' : 'collapsed' }}"
                href="{{ route('retail.contacts.index') }}">
                <i class="bi bi-people"></i>
                <span>Contacts</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('retail.engagements.*') ? '' : 'collapsed' }}"
                href="{{ route('retail.engagements.index') }}">
                <i class="bi bi-clipboard-check"></i>
                <span>Projects</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('retail.inbox.*') ? '' : 'collapsed' }}"
                href="{{ route('retail.inbox.index') }}">
                <i class="bi bi-inbox"></i>
                <span>Inbox</span>
                @if ($inboxUnread > 0)
                    <span class="badge bg-danger rounded-pill ms-2">{{ $inboxUnread > 99 ? '99+' : $inboxUnread }}</span>
                @endif
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('retail.project-boms.*') ? '' : 'collapsed' }}"
                href="{{ route('retail.project-boms.index') }}">
                <i class="bi bi-stack"></i>
                <span>Project BOMs</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('retail.dispatches.*') ? '' : 'collapsed' }}"
                href="{{ route('retail.dispatches.index') }}">
                <i class="bi bi-truck"></i>
                <span>Dispatches</span>
            </a>
        </li>

        {{-- Hidden for now — uncomment to restore the Form Submissions menu item.
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('retail.form-submissions.*') ? '' : 'collapsed' }}"
                href="{{ route('retail.form-submissions.index') }}">
                <i class="bi bi-card-checklist"></i>
                <span>Form Submissions</span>
            </a>
        </li>
        --}}
    </ul>
</aside><!-- End Sidebar-->
