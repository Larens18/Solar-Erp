<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RetailTaskMasterFormSeeder extends Seeder
{
    public function run(): void
    {
        $forms = [

            /* ============================================================
             |  INITIATION
             | ============================================================ */

            'Lead Capture' => [
                $this->field('lead_date', 'Lead Captured On', 'date', ['required' => true]),
                $this->field('source', 'Lead Source', 'select', [
                    'required' => true,
                    'options'  => ['Walk-in', 'Website', 'Phone', 'Referral', 'Exhibition / Trade Fair', 'Social Media', 'Other'],
                ]),
                $this->field('referrer_name', 'Referrer / Source Detail', 'text', [
                    'placeholder' => 'Person / channel name (optional)',
                ]),
                $this->field('expected_capacity_kw', 'Expected System Capacity (kW)', 'number'),
                $this->field('budget_range', 'Budget Range (₹)', 'select', [
                    'options' => ['< 1 Lakh', '1 – 3 Lakh', '3 – 5 Lakh', '5 – 10 Lakh', '10 – 25 Lakh', '> 25 Lakh'],
                ]),
                $this->field('initial_requirement', 'Initial Requirement / Notes', 'textarea'),
            ],

            'Initial Customer Call' => [
                $this->field('call_date', 'Call Date', 'date', ['required' => true]),
                $this->field('call_mode', 'Call Mode', 'select', [
                    'options' => ['Phone', 'WhatsApp', 'Video Call', 'In-Person'],
                ]),
                $this->field('duration_minutes', 'Duration (minutes)', 'number'),
                $this->field('interest_level', 'Customer Interest', 'radio', [
                    'required' => true,
                    'options'  => ['Hot', 'Warm', 'Cold'],
                ]),
                $this->field('pain_points', 'Customer Needs / Pain Points', 'textarea'),
                $this->field('next_action', 'Next Action', 'textarea'),
                $this->field('next_followup_date', 'Next Follow-up Date', 'date'),
                $this->field('handled_by', 'Handled By', 'lookup', ['source' => 'users']),
            ],

            'Site Survey' => [
                $this->field('survey_date', 'Survey Date', 'date', ['required' => true]),
                $this->field('site_address', 'Site Address', 'textarea', ['required' => true]),
                $this->field('latitude', 'Latitude', 'text', ['placeholder' => 'e.g. 28.6139']),
                $this->field('longitude', 'Longitude', 'text', ['placeholder' => 'e.g. 77.2090']),
                $this->field('roof_area_sqft', 'Available Roof Area (sq.ft)', 'number'),
                $this->field('roof_type', 'Roof Type', 'select', [
                    'options' => ['RCC', 'Tin Shed', 'Metal Sheet', 'Asbestos', 'Ground Mount', 'Other'],
                ]),
                $this->field('orientation', 'Orientation / Tilt', 'select', [
                    'options' => ['South', 'South-East', 'South-West', 'East', 'West', 'North', 'Flat'],
                ]),
                $this->field('shadow_analysis', 'Shadow / Obstruction Analysis', 'textarea'),
                $this->field('sanctioned_load_kw', 'Existing Sanctioned Load (kW)', 'number'),
                $this->field('meter_phase', 'Meter Type', 'select', [
                    'options' => ['Single Phase', 'Three Phase'],
                ]),
                $this->field('photos_captured', 'Site Photos Captured', 'boolean'),
                $this->field('surveyor', 'Surveyor', 'lookup', ['source' => 'users']),
                $this->field('survey_remarks', 'Survey Remarks', 'textarea'),
            ],

            'Requirement Analysis' => [
                $this->field('avg_monthly_units', 'Average Monthly Consumption (units)', 'number'),
                $this->field('avg_monthly_bill', 'Average Monthly Bill (₹)', 'number'),
                $this->field('recommended_capacity_kw', 'Recommended System Capacity (kW)', 'number', ['required' => true]),
                $this->field('system_type', 'System Type', 'select', [
                    'required' => true,
                    'options'  => ['On-grid', 'Off-grid', 'Hybrid'],
                ]),
                $this->field('battery_required', 'Battery Backup Required', 'boolean'),
                $this->field('battery_capacity_kwh', 'Battery Capacity (kWh)', 'number'),
                $this->field('special_requirements', 'Special Requirements / Constraints', 'textarea'),
            ],

            /* ============================================================
             |  APPROVAL
             | ============================================================ */

            'Cost Estimation' => [
                $this->field('system_capacity_kw', 'System Capacity (kW)', 'number', ['required' => true]),
                $this->field('system_cost', 'Estimated System Cost (₹)', 'number', ['required' => true]),
                $this->field('installation_cost', 'Estimated Installation Cost (₹)', 'number'),
                $this->field('other_charges', 'Other Charges (₹)', 'number'),
                $this->field('subsidy_applicable', 'Subsidy Applicable', 'boolean'),
                $this->field('subsidy_amount', 'Subsidy Amount (₹)', 'number'),
                $this->field('net_payable', 'Net Customer Payable (₹)', 'number'),
                $this->field('validity_days', 'Estimate Valid for (days)', 'number'),
                $this->field('prepared_by', 'Prepared By', 'lookup', ['source' => 'users']),
            ],

            'BOM Creation' => [
                $this->field('bom_items', 'BOM Items', 'bom', [
                    'required'    => true,
                    'placeholder' => 'Pick items and kits required for this project',
                ]),
                $this->field('estimated_total', 'Estimated Total (₹)', 'number', [
                    'placeholder' => 'e.g. 152000',
                ]),
                $this->field('lead_time_days', 'Expected Lead Time (days)', 'number'),
                $this->field('prepared_by', 'Prepared By', 'lookup', ['source' => 'users']),
                $this->field('notes', 'Notes / Special Instructions', 'textarea'),
            ],

            'Quotation Sent' => [
                $this->field('quotation_number', 'Quotation Number', 'text', ['required' => true]),
                $this->field('quotation_date', 'Quotation Date', 'date', ['required' => true]),
                $this->field('quote_amount', 'Quote Amount (₹)', 'number', ['required' => true]),
                $this->field('valid_till', 'Valid Till', 'date'),
                $this->field('sent_via', 'Sent Via', 'select', [
                    'options' => ['Email', 'WhatsApp', 'Hand-delivered', 'Post / Courier'],
                ]),
                $this->field('sent_to', 'Sent To', 'text', ['placeholder' => 'Customer name / email']),
                $this->field('attachments_shared', 'Attachments Shared', 'multiselect', [
                    'options' => ['Detailed Quotation', 'BOM', 'Site Photos', 'Solar Generation Estimate', 'Reference Installs'],
                ]),
                $this->field('notes', 'Notes', 'textarea'),
            ],

            'Customer Approval' => [
                $this->field('approval_date', 'Approval Date', 'date', ['required' => true]),
                $this->field('approval_mode', 'Approval Mode', 'select', [
                    'required' => true,
                    'options'  => ['Verbal', 'Email', 'WhatsApp', 'Signed Document', 'Purchase Order'],
                ]),
                $this->field('approved_amount', 'Approved Amount (₹)', 'number'),
                $this->field('reference_no', 'PO / Reference Number', 'text'),
                $this->field('special_terms', 'Special Terms Agreed', 'textarea'),
                $this->field('document_attached', 'Approval Document Attached', 'boolean'),
            ],

            'Token Amount Collection' => [
                $this->field('amount_received', 'Amount Received (₹)', 'number', [
                    'required'    => true,
                    'placeholder' => 'e.g. 25000',
                ]),
                $this->field('payment_mode', 'Payment Mode', 'select', [
                    'required' => true,
                    'options'  => ['Cash', 'Cheque', 'NEFT / RTGS', 'UPI', 'Card', 'Other'],
                ]),
                $this->field('transaction_reference', 'Transaction / Cheque Reference', 'text', [
                    'placeholder' => 'Required for non-cash payments',
                ]),
                $this->field('received_on', 'Date of Receipt', 'date', ['required' => true]),
                $this->field('receipt_number', 'Receipt Number', 'text'),
                $this->field('received_by', 'Received By', 'lookup', ['source' => 'users']),
                $this->field('remarks', 'Remarks', 'textarea'),
            ],

            'Work Order' => [
                $this->field('work_order_number', 'Work Order Number', 'text', ['required' => true]),
                $this->field('work_order_date', 'Work Order Date', 'date', ['required' => true]),
                $this->field('project_value', 'Total Project Value (₹)', 'number', ['required' => true]),
                $this->field('token_received', 'Token Received (₹)', 'number'),
                $this->field('balance_amount', 'Balance Amount (₹)', 'number'),
                $this->field('payment_schedule', 'Payment Schedule', 'textarea', [
                    'placeholder' => 'e.g. 50% on dispatch, 40% on installation, 10% on handover',
                ]),
                $this->field('project_start_date', 'Project Start Date', 'date'),
                $this->field('project_end_date', 'Project End Date', 'date'),
                $this->field('project_manager', 'Project Manager', 'lookup', ['source' => 'users']),
                $this->field('special_terms', 'Special Terms', 'textarea'),
            ],

            'Net Metering Application' => [
                $this->field('application_date', 'Application Date', 'date', ['required' => true]),
                $this->field('application_number', 'Application Number', 'text'),
                $this->field('discom_name', 'DISCOM Name', 'text', [
                    'required'    => true,
                    'placeholder' => 'e.g. BSES Rajdhani, MSEDCL',
                ]),
                $this->field('sanctioned_load_kw', 'Sanctioned Load (kW)', 'number'),
                $this->field('proposed_capacity_kw', 'Proposed Solar Capacity (kW)', 'number'),
                $this->field('application_status', 'Application Status', 'select', [
                    'required' => true,
                    'options'  => ['Draft', 'Submitted', 'Under Review', 'Site Inspection Scheduled', 'Approved', 'Rejected'],
                ]),
                $this->field('application_fees_paid', 'Application Fees Paid', 'boolean'),
                $this->field('approval_number', 'Approval Number', 'text'),
                $this->field('approval_date', 'Approval Date', 'date'),
                $this->field('documents_attached', 'Documents Attached', 'multiselect', [
                    'options' => ['Application Form', 'ID Proof', 'Address Proof', 'Sanction Letter', 'Site Photos', 'Single Line Diagram', 'Equipment Datasheet'],
                ]),
                $this->field('remarks', 'Remarks', 'textarea'),
            ],

            /* ============================================================
             |  EXECUTION
             | ============================================================ */

            'Procurement' => [
                $this->field('po_number', 'PO Number', 'text', ['required' => true]),
                $this->field('po_date', 'PO Date', 'date', ['required' => true]),
                $this->field('supplier', 'Supplier', 'text', ['placeholder' => 'Vendor name']),
                $this->field('po_amount', 'PO Amount (₹)', 'number'),
                $this->field('items_ordered', 'Items Ordered', 'bom'),
                $this->field('expected_delivery', 'Expected Delivery Date', 'date'),
                $this->field('payment_terms', 'Payment Terms', 'text'),
                $this->field('placed_by', 'Placed By', 'lookup', ['source' => 'users']),
            ],

            'Dispatch' => [
                $this->field('dispatch_date', 'Dispatch Date', 'date', ['required' => true]),
                $this->field('vehicle_number', 'Vehicle Number', 'text', [
                    'required'    => true,
                    'placeholder' => 'e.g. MH12 AB 1234',
                ]),
                $this->field('driver_name', 'Driver Name', 'text'),
                $this->field('driver_phone', 'Driver Phone', 'text', ['placeholder' => '10-digit mobile']),
                $this->field('lr_number', 'LR / Docket Number', 'text'),
                $this->field('dispatched_items', 'Dispatched Materials', 'bom', [
                    'placeholder' => 'Confirm items/kits loaded',
                ]),
                $this->field('expected_delivery', 'Expected Delivery Date', 'date'),
                $this->field('dispatched_by', 'Dispatched By', 'lookup', ['source' => 'users']),
                $this->field('dispatch_notes', 'Dispatch Notes', 'textarea'),
            ],

            'Material Receipt at Site' => [
                $this->field('received_date', 'Received Date', 'date', ['required' => true]),
                $this->field('received_by', 'Received By', 'text', ['required' => true]),
                $this->field('vehicle_number', 'Vehicle Number', 'text'),
                $this->field('materials_received', 'Materials Received', 'bom'),
                $this->field('condition', 'Material Condition', 'select', [
                    'options' => ['Good', 'Minor Damage', 'Major Damage', 'Quantity Short'],
                ]),
                $this->field('damage_notes', 'Damage / Shortage Notes', 'textarea'),
                $this->field('photos_captured', 'Photos Captured', 'boolean'),
                $this->field('customer_acknowledgement', 'Customer Acknowledgement', 'boolean'),
            ],

            'Civil & Structural Work' => [
                $this->field('work_started', 'Work Started On', 'date', ['required' => true]),
                $this->field('work_completed', 'Work Completed On', 'date'),
                $this->field('work_types', 'Type of Work', 'multiselect', [
                    'options' => ['Foundation', 'Module Mounting Structure', 'Roof Bolting', 'Concrete Casting', 'Cable Trenching', 'Cable Tray Installation'],
                ]),
                $this->field('crew_size', 'Crew Size', 'number'),
                $this->field('lead_contractor', 'Lead Contractor / Supervisor', 'lookup', ['source' => 'users']),
                $this->field('materials_consumed', 'Materials Consumed', 'textarea'),
                $this->field('issues_encountered', 'Issues Encountered', 'textarea'),
                $this->field('photos_captured', 'Photos Captured', 'boolean'),
            ],

            'Panel Installation' => [
                $this->field('installation_started', 'Installation Start Date', 'date', ['required' => true]),
                $this->field('installation_completed', 'Installation Completion Date', 'date'),
                $this->field('panels_installed', 'Number of Panels Installed', 'number', ['required' => true]),
                $this->field('panel_make_model', 'Panel Make & Model', 'text'),
                $this->field('panel_wattage', 'Panel Wattage (W)', 'number'),
                $this->field('total_capacity_kwp', 'Total Capacity Installed (kWp)', 'number'),
                $this->field('inverter_make_model', 'Inverter Make & Model', 'text'),
                $this->field('inverter_capacity_kw', 'Inverter Capacity (kW)', 'number'),
                $this->field('inverter_serial', 'Inverter Serial Number', 'text'),
                $this->field('lead_technician', 'Lead Technician', 'lookup', ['source' => 'users']),
                $this->field('safety_checks_done', 'Safety Checks Completed', 'boolean'),
                $this->field('photos_captured', 'Photos Captured', 'boolean'),
                $this->field('install_notes', 'Notes / Deviations', 'textarea'),
            ],

            'Wiring & Commissioning' => [
                $this->field('wiring_started', 'Wiring Start Date', 'date'),
                $this->field('wiring_completed', 'Wiring Completion Date', 'date'),
                $this->field('dc_cable_spec', 'DC Cable Type & Size', 'text', [
                    'placeholder' => 'e.g. 4 sq.mm copper, DC solar',
                ]),
                $this->field('ac_cable_spec', 'AC Cable Type & Size', 'text'),
                $this->field('string_configuration', 'String Configuration', 'text', [
                    'placeholder' => 'e.g. 2 strings x 12 panels',
                ]),
                $this->field('number_of_strings', 'Number of Strings', 'number'),
                $this->field('first_boot_date', 'First Boot / Commissioning Date', 'date'),
                $this->field('system_output_kw', 'System Output (kW)', 'number'),
                $this->field('issues_found', 'Issues / Faults Found', 'textarea'),
            ],

            'Earthing & Lightning Protection' => [
                $this->field('earth_pit_count', 'Number of Earth Pits', 'number', ['required' => true]),
                $this->field('earth_resistance_ohm', 'Earth Resistance (Ω)', 'number'),
                $this->field('la_installed', 'Lightning Arrestor Installed', 'boolean'),
                $this->field('la_type', 'Lightning Arrestor Type', 'text'),
                $this->field('spd_installed', 'Surge Protection Devices Installed', 'boolean'),
                $this->field('tested_on', 'Tested On', 'date'),
                $this->field('tested_by', 'Tested By', 'lookup', ['source' => 'users']),
                $this->field('notes', 'Notes', 'textarea'),
            ],

            'Testing' => [
                $this->field('test_date', 'Test Date', 'date', ['required' => true]),
                $this->field('tested_by', 'Tested By', 'lookup', ['source' => 'users']),
                $this->field('open_circuit_voltage', 'Open Circuit Voltage (V)', 'number'),
                $this->field('short_circuit_current', 'Short Circuit Current (A)', 'number'),
                $this->field('operating_voltage', 'Operating Voltage (V)', 'number'),
                $this->field('operating_current', 'Operating Current (A)', 'number'),
                $this->field('system_output_w', 'System Output (W)', 'number'),
                $this->field('test_result', 'Test Result', 'radio', [
                    'required' => true,
                    'options'  => ['Pass', 'Pass with Minor Issues', 'Fail'],
                ]),
                $this->field('issues_found', 'Issues Found', 'textarea'),
            ],

            /* ============================================================
             |  VALIDATION
             | ============================================================ */

            'Internal QC' => [
                $this->field('qc_date', 'QC Date', 'date', ['required' => true]),
                $this->field('qc_done_by', 'QC Done By', 'lookup', ['source' => 'users']),
                $this->field('visual_inspection', 'Visual Inspection', 'radio', [
                    'options' => ['Pass', 'Fail'],
                ]),
                $this->field('electrical_test', 'Electrical Test', 'radio', [
                    'options' => ['Pass', 'Fail'],
                ]),
                $this->field('mechanical_test', 'Mechanical Test', 'radio', [
                    'options' => ['Pass', 'Fail'],
                ]),
                $this->field('documentation_check', 'Documentation Check', 'radio', [
                    'options' => ['Pass', 'Fail'],
                ]),
                $this->field('snag_list', 'Snag List', 'textarea'),
                $this->field('reinspection_needed', 'Re-inspection Needed', 'boolean'),
            ],

            'DISCOM Inspection' => [
                $this->field('inspection_date', 'Inspection Date', 'date', ['required' => true]),
                $this->field('inspector_name', 'Inspector Name', 'text'),
                $this->field('discom_representative', 'DISCOM Representative', 'text'),
                $this->field('inspection_result', 'Inspection Result', 'radio', [
                    'required' => true,
                    'options'  => ['Approved', 'Conditional', 'Rejected'],
                ]),
                $this->field('net_meter_installed', 'Net Meter Installed', 'boolean'),
                $this->field('net_meter_number', 'Net Meter Serial Number', 'text'),
                $this->field('issues_raised', 'Issues Raised', 'textarea'),
                $this->field('net_metering_approval_date', 'Net Metering Approval Date', 'date'),
            ],

            'Customer Sign-off' => [
                $this->field('signoff_date', 'Sign-off Date', 'date', ['required' => true]),
                $this->field('customer_name', 'Customer Name', 'text', ['required' => true]),
                $this->field('satisfaction', "Customer's Satisfaction", 'radio', [
                    'options' => ['Very Satisfied', 'Satisfied', 'Neutral', 'Dissatisfied'],
                ]),
                $this->field('feedback', 'Customer Feedback', 'textarea'),
                $this->field('signed_document_ref', 'Signed Document Reference', 'text'),
                $this->field('captured_by', 'Captured By', 'lookup', ['source' => 'users']),
            ],

            /* ============================================================
             |  TERMINATION
             | ============================================================ */

            'Final Inspection' => [
                $this->field('inspection_date', 'Inspection Date', 'date', ['required' => true]),
                $this->field('verdict', 'Verdict', 'radio', [
                    'required' => true,
                    'options'  => ['Pass', 'Conditional Pass', 'Fail'],
                ]),
                $this->field('inspected_by', 'Inspected By', 'lookup', ['source' => 'users']),
                $this->field('defects_found', 'Defects Found', 'textarea'),
                $this->field('corrective_action', 'Corrective Action / Notes', 'textarea'),
                $this->field('photos_captured', 'Final Photos Captured', 'boolean'),
            ],

            'Final Payment Collection' => [
                $this->field('final_amount', 'Final Amount (₹)', 'number', ['required' => true]),
                $this->field('payment_date', 'Payment Date', 'date', ['required' => true]),
                $this->field('payment_mode', 'Payment Mode', 'select', [
                    'required' => true,
                    'options'  => ['Cash', 'Cheque', 'NEFT / RTGS', 'UPI', 'Card', 'Multiple Modes'],
                ]),
                $this->field('transaction_reference', 'Transaction Reference', 'text'),
                $this->field('receipt_number', 'Receipt Number', 'text'),
                $this->field('invoice_number', 'Invoice Number', 'text'),
                $this->field('outstanding_amount', 'Outstanding (₹)', 'number', [
                    'placeholder' => 'Leave 0 if fully paid',
                ]),
                $this->field('received_by', 'Received By', 'lookup', ['source' => 'users']),
                $this->field('remarks', 'Remarks', 'textarea'),
            ],

            'Handover' => [
                $this->field('handover_date', 'Handover Date', 'date', ['required' => true]),
                $this->field('customer_acknowledged', 'Customer Acknowledged', 'boolean', ['required' => true]),
                $this->field('documents_handed_over', 'Documents Handed Over', 'multiselect', [
                    'options' => ['User Manual', 'Warranty Cards', 'AMC Contract', 'Net Metering Approval', 'As-built Drawings', 'Test Reports', 'Invoice', 'Receipts'],
                ]),
                $this->field('handed_over_to', 'Handed Over To', 'text', [
                    'placeholder' => 'Customer / representative name',
                ]),
                $this->field('mode_of_handover', 'Mode of Handover', 'select', [
                    'options' => ['In-person', 'Email', 'Courier'],
                ]),
                $this->field('handover_done_by', 'Handed Over By', 'lookup', ['source' => 'users']),
                $this->field('final_remarks', 'Final Remarks', 'textarea'),
            ],

            'Post-Installation Support' => [
                $this->field('amc_period_months', 'AMC Period (months)', 'number'),
                $this->field('amc_start_date', 'AMC Start Date', 'date'),
                $this->field('amc_end_date', 'AMC End Date', 'date'),
                $this->field('service_visits_scheduled', 'Service Visits Scheduled (count)', 'number'),
                $this->field('support_contact', 'Support Contact Person', 'lookup', ['source' => 'users']),
                $this->field('helpline_provided', 'Customer Helpline Provided', 'boolean'),
                $this->field('warranty_period_years', 'Equipment Warranty Period (years)', 'number'),
                $this->field('notes', 'Notes', 'textarea'),
            ],
        ];

        $taskMasters = DB::table('retail_task_masters')->pluck('id', 'name');

        $count = 0;
        foreach ($forms as $taskName => $schema) {
            $taskId = $taskMasters[$taskName] ?? null;
            if (!$taskId) {
                $this->command?->warn("Task master not found, skipping form: {$taskName}");
                continue;
            }

            DB::table('retail_task_master_forms')->updateOrInsert(
                ['retail_task_master_id' => $taskId],
                [
                    'schema'     => json_encode($schema),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
            $count++;
        }

        $this->command->info("Retail Task Master Forms seeded successfully! ({$count} forms)");
    }

    /**
     * Build a single form field in the exact shape the in-app form builder
     * (resources/views/retail/partials/form_builder.blade.php) produces.
     */
    private function field(string $key, string $label, string $type, array $extra = []): array
    {
        return array_merge([
            'key'         => $key,
            'label'       => $label,
            'type'        => $type,
            'required'    => false,
            'placeholder' => '',
            'options'     => [],
            'source'      => '',
        ], $extra);
    }
}
