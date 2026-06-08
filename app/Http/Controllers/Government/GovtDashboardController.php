<?php

namespace App\Http\Controllers\Government;

use App\Http\Controllers\Controller;
use App\Models\GovtBomMaster;
use App\Models\GovtPhaseMaster;
use App\Models\GovtProject;
use App\Models\GovtProjectTemplate;
use App\Models\GovtSite;
use App\Models\GovtTaskMaster;

class GovtDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects'   => GovtProject::count(),
            'sites'      => GovtSite::count(),
            'templates'  => GovtProjectTemplate::count(),
            'phase_masters' => GovtPhaseMaster::count(),
            'task_masters'  => GovtTaskMaster::count(),
            'bom_masters'   => GovtBomMaster::count(),
        ];

        $sitesByStatus = GovtSite::selectRaw('status, COUNT(*) as c')
            ->groupBy('status')->pluck('c', 'status');

        $recentProjects = GovtProject::with('template')
            ->withCount('sites')
            ->latest()
            ->take(6)
            ->get();

        return view('government.dashboard', compact('stats', 'sitesByStatus', 'recentProjects'));
    }
}
