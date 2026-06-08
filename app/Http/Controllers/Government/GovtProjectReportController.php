<?php

namespace App\Http\Controllers\Government;

use App\Http\Controllers\Controller;
use App\Models\GovtBomSelection;
use App\Models\GovtDispatch;
use App\Models\GovtProject;
use App\Models\GovtSiteTaskFormSubmission;

/**
 * Per-project, hierarchical reports (Project → Site → items): the forms
 * filled across all sites, each site's BOM, and all dispatches.
 */
class GovtProjectReportController extends Controller
{
    /** All form submissions across the project's sites, grouped by site. */
    public function forms($projectId)
    {
        $project = GovtProject::with('template')->findOrFail($projectId);

        $submissions = GovtSiteTaskFormSubmission::query()
            ->whereHas('task.phase.site', fn ($q) => $q->where('govt_project_id', $project->id))
            ->with([
                'submitter',
                'task.taskMaster.form',
                'task.attachments',
                'task.phase.site.district',
                'task.phase.phaseMaster',
            ])
            ->latest('submitted_at')
            ->get();

        // Group by site → keep site model handy for the header.
        $bySite = $submissions
            ->groupBy(fn ($s) => optional(optional($s->task)->phase)->govt_site_id)
            ->map(fn ($group) => [
                'site'        => optional(optional($group->first()->task)->phase)->site,
                'submissions' => $group,
            ])
            ->sortBy(fn ($g) => optional($g['site'])->name)
            ->values();

        return view('government.project.forms', compact('project', 'bySite'));
    }

    /** Each site's BOM (captured on its BOM task), grouped by site. */
    public function boms($projectId)
    {
        $project = GovtProject::with('template')->findOrFail($projectId);

        $selections = GovtBomSelection::query()
            ->whereHas('task.phase.site', fn ($q) => $q->where('govt_project_id', $project->id))
            ->with([
                'bomMaster',
                'items.item', 'items.kit',
                'task.phase.site.district',
            ])
            ->get();

        $bySite = $selections
            ->groupBy(fn ($s) => optional(optional($s->task)->phase)->govt_site_id)
            ->map(fn ($group) => [
                'site'      => optional(optional($group->first()->task)->phase)->site,
                'selection' => $group->first(),
            ])
            ->sortBy(fn ($g) => optional($g['site'])->name)
            ->values();

        return view('government.project.boms', compact('project', 'bySite'));
    }

    /** All dispatches across the project's sites, grouped by site. */
    public function dispatches($projectId)
    {
        $project = GovtProject::with('template')->findOrFail($projectId);

        $dispatches = GovtDispatch::query()
            ->whereHas('site', fn ($q) => $q->where('govt_project_id', $project->id))
            ->with(['items', 'site.district', 'creator', 'approver'])
            ->orderBy('govt_site_id')
            ->orderBy('dispatch_no')
            ->get();

        $bySite = $dispatches
            ->groupBy('govt_site_id')
            ->map(fn ($group) => [
                'site'       => $group->first()->site,
                'dispatches' => $group,
            ])
            ->sortBy(fn ($g) => optional($g['site'])->name)
            ->values();

        return view('government.project.dispatches', compact('project', 'bySite'));
    }
}
