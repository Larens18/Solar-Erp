<?php

namespace App\Services;

use App\Models\GovtProject;
use App\Models\GovtProjectTemplate;
use App\Models\GovtSite;

/**
 * Creates a government site and instantiates the project's template
 * (phases + tasks, with BOM/Dispatch flags) onto it — the site equivalent
 * of how a retail engagement is built from its template.
 */
class GovtSiteFactory
{
    /**
     * Create one site under a project. Pass a preloaded $template (with
     * phases.tasks) when creating many sites in a loop to avoid re-querying.
     */
    public function create(GovtProject $project, array $attrs, ?GovtProjectTemplate $template = null): GovtSite
    {
        $template = $template ?: $this->loadTemplate($project);

        $site = $project->sites()->create($attrs);

        $this->instantiateTemplate($site, $template);

        return $site;
    }

    public function loadTemplate(GovtProject $project): ?GovtProjectTemplate
    {
        return GovtProjectTemplate::with(['phases.phaseMaster', 'phases.tasks.taskMaster'])
            ->find($project->govt_project_template_id);
    }

    private function instantiateTemplate(GovtSite $site, ?GovtProjectTemplate $template): void
    {
        if (!$template) {
            return;
        }

        foreach ($template->phases as $tplPhase) {
            // Start at the master's first (custom) status so it is valid in the dropdown.
            $phaseStatus = optional($tplPhase->phaseMaster)->effectiveStatuses()[0] ?? 'Pending';

            $sitePhase = $site->phases()->create([
                'govt_phase_master_id' => $tplPhase->govt_phase_master_id,
                'sort_order'           => $tplPhase->sort_order,
                'status'               => $phaseStatus,
            ]);

            foreach ($tplPhase->tasks as $tplTask) {
                // Every task starts at the static lifecycle's first state; if the
                // master defines custom statuses it also gets the first of those.
                $custom = optional($tplTask->taskMaster)->customStatuses() ?? [];

                $sitePhase->tasks()->create([
                    'govt_task_master_id' => $tplTask->govt_task_master_id,
                    'is_bom'              => (bool) $tplTask->is_bom,
                    'is_dispatch'         => (bool) $tplTask->is_dispatch,
                    'sort_order'          => $tplTask->sort_order,
                    'status'              => 'Pending',
                    'custom_status'       => $custom[0] ?? null,
                ]);
            }
        }
    }
}
