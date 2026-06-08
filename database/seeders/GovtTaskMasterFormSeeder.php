<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GovtTaskMasterFormSeeder extends Seeder
{
    public function run(): void
    {
        $forms = [
            'Field Survey' => [
                $this->field('survey_date', 'Survey Date', 'date', ['required' => true]),
                $this->field('gps', 'GPS Coordinates', 'text', ['placeholder' => 'e.g. 22.71, 75.85']),
                $this->field('terrain', 'Terrain', 'select', ['options' => ['Flat', 'Hilly', 'Rocky', 'Marshy']]),
                $this->field('access_road', 'Motorable Access Road', 'boolean'),
                $this->field('surveyor', 'Surveyed By', 'lookup', ['source' => 'users']),
                $this->field('remarks', 'Survey Remarks', 'textarea'),
            ],

            'Feasibility Report' => [
                $this->field('feasible', 'Site Feasible', 'radio', ['required' => true, 'options' => ['Yes', 'No', 'Conditional']]),
                $this->field('capacity_kw', 'Proposed Capacity (kW)', 'number'),
                $this->field('constraints', 'Constraints / Notes', 'textarea'),
            ],

            'Administrative Sanction' => [
                $this->field('sanction_no', 'Sanction Order No.', 'text', ['required' => true]),
                $this->field('sanction_date', 'Sanction Date', 'date', ['required' => true]),
                $this->field('sanctioned_amount', 'Sanctioned Amount (₹)', 'number'),
                $this->field('sanctioning_authority', 'Sanctioning Authority', 'text'),
            ],

            'Work Order Issued' => [
                $this->field('work_order_no', 'Work Order No.', 'text', ['required' => true]),
                $this->field('work_order_date', 'Work Order Date', 'date', ['required' => true]),
                $this->field('contractor', 'Awarded Contractor', 'text'),
                $this->field('completion_days', 'Completion Period (days)', 'number'),
            ],

            // Dispatch task → these become the dispatch challan's custom fields.
            'Material Dispatch' => [
                $this->field('dispatch_date', 'Dispatch Date', 'date', ['required' => true]),
                $this->field('vehicle_number', 'Vehicle Number', 'text', ['required' => true, 'placeholder' => 'e.g. MP09 AB 1234']),
                $this->field('driver_name', 'Driver Name', 'text'),
                $this->field('driver_phone', 'Driver Phone', 'text'),
                $this->field('lr_number', 'LR / Docket Number', 'text'),
                $this->field('dispatch_notes', 'Dispatch Notes', 'textarea'),
            ],

            'Material Receipt at Site' => [
                $this->field('received_date', 'Received Date', 'date', ['required' => true]),
                $this->field('received_by', 'Received By', 'text', ['required' => true]),
                $this->field('condition', 'Material Condition', 'select', ['options' => ['Good', 'Minor Damage', 'Shortage']]),
                $this->field('remarks', 'Remarks', 'textarea'),
            ],

            'Equipment Installation' => [
                $this->field('install_start', 'Installation Start', 'date', ['required' => true]),
                $this->field('install_end', 'Installation End', 'date'),
                $this->field('units_installed', 'Units Installed', 'number'),
                $this->field('technician', 'Lead Technician', 'lookup', ['source' => 'users']),
                $this->field('notes', 'Notes', 'textarea'),
            ],

            'Testing' => [
                $this->field('test_date', 'Test Date', 'date', ['required' => true]),
                $this->field('result', 'Test Result', 'radio', ['required' => true, 'options' => ['Pass', 'Pass with Issues', 'Fail']]),
                $this->field('issues', 'Issues Found', 'textarea'),
            ],

            'Inspection' => [
                $this->field('inspection_date', 'Inspection Date', 'date', ['required' => true]),
                $this->field('inspector', 'Inspector Name', 'text'),
                $this->field('verdict', 'Verdict', 'radio', ['required' => true, 'options' => ['Approved', 'Conditional', 'Rejected']]),
                $this->field('observations', 'Observations', 'textarea'),
            ],

            'Handover' => [
                $this->field('handover_date', 'Handover Date', 'date', ['required' => true]),
                $this->field('handed_over_to', 'Handed Over To', 'text'),
                $this->field('acknowledged', 'Acknowledged by Department', 'boolean'),
                $this->field('final_remarks', 'Final Remarks', 'textarea'),
            ],
        ];

        $taskMasters = DB::table('govt_task_masters')->pluck('id', 'name');

        $count = 0;
        foreach ($forms as $taskName => $schema) {
            $taskId = $taskMasters[$taskName] ?? null;
            if (!$taskId) {
                continue;
            }
            DB::table('govt_task_master_forms')->updateOrInsert(
                ['govt_task_master_id' => $taskId],
                ['schema' => json_encode($schema), 'updated_at' => now(), 'created_at' => now()]
            );
            $count++;
        }

        $this->command?->info("Government Task Master Forms seeded ({$count} forms).");
    }

    private function field(string $key, string $label, string $type, array $extra = []): array
    {
        return array_merge([
            'key' => $key, 'label' => $label, 'type' => $type,
            'required' => false, 'placeholder' => '', 'options' => [], 'source' => '',
        ], $extra);
    }
}
