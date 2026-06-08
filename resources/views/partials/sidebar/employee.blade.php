@php
    $employeeInboxUnread = \App\Http\Controllers\EmployeeTaskInboxController::unreadBadgeCount();
@endphp

<style>
    table thead th {
        text-align: center !important;
    }

    table tbody td {
        text-align: left !important;
        vertical-align: middle !important;
    }
</style>
<!-- ======= Employee Management Sidebar ======= -->
<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
        @can('EmployeeDashboard-Dashboard')
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('employee.dashboard') ? '' : 'collapsed' }}"
                href="{{ route('employee.dashboard') }}">
                <i class="bi bi-grid"></i>
                <span>Employee Dashboard</span>
            </a>
        </li>
        @endcan

        @can('EmployeeMaster-Index')
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('employees.*') ? '' : 'collapsed' }}"
                href="{{ route('employees.index') }}">
                <i class="bi bi-people"></i>
                <span>Employees</span>
            </a>
        </li>
        @endcan

        @can('EmployeeAttendance-Index')
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('employee-attendance.*') ? '' : 'collapsed' }}"
                href="{{ route('employee-attendance.index') }}">
                <i class="bi bi-calendar-check"></i>
                <span>Employee Attendance</span>
            </a>
        </li>
        @endcan

        @can('EmployeeTaskMgmt-Index')
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('employee.tasks.index') || request()->routeIs('employee.tasks.board') || request()->routeIs('employee.tasks.show') ? '' : 'collapsed' }}"
                href="{{ route('employee.tasks.index') }}">
                <i class="bi bi-list-check"></i>
                <span>Task Management</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('employee.tasks.inbox') ? '' : 'collapsed' }}"
                href="{{ route('employee.tasks.inbox') }}">
                <i class="bi bi-inbox"></i>
                <span>Task Inbox</span>
                @if ($employeeInboxUnread > 0)
                    <span class="badge bg-danger rounded-pill ms-2">{{ $employeeInboxUnread > 99 ? '99+' : $employeeInboxUnread }}</span>
                @endif
            </a>
        </li>
        @endcan

        @can('Employee-DepartmentMaster-Index')
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('department.*') ? '' : 'collapsed' }}"
                href="{{ route('department.index') }}">
                <i class="bi bi-diagram-3"></i>
                <span>Department Master</span>
            </a>
        </li>
        @endcan
    </ul>
</aside><!-- End Sidebar-->
