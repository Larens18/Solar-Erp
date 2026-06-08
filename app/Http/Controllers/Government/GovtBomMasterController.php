<?php

namespace App\Http\Controllers\Government;

use App\Http\Controllers\Controller;
use App\Models\GovtBomMaster;
use App\Models\GovtBomMasterItem;
use App\Support\BomItemExpander;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GovtBomMasterController extends Controller
{
    public function index()
    {
        $boms = GovtBomMaster::with('creator')
            ->withCount('items')
            ->orderByRaw("status = 'Inactive'")
            ->orderBy('id', 'desc')
            ->get();

        $usedIds = DB::table('govt_bom_selections')->whereNotNull('bom_master_id')->distinct()->pluck('bom_master_id')->all();
        $boms->each(fn ($b) => $b->setAttribute('in_use', in_array($b->id, $usedIds)));

        return view('government.bom_master.index', compact('boms'));
    }

    public function create()
    {
        return view('government.bom_master.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateBom($request);

        DB::transaction(function () use ($validated, $request) {
            $bom = GovtBomMaster::create([
                'name'        => $validated['name'],
                'description' => $validated['description'] ?? null,
                'status'      => 'Active',
                'created_by'  => Auth::id(),
            ]);
            $this->syncItems($bom, $request->input('items', []));
        });

        return redirect()->route('government.bom-master.index')->with('success', 'Government BOM Master Created Successfully');
    }

    public function show($id)
    {
        $bom = GovtBomMaster::with(['creator', 'items'])->findOrFail($id);
        $bom->items->load(['item', 'kit']);
        return view('government.bom_master.show', compact('bom'));
    }

    public function edit($id)
    {
        if ($this->isInUse($id)) {
            return redirect()->route('government.bom-master.index')
                ->with('error', 'This BOM is used in one or more projects and can no longer be edited.');
        }
        $bom = GovtBomMaster::with('items')->findOrFail($id);
        $bom->items->load(['item', 'kit']);
        return view('government.bom_master.edit', compact('bom'));
    }

    public function update(Request $request, $id)
    {
        $bom = GovtBomMaster::findOrFail($id);
        if ($this->isInUse($id)) {
            return redirect()->route('government.bom-master.index')
                ->with('error', 'This BOM is used in one or more projects and can no longer be edited.');
        }

        $validated = $this->validateBom($request, $id);
        DB::transaction(function () use ($bom, $validated, $request) {
            $bom->update(['name' => $validated['name'], 'description' => $validated['description'] ?? null]);
            $this->syncItems($bom, $request->input('items', []));
        });

        return redirect()->route('government.bom-master.index')->with('success', 'Government BOM Master Updated Successfully');
    }

    public function destroy($id)
    {
        $bom = GovtBomMaster::findOrFail($id);
        if ($this->isInUse($id)) {
            return redirect()->back()->with('error', 'Cannot delete: this BOM is selected in one or more projects.');
        }
        $bom->delete();
        return redirect()->route('government.bom-master.index')->with('success', 'Government BOM Master Deleted Successfully');
    }

    public function status($id)
    {
        $bom = GovtBomMaster::findOrFail($id);
        $bom->status = $bom->status === 'Active' ? 'Inactive' : 'Active';
        $bom->save();
        return redirect()->back()->with('success', 'Status Updated Successfully');
    }

    /** Items of a BOM master (kits expanded) — used to seed the site BOM builder. */
    public function itemsJson(int $id): JsonResponse
    {
        $bom = GovtBomMaster::with(['items.item', 'items.kit'])->findOrFail($id);

        $rows = [];
        foreach ($bom->items as $i) {
            if ($i->ref_type === 'kit') {
                $kit = $i->kit;
                if (!$kit) continue;
                foreach ($kit->expandToItems((float) ($i->qty ?: 1), [$kit->kit_name]) as $e) {
                    $rows[] = [
                        'ref_type' => 'item', 'ref_id' => $e['ref_id'], 'label' => $e['label'],
                        'qty' => $e['qty'], 'remark' => $e['remark'], 'source_kit_id' => $kit->id,
                        'source' => $e['path'] ? implode(' › ', $e['path']) : $kit->kit_name,
                    ];
                }
            } else {
                $rows[] = [
                    'ref_type' => 'item', 'ref_id' => (int) $i->ref_id, 'label' => $i->refLabel(),
                    'qty' => (float) $i->qty, 'remark' => (string) ($i->remark ?? ''),
                    'source_kit_id' => $i->source_kit_id ? (int) $i->source_kit_id : null,
                    'source' => (string) ($i->source_path ?? ''),
                ];
            }
        }

        return response()->json(['ok' => true, 'bom' => ['id' => $bom->id, 'name' => $bom->name], 'items' => $rows]);
    }

    private function isInUse($id): bool
    {
        return DB::table('govt_bom_selections')->where('bom_master_id', $id)->exists();
    }

    private function validateBom(Request $request, $id = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('govt_bom_masters', 'name')->ignore($id)],
            'description'       => 'nullable|string|max:5000',
            'items'             => 'nullable|array',
            'items.*.ref_type'  => 'required_with:items.*.ref_id|in:item,kit',
            'items.*.ref_id'    => 'required_with:items.*.ref_type|integer|min:1',
            'items.*.qty'       => 'nullable|numeric|min:0',
            'items.*.remark'    => 'nullable|string|max:255',
        ]);
    }

    private function syncItems(GovtBomMaster $bom, array $items): void
    {
        $bom->items()->delete();
        $rows = BomItemExpander::expand($items);
        $sort = 0;
        foreach ($rows as $row) {
            GovtBomMasterItem::create([
                'govt_bom_master_id' => $bom->id,
                'ref_type'           => $row['ref_type'],
                'ref_id'             => $row['ref_id'],
                'source_kit_id'      => $row['source_kit_id'],
                'source_path'        => $row['source_path'],
                'qty'                => $row['qty'],
                'remark'             => $row['remark'],
                'sort_order'         => $sort++,
            ]);
        }
    }
}
