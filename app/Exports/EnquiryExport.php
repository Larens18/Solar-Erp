<?php

namespace App\Exports;

use App\Models\Enquiry;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EnquiryExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private $rowNumber = 1;
    private $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Enquiry::with(['dealer', 'rm', 'items']);

        if (!empty($this->filters['time_span'])) {
            $timeSpan = $this->filters['time_span'];
            if ($timeSpan == 'today') {
                $query->whereDate('enq_date', now()->toDateString());
            } elseif ($timeSpan == 'week') {
                $query->whereBetween('enq_date', [now()->startOfWeek(), now()]);
            } elseif ($timeSpan == 'month') {
                $query->whereBetween('enq_date', [now()->startOfMonth(), now()]);
            }
        }

        if (!empty($this->filters['from_date'])) {
            $query->whereDate('enq_date', '>=', $this->filters['from_date']);
        }
        if (!empty($this->filters['to_date'])) {
            $query->whereDate('enq_date', '<=', $this->filters['to_date']);
        }

        if (!empty($this->filters['enq_no'])) {
            $query->where('enq_no', $this->filters['enq_no']);
        }
        if (!empty($this->filters['enquiry_name'])) {
            $query->where('enquiry_name', $this->filters['enquiry_name']);
        }
        if (!empty($this->filters['dealer_id'])) {
            $query->where('dealer_id', $this->filters['dealer_id']);
        }

        return $query->orderByDesc('id')->get();
    }

    public function headings(): array
    {
        return [
            'S.No',
            'Enquiry No',
            'Enquiry Name',
            'Enquiry Date',
            'Dealer Name',
            'Dealer Mobile',
            'Dealer City',
            'Total Items',
           
            'Item Type',
            'Item / Kit Name',
            'Category / Capacity',
            'HSN Code',
            'Qty',
            'Unit',
            'Rate (₹)',
            'GST %',
            'Amount (₹)',
            
            'Item Remarks',
            'Source',
            'Status',
            'Grand Total (₹)',
            'Created By'
        ];
    }

    public function map($enquiry): array
    {
        $rows = [];
        $creatorName = trim(($enquiry->rm->first_name ?? 'N/A') . ' ' . ($enquiry->rm->last_name ?? ''));
        $dealerName = $enquiry->dealer->name ?? 'N/A';
        $enqDate = $enquiry->enq_date ? Carbon::parse($enquiry->enq_date)->format('d-M-Y') : '-';
        $grandTotal = number_format((float)$enquiry->grand_total_amount, 2);
        $itemsCount = $enquiry->items ? $enquiry->items->count() : 0;

        if ($enquiry->items && $enquiry->items->count() > 0) {
            foreach ($enquiry->items as $index => $item) {
                // Dynamic item name fallback for older records
                $itemName = $item->item_name;
                if (empty($itemName) || $itemName === 'N/A' || $itemName === '-') {
                    if ($item->type === 'item') {
                        $itemMaster = \App\Models\ItemMaster::find($item->ref_id);
                        $itemName = $itemMaster ? $itemMaster->name : '-';
                    } elseif ($item->type === 'kit') {
                        $kitMaster = \App\Models\KitMaster::find($item->ref_id);
                        $itemName = $kitMaster ? $kitMaster->kit_name : '-';
                    } else {
                        $itemName = '-';
                    }
                }

                $rows[] = [
                    $index === 0 ? $this->rowNumber++ : '', // S.No
                    $index === 0 ? $enquiry->enq_no : '', // Enquiry No
                    $index === 0 ? $enquiry->enquiry_name : '', // Enquiry Name
                    $index === 0 ? $enqDate : '', // Enquiry Date
                    $index === 0 ? $dealerName : '', // Dealer Name
                    $index === 0 ? ($enquiry->dealer_mobile ?? '-') : '', // Dealer Mobile
                    $index === 0 ? ($enquiry->dealer_city ?? '-') : '', // Dealer City
                    $index === 0 ? $itemsCount : '', // Total Items
                  
                    ucfirst($item->type ?? '-'), // Item Type
                    $itemName, // Item / Kit Name
                    $item->category_capacity ?? '-', // Category / Capacity
                    $item->hsn_code ?? '-', // HSN Code
                    $item->qty ?? '-', // Qty
                    $item->unit ?? '-', // Unit
                    number_format((float)($item->price ?? 0), 2), // Rate
                    ($item->gst_percent ?? '0') . '%', // GST %
                    number_format((float)($item->total_amount ?? 0), 2), // Amount
                    $item->remarks_item ?? '-', // Item Remarks
                    $index === 0 ? ($enquiry->source ?? '-') : '', // Source
                    $index === 0 ? ($enquiry->status ?? '-') : '', // Status
                    $index === 0 ? $grandTotal : '', // Grand Total
                    $index === 0 ? $creatorName : '' // Created By
                ];
            }
        } else {
            $rows[] = [
                $this->rowNumber++,
                $enquiry->enq_no,
                $enquiry->enquiry_name,
                $enqDate,
                $dealerName,
                $enquiry->dealer_mobile ?? '-',
                $enquiry->dealer_city ?? '-',
                '0', // Total Items
                $enquiry->source ?? '-',
                $enquiry->status ?? '-',
                $creatorName,
                $grandTotal,
                '-',
                '-',
                '-',
                '-',
                '-',
                '-',
                '-',
                '-',
                '-',
                '-'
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
