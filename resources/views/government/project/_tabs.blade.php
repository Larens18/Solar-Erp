@php $tab = $tab ?? 'sites'; @endphp
<ul class="nav nav-pills mb-3 flex-wrap gap-1">
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'sites' ? 'active' : '' }}" href="{{ route('government.projects.show', $project->id) }}">
            <i class="bi bi-geo-alt me-1"></i> Sites
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'forms' ? 'active' : '' }}" href="{{ route('government.projects.forms', $project->id) }}">
            <i class="bi bi-card-checklist me-1"></i> Forms Filled
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'boms' ? 'active' : '' }}" href="{{ route('government.projects.boms', $project->id) }}">
            <i class="bi bi-stack me-1"></i> BOMs
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'dispatches' ? 'active' : '' }}" href="{{ route('government.projects.dispatches', $project->id) }}">
            <i class="bi bi-truck me-1"></i> Dispatches
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'report' ? 'active' : '' }}" href="{{ route('government.projects.report', $project->id) }}">
            <i class="bi bi-bar-chart me-1"></i> Report
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'report-builder' ? 'active' : '' }}" href="{{ route('government.projects.report-builder', $project->id) }}">
            <i class="bi bi-grid-3x3-gap me-1"></i> Report Builder
        </a>
    </li>
</ul>
