<?php

namespace App\Helpers;

use App\Models\StockTransactions;
use App\Models\Packinglist;

class StockTransactionHelper
{
    public static function transaction_no()
    {
        $year = date('Y');
        $month = date('m');

        // Determine the financial year
        if ($month >= 4) {
            $financial_year_start = $year;
            $financial_year_end = $year + 1;
        } else {
            $financial_year_start = $year - 1;
            $financial_year_end = $year;
        }

        // Get last 2 digits of years (25, 26, etc.)
        $fy_short_start = substr($financial_year_start, -2);
        $fy_short_end = substr($financial_year_end, -2);

        $last_po = StockTransactions::whereBetween('created_at', [
            "$financial_year_start-04-01 00:00:00",
            "$financial_year_end-03-31 23:59:59",
        ])
            ->latest('id')
            ->first();

        if ($last_po && $last_po->transaction_no) {
            $last_serial_number = (int) substr($last_po->transaction_no, -4); // Extract last 3 digits
            $next_serial_number = str_pad($last_serial_number + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $next_serial_number = '0001';
        }

        // Final formatted enquiry number like ENQ2526_001
        $so_number = 'STK-'.$fy_short_start.$fy_short_end.'-'.$next_serial_number;

        return $so_number;
    }
  
}
