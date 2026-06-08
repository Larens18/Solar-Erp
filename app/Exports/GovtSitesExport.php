<?php

namespace App\Exports;

use App\Models\District;
use App\Models\GovtProject;
use App\Models\State;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Exports a government project's sites, and (when $templateOnly) a blank
 * import sheet with one sample row. The first 9 columns match the importer;
 * State and District columns get dropdown (data-validation) lists.
 */
class GovtSitesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithEvents
{
    public function __construct(private ?GovtProject $project = null, private bool $templateOnly = false)
    {
    }

    public function collection()
    {
        if ($this->templateOnly || !$this->project) {
            return collect([(object) ['__sample' => true]]);
        }

        return $this->project->sites()
            ->with(['district.state', 'assignedEmployee', 'assignedContractor'])
            ->orderBy('name')
            ->get();
    }

    public function headings(): array
    {
        return [
            'State', 'District', 'Block', 'Village', 'Site ID', 'Habitation',
            'Address', 'Contact Person', 'Contact Phone',
            'Status', 'Assigned Employee', 'Assigned Contractor',
        ];
    }

    public function map($site): array
    {
        if (isset($site->__sample)) {
            return ['Madhya Pradesh', 'Indore', 'Depalpur', 'Rau', 'PUMP-001', 'Ward 4', 'Village Rd', 'Ramesh Kumar', '9876543210', '', '', ''];
        }

        return [
            optional(optional($site->district)->state)->name ?? '',
            optional($site->district)->name ?? '',
            $site->block,
            $site->village,
            $site->site_code,            // Site ID
            $site->habitation,
            $site->address,
            $site->contact_person,
            $site->contact_phone,
            $site->status,
            optional($site->assignedEmployee)->full_name,
            optional($site->assignedContractor)->name,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $spreadsheet = $sheet->getParent();

                // Hidden "Lists" sheet holding the dropdown sources.
                $states = State::orderBy('name')->pluck('name')->filter()->values()->all();
                $dists  = District::orderBy('name')->pluck('name')->filter()->unique()->values()->all();

                $lists = $spreadsheet->createSheet();
                $lists->setTitle('Lists');
                foreach ($states as $i => $s) { $lists->setCellValue('A' . ($i + 1), $s); }
                foreach ($dists as $i => $d) { $lists->setCellValue('B' . ($i + 1), $d); }
                $lists->setSheetState(Worksheet::SHEETSTATE_HIDDEN);
                $spreadsheet->setActiveSheetIndex(0);

                $stateRef = "Lists!\$A\$1:\$A\$" . max(count($states), 1);
                $distRef  = "Lists!\$B\$1:\$B\$" . max(count($dists), 1);

                // State = col A, District = col B. Apply dropdown to rows 2..1000.
                for ($row = 2; $row <= 1000; $row++) {
                    $this->dropdown($sheet, 'A' . $row, $stateRef);
                    $this->dropdown($sheet, 'B' . $row, $distRef);
                }
            },
        ];
    }

    private function dropdown(Worksheet $sheet, string $cell, string $formula): void
    {
        $dv = $sheet->getCell($cell)->getDataValidation();
        $dv->setType(DataValidation::TYPE_LIST);
        $dv->setErrorStyle(DataValidation::STYLE_INFORMATION);
        $dv->setAllowBlank(true);
        $dv->setShowInputMessage(true);
        $dv->setShowErrorMessage(true);
        $dv->setShowDropDown(true);
        $dv->setErrorTitle('Invalid value');
        $dv->setError('Please pick a value from the list.');
        $dv->setFormula1($formula);
    }
}
