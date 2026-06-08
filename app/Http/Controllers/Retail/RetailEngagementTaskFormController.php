<?php

namespace App\Http\Controllers\Retail;

use App\Http\Controllers\Controller;
use App\Models\BomMaster;
use App\Models\BomSelection;
use App\Models\BomSelectionItem;
use App\Models\ItemMaster;
use App\Models\KitMaster;
use App\Models\RetailEngagementTask;
use App\Models\RetailEngagementTaskFormSubmission;
use App\Services\FormDataSourceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RetailEngagementTaskFormController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
    }

    /**
     * GET — return the schema (from task master) and any existing submission for this task.
     */
    public function show(int $taskId, FormDataSourceService $sources): JsonResponse
    {
        $task = RetailEngagementTask::with(['taskMaster.form', 'submission.submitter', 'bomSelection.items'])
            ->findOrFail($taskId);

        $schema = $this->effectiveSchema($task, optional(optional($task->taskMaster)->form)->schema ?? []);
        $submission = $task->submission;
        $data = $submission?->data ?? [];

        // Resolve current lookup values to {value,label} pairs so the UI
        // can pre-fill Select2 dropdowns without an extra round-trip.
        $resolved = [];
        $bomFieldKeys = [];

        foreach ($schema as $field) {
            $type = $field['type'] ?? null;
            $key  = $field['key'] ?? null;
            $src  = $field['source'] ?? null;
            if (!$key) continue;

            if ($type === 'bom') {
                $bomFieldKeys[] = $key;
                continue;
            }
            if (!$src) continue;
            if ($type === 'lookup') {
                $val = $data[$key] ?? null;
                if ($val) {
                    $resolved[$key] = $sources->resolve($src, [(int) $val])->values()->all();
                }
            } elseif ($type === 'lookup_multi') {
                $vals = $data[$key] ?? [];
                if (is_array($vals) && !empty($vals)) {
                    $ids = array_values(array_filter(array_map('intval', $vals)));
                    $resolved[$key] = $sources->resolve($src, $ids)->values()->all();
                }
            }
        }

        // BOM payload: the picked template + the editable line items grid.
        $bomPayload = null;
        if (!empty($bomFieldKeys)) {
            $sel = $task->bomSelection;
            $sel?->items?->load(['item', 'kit']);

            $bomPayload = [
                'masters' => BomMaster::where('status', 'Active')
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->map(fn ($b) => ['id' => $b->id, 'name' => $b->name])
                    ->values(),
                'selection' => $sel ? [
                    'bom_master_id' => $sel->bom_master_id,
                    'notes'         => $sel->notes,
                    'items'         => $sel->items->map(function ($i) {
                        return [
                            'ref_type'      => $i->ref_type,
                            'ref_id'        => (int) $i->ref_id,
                            'label'         => $i->refLabel(),
                            'qty'           => (float) $i->qty,
                            'remark'        => (string) ($i->remark ?? ''),
                            'source_kit_id' => $i->source_kit_id ? (int) $i->source_kit_id : null,
                            'source'        => (string) ($i->source_path ?? ''),
                        ];
                    })->values(),
                ] : null,
            ];
        }

        return response()->json([
            'ok'        => true,
            'task' => [
                'id'   => $task->id,
                'name' => optional($task->taskMaster)->name,
            ],
            'schema'     => $schema,
            'submission' => $submission ? [
                'data'         => $data,
                'resolved'     => $resolved,
                'submitted_at' => $submission->submitted_at?->toIso8601String(),
                'submitted_for_humans' => $submission->submitted_at?->diffForHumans(),
                'submitter'    => $submission->submitter ? [
                    'id'   => $submission->submitter->id,
                    'name' => trim(($submission->submitter->first_name ?? '') . ' ' . ($submission->submitter->last_name ?? '')) ?: $submission->submitter->email,
                ] : null,
            ] : null,
            'bom' => $bomPayload,
        ]);
    }

    /**
     * POST — save (or update) the submission for this task.
     */
    public function submit(Request $request, int $taskId, FormDataSourceService $sources): JsonResponse
    {
        $task = RetailEngagementTask::with('taskMaster.form')->findOrFail($taskId);
        $schema = $this->effectiveSchema($task, optional(optional($task->taskMaster)->form)->schema ?? []);

        if (empty($schema)) {
            return response()->json([
                'ok' => false,
                'message' => 'This task has no form attached.',
            ], 422);
        }

        $rules = [];
        $messages = [];
        $bomFieldKeys = [];

        foreach ($schema as $field) {
            $key = $field['key'] ?? null;
            if (!$key) continue;
            $type = $field['type'] ?? 'text';
            $required = !empty($field['required']);
            $base = $required ? 'required' : 'nullable';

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
                case 'lookup':
                    $rules["data.$key"] = "$base|integer";
                    break;
                case 'lookup_multi':
                    $rules["data.$key"]      = "$base|array";
                    $rules["data.$key.*"]    = 'integer';
                    break;
                case 'bom':
                    // BOM data lives outside `data` (in request.bom). Required
                    // semantics for BOM = at least one line item picked.
                    $bomFieldKeys[] = $key;
                    if ($required) {
                        $rules['bom.items']    = 'required|array|min:1';
                        $rules['bom.items.*.ref_type'] = 'required|in:item,kit';
                        $rules['bom.items.*.ref_id']   = 'required|integer|min:1';
                    } else {
                        $rules['bom.items']    = 'nullable|array';
                        $rules['bom.items.*.ref_type'] = 'nullable|in:item,kit';
                        $rules['bom.items.*.ref_id']   = 'nullable|integer|min:1';
                    }
                    $rules['bom.bom_master_id'] = 'nullable|integer|exists:bom_masters,id';
                    $rules['bom.notes']         = 'nullable|string|max:2000';
                    $rules['bom.items.*.qty']    = 'nullable|numeric|min:0';
                    $rules['bom.items.*.remark'] = 'nullable|string|max:255';
                    $messages['bom.items.required'] = ($field['label'] ?? $key) . ' must contain at least one line item.';
                    break;
                case 'textarea':
                case 'text':
                default:
                    $rules["data.$key"] = "$base|string|max:5000";
            }
            $messages["data.$key.required"] = ($field['label'] ?? $key) . ' is required.';
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $request->input('data', []);

        // Normalize and validate per-field types
        foreach ($schema as $field) {
            $key  = $field['key'] ?? null;
            $type = $field['type'] ?? null;
            if (!$key) continue;

            if ($type === 'boolean' && array_key_exists($key, $data)) {
                $v = $data[$key];
                $data[$key] = in_array($v, [true, 1, '1', 'true', 'yes', 'Yes'], true);
            }

            if ($type === 'lookup') {
                if (!empty($data[$key]) && !empty($field['source'])) {
                    $valid = $sources->filterValidIds($field['source'], [(int) $data[$key]]);
                    if (empty($valid)) {
                        return response()->json([
                            'ok' => false,
                            'errors' => ["data.$key" => [($field['label'] ?? $key) . ' is invalid.']],
                        ], 422);
                    }
                    $data[$key] = $valid[0];
                } elseif (!empty($data[$key])) {
                    $data[$key] = (int) $data[$key];
                }
            }

            if ($type === 'lookup_multi') {
                if (!empty($data[$key]) && is_array($data[$key]) && !empty($field['source'])) {
                    $ids = array_values(array_filter(array_map('intval', $data[$key])));
                    $valid = $sources->filterValidIds($field['source'], $ids);
                    $data[$key] = $valid;
                }
            }

            // BOM has no presence in $data — it's stored in its own tables.
            if ($type === 'bom' && array_key_exists($key, $data)) {
                unset($data[$key]);
            }
        }

        try {
            DB::transaction(function () use ($task, $data, $request, $bomFieldKeys) {
                RetailEngagementTaskFormSubmission::updateOrCreate(
                    ['retail_engagement_task_id' => $task->id],
                    [
                        'submitted_by' => Auth::id(),
                        'data'         => $data,
                        'submitted_at' => now(),
                    ]
                );

                if (!empty($bomFieldKeys)) {
                    $this->persistBomSelection($task->id, $request->input('bom', []));
                }
            });
        } catch (\Illuminate\Validation\ValidationException $e) {
            // BOM-vs-dispatched guard failures surface as a single readable
            // message (the BOM grid has no per-row error slots).
            $msgs = collect($e->errors())->flatten()->all();
            return response()->json([
                'ok'      => false,
                'message' => implode(' ', $msgs),
            ], 422);
        }

        return response()->json(['ok' => true, 'message' => 'Form saved']);
    }

    /**
     * The form a task actually shows:
     *  - BOM task      → a fixed single BOM-builder field (no custom form).
     *  - Dispatch task → never a BOM field (it can't create a BOM; it only
     *                    dispatches against the BOM task's selection).
     *  - any other     → its task-master custom form, untouched.
     */
    private function effectiveSchema(RetailEngagementTask $task, array $schema): array
    {
        if ($task->is_bom) {
            return [[
                'type'     => 'bom',
                'key'      => 'bom',
                'label'    => 'Bill of Materials',
                'required' => true,
            ]];
        }

        if ($task->is_dispatch) {
            return array_values(array_filter(
                $schema,
                fn ($f) => ($f['type'] ?? null) !== 'bom'
            ));
        }

        return $schema;
    }

    /**
     * Replace the BOM selection (header + line items) for this task. Rows
     * referencing items/kits that no longer exist are dropped — we'd
     * rather lose a stale line than break the whole save.
     */
    private function persistBomSelection(int $taskId, array $payload): void
    {
        $masterId = $payload['bom_master_id'] ?? null;
        $masterId = $masterId !== null && $masterId !== '' ? (int) $masterId : null;

        // Kits are dismantled into their items here so the BOM stores plain
        // items (with the source kit remembered for grouping).
        $rows = \App\Support\BomItemExpander::expand($payload['items'] ?? []);

        // After a (partial) dispatch the BOM stays editable, but quantities
        // already shipped can't be removed: each item's new total may not
        // drop below the quantity already dispatched on this project.
        $this->guardAgainstDispatchedQuantities($taskId, $rows);

        $selection = BomSelection::updateOrCreate(
            ['retail_engagement_task_id' => $taskId],
            [
                'bom_master_id' => $masterId,
                'notes'         => $payload['notes'] ?? null,
                'created_by'    => Auth::id(),
            ]
        );

        $selection->items()->delete();

        $sort = 0;
        foreach ($rows as $row) {
            BomSelectionItem::create([
                'bom_selection_id' => $selection->id,
                'ref_type'         => $row['ref_type'],
                'ref_id'           => $row['ref_id'],
                'source_kit_id'    => $row['source_kit_id'],
                'source_path'      => $row['source_path'],
                'qty'              => $row['qty'],
                'remark'           => $row['remark'],
                'sort_order'       => $sort++,
            ]);
        }
    }

    /**
     * Reject a BOM save that would shrink any item below what has already
     * been dispatched on this engagement (covers removing a line entirely
     * or decreasing its quantity). Throws a 422 with per-item messages.
     */
    private function guardAgainstDispatchedQuantities(int $taskId, array $newRows): void
    {
        $engagement = optional(optional(
            \App\Models\RetailEngagementTask::with('phase')->find($taskId)
        )->phase)->engagement;

        if (!$engagement) {
            return;
        }

        // Dispatched-so-far per BOM line, segregated by kit source so each
        // kit's items are guarded independently (not merged by item).
        $key = fn ($refId, $skid, $spath) =>
            ((int) $refId) . '|' . ((int) ($skid ?: 0)) . '|' . (string) ($spath ?? '');

        $dispatchedRows = \App\Models\RetailDispatchItem::query()
            ->whereHas('dispatch', function ($q) use ($engagement) {
                $q->where('retail_engagement_id', $engagement->id)
                  ->whereIn('status', \App\Models\RetailDispatch::ALLOCATING);
            })
            ->selectRaw('ref_id, source_kit_id, source_path, SUM(qty) as total')
            ->groupBy('ref_id', 'source_kit_id', 'source_path')
            ->get();

        if ($dispatchedRows->isEmpty()) {
            return;
        }

        $newQtyByKey = [];
        foreach ($newRows as $r) {
            $k = $key($r['ref_id'], $r['source_kit_id'] ?? null, $r['source_path'] ?? null);
            $newQtyByKey[$k] = ($newQtyByKey[$k] ?? 0) + (float) $r['qty'];
        }

        $errors = [];
        foreach ($dispatchedRows as $d) {
            $shipped = (float) $d->total;
            $k       = $key($d->ref_id, $d->source_kit_id, $d->source_path);
            $now     = (float) ($newQtyByKey[$k] ?? 0);
            if ($now + 1e-6 < $shipped) {
                $name = optional(ItemMaster::withTrashed()->find($d->ref_id))->name ?? ('#' . $d->ref_id);
                $from = $d->source_path ? " (from {$d->source_path})" : '';
                $errors[] = "\"{$name}\"{$from} already has {$shipped} dispatched — quantity can't be reduced below that"
                    . ($now <= 0 ? ' (it can\'t be removed).' : ".");
            }
        }

        if (!empty($errors)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'bom.items' => $errors,
            ]);
        }
    }
}
