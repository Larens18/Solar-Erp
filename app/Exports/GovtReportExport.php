<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Writes a GovtReportService report into a colour-coded xlsx.
 *
 * Two header layouts:
 *   - Flat:    one header row from report['columns'].
 *   - Grouped: two header rows — report['column_groups'] on top (merged
 *              cells spanning each task), report['columns'] beneath.
 * Per-cell background / foreground come straight from the service so the
 * spreadsheet matches the on-screen preview.
 */
class GovtReportExport implements FromArray, WithEvents
{
    public function __construct(private array $report)
    {
    }

    /** A dummy single empty cell so the sheet exists; AfterSheet writes the real content. */
    public function array(): array
    {
        return [['']];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->getCell('A1')->setValue(null);

                $row = $this->writeReportHeader($sheet, 1);
                $row = $this->writeMatrix($sheet, $row, $this->report);

                $sheet->setTitle('Report');
                foreach (range('A', 'Z') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }
            },
        ];
    }

    private function writeReportHeader(Worksheet $sheet, int $row): int
    {
        $sheet->setCellValue('A' . $row, $this->report['title'] ?? '');
        $sheet->getStyle('A' . $row)->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['argb' => 'FF0D6EFD']],
        ]);
        $row++;
        if (!empty($this->report['subtitle'])) {
            $sheet->setCellValue('A' . $row, $this->report['subtitle']);
            $sheet->getStyle('A' . $row)->getFont()->getColor()->setARGB('FF6C757D');
            $row++;
        }
        if (!empty($this->report['legend'])) {
            $sheet->setCellValue('A' . $row, $this->report['legend']);
            $sheet->getStyle('A' . $row)->applyFromArray([
                'font' => ['italic' => true, 'color' => ['argb' => 'FF6C757D']],
            ]);
            $row++;
        }
        return $row + 1; // blank line
    }

    private function writeMatrix(Worksheet $sheet, int $startRow, array $matrix): int
    {
        $grouped = !empty($matrix['has_grouped_columns']);
        $headerStart = $startRow;

        if ($grouped) {
            // Row 1: row-label spans 2 rows, then merged task-group cells.
            $sheet->setCellValue('A' . $startRow, $matrix['row_label']);
            $sheet->mergeCells('A' . $startRow . ':A' . ($startRow + 1));
            $col = 2;
            foreach ($matrix['column_groups'] as $i => $g) {
                $from = $this->cl($col);
                $to   = $this->cl($col + $g['span'] - 1);
                $label = $g['label'] . (!empty($g['sub']) ? "\n" . $g['sub'] : '');
                $sheet->setCellValue($from . $startRow, $label);
                if ($g['span'] > 1) {
                    $sheet->mergeCells($from . $startRow . ':' . $to . $startRow);
                }
                $tone = $i % 2 === 0 ? 'FFEEF4FF' : 'FFF4ECFF';
                $sheet->getStyle($from . $startRow . ':' . $to . $startRow)->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['argb' => 'FF212529']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $tone]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                ]);
                $col += $g['span'];
            }
            // Row 2: sub-headers
            $subRow = $startRow + 1;
            $col = 2;
            foreach ($matrix['columns'] as $c) {
                $sheet->setCellValue($this->cl($col) . $subRow, $c['label']);
                $col++;
            }
            $lastColLetter = $this->cl($col - 1);
            $sheet->getStyle("A{$startRow}:A" . $subRow)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FF212529']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE9ECEF']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getStyle("B{$subRow}:{$lastColLetter}{$subRow}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FF212529']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE9ECEF']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $row = $subRow + 1;
        } else {
            $sheet->setCellValue('A' . $startRow, $matrix['row_label']);
            $col = 2;
            foreach ($matrix['columns'] as $c) {
                $sheet->setCellValue($this->cl($col) . $startRow, $c['label']);
                $col++;
            }
            $lastColLetter = $this->cl($col - 1);
            $sheet->getStyle("A{$startRow}:{$lastColLetter}{$startRow}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FF212529']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE9ECEF']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $row = $startRow + 1;
        }

        if (empty($matrix['rows'])) {
            $sheet->setCellValue('A' . $row, 'No data.');
            $sheet->getStyle('A' . $row)->getFont()->setItalic(true)->getColor()->setARGB('FF6C757D');
            $row++;
            return $row;
        }

        foreach ($matrix['rows'] as $dataRow) {
            $label = $dataRow['label'] . (!empty($dataRow['sub']) ? " ({$dataRow['sub']})" : '');
            $sheet->setCellValue('A' . $row, $label);
            $sheet->getStyle('A' . $row)->applyFromArray([
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF8F9FA']],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);

            $col = 2;
            foreach ($dataRow['cells'] as $cell) {
                $coord = $this->cl($col) . $row;
                $sheet->setCellValue($coord, $cell['value']);
                $bg = $this->argb($cell['bg'] ?? '#FFFFFF');
                $fg = $this->argb($cell['fg'] ?? '#212529');
                $sheet->getStyle($coord)->applyFromArray([
                    'font' => ['color' => ['argb' => $fg], 'bold' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $bg]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $col++;
            }
            $row++;
        }

        $lastColLetter = $this->cl(1 + count($matrix['columns']));
        $sheet->getStyle("A{$headerStart}:{$lastColLetter}" . ($row - 1))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFDEE2E6']]],
        ]);
        return $row;
    }

    private function cl(int $n): string
    {
        $r = '';
        while ($n > 0) {
            $r = chr(($n - 1) % 26 + 65) . $r;
            $n = intdiv($n - 1, 26);
        }
        return $r;
    }

    private function argb(string $hex): string
    {
        return 'FF' . str_pad(strtoupper(ltrim($hex, '#')), 6, '0', STR_PAD_LEFT);
    }
}
