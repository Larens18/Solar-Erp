<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            EmployeeRoleSeeder::class,
            PermissionSeeder::class,
            EmployeeSeeder::class,
            StateSeeder::class,
            DistrictSeeder::class,
            SpecializationSeeder::class,
            CityandStateSeeder::class,
            //CategorySeeder::class,
           // UnitSeeder::class,
           // BrandSeeder::class,
           // ItemMasterSeeder::class,
           // KitMasterSeeder::class,
            //KitItemSeeder::class,
            ContractorSeeder::class,
            DealerSeeder::class,
            GodownSeeder::class,
            CompanySettingSeeder::class,
            ProjectTypeSeeder::class,
            SchemeMasterSeeder::class,
            PhaseSeeder::class,
            ProjectNameMasterSeeder::class,
            ProjectTaskSeeder::class,
            RetailPhaseMasterSeeder::class,
            RetailTaskMasterSeeder::class,
            RetailTaskMasterFormSeeder::class,
            RetailProjectSeeder::class,
            RetailContactSeeder::class,
            RetailEngagementSeeder::class,
            // Government module masters + templates
            GovtPhaseMasterSeeder::class,
            GovtTaskMasterSeeder::class,
            GovtTaskMasterFormSeeder::class,
            GovtBomMasterSeeder::class,
            GovtProjectTemplateSeeder::class,
            EnquirySeeder::class,
            QuotationSeeder::class,
            SalesOrderSeeder::class,
            TermsOfPaymentsSeeder::class,
            TermsOfDeliverySeeder::class,
            SupplierSeeder::class,
            LeadSourceMasterSeeder::class,
            PlaceholderMasterSeeder::class,
            WhatsAppTemplateSeeder::class,
        ]);
    }
}
