<?php

namespace App\Support;

use App\Models\ItemMaster;
use App\Models\KitMaster;

/**
 * Normalises a raw BOM/selection row set into flat item rows ready to be
 * persisted. Kit rows are dismantled into their constituent items (nested
 * kits flattened recursively); each expanded row remembers the kit it came
 * from (source_kit_id) and the readable kit path (source_path) so the UI
 * can still present the kit grouping.
 *
 * Rows referencing an item/kit that no longer exists are dropped.
 *
 * Output row shape:
 *   [ref_type, ref_id, source_kit_id, source_path, qty, remark]
 */
class BomItemExpander
{
    /**
     * @param  array  $rows  [{ref_type, ref_id, qty, remark}, ...]
     * @return array<int, array{ref_type:string,ref_id:int,source_kit_id:?int,source_path:?string,qty:float,remark:?string}>
     */
    public static function expand(array $rows): array
    {
        $out = [];

        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }

            $type  = $row['ref_type'] ?? null;
            $refId = (int) ($row['ref_id'] ?? 0);
            $qty   = (float) ($row['qty'] ?? 1);
            $remark = $row['remark'] ?? null;

            if (!in_array($type, ['item', 'kit'], true) || $refId <= 0) {
                continue;
            }

            if ($type === 'item') {
                if (!ItemMaster::whereKey($refId)->exists()) {
                    continue;
                }
                // Preserve the kit origin when this item was previously
                // expanded from a kit/child-kit, so the source keeps
                // showing across edit/save cycles.
                $srcKitId = $row['source_kit_id'] ?? null;
                $srcKitId = $srcKitId !== null && $srcKitId !== '' ? (int) $srcKitId : null;
                $srcPath  = $row['source_path'] ?? ($row['source'] ?? null);
                $srcPath  = $srcPath !== null && $srcPath !== '' ? (string) $srcPath : null;

                $out[] = [
                    'ref_type'      => 'item',
                    'ref_id'        => $refId,
                    'source_kit_id' => $srcKitId,
                    'source_path'   => $srcPath,
                    'qty'           => $qty,
                    'remark'        => $remark,
                ];
                continue;
            }

            // Kit → dismantle into items.
            $kit = KitMaster::find($refId);
            if (!$kit) {
                continue;
            }

            $expanded = $kit->expandToItems($qty ?: 1, [$kit->kit_name]);
            foreach ($expanded as $e) {
                $path = $e['path'] ?? [];
                $out[] = [
                    'ref_type'      => 'item',
                    'ref_id'        => (int) $e['ref_id'],
                    'source_kit_id' => $kit->id,
                    'source_path'   => $path ? implode(' › ', $path) : $kit->kit_name,
                    'qty'           => (float) $e['qty'],
                    'remark'        => $e['remark'] ?? ($remark ?: null),
                ];
            }
        }

        return $out;
    }
}
