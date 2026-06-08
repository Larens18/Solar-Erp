<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ItemMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ItemMasterApiController extends Controller
{
    /**
     * Get list of active Item Masters.
     */
    public function index(Request $request)
    {
        try {
            // Retrieve active item masters with their categorized structures
            $items = ItemMaster::with(['category', 'brand', 'unit'])
                ->orderBy('name')
                ->get();

            // Format cleanly for mobile developers
            $formattedItems = $items->map(function ($item) {
                return [
                    'id'          => $item->id,
                    'name'        => $item->name,
                    'hsn_code'    => $item->hsn_code,
                    'gst_percent' => $item->gst_percent,

                    'category'    => $item->category ? $item->category->name : null,
                    'brand'       => $item->brand ? $item->brand->name : null,
                    'unit'        => $item->unit ? $item->unit->name : null,
                    'selling_price' => $item->selling_price,
                    'margin_percentage' => $item->margin_percentage,
                    'purchase_price' => $item->purchase_price,
                    'remarks' => $item->remarks,
                ];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Item masters fetched successfully.',
                'data'    => $formattedItems,
            ], 200);

        } catch (\Exception $e) {
            Log::error('API Item Masters fetch failed: ' . $e->getMessage());
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch item masters.',
            ], 500);
        }
    }
}
