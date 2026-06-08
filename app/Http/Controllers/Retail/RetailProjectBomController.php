<?php

namespace App\Http\Controllers\Retail;

use App\Http\Controllers\Controller;
use App\Models\BomSelection;
use App\Models\RetailEngagement;
use Illuminate\Http\Request;

class RetailProjectBomController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
        $this->middleware('permission:Retail-Project-BOM-Index', ['only' => ['index']]);
        $this->middleware('permission:Retail-Project-BOM-View', ['only' => ['show']]);
    }

    /**
     * Global, cross-project index of the BOMs captured on each project's
     * BOM task (mirrors the Dispatch index).
     */
    public function index(Request $request)
    {
        $engagementId = $request->integer('engagement') ?: null;

        $selections = BomSelection::with(['task.phase.engagement.contact', 'bomMaster', 'items'])
            ->withCount('items')
            ->whereHas('items')
            ->get()
            ->filter(fn ($s) => optional(optional($s->task)->phase)->engagement)
            ->when($engagementId, fn ($c) => $c->filter(
                fn ($s) => optional(optional($s->task)->phase)->retail_engagement_id == $engagementId
            ))
            ->sortByDesc('id')
            ->values();

        $engagements = RetailEngagement::orderBy('name')->get(['id', 'name']);

        return view('retail.project_bom.index', compact('selections', 'engagements', 'engagementId'));
    }

    public function show($id)
    {
        $selection = BomSelection::with([
            'task.phase.engagement.contact',
            'bomMaster',
            'items',
        ])->findOrFail($id);

        $selection->items->load(['item']);

        // Group lines by their source kit (direct items last) so the view
        // can show kit headers — kit items stay segregated.
        $groups = $selection->items
            ->sort(function ($a, $b) {
                return (($a->source_kit_id ? 0 : 1) <=> ($b->source_kit_id ? 0 : 1))
                    ?: strcmp((string) $a->source_path, (string) $b->source_path)
                    ?: strcmp((string) $a->refLabel(), (string) $b->refLabel());
            })
            ->values()
            ->groupBy(fn ($i) => $i->source_kit_id ? ('kit-' . $i->source_kit_id) : 'direct');

        return view('retail.project_bom.show', compact('selection', 'groups'));
    }
}
