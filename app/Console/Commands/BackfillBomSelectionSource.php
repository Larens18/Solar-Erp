<?php

namespace App\Console\Commands;

use App\Models\BomSelection;
use Illuminate\Console\Command;

/**
 * One-time fix for BOM selections that were captured before kit source
 * (source_kit_id / source_path) was being persisted. For every selection
 * that was seeded from a BOM Master and still has no source, re-derive the
 * source from that master's (now correct) item list and stamp it back.
 *
 * Only acts when the selection's line set still matches the master exactly
 * (same number of lines, same item per position), so manually-edited
 * selections are left untouched.
 */
class BackfillBomSelectionSource extends Command
{
    protected $signature = 'retail:backfill-bom-source {--dry-run : Show what would change without saving}';

    protected $description = 'Backfill source_kit_id/source_path on legacy BOM selections from their BOM master';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $fixed = 0;
        $skipped = 0;

        $selections = BomSelection::with('items')
            ->whereNotNull('bom_master_id')
            ->get();

        foreach ($selections as $sel) {
            $items = $sel->items->sortBy('sort_order')->values();

            // Nothing to do if every line already has its source.
            $missing = $items->contains(fn ($i) => $i->source_kit_id === null && ($i->source_path === null || $i->source_path === ''));
            if (!$missing) {
                continue;
            }

            $master = $sel->bomMaster()->with('items')->first();
            if (!$master) {
                $skipped++;
                continue;
            }

            $masterExpanded = collect();
            foreach ($master->items as $mi) {
                $masterExpanded->push([
                    'ref_id'        => (int) $mi->ref_id,
                    'source_kit_id' => $mi->source_kit_id ? (int) $mi->source_kit_id : null,
                    'source_path'   => $mi->source_path,
                    'qty'           => (float) $mi->qty,
                ]);
            }

            // Safe only when the selection still mirrors the master 1:1.
            if ($masterExpanded->count() !== $items->count()) {
                $this->warn("Selection #{$sel->id}: line count differs from master — skipped (re-save it manually).");
                $skipped++;
                continue;
            }

            $ok = true;
            foreach ($items as $idx => $line) {
                if ((int) $line->ref_id !== (int) $masterExpanded[$idx]['ref_id']) {
                    $ok = false;
                    break;
                }
            }
            if (!$ok) {
                $this->warn("Selection #{$sel->id}: line order differs from master — skipped (re-save it manually).");
                $skipped++;
                continue;
            }

            foreach ($items as $idx => $line) {
                $line->source_kit_id = $masterExpanded[$idx]['source_kit_id'];
                $line->source_path   = $masterExpanded[$idx]['source_path'];
                if (!$dry) {
                    $line->save();
                }
            }

            $fixed++;
            $this->info("Selection #{$sel->id}: " . ($dry ? 'would update ' : 'updated ') . $items->count() . ' lines.');
        }

        $this->newLine();
        $this->info(($dry ? '[dry-run] ' : '') . "Done. Selections fixed: {$fixed}, skipped: {$skipped}.");

        return self::SUCCESS;
    }
}
