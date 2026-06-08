<?php

namespace App\Http\Controllers\Retail;

use App\Http\Controllers\Controller;
use App\Models\BomMaster;
use App\Models\BomMasterItem;
use App\Models\ItemMaster;
use App\Models\KitMaster;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BomMasterController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
        $this->middleware('permission:Retail-BOM-Master-Index', ['only' => ['index']]);
        $this->middleware('permission:Retail-BOM-Master-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Retail-BOM-Master-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Retail-BOM-Master-View', ['only' => ['show']]);
        $this->middleware('permission:Retail-BOM-Master-Active', ['only' => ['status']]);
    }

    public function index()
    {
        $boms = BomMaster::with(['creator'])
            ->withCount('items')
            ->orderByRaw("status = 'Inactive'") // Active first, Inactive last
            ->orderBy('id', 'desc')             // latest first
            ->get();

        // A BOM that has been picked by any project is locked from editing
        // (its line items feed live dispatches / stock).
        $usedIds = DB::table('bom_selections')
            ->whereNotNull('bom_master_id')
            ->distinct()
            ->pluck('bom_master_id')
            ->all();
        $boms->each(fn ($b) => $b->setAttribute('in_use', in_array($b->id, $usedIds)));

        return view('retail.bom_master.index', compact('boms'));
    }

    public function create()
    {
        return view('retail.bom_master.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateBom($request);

        DB::transaction(function () use ($validated, $request) {
            $bom = BomMaster::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'status' => 'Active',
                'created_by' => Auth::id(),
            ]);

            $this->syncItems($bom, $request->input('items', []));
        });

        return redirect()->route('retail.bom-master.index')
            ->with('success', 'BOM Master Created Successfully');
    }

    public function show($id)
    {
        $bom = BomMaster::with(['creator', 'items'])->findOrFail($id);
        $bom->items->load(['item', 'kit']);

        return view('retail.bom_master.show', compact('bom'));
    }

    public function edit($id)
    {
        $bom = BomMaster::with('items')->findOrFail($id);

        if ($this->isInUse($id)) {
            return redirect()->route('retail.bom-master.index')
                ->with('error', 'This BOM is used in one or more projects and can no longer be edited.');
        }

        $bom->items->load(['item.unit', 'kit.unit']);

        return view('retail.bom_master.edit', compact('bom'));
    }

    public function update(Request $request, $id)
    {
        $bom = BomMaster::findOrFail($id);

        if ($this->isInUse($id)) {
            return redirect()->route('retail.bom-master.index')
                ->with('error', 'This BOM is used in one or more projects and can no longer be edited.');
        }

        $validated = $this->validateBom($request, $id);

        DB::transaction(function () use ($bom, $validated, $request) {
            $bom->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
            ]);

            $this->syncItems($bom, $request->input('items', []));
        });

        return redirect()->route('retail.bom-master.index')
            ->with('success', 'BOM Master Updated Successfully');
    }

    public function destroy($id)
    {
        $bom = BomMaster::findOrFail($id);

        // Block deletion when this template is currently selected by a project.
        $inUse = DB::table('bom_selections')->where('bom_master_id', $id)->exists();
        if ($inUse) {
            return redirect()->back()->with('error', 'Cannot delete: this BOM is selected in one or more projects.');
        }

        $bom->delete();
        return redirect()->route('retail.bom-master.index')
            ->with('success', 'BOM Master Deleted Successfully');
    }

    public function status($id)
    {
        $bom = BomMaster::findOrFail($id);
        $bom->status = $bom->status === 'Active' ? 'Inactive' : 'Active';
        $bom->save();

        return redirect()->back()->with('success', 'Status Updated Successfully');
    }

    /**
     * GET /retail/bom-master/{id}/items
     *
     * Returns the items list of a BOM master so the engagement-task form
     * can pre-fill its grid when a template is selected. Resolves the
     * item/kit display label server-side so the UI does not have to
     * round-trip again for names.
     */
    public function itemsJson(int $id): JsonResponse
    {
        $bom = BomMaster::with(['items.item', 'items.kit'])->findOrFail($id);

        // Kit rows are broken down into their constituent items (recursively,
        // so a kit-inside-a-kit is flattened too). Each expanded row carries a
        // `source` label such as "Big Kit › GI Kit" so the UI can show the
        // item came from a (child) kit. Direct items have an empty source.
        $rows = [];
        foreach ($bom->items as $i) {
            // New BOMs store dismantled items; legacy BOMs may still hold a
            // raw kit row — expand it on the fly for backward compatibility.
            if ($i->ref_type === 'kit') {
                $kit = $i->kit;
                if (!$kit) {
                    continue;
                }
                $expanded = $kit->expandToItems((float) ($i->qty ?: 1), [$kit->kit_name]);
                foreach ($expanded as $e) {
                    $rows[] = [
                        'ref_type'      => 'item',
                        'ref_id'        => $e['ref_id'],
                        'label'         => $e['label'],
                        'qty'           => $e['qty'],
                        'remark'        => $e['remark'],
                        'source_kit_id' => $kit->id,
                        'source'        => $e['path'] ? implode(' › ', $e['path']) : $kit->kit_name,
                    ];
                }
            } else {
                $rows[] = [
                    'ref_type'      => 'item',
                    'ref_id'        => (int) $i->ref_id,
                    'label'         => $i->refLabel(),
                    'qty'           => (float) $i->qty,
                    'remark'        => (string) ($i->remark ?? ''),
                    'source_kit_id' => $i->source_kit_id ? (int) $i->source_kit_id : null,
                    'source'        => (string) ($i->source_path ?? ''),
                ];
            }
        }

        return response()->json([
            'ok' => true,
            'bom' => [
                'id'   => $bom->id,
                'name' => $bom->name,
            ],
            'items' => $rows,
        ]);
    }

    /** A BOM is "in use" once any project has selected it. */
    private function isInUse($id): bool
    {
        return DB::table('bom_selections')->where('bom_master_id', $id)->exists();
    }

    private function validateBom(Request $request, $id = null): array
    {
        return $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('bom_masters', 'name')->ignore($id),
            ],
            'description' => 'nullable|string|max:5000',
            'items'                 => 'nullable|array',
            'items.*.ref_type'      => 'required_with:items.*.ref_id|in:item,kit',
            'items.*.ref_id'        => 'required_with:items.*.ref_type|integer|min:1',
            'items.*.qty'           => 'nullable|numeric|min:0',
            'items.*.remark'        => 'nullable|string|max:255',
        ]);
    }

    /**
     * Replace the BOM's line items with the supplied set. Rows whose
     * referenced item/kit no longer exists are silently dropped so a
     * deleted master doesn't poison the template.
     */
    private function syncItems(BomMaster $bom, array $items): void
    {
        $bom->items()->delete();

        // Kits are dismantled into their constituent items here so the BOM
        // stores plain items (with the source kit remembered for grouping).
        $rows = \App\Support\BomItemExpander::expand($items);

        $sort = 0;
        foreach ($rows as $row) {
            BomMasterItem::create([
                'bom_master_id' => $bom->id,
                'ref_type'      => $row['ref_type'],
                'ref_id'        => $row['ref_id'],
                'source_kit_id' => $row['source_kit_id'],
                'source_path'   => $row['source_path'],
                'qty'           => $row['qty'],
                'remark'        => $row['remark'],
                'sort_order'    => $sort++,
            ]);
        }
    }
}
