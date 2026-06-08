<?php

namespace App\Http\Controllers\Government;

use App\Http\Controllers\Controller;
use App\Models\GovtBomMaster;
use App\Models\GovtBomSelection;
use App\Models\GovtBomSelectionItem;
use App\Models\GovtDispatchItem;
use App\Models\GovtSiteTask;
use App\Models\GovtSiteTaskFormSubmission;
use App\Models\ItemMaster;
use App\Support\BomItemExpander;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Fill / view a government site task: a normal task's dynamic form, OR the
 * BOM task's bill-of-materials builder. (Dispatch has its own controller.)
 */
class GovtSiteTaskFormController extends Controller
{
    public function show(int $taskId): JsonResponse
    {
        $task = GovtSiteTask::with(['taskMaster.form', 'submission.submitter', 'bomSelection.items', 'attachments'])->findOrFail($taskId);
        $schema = $this->effectiveSchema($task);
        $submission = $task->submission;

        // Existing attachments grouped by the form field they belong to.
        $attachments = $task->attachments->groupBy('field_key')->map(fn ($group) =>
            $group->map(fn ($a) => [
                'id'    => $a->id,
                'name'  => $a->original_name,
                'url'   => $a->url(),
                'image' => $a->isImage(),
            ])->values()
        );

        $bom = null;
        if ($this->hasBomField($schema)) {
            $sel = $task->bomSelection;
            $sel?->items?->load(['item', 'kit']);
            $bom = [
                'masters' => GovtBomMaster::where('status', 'Active')->orderBy('name')->get(['id', 'name'])
                    ->map(fn ($b) => ['id' => $b->id, 'name' => $b->name])->values(),
                'selection' => $sel ? [
                    'bom_master_id' => $sel->bom_master_id,
                    'notes'         => $sel->notes,
                    'items'         => $sel->items->map(fn ($i) => [
                        'ref_type'      => $i->ref_type,
                        'ref_id'        => (int) $i->ref_id,
                        'label'         => $i->refLabel(),
                        'qty'           => (float) $i->qty,
                        'remark'        => (string) ($i->remark ?? ''),
                        'source_kit_id' => $i->source_kit_id ? (int) $i->source_kit_id : null,
                        'source'        => (string) ($i->source_path ?? ''),
                    ])->values(),
                ] : null,
            ];
        }

        return response()->json([
            'ok'     => true,
            'task'   => ['id' => $task->id, 'name' => optional($task->taskMaster)->name, 'is_bom' => (bool) $task->is_bom],
            'schema' => $schema,
            'submission' => $submission ? [
                'data'                  => $submission->data ?? [],
                'submitted_for_humans'  => $submission->submitted_at?->diffForHumans(),
                'submitter'             => $submission->submitter
                    ? (trim(($submission->submitter->first_name ?? '') . ' ' . ($submission->submitter->last_name ?? '')) ?: $submission->submitter->email)
                    : null,
            ] : null,
            'bom' => $bom,
            'attachments' => $attachments,
        ]);
    }

