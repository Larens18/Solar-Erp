<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KitMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class KitMasterApiController extends Controller
{
    /**
     * Get list of active Kit Masters.
     */
    public function index(Request $request)
    {
        try {
            // Retrieve active kit masters along with unit and nested items relationships
            $kits = KitMaster::with(['unit', 'items.item', 'items.category', 'items.brand', 'items.unit'])
                ->orderBy('kit_name')
                ->get();

            // Format cleanly for mobile developers
            $formattedKits = $kits->map(function ($kit) {
                return [
                    'id'          => $kit->id,
                    'kit_name'    => $kit->kit_name,
                    'capacity'    => $kit->capacity,
                    'description' => $kit->description,
                    'hsn_code'    => $kit->hsn_code,
                    'selling_price' => $kit->selling_price,
                    'purchase_price' => $kit->purchase_price,
                    'kit_price'   => $kit->kit_price,
                    'qty'         => $kit->qty,
                    'gst_percent' => $kit->gst_percent,
                    'unit'        => $kit->unit ? $kit->unit->name : null,
                    'remark'      => $kit->remark,
                    'items'       => $kit->items->map(function ($kitItem) {
                        return [
                            'id'            => $kitItem->id,
                            'item_id'       => $kitItem->item_id,
                            'item_name'     => $kitItem->item ? $kitItem->item->name : null,
                            'category'      => $kitItem->category ? $kitItem->category->name : null,
                            'brand'         => $kitItem->brand ? $kitItem->brand->name : null,
                            'unit'          => $kitItem->unit ? $kitItem->unit->name : null,
                            'qty'           => $kitItem->qty,
                            'purchase_price' => $kitItem->purchaseprice,
                            'selling_price' => $kitItem->sellingprice,
                            'remark'        => $kitItem->remark,
                        ];
                    }),
                ];
            });
            

            return response()->json([
                'status'  => true,
                'message' => 'Kit masters fetched successfully.',
                'data'    => $formattedKits,
            ], 200);

        } catch (\Exception $e) {
            Log::error('API Kit Masters fetch failed: ' . $e->getMessage());
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch kit masters.',
            ], 500);
        }
    }
}
