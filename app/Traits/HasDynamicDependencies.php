<?php

namespace App\Traits;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait HasDynamicDependencies
{
    /**
     * Get the potential foreign key column names for this model.
     */
    protected function getPossibleForeignKeys(): array
    {
        $tableName = $this->getTable(); // e.g. "item_masters" or "units"
        $singularName = Str::singular($tableName); // e.g. "item_master" or "unit"

        return [
            $singularName . '_id',                // e.g. item_master_id, category_id, brand_id, unit_id
            Str::replaceLast('_master', '', $singularName) . '_id', // e.g. item_id (fallback for item_master_id)
            $singularName,                        // e.g. unit (for tables that store references in a column matching the master name)
        ];
    }

    /**
     * Dynamically scan all database tables to see if this record is used.
     */
    public function isUsedInAnyTransaction(): bool
    {
        $id = $this->getKey();
        if (!$id) {
            return false;
        }

        $myTable = $this->getTable();
        $possibleKeys = $this->getPossibleForeignKeys();
        $modelName = class_basename($this); // e.g. "ItemMaster"

        // Get all tables in the database
        $tables = Schema::getTables();

        foreach ($tables as $table) {
            $tableName = is_array($table) ? ($table['name'] ?? null) : ($table->name ?? null);
            
            // Skip system tables and the model's own table
            if (!$tableName || $tableName === $myTable || in_array($tableName, [
                'migrations', 'failed_jobs', 'jobs', 'personal_access_tokens', 'sessions', 'cache', 'users', 'roles', 'permissions'
            ])) {
                continue;
            }

            // Get columns of this table
            $columns = Schema::getColumnListing($tableName);

            // Case 1: Dynamic Polymorphic relation check (contains ref_id and type columns)
            if (in_array('ref_id', $columns) && in_array('type', $columns)) {
                $exists = DB::table($tableName)
                    ->where('ref_id', $id)
                    ->where('type', $modelName)
                    ->exists();
                if ($exists) {
                    return true;
                }
            }

            // Case 2: Standard foreign key column-based check
            foreach ($possibleKeys as $key) {
                if (in_array($key, $columns)) {
                    $query = DB::table($tableName)->where($key, $id);
                    
                    if ($tableName === 'kit_items') {
                        $query->join('kit_masters', 'kit_items.kit_id', '=', 'kit_masters.id')
                              ->whereNull('kit_masters.deleted_at');
                    }

                    if ($query->exists()) {
                        return true;
                    }
                }
            }
        }

        return false;
    }
}