    public function submit(Request $request, int $taskId): JsonResponse
    {
        $task = GovtSiteTask::with('taskMaster.form')->findOrFail($taskId);
        $schema = $this->effectiveSchema($task);

        if (empty($schema)) {
            return response()->json(['ok' => false, 'message' => 'This task has no form attached.'], 422);
        }

        [$rules, $messages, $hasBom] = $this->rules($schema);
        // Validate uploaded files for attachment fields.
        foreach ($schema as $field) {
            if (($field['type'] ?? null) === 'attachment' && !empty($field['key'])) {
                $rules["attachments.{$field['key']}.*"] = 'file|max:25600|mimes:jpg,jpeg,png,gif,webp,bmp,mp4,mov,avi,mkv,webm,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv';
            }
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return response()->json(['ok' => false, 'errors' => $validator->errors()], 422);
        }

        // Required-attachment check: at least one existing OR newly uploaded file.
        foreach ($schema as $field) {
            if (($field['type'] ?? null) === 'attachment' && !empty($field['required'])) {
                $key = $field['key'];
                $existing = $task->attachments()->where('field_key', $key)->count();
                $uploaded = count($request->file("attachments.$key", []));
                if ($existing + $uploaded === 0) {
                    return response()->json(['ok' => false, 'errors' => ["attachments.$key" => [($field['label'] ?? $key) . ' requires at least one file.']]], 422);
                }
            }
        }

        $data = $request->input('data', []);
        foreach ($schema as $field) {
            $key = $field['key'] ?? null;
            if (!$key) continue;
            $type = $field['type'] ?? null;
            if ($type === 'boolean' && array_key_exists($key, $data)) {
                $data[$key] = in_array($data[$key], [true, 1, '1', 'true', 'yes', 'Yes'], true);
            }
            if ($type === 'bom' || $type === 'attachment') {
                unset($data[$key]); // stored in their own tables
            }
        }

        // BOM may arrive as a JSON string (multipart) or an array (urlencoded).
        $bomPayload = $request->input('bom', []);
        if (is_string($bomPayload)) {
            $bomPayload = json_decode($bomPayload, true) ?: [];
        }
        if ($hasBom) {
            $bomField = collect($schema)->firstWhere('type', 'bom');
            if (!empty($bomField['required']) && empty($bomPayload['items'])) {
                return response()->json(['ok' => false, 'errors' => [
                    'bom.items' => [($bomField['label'] ?? 'BOM') . ' must contain at least one line item.'],
                ]], 422);
            }
        }

        try {
            DB::transaction(function () use ($task, $data, $request, $hasBom, $bomPayload, $schema) {
                GovtSiteTaskFormSubmission::updateOrCreate(
                    ['govt_site_task_id' => $task->id],
                    ['data' => $data, 'submitted_by' => Auth::id(), 'submitted_at' => now()]
                );

                if ($hasBom) {
                    $this->persistBom($task, $bomPayload);
                }

                $this->storeAttachments($task, $request, $schema);
            });
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['ok' => false, 'message' => implode(' ', collect($e->errors())->flatten()->all())], 422);
        }

