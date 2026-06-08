<?php

namespace App\Http\Controllers\Retail;

use App\Helpers\GetItemName;
use App\Helpers\StockTransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\ItemStore;
use App\Models\KitMaster;
use App\Models\RetailDispatch;
use App\Models\RetailEngagement;
use App\Models\RetailEngagementTask;
use App\Models\StockTransactions;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RetailDispatchController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
        $this->middleware('permission:Retail-Dispatch-Index', ['only' => ['index']]);
        $this->middleware('permission:Retail-Dispatch-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Retail-Dispatch-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Retail-Dispatch-View', ['only' => ['show']]);
        $this->middleware('permission:Retail-Dispatch-Delete', ['only' => ['destroy']]);
    }

    /**
     * Global, cross-project dispatch index (filterable by engagement).
     */
    public function index(Request $request)
    {
        $engagementId = $request->integer('engagement') ?: null;

        $dispatches = RetailDispatch::with(['engagement.contact', 'task.taskMaster', 'creator'])
            ->withCount('items')
            ->when($engagementId, fn ($q) => $q->where('retail_engagement_id', $engagementId))
            ->latest('id')
            ->get();

        $engagements = RetailEngagement::orderBy('name')->get(['id', 'name']);

        return view('retail.dispatch.index', compact('dispatches', 'engagements', 'engagementId'));
    }

    public function show($id)
    {
        $dispatch = RetailDispatch::with([
            'engagement.contact',
            'task.taskMaster.form',
            'creator',
            'approver',
            'items',
        ])->findOrFail($id);

        $dispatch->items->load(['item']);
        $schema = $this->dispatchSchema($dispatch->task);

        return view('retail.dispatch.show', compact('dispatch', 'schema'));
    }

    /**
     * The dispatch pick-list + the dispatch task's editable custom form
     * schema + every dispatch filed so far (with its status / data).
     */
    public function picklist(Request $request, int $taskId): JsonResponse
    {
        $task = $this->resolveDispatchTask($taskId);
        $engagement = $task->phase->engagement;

        // When editing a dispatch, exclude its own lines from the pending maths
        // so they show as editable (not 0-pending / disabled).
        $exclude = $request->integer('exclude') ?: null;
        $rows = $this->buildPicklist($engagement, $exclude);

        return response()->json([
            'ok'      => true,
            'task'    => ['id' => $task->id, 'name' => optional($task->taskMaster)->name],
            'schema'  => $this->dispatchSchema($task),
            'has_bom' => $engagement->projectBomSelection() !== null,
            'rows'    => $rows,
            'dispatches' => $engagement->dispatches()
                ->with('items')
                ->orderBy('dispatch_no')
                ->get()
                ->map(fn ($d) => $this->dispatchPayload($d))
                ->values(),
        ]);
    }

    public function store(Request $request, int $taskId): JsonResponse
    {
        $task = $this->resolveDispatchTask($taskId);
        $engagement = $task->phase->engagement;

        if (!$engagement->projectBomSelection()) {
            return response()->json([
                'ok' => false,
                'message' => 'No dispatch without BOM creation — create the project BOM first.',
            ], 422);
        }

        [$dataRules, $dataMessages] = $this->dispatchDataRules($task);

        $validated = $request->validate(array_merge([
            'dispatched_at'  => 'nullable|date',
            'notes'          => 'nullable|string|max:2000',
            'data'           => 'nullable|array',
            'items'          => 'required|array|min:1',
            'items.*.key'    => 'required|string',
            'items.*.qty'    => 'required|numeric|min:0',
            'items.*.remark' => 'nullable|string|max:255',
        ], $dataRules), $dataMessages);

        [$lines, $errors] = $this->resolveLines($engagement, $validated['items']);

        if (!empty($errors)) {
            return response()->json(['ok' => false, 'errors' => $errors], 422);
        }
        if (empty($lines)) {
            return response()->json(['ok' => false, 'message' => 'Enter a quantity for at least one item.'], 422);
        }

        $dispatch = DB::transaction(function () use ($engagement, $task, $validated, $lines) {
            $nextNo = (int) RetailDispatch::where('retail_engagement_id', $engagement->id)->max('dispatch_no') + 1;

            $dispatch = RetailDispatch::create([
                'retail_engagement_id'      => $engagement->id,
                'retail_engagement_task_id' => $task->id,
                'dispatch_no'               => $nextNo,
                'dispatched_at'             => $validated['dispatched_at'] ?? now()->toDateString(),
                'status'                    => 'Pending',
                'notes'                     => $validated['notes'] ?? null,
                'data'                      => $this->cleanData($task, $validated['data'] ?? []),
                'created_by'                => Auth::id(),
            ]);

            foreach ($lines as $line) {
                $dispatch->items()->create($line);
            }

            return $dispatch;
        });

        return response()->json([
            'ok'      => true,
            'message' => "Dispatch #{$dispatch->dispatch_no} saved as Pending. Approve it to deduct stock.",
            'rows'    => $this->buildPicklist($engagement->fresh()),
            'dispatch' => $this->dispatchPayload($dispatch->fresh('items')),
        ]);
    }

    /**
     * Edit a still-Pending dispatch (quantities / items / custom fields).
     */
    public function update(Request $request, int $dispatchId): JsonResponse
    {
        $dispatch = RetailDispatch::with('task.taskMaster.form', 'items')->findOrFail($dispatchId);
        abort_unless($dispatch->task && $dispatch->task->is_dispatch, 403);

        if ($dispatch->status !== 'Pending') {
            return response()->json(['ok' => false, 'message' => 'Only a Pending dispatch can be edited.'], 422);
        }

        $engagement = RetailEngagement::findOrFail($dispatch->retail_engagement_id);

        [$dataRules, $dataMessages] = $this->dispatchDataRules($dispatch->task);

        $validated = $request->validate(array_merge([
            'dispatched_at'  => 'nullable|date',
            'notes'          => 'nullable|string|max:2000',
            'data'           => 'nullable|array',
            'items'          => 'required|array|min:1',
            'items.*.key'    => 'required|string',
            'items.*.qty'    => 'required|numeric|min:0',
            'items.*.remark' => 'nullable|string|max:255',
        ], $dataRules), $dataMessages);

        // Exclude this dispatch's own current lines from the pending maths
        // so editing it doesn't fight its own allocation.
        [$lines, $errors] = $this->resolveLines($engagement, $validated['items'], $dispatch->id);

        if (!empty($errors)) {
            return response()->json(['ok' => false, 'errors' => $errors], 422);
        }
        if (empty($lines)) {
            return response()->json(['ok' => false, 'message' => 'Enter a quantity for at least one item.'], 422);
        }

        DB::transaction(function () use ($dispatch, $validated, $lines) {
            $dispatch->update([
                'dispatched_at' => $validated['dispatched_at'] ?? $dispatch->dispatched_at,
                'notes'         => $validated['notes'] ?? null,
                'data'          => $this->cleanData($dispatch->task, $validated['data'] ?? []),
            ]);
            $dispatch->items()->delete();
            foreach ($lines as $line) {
                $dispatch->items()->create($line);
            }
        });

        return response()->json([
            'ok'      => true,
            'message' => "Dispatch #{$dispatch->dispatch_no} updated.",
            'rows'    => $this->buildPicklist($engagement->fresh()),
            'dispatch' => $this->dispatchPayload($dispatch->fresh('items')),
        ]);
    }

    /**
     * Approve a Pending dispatch: verify stock for every item (merged
     * across kits), then deduct inventory and log stock transactions.
     */
    public function approve(int $dispatchId): JsonResponse
    {
        $dispatch = RetailDispatch::with('items', 'task')->findOrFail($dispatchId);
        abort_unless($dispatch->task && $dispatch->task->is_dispatch, 403);

        if ($dispatch->status !== 'Pending') {
            return response()->json(['ok' => false, 'message' => 'This dispatch is already ' . $dispatch->status . '.'], 422);
        }

        // Inventory is per item, so merge the dispatch's lines by item.
        $needByItem = [];
        foreach ($dispatch->items as $it) {
            $needByItem[(int) $it->ref_id] = ($needByItem[(int) $it->ref_id] ?? 0) + (float) $it->qty;
        }

        $shortages = [];
        foreach ($needByItem as $itemId => $need) {
            $available = (float) ItemStore::where('item_id', $itemId)->sum('available_qty');
            if ($need - 1e-6 > $available) {
                $shortages[] = [
                    'item'      => GetItemName::getitemname($itemId, 'item'),
                    'required'  => round($need, 2),
                    'available' => round($available, 2),
                ];
            }
        }

        if (!empty($shortages)) {
            return response()->json([
                'ok'        => false,
                'message'   => 'Insufficient stock — cannot approve this dispatch.',
                'shortages' => $shortages,
            ], 422);
        }

        DB::transaction(function () use ($dispatch, $needByItem) {
            foreach ($needByItem as $itemId => $need) {
                $this->deductStock((int) $itemId, (float) $need, $dispatch);
            }

            $dispatch->update([
                'status'      => 'Approved',
                'approved_at' => now(),
                'approved_by' => Auth::id(),
            ]);
        });

        return response()->json([
            'ok'      => true,
            'message' => "Dispatch #{$dispatch->dispatch_no} approved. Stock has been deducted.",
        ]);
    }

    /**
     * Dispatch challan PDF — items MERGED across kits (one row per item
     * with the total quantity), not kit-wise.
     */
    public function pdf(int $dispatchId)
    {
        $dispatch = RetailDispatch::with(['engagement.contact', 'task.taskMaster.form', 'items', 'creator', 'approver'])
            ->findOrFail($dispatchId);

        $merged = [];
        foreach ($dispatch->items as $it) {
            $rid = (int) $it->ref_id;
            if (!isset($merged[$rid])) {
                $merged[$rid] = ['label' => $it->refLabel(), 'qty' => 0.0, 'remark' => []];
            }
            $merged[$rid]['qty'] += (float) $it->qty;
            if ($it->remark) {
                $merged[$rid]['remark'][] = $it->remark;
            }
        }
        $merged = array_map(function ($r) {
            $r['qty'] = rtrim(rtrim(number_format($r['qty'], 2, '.', ''), '0'), '.');
            $r['remark'] = implode('; ', array_unique($r['remark']));
            return $r;
        }, $merged);
        ksort($merged);

        $schema = $this->dispatchSchema($dispatch->task);

        $pdf = Pdf::loadView('retail.dispatch.pdf', [
            'dispatch' => $dispatch,
            'rows'     => array_values($merged),
            'schema'   => $schema,
        ]);

        return $pdf->stream('Dispatch-' . $dispatch->dispatch_no . '.pdf');
    }

    // ---------------------------------------------------------------- helpers

    /**
     * Load the task and assert it really is the engagement's dispatch task.
     */
    private function resolveDispatchTask(int $taskId): RetailEngagementTask
    {
        $task = RetailEngagementTask::with(['taskMaster.form', 'phase.engagement'])->findOrFail($taskId);

        abort_unless($task->is_dispatch, 403, 'This task is not the dispatch task.');
        abort_unless($task->phase && $task->phase->engagement, 404);

        return $task;
    }

    /**
     * The dispatch task's editable custom form (its task-master form, minus
     * any BOM field — a dispatch task never creates a BOM).
     */
    private function dispatchSchema(?RetailEngagementTask $task): array
    {
        $schema = optional(optional(optional($task)->taskMaster)->form)->schema ?? [];

        return array_values(array_filter(
            is_array($schema) ? $schema : [],
            fn ($f) => is_array($f) && ($f['type'] ?? null) !== 'bom'
        ));
    }

    /** Keep only keys that exist in the dispatch form schema. */
    private function cleanData(?RetailEngagementTask $task, array $data): array
    {
        $keys = array_filter(array_map(fn ($f) => $f['key'] ?? null, $this->dispatchSchema($task)));

        return collect($data)->only($keys)->all();
    }

    /**
     * Validation rules for the dispatch task's custom fields. Required
     * fields (e.g. Vehicle Number, Docket No.) must be submitted.
     *
     * @return array{0: array<string,string>, 1: array<string,string>}
     */
    private function dispatchDataRules(?RetailEngagementTask $task): array
    {
        $rules = [];
        $messages = [];

        foreach ($this->dispatchSchema($task) as $field) {
            $key = $field['key'] ?? null;
            if (!$key) {
                continue;
            }
            $type  = $field['type'] ?? 'text';
            $label = $field['label'] ?? $key;
            $base  = !empty($field['required']) ? 'required' : 'nullable';

            switch ($type) {
                case 'number':
                    $rules["data.$key"] = "$base|numeric";
                    break;
                case 'date':
                    $rules["data.$key"] = "$base|date";
                    break;
                case 'boolean':
                    $rules["data.$key"] = "$base|in:0,1,true,false,yes,no,Yes,No";
                    break;
                case 'select':
                case 'radio':
                    $opts = $field['options'] ?? [];
                    $in = empty($opts) ? '' : '|in:' . implode(',', $opts);
                    $rules["data.$key"] = "$base|string$in";
                    break;
                case 'multiselect':
                    $rules["data.$key"] = "$base|array";
                    if (!empty($field['options'])) {
                        $rules["data.$key.*"] = 'in:' . implode(',', $field['options']);
                    }
                    break;
                default:
                    $rules["data.$key"] = "$base|string|max:5000";
            }

            $messages["data.$key.required"] = $label . ' is required.';
        }

        return [$rules, $messages];
    }

    private function dispatchPayload(RetailDispatch $d): array
    {
        return [
            'id'            => $d->id,
            'dispatch_no'   => $d->dispatch_no,
            'dispatched_at' => optional($d->dispatched_at)->format('Y-m-d'),
            'dispatched_at_h' => optional($d->dispatched_at)->format('d-M-Y'),
            'status'        => $d->status,
            'notes'         => $d->notes,
            'data'          => $d->data ?? [],
            'items_count'   => $d->items->count(),
            'can_edit'      => $d->status === 'Pending',
            'can_approve'   => $d->status === 'Pending',
            'pdf_url'       => route('retail.dispatches.pdf', $d->id),
            'items'         => $d->items->map(fn ($i) => [
                'key'    => $this->lineKey($i->ref_id, $i->source_kit_id, $i->source_path),
                'ref_id' => (int) $i->ref_id,
                'qty'    => (float) $i->qty,
                'remark' => (string) ($i->remark ?? ''),
            ])->values(),
        ];
    }

    /**
     * Validate requested item lines against the live pending quantities.
     *
     * @return array{0: array<int,array>, 1: array<string,array>}
     */
    private function resolveLines(RetailEngagement $engagement, array $items, ?int $excludeDispatchId = null): array
    {
        $pending = collect($this->buildPicklist($engagement, $excludeDispatchId))->keyBy('key');

        $lines = [];
        $errors = [];
        foreach ($items as $i => $row) {
            $qty = (float) ($row['qty'] ?? 0);
            if ($qty <= 0) {
                continue;
            }

            $info = $pending->get($row['key'] ?? '');
            if (!$info) {
                $errors["items.$i.qty"] = ['This line is not part of the project BOM.'];
                continue;
            }
            if ($qty - 1e-6 > (float) $info['pending']) {
                $where = $info['kit_name'] ? " (from {$info['kit_name']})" : '';
                $errors["items.$i.qty"] = ["Only {$info['pending']} of \"{$info['label']}\"{$where} is left to dispatch."];
                continue;
            }

            $lines[] = [
                'ref_type'      => 'item',
                'ref_id'        => (int) $info['ref_id'],
                'source_kit_id' => $info['source_kit_id'] ?? null,
                'source_path'   => $info['source_path'] ?? null,
                'qty'           => $qty,
                'remark'        => $row['remark'] ?? null,
            ];
        }

        return [$lines, $errors];
    }

    /**
     * Reduce inventory for one item and record a stock transaction.
     */
    private function deductStock(int $itemId, float $need, RetailDispatch $dispatch): void
    {
        $stores = ItemStore::where('item_id', $itemId)->orderBy('id')->get();
        $before = (float) $stores->sum('available_qty');

        $remaining = $need;
        foreach ($stores as $store) {
            if ($remaining <= 0) {
                break;
            }
            $take = min((float) $store->available_qty, $remaining);
            $store->update(['available_qty' => (float) $store->available_qty - $take]);
            $remaining -= $take;
        }

        StockTransactions::create([
            'transaction_no'   => StockTransactionHelper::transaction_no(),
            'transaction_date' => now()->toDateString(),
            'item_id'          => $itemId,
            'item_name'        => GetItemName::getitemname($itemId, 'item'),
            'transaction_type' => 'Dispatch',
            'qty'              => $need,
            'before_stock'     => $before,
            'after_stock'      => $before - $need,
            'created_by'       => Auth::id(),
            'remarks'          => 'Retail Dispatch #' . $dispatch->dispatch_no
                . ' (Project: ' . optional($dispatch->engagement)->name . ')',
        ]);
    }

    /**
     * Composite identity of a BOM/dispatch line: the same item coming from
     * two different kits is tracked separately so kit segregation is kept.
     */
    private function lineKey($refId, $sourceKitId, $sourcePath): string
    {
        return ((int) $refId) . '|' . ((int) ($sourceKitId ?: 0)) . '|' . (string) ($sourcePath ?? '');
    }

    /**
     * BOM lines with dispatched / pending columns, kept segregated by kit.
     * Pending + Approved dispatches both consume the BOM allocation;
     * $excludeDispatchId lets an edit ignore its own current lines.
     */
    private function buildPicklist(RetailEngagement $engagement, ?int $excludeDispatchId = null): array
    {
        $selection = $engagement->projectBomSelection();
        if (!$selection) {
            return [];
        }

        $bom = [];
        foreach ($selection->items as $it) {
            $rid  = (int) $it->ref_id;
            $skid = $it->source_kit_id ? (int) $it->source_kit_id : null;
            $spath = $it->source_path;
            $key  = $this->lineKey($rid, $skid, $spath);

            if (!isset($bom[$key])) {
                $bom[$key] = [
                    'key'           => $key,
                    'ref_id'        => $rid,
                    'label'         => $it->refLabel(),
                    'source_kit_id' => $skid,
                    'source_path'   => $spath,
                    'bom_qty'       => 0.0,
                ];
            }
            $bom[$key]['bom_qty'] += (float) $it->qty;
        }

        if (empty($bom)) {
            return [];
        }

        $dispatched = [];
        $rowsDb = DB::table('retail_dispatch_items as di')
            ->join('retail_dispatches as d', 'di.retail_dispatch_id', '=', 'd.id')
            ->where('d.retail_engagement_id', $engagement->id)
            ->whereIn('d.status', RetailDispatch::ALLOCATING)
            ->when($excludeDispatchId, fn ($q) => $q->where('d.id', '!=', $excludeDispatchId))
            ->selectRaw('di.ref_id, di.source_kit_id, di.source_path, SUM(di.qty) as total')
            ->groupBy('di.ref_id', 'di.source_kit_id', 'di.source_path')
            ->get();
        foreach ($rowsDb as $d) {
            $dispatched[$this->lineKey($d->ref_id, $d->source_kit_id, $d->source_path)] = (float) $d->total;
        }

        $kitIds = collect($bom)->pluck('source_kit_id')->filter()->unique()->all();
        $kitNames = $kitIds
            ? KitMaster::withTrashed()->whereIn('id', $kitIds)->pluck('kit_name', 'id')
            : collect();

        $rows = [];
        foreach ($bom as $key => $r) {
            $done = (float) ($dispatched[$key] ?? 0);
            $r['kit_name']   = $r['source_kit_id'] ? ($kitNames[$r['source_kit_id']] ?? ('Kit #' . $r['source_kit_id'])) : null;
            $r['dispatched'] = round($done, 2);
            $r['bom_qty']    = round($r['bom_qty'], 2);
            $r['pending']    = round(max($r['bom_qty'] - $done, 0), 2);
            $rows[] = $r;
        }

        usort($rows, function ($a, $b) {
            $ak = $a['source_kit_id'] ? '0' . ($a['kit_name'] ?? '') : '1';
            $bk = $b['source_kit_id'] ? '0' . ($b['kit_name'] ?? '') : '1';
            return strcmp($ak, $bk)
                ?: strcmp((string) $a['source_path'], (string) $b['source_path'])
                ?: strcmp($a['label'], $b['label']);
        });

        return $rows;
    }
}
