<?php

namespace App\Imports;

use App\Models\District;
use App\Models\GovtProject;
use App\Models\GovtProjectTemplate;
use App\Services\GovtSiteFactory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * Imports sites for one government project from an Excel/CSV sheet.
 * Each created site is instantiated from the project's template.
 * Columns (heading row): State, District, Block, Village, Site ID,
 * Habitation, Address, Contact Person, Contact Phone.
 * Mandatory: State, District, Block, Village, Site ID. Site ID must be
 * unique within the project (and within the sheet).
 */
class GovtSitesImport implements ToCollection, WithHeadingRow
{
    public int $importedCount = 0;
    public array $errors = [];

    private ?GovtProjectTemplate $template;
    private array $byStateAndName = [];   // "state|district" => id
    private array $byName = [];           // "district" => [ids]
    private array $existingSiteIds = [];  // lower-cased Site IDs already in the project
    private array $seenSiteIds = [];      // Site IDs seen earlier in this sheet

    public function __construct(private GovtProject $project, private GovtSiteFactory $factory)
    {
        $this->template = $factory->loadTemplate($project);
        $this->buildDistrictIndex();
        $this->existingSiteIds = $project->sites()->pluck('site_code')
            ->filter()->map(fn ($c) => strtolower(trim($c)))->all();
    }

    public function collection(Collection $rows): void
    {
        $rowNo = 1; // heading occupies row 1

        foreach ($rows as $row) {
            $rowNo++;

            $districtName = trim((string) ($row['district'] ?? ''));
            $stateName    = trim((string) ($row['state'] ?? ''));
            $block        = trim((string) ($row['block'] ?? ''));
            $village      = trim((string) ($row['village'] ?? ''));
            $siteId       = trim((string) ($row['site_id'] ?? ''));

            // Skip fully blank rows silently.
            if ($districtName === '' && $stateName === '' && $block === '' && $village === '' && $siteId === '') {
                continue;
            }

            // Mandatory field checks.
            $missing = [];
            if ($stateName === '')    $missing[] = 'State';
            if ($districtName === '') $missing[] = 'District';
            if ($block === '')        $missing[] = 'Block';
            if ($village === '')      $missing[] = 'Village';
            if ($siteId === '')       $missing[] = 'Site ID';
            if ($missing) {
                $this->errors[] = "Row {$rowNo}: missing required field(s): " . implode(', ', $missing) . '.';
                continue;
            }

            $districtId = $this->resolveDistrict($districtName, $stateName);
            if (!$districtId) {
                $this->errors[] = "Row {$rowNo}: district \"{$districtName}\" in state \"{$stateName}\" not found.";
                continue;
            }

            $siteIdLower = strtolower($siteId);
            if (in_array($siteIdLower, $this->existingSiteIds, true) || isset($this->seenSiteIds[$siteIdLower])) {
                $this->errors[] = "Row {$rowNo}: Site ID \"{$siteId}\" already exists in this project (must be unique).";
                continue;
            }
            $this->seenSiteIds[$siteIdLower] = true;

            DB::transaction(function () use ($row, $districtId, $block, $village, $siteId) {
                $this->factory->create($this->project, [
                    'district_id'    => $districtId,
                    'name'           => $village,           // village is the site's display name
                    'site_code'      => $siteId,
                    'block'          => $block,
                    'village'        => $village,
                    'habitation'     => $this->clean($row['habitation'] ?? null),
                    'address'        => $this->clean($row['address'] ?? null),
                    'contact_person' => $this->clean($row['contact_person'] ?? null),
                    'contact_phone'  => $this->clean($row['contact_phone'] ?? null),
                    'status'         => 'Pending',
                    'created_by'     => Auth::id(),
                ], $this->template);
            });

            $this->importedCount++;
        }
    }

    private function clean($v): ?string
    {
        $v = trim((string) $v);
        return $v === '' ? null : $v;
    }

    private function buildDistrictIndex(): void
    {
        District::with('state')->get()->each(function (District $d) {
            $dn = strtolower(trim($d->name));
            $sn = strtolower(trim(optional($d->state)->name ?? ''));

            if ($sn !== '') {
                $this->byStateAndName["{$sn}|{$dn}"] = $d->id;
            }
            $this->byName[$dn][] = $d->id;
        });
    }

    private function resolveDistrict(string $districtName, string $stateName): ?int
    {
        $dn = strtolower(trim($districtName));
        if ($dn === '') {
            return null;
        }

        if ($stateName !== '') {
            $sn = strtolower(trim($stateName));
            return $this->byStateAndName["{$sn}|{$dn}"] ?? null;
        }

        // No state given — accept only if the district name is unambiguous.
        $ids = $this->byName[$dn] ?? [];
        return count($ids) === 1 ? $ids[0] : null;
    }
}
