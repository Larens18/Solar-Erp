<?php

namespace App\Services;

class TaxonomyGenerator
{
    public static function generate($model, $column, $type)
    {
        // ===== Financial Year =====
        $year = date('Y');
        $month = date('n');

        if ($month >= 4) {
            $startYear = substr($year, -2);
            $endYear = substr($year + 1, -2);
        } else {
            $startYear = substr($year - 1, -2);
            $endYear = substr($year, -2);
        }

        $financialYear = $startYear . $endYear;

        // ✅ CORRECT FORMAT
        $prefix = $type . $financialYear . '-';

        $lastRecord = $model::where($column, 'like', $prefix . '%')
            ->orderByDesc($column)
            ->first();

        if ($lastRecord) {
            // last 6 digit extract
            $lastNumber = (int) substr($lastRecord->$column, -6);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $sequence = str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

        return $prefix . $sequence;
    }

     public static function generateTaxonomy($model, $column, $type)
    {
        // ===== Financial Year =====
        $year = date('Y');
        $month = date('n');

        if ($month >= 4) {
            $startYear = substr($year, -2);
            $endYear = substr($year + 1, -2);
        } else {
            $startYear = substr($year - 1, -2);
            $endYear = substr($year, -2);
        }

        $financialYear = $startYear . $endYear;

        // ✅ CORRECT FORMAT
        $prefix = $type . '-'. $financialYear . '-';

        // Use pessimistic locking to prevent race conditions
        $lastRecord = $model::where($column, 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc($column)
            ->first();

        if ($lastRecord) {
            // last 6 digit extract
            $lastNumber = (int) substr($lastRecord->$column, -6);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $sequence = str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

        return $prefix . $sequence;
    }
}