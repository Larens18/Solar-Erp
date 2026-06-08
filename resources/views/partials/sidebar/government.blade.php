<!-- ======= Government Sidebar ======= -->
<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">

        @php
            $govtMastersActive =
                request()->routeIs('government.project-master.*') ||
                request()->routeIs('government.phase-master.*') ||
                request()->routeIs('government.task-master.*') ||
                request()->routeIs('government.bom-master.*');
        @endphp

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('government.dashboard') ? '' : 'collapsed' }}"
                href="{{ route('government.dashboard') }}">
                <i class="bi bi-grid"></i>
                <span>Government Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('government.projects.*') ? '' : 'collapsed' }}"
                href="{{ route('government.projects.index') }}">
                <i class="bi bi-buildings"></i>
                <span>Projects</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ $govtMastersActive ? '' : 'collapsed' }}"
                data-bs-toggle="collapse" data-bs-target="#govt-project-nav" href="#">
                <i class="bi bi-kanban"></i>
                <span>Project Master</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="govt-project-nav" class="nav-content collapse {{ $govtMastersActive ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">
                <li>
                    <a class="{{ request()->routeIs('government.project-master.*') ? 'active' : '' }}"
                        href="{{ route('government.project-master.index') }}">
                        <i class="bi bi-circle"></i><span>Project Templates</span>
                    </a>
                </li>
                <li>
                    <a class="{{ request()->routeIs('government.phase-master.*') ? 'active' : '' }}"
                        href="{{ route('government.phase-master.index') }}">
                        <i class="bi bi-circle"></i><span>Phase Master</span>
                    </a>
                </li>
                <li>
                    <a class="{{ request()->routeIs('government.task-master.*') ? 'active' : '' }}"
                        href="{{ route('government.task-master.index') }}">
                        <i class="bi bi-circle"></i><span>Task Master</span>
                    </a>
                </li>
                <li>
                    <a class="{{ request()->routeIs('government.bom-master.*') ? 'active' : '' }}"
                        href="{{ route('government.bom-master.index') }}">
                        <i class="bi bi-circle"></i><span>BOM Master</span>
                    </a>
                </li>
            </ul>
        </li>

    </ul>
</aside>