        return response()->json(['ok' => true, 'message' => $hasBom ? 'BOM saved.' : 'Saved.']);
    }

    /** Store uploaded files for each attachment field into govt_task_attachments. */
    private function storeAttachments(GovtSiteTask $task, Request $request, array $schema): void
    {
        foreach ($schema as $field) {
            if (($field['type'] ?? null) !== 'attachment' || empty($field['key'])) {
                continue;
            }
            foreach ($request->file("attachments.{$field['key']}", []) as $file) {
                if (!$file || !$file->isValid()) continue;
                $path = $file->store("govt_attachments/{$task->id}", 'public');
                \App\Models\GovtTaskAttachment::create([
                    'govt_site_task_id' => $task->id,
                    'field_key'         => $field['key'],
                    'original_name'     => $file->getClientOriginalName(),
                    'path'              => $path,
                    'mime'              => $file->getClientMimeType(),
                    'size'              => $file->getSize(),
                    'uploaded_by'       => Auth::id(),
                ]);
            }
        }
    }

    /** Stream an attachment for download/preview. */
    public function downloadAttachment(int $id)
    {
        $att = \App\Models\GovtTaskAttachment::findOrFail($id);
        abort_unless(\Illuminate\Support\Facades\Storage::disk('public')->exists($att->path), 404);

        return \Illuminate\Support\Facades\Storage::disk('public')
            ->response($att->path, $att->original_name);
    }

    public function deleteAttachment(int $id): JsonResponse
    {
        $att = \App\Models\GovtTaskAttachment::findOrFail($id);
        \Illuminate\Support\Facades\Storage::disk('public')->delete($att->path);
        $att->delete();

        return response()->json(['ok' => true, 'message' => 'Attachment removed.']);
    }

    // ---------------------------------------------------------------- helpers

    /** BOM task → a single fixed BOM field; otherwise the task-master form. */
    private function effectiveSchema(GovtSiteTask $task): array
    {
        if ($task->is_bom) {
            return [[
                'type' => 'bom', 'key' => 'bom', 'label' => 'Bill of Materials', 'required' => true,
            ]];
        }

        $schema = optional(optional($task->taskMaster)->form)->schema ?? [];

        return array_values(array_filter(
            is_array($schema) ? $schema : [],
            fn ($f) => is_array($f) && ($f['type'] ?? null) !== 'bom'
        ));
    }

    private function hasBomField(array $schema): bool
    {
        foreach ($schema as $f) {
            if (($f['type'] ?? null) === 'bom') return true;
        }
        return false;
    }

    /** @return array{0: array, 1: array, 2: bool} [rules, messages, hasBom] */
    private function rules(array $schema): array
    {
        $rules = [];
        $messages = [];
        $hasBom = false;

        foreach ($schema as $field) {
            $key = $field['key'] ?? null;
            if (!$key) continue;
            $type  = $field['type'] ?? 'text';
            $label = $field['label'] ?? $key;
            $base  = !empty($field['required']) ? 'required' : 'nullable';

            switch ($type) {
                case 'bom':
                    // BOM arrives as a JSON string (multipart) and is validated
                    // manually in submit(); no array rules here.
                    $hasBom = true;
                    break;
                case 'attachment':
                    // Files are validated separately (attachments.*); no data rule.
                    break;
                case 'number':
                    $rules["data.$key"] = "$base|numeric"; break;
                case 'date':
                    $rules["data.$key"] = "$base|date"; break;
                case 'boolean':
                    $rules["data.$key"] = "$base|in:0,1,true,false,yes,no,Yes,No"; break;
                case 'select':
                case 'radio':
                    $opts = $field['options'] ?? [];
                    $rules["data.$key"] = "$base|string" . (empty($opts) ? '' : '|in:' . implode(',', $opts));
                    break;
                case 'multiselect':
                    $rules["data.$key"] = "$base|array";
                    if (!empty($field['options'])) $rules["data.$key.*"] = 'in:' . implode(',', $field['options']);
                    break;
                default:
                    $rules["data.$key"] = "$base|string|max:5000";
            }
            $messages["data.$key.required"] = $label . ' is required.';
        }

        return [$rules, $messages, $hasBom];
    }

    /** Replace the site task's BOM selection (kits dismantled to items). */
    private function persistBom(GovtSiteTask $task, array $payload): void
    {
        $masterId = $payload['bom_master_id'] ?? null;
        $masterId = ($masterId !== null && $masterId !== '') ? (int) $masterId : null;

        $rows = BomItemExpander::expand($payload['items'] ?? []);

        $this->guardAgainstDispatched($task, $rows);

        $selection = GovtBomSelection::updateOrCreate(
            ['govt_site_task_id' => $task->id],
            ['bom_master_id' => $masterId, 'notes' => $payload['notes'] ?? null, 'created_by' => Auth::id()]
        );

        $selection->items()->delete();
        $sort = 0;
        foreach ($rows as $row) {
            GovtBomSelectionItem::create([
                'govt_bom_selection_id' => $selection->id,
                'ref_type'              => $row['ref_type'],
                'ref_id'                => $row['ref_id'],
                'source_kit_id'         => $row['source_kit_id'],
                'source_path'           => $row['source_path'],
                'qty'                   => $row['qty'],
                'remark'                => $row['remark'],
                'sort_order'            => $sort++,
            ]);
        }
    }

    /** Reject a BOM that would shrink any item below what's already dispatched on this site. */
    private function guardAgainstDispatched(GovtSiteTask $task, array $newRows): void
    {
        $site = optional($task->phase()->with('site')->first())->site;
        if (!$site) {
            return;
        }

        $key = fn ($refId, $skid, $spath) => ((int) $refId) . '|' . ((int) ($skid ?: 0)) . '|' . (string) ($spath ?? '');

        $dispatched = GovtDispatchItem::query()
            ->whereHas('dispatch', fn ($q) => $q->where('govt_site_id', $site->id)->whereIn('status', \App\Models\GovtDispatch::ALLOCATING))
            ->selectRaw('ref_id, source_kit_id, source_path, SUM(qty) as total')
            ->groupBy('ref_id', 'source_kit_id', 'source_path')
            ->get();

        if ($dispatched->isEmpty()) {
            return;
        }

        $newQty = [];
        foreach ($newRows as $r) {
            $k = $key($r['ref_id'], $r['source_kit_id'] ?? null, $r['source_path'] ?? null);
            $newQty[$k] = ($newQty[$k] ?? 0) + (float) $r['qty'];
        }

        $errors = [];
        foreach ($dispatched as $d) {
            $shipped = (float) $d->total;
            $now = (float) ($newQty[$key($d->ref_id, $d->source_kit_id, $d->source_path)] ?? 0);
            if ($now + 1e-6 < $shipped) {
                $name = optional(ItemMaster::withTrashed()->find($d->ref_id))->name ?? ('#' . $d->ref_id);
                $errors[] = "\"{$name}\" already has {$shipped} dispatched — quantity can't be reduced below that.";
            }
        }

        if (!empty($errors)) {
            throw \Illuminate\Validation\ValidationException::withMessages(['bom.items' => $errors]);
        }
    }
}
