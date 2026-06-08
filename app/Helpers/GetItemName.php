<?php

namespace App\Helpers;

use App\Models\ItemMaster;
use App\Models\KitMaster;

class GetItemName
{
    public static function getitemname($id,$type)
    {

        if ($type === 'item') {
            $itemMaster = ItemMaster::find($id);

            return $itemMaster ? $itemMaster->name : 'N/A';
        }

        if ($type === 'kit') {
            $kitMaster = KitMaster::find($id);

            return $kitMaster ? $kitMaster->kit_name : 'N/A';
        }

        // return $so_number;
    }
}
