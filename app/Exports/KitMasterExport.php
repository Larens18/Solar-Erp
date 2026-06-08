<?php

namespace App\Exports;

use App\Models\KitMaster;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KitMasterExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private $rowNumber = 1;

    public function collection()
    {
        // Get all kits with their items and pricing relationship
        return KitMaster::with(['items.item', 'items.category', 'items.brand', 'items.unit'])->withTrashed()->latest()->get();
    }

    public function headings(): array
    {
        return [
            'S.No',
            'Kit',
            'Capacity',
            'Total Item',
            'Purchase Price',
            'Selling Price',
            'Kit Price',
            'Category',
            'Item',
            'Brand',
            'Qty',
            'Unit',
            'Remark',
            'Item Status',
            'Status'
        ];
    }

    public function map($kit): array
    {
        $rows = [];
        $kitStatus = $kit->deleted_at == null ? 'Active' : 'Inactive';
        $purchasePrice = $kit->purchase_price ?? '0.00';
        $sellingPrice = $kit->selling_price ?? '0.00';
        $kitPrice = $kit->kit_price ?? '0.00';
        
        if ($kit->items->count() > 0) {
            foreach ($kit->items as $index => $item) {
                $itemStatus = ($item->item && $item->item->deleted_at == null) ? 'Active' : 'Inactive';
                
                $rows[] = [
                    $index === 0 ? $this->rowNumber++ : '', // S.No
                    $index === 0 ? $kit->kit_name : '', // Kit
                    $index === 0 ? $kit->capacity : '', // Capacity
                    $index === 0 ? $kit->items->count() : '', // Total Item
                    $index === 0 ? $purchasePrice : '', // Purchase Price
                    $index === 0 ? $sellingPrice : '', // Selling Price
                    $index === 0 ? $kitPrice : '', // Kit Price
                    $item->category->name ?? '-', // Category
                    $item->item->name ?? '-', // Item
                    $item->brand->name ?? '-', // Brand
                    $item->qty ?? '-', // Qty
                    $item->unit->name ?? '-', // Unit
                    $item->remark ?? '-', // Remark
                    $itemStatus, // Item Status
                    $kitStatus // Kit Status
                ];
            }
        } else {
            $rows[] = [
                $this->rowNumber++,
                $kit->kit_name,
                $kit->capacity,
                '0',
                $purchasePrice,
                $sellingPrice,
                $kitPrice,
                '-',
                '-',
                '-',
                '-',
                '-',
                '-',
                '-',
                $kitStatus
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
