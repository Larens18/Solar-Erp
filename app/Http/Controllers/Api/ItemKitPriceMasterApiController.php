<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ItemKitPriceMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ItemKitPriceMasterApiController extends Controller
{
    /**
     * Get list of Item Kit Price Masters.
     */
    public function index(Request $request)
    {
        try {
            // Retrieve item price masters along with item details and creator information
            $prices = ItemKitPriceMaster::with(['item', 'creator'])
                ->orderByDesc('id')
                ->get();

            // Format cleanly for API consumers
            $formattedPrices = $prices->map(function ($price) {
                return [
                    'id'             => $price->id,
                    'item_id'        => $price->item_id,
                    'item_name'      => $price->item ? $price->item->name : null,
                    'kit_id'         => $price->kit_id,
                    'purchase_price' => $price->purchase_price,
                    'selling_price'  => $price->selling_price,
                    'remark'         => $price->remark,
                    'created_by'     => $price->created_by,
                    'creator_name'   => $price->creator ? trim($price->creator->first_name . ' ' . $price->creator->last_name) : 'System',
                    'created_at'     => $price->created_at ? $price->created_at->toIso8601String() : null,
                    'updated_at'     => $price->updated_at ? $price->updated_at->toIso8601String() : null,
                ];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Item prices fetched successfully.',
                'data'    => $formattedPrices,
            ], 200);

        } catch (\Exception $e) {
            Log::error('API Item Prices fetch failed: ' . $e->getMessage());
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch item prices.',
            ], 500);
        }
    }
}
