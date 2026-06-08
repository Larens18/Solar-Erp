<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Writes a GovtDynamicReportService report (the general pivot shape) into a
 * colour-coded xlsx.
 *
 * The shape carries an arbitrary multi-level column-header grid
 * (header_rows: each cell ['label','colspan','rowspan','is_total']) plus a set
 * of leading row-dimension columns (row_dims). We place header cells onto an
 * occupancy grid so colspans/rowspans merge correctly, then stream the data
 * rows with their per-cell colours.
 */
class GovtPivotExport implements FromArray, WithEvents
{
    public function __construct(private array $report)
    {
    }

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

                $row = $this->writeTitle($sheet, 1);
                $this->writeMatrix($sheet, $row);

                $sheet->setTitle('Report');
                $lastCol = count($this->report['row_dims'] ?? []) + (int) ($this->report['leaf_count'] ?? 0);
                for ($c = 1; $c <= max(1, $lastCol); $c++) {
                    $sheet->getColumnDimension($this->cl($c))->setAutoSize(true);
                }
            },
        ];
    }

    private function writeTitle(Worksheet $sheet, int $row): int
    {
        $sheet->setCellValue('A' . $row, $this->report['title'] ?? '');
        $sheet->getStyle('A' . $row)->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['argb' => 'FF0D6EFD']],
        ]);
        $row++;
        foreach (['subtitle', 'legend'] as $k) {
            if (!empty($this->report[$k])) {
                $sheet->setCellValue('A' . $row, $this->report[$k]);
                $sheet->getStyle('A' . $row)->getFont()->setItalic($k === 'legend')->getColor()->setARGB('FF6C757D');
                $row++;
            }
        }
        return $row + 1;
    }

    private function writeMatrix(Worksheet $sheet, int $startRow): void
    {
        $rowDims    = $this->report['row_dims'] ?? [];
        $headerRows = $this->report['header_rows'] ?? [];
        $headerH    = max(1, (int) ($this->report['header_height'] ?? 1));
        $R          = count($rowDims);
        $leaf       = (int) ($this->report['leaf_count'] ?? 0);
        $totalCols  = $R + $leaf;

        // --- header: leading row-dimension labels (rowspan = headerH) ---
        foreach ($rowDims as $i => $label) {
            $coord = $this->cl($i + 1) . $startRow;
            $sheet->setCellValue($coord, $label);
            if ($headerH > 1) {
                $sheet->mergeCells($coord . ':' . $this->cl($i + 1) . ($startRow + $headerH - 1));
            }
        }

        // --- header: data-column grid, placed via an occupancy matrix ---
        $occupied = []; // "r,c" => true
        foreach ($headerRows as $ri => $cells) {
            $r = $startRow + $ri;
            $col = $R + 1; // data columns start right of the row-dim columns
            foreach ($cells as $cell) {
                while (!empty($occupied[$r . ',' . $col])) {
                    $col++;
                }
                $colspan = max(1, (int) ($cell['colspan'] ?? 1));
                $rowspan = max(1, (int) ($cell['rowspan'] ?? 1));
                $from = $this->cl($col) . $r;
                $to   = $this->cl($col + $colspan - 1) . ($r + $rowspan - 1);
                $sheet->setCellValue($from, $cell['label'] ?? '');
                if ($colspan > 1 || $rowspan > 1) {
                    $sheet->mergeCells($from . ':' . $to);
                }
                for ($dr = 0; $dr < $rowspan; $dr++) {
                    for ($dc = 0; $dc < $colspan; $dc++) {
                        $occupied[($r + $dr) . ',' . ($col + $dc)] = true;
                    }
                }
                $col += $colspan;
            }
        }

        // Header styling (whole header block).
        $headerEnd = $startRow + $headerH - 1;
        $sheet->getStyle('A' . $startRow . ':' . $this->cl(max(1, $totalCols)) . $headerEnd)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FF212529']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE9ECEF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);

        // --- data rows ---
        $r = $headerEnd + 1;
        $firstDataRow = $r;
        foreach ($this->report['rows'] as $dataRow) {
            $col = 1;
            foreach ($dataRow['row_cells'] as $cell) {
                $this->putCell($sheet, $col, $r, $cell, true, !empty($dataRow['is_total']));
                $col++;
            }
            foreach ($dataRow['cells'] as $cell) {
                $this->putCell($sheet, $col, $r, $cell, false, !empty($dataRow['is_total']));
                $col++;
            }
            $r++;
        }

        if ($r === $firstDataRow) {
            $sheet->setCellValue('A' . $r, 'No data.');
            $sheet->getStyle('A' . $r)->getFont()->setItalic(true)->getColor()->setARGB('FF6C757D');
            $r++;
        }

        // Borders over the whole table.
        $sheet->getStyle('A' . $startRow . ':' . $this->cl(max(1, $totalCols)) . ($r - 1))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFDEE2E6']]],
        ]);
    }

    private function putCell(Worksheet $sheet, int $col, int $row, array $cell, bool $isRowLabel, bool $isTotalRow): void
    {
        $coord = $this->cl($col) . $row;
        $sheet->setCellValue($coord, $cell['value'] ?? '');
        $bg = $this->argb($cell['bg'] ?? '#FFFFFF');
        $fg = $this->argb($cell['fg'] ?? '#212529');
        $sheet->getStyle($coord)->applyFromArray([
            'font' => ['color' => ['argb' => $fg], 'bold' => $isRowLabel || $isTotalRow],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $bg]],
            'alignment' => [
                'horizontal' => $isRowLabel ? Alignment::HORIZONTAL_LEFT : Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
        ]);
    }

    private function cl(int $n): string
    {
        return Coordinate::stringFromColumnIndex(max(1, $n));
    }

    private function argb(string $hex): string
    {
        return 'FF' . str_pad(strtoupper(ltrim($hex, '#')), 6, '0', STR_PAD_LEFT);
    }
}
