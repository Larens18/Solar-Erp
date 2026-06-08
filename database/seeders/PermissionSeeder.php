<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // ==============================Tab=======================================//

        Permission::firstOrCreate(['name' => 'Tab-MainDashboard']);
        Permission::firstOrCreate(['name' => 'Tab-EmployeeManagement']);
        Permission::firstOrCreate(['name' => 'Tab-Dealer']);
        Permission::firstOrCreate(['name' => 'Tab-Retail&Commercial']);
        Permission::firstOrCreate(['name' => 'Tab-Govt']);

        // ----------------------------------------------------------------------------------//
        // ------------------------------ Main Dashboard ----------------------------------//
        // ----------------------------------------------------------------------------------//
        // Dashboard
        Permission::firstOrCreate(['name' => 'Dashboard']);

        // ---------------------------Partner Master--------------------------
        // -------------------------------Contractor------------------------//
        Permission::firstOrCreate(['name' => 'Contractor-Index']);
        Permission::firstOrCreate(['name' => 'Contractor-Create']);
        Permission::firstOrCreate(['name' => 'Contractor-Edit']);
        Permission::firstOrCreate(['name' => 'Contractor-View']);
        // Permission::firstOrCreate(['name' => 'Contractor-Delete']);
        Permission::firstOrCreate(['name' => 'Contractor-Active']);
        Permission::firstOrCreate(['name' => 'Contractor-Inactive']);

        // -------------------------------Supplier------------------------//
        Permission::firstOrCreate(['name' => 'Supplier-Index']);
        Permission::firstOrCreate(['name' => 'Supplier-Create']);
        Permission::firstOrCreate(['name' => 'Supplier-Edit']);
        Permission::firstOrCreate(['name' => 'Supplier-View']);
        // Permission::firstOrCreate(['name' => 'Supplier-Delete']);
        Permission::firstOrCreate(['name' => 'Supplier-Active']);
        Permission::firstOrCreate(['name' => 'Supplier-Inactive']);

        // -------------------------------Customer------------------------//
        Permission::firstOrCreate(['name' => 'Customer-Index']);
        Permission::firstOrCreate(['name' => 'Customer-Create']);
        Permission::firstOrCreate(['name' => 'Customer-Edit']);
        Permission::firstOrCreate(['name' => 'Customer-View']);
        // Permission::firstOrCreate(['name' => 'Customer-Delete']);
        Permission::firstOrCreate(['name' => 'Customer-Active']);
        Permission::firstOrCreate(['name' => 'Customer-Inactive']);

        // ----------------------------------Users------------------------------

        // User Management
        Permission::firstOrCreate(['name' => 'UserManagement-Index']);
        Permission::firstOrCreate(['name' => 'UserManagement-Create']);
        Permission::firstOrCreate(['name' => 'UserManagement-Edit']);
        Permission::firstOrCreate(['name' => 'UserManagement-View']);
        Permission::firstOrCreate(['name' => 'UserManagement-Inactive']);
        Permission::firstOrCreate(['name' => 'UserManagement-Active']);

        // Access Management
        Permission::firstOrCreate(['name' => 'AccessManagement-Index']);
        Permission::firstOrCreate(['name' => 'AccessManagement-Create']);
        Permission::firstOrCreate(['name' => 'AccessManagement-Edit']);
        Permission::firstOrCreate(['name' => 'AccessManagement-View']);
        Permission::firstOrCreate(['name' => 'AccessManagement-Delete']);

        // =======================================Storage Master================================

        // ------------------------------------Warehouse Master--------------------------------//
        Permission::firstOrCreate(['name' => 'Warehouse-Index']);
        Permission::firstOrCreate(['name' => 'Warehouse-Create']);
        Permission::firstOrCreate(['name' => 'Warehouse-Edit']);
        Permission::firstOrCreate(['name' => 'Warehouse-View']);
        Permission::firstOrCreate(['name' => 'Warehouse-Active']);
        Permission::firstOrCreate(['name' => 'Warehouse-Inactive']);

        // ------------------------------------Godown Master--------------------------------//
        Permission::firstOrCreate(['name' => 'Godown-Index']);
        Permission::firstOrCreate(['name' => 'Godown-Create']);
        Permission::firstOrCreate(['name' => 'Godown-Edit']);
        Permission::firstOrCreate(['name' => 'Godown-View']);
        Permission::firstOrCreate(['name' => 'Godown-Active']);
        Permission::firstOrCreate(['name' => 'Godown-Inactive']);

        // ====================================Settings======================================

        // ---------------------------------Company & Email----------------------------------//
        Permission::firstOrCreate(['name' => 'CompanySetting-Index']);
        Permission::firstOrCreate(['name' => 'CompanySetting-Update']);
        // Permission::firstOrCreate(['name' => 'Email-Index']);
        // Permission::firstOrCreate(['name' => 'Email-Edit']);

        // ------------------------------State Master---------------------------------//
        Permission::firstOrCreate(['name' => 'State-Index']);
        Permission::firstOrCreate(['name' => 'State-Create']);
        Permission::firstOrCreate(['name' => 'State-Edit']);
        Permission::firstOrCreate(['name' => 'State-View']);
        Permission::firstOrCreate(['name' => 'State-Active']);
        Permission::firstOrCreate(['name' => 'State-Inactive']);

        // ------------------------------District Master---------------------------------//
        Permission::firstOrCreate(['name' => 'District-Index']);
        Permission::firstOrCreate(['name' => 'District-Create']);
        Permission::firstOrCreate(['name' => 'District-Edit']);
        Permission::firstOrCreate(['name' => 'District-View']);
        Permission::firstOrCreate(['name' => 'District-Active']);
        Permission::firstOrCreate(['name' => 'District-Inactive']);

        // ------------------------------Specialization Master---------------------------------//
        Permission::firstOrCreate(['name' => 'Specialization-Index']);
        Permission::firstOrCreate(['name' => 'Specialization-Create']);
        Permission::firstOrCreate(['name' => 'Specialization-Edit']);
        Permission::firstOrCreate(['name' => 'Specialization-View']);
        Permission::firstOrCreate(['name' => 'Specialization-Active']);
        Permission::firstOrCreate(['name' => 'Specialization-Inactive']);

        // ------------------------------Location Lat Long Master---------------------------------//
        Permission::firstOrCreate(['name' => 'LocationLatLongMaster-Index']);
          Permission::firstOrCreate(['name' => 'LocationLatLongMaster-Create']);
            Permission::firstOrCreate(['name' => 'LocationLatLongMaster-Delete']);
        
        Permission::firstOrCreate(['name' => 'LocationLatLongMaster-Edit']);

        // ------------------------------Lead Source Master---------------------------------//
        Permission::firstOrCreate(['name' => 'LeadSource-Index']);
        Permission::firstOrCreate(['name' => 'LeadSource-Create']);
        Permission::firstOrCreate(['name' => 'LeadSource-Edit']);
        Permission::firstOrCreate(['name' => 'LeadSource-View']);
        Permission::firstOrCreate(['name' => 'LeadSource-Active']);
        Permission::firstOrCreate(['name' => 'LeadSource-Inactive']);


        // ----------------------------------------------------------------------------------//
        // ------------------------------ Dealer Tab -----------------------------------------//
        // ----------------------------------------------------------------------------------//

        // Dashboard
        Permission::firstOrCreate(['name' => 'DealerDashboard-Dashboard']);

        // ------------------------------ Dealer Master --------------------------------------//
        Permission::firstOrCreate(['name' => 'DealerMaster-Index']);
        Permission::firstOrCreate(['name' => 'DealerMaster-Create']);
        Permission::firstOrCreate(['name' => 'DealerMaster-Edit']);
        Permission::firstOrCreate(['name' => 'DealerMaster-View']);
        Permission::firstOrCreate(['name' => 'DealerMaster-Inactive']);
        Permission::firstOrCreate(['name' => 'DealerMaster-Active']);

        // ------------------------------ Sales Funnel  -----------------------------------------//

        // ------------------------------ Enquiry Master  -----------------------------------------//
        Permission::firstOrCreate(['name' => 'Enquiry-Index']);
        Permission::firstOrCreate(['name' => 'Enquiry-Create']);
        Permission::firstOrCreate(['name' => 'Enquiry-Edit']);
        Permission::firstOrCreate(['name' => 'Enquiry-View']);
        Permission::firstOrCreate(['name' => 'Enquiry-Lost']);
        Permission::firstOrCreate(['name' => 'Enquiry-Create-Quotation']);
        Permission::firstOrCreate(['name' => 'Enquiry-Follow-up']);

        // ------------------------------ Quotation Master  -----------------------------------------//
        Permission::firstOrCreate(['name' => 'Quotation-Index']);
        Permission::firstOrCreate(['name' => 'Quotation-Create']);
        Permission::firstOrCreate(['name' => 'Quotation-Edit']);
        Permission::firstOrCreate(['name' => 'Quotation-View']);
        Permission::firstOrCreate(['name' => 'Quotation-Revise']);
        Permission::firstOrCreate(['name' => 'Quotation-Pdf']);
        Permission::firstOrCreate(['name' => 'Quotation-Follow-up']);
        Permission::firstOrCreate(['name' => 'Quotation-Convert-Sales-Order']);
        Permission::firstOrCreate(['name' => 'Quotation-Rejected']);

        // ------------------------------ Follow-Up Master  -----------------------------------------//
        Permission::firstOrCreate(['name' => 'Follow-up-Index']);
        Permission::firstOrCreate(['name' => 'Follow-up-Create']);
        Permission::firstOrCreate(['name' => 'Follow-up-Edit']);
        Permission::firstOrCreate(['name' => 'Follow-up-View']);
        Permission::firstOrCreate(['name' => 'Follow-up-Delete']);

        // ------------------------------ Sales Order  -----------------------------------------//
        Permission::firstOrCreate(['name' => 'Sales-Order-Index']);
        Permission::firstOrCreate(['name' => 'Sales-Order-Create']);
        Permission::firstOrCreate(['name' => 'Sales-Order-Edit']);
        Permission::firstOrCreate(['name' => 'Sales-Order-View']);
        Permission::firstOrCreate(['name' => 'Sales-Order-Pdf']);
        Permission::firstOrCreate(['name' => 'Sales-Order-Delete']);
        Permission::firstOrCreate(['name' => 'Sales-Order-Approved']);
        Permission::firstOrCreate(['name' => 'Sales-Order-Dispatch']);
        Permission::firstOrCreate(['name' => 'Sales-Order-Change-Status']);

        // ------------------------------ Payment -----------------------------------------//
        Permission::firstOrCreate(['name' => 'Payment-Index']);
        Permission::firstOrCreate(['name' => 'Payment-Create']);
        Permission::firstOrCreate(['name' => 'Payment-Edit']);
        Permission::firstOrCreate(['name' => 'Payment-View']);
        Permission::firstOrCreate(['name' => 'Payment-Delete']);


        
        // .......................Inward ..............................
        Permission::firstOrCreate(['name' => 'Inward-Index']);
        Permission::firstOrCreate(['name' => 'Inward-Create']);
        Permission::firstOrCreate(['name' => 'Inward-Edit']);
        Permission::firstOrCreate(['name' => 'Inward-View']);
        // Permission::firstOrCreate(['name' => 'Inward-Delete']);

        // ------------------------------ Packing List -----------------------------------------//
        Permission::firstOrCreate(['name' => 'Packing-List-Index']);
        Permission::firstOrCreate(['name' => 'Packing-List-Create']);
        Permission::firstOrCreate(['name' => 'Packing-List-Edit']);
        Permission::firstOrCreate(['name' => 'Packing-List-View']);
        Permission::firstOrCreate(['name' => 'Packing-List-Delete']);

        // ------------------------------ BOM -----------------------------------------//
        Permission::firstOrCreate(['name' => 'Dealer-BOM-Index']);
        Permission::firstOrCreate(['name' => 'Dealer-BOM-Create']);
        Permission::firstOrCreate(['name' => 'Dealer-BOM-Edit']);
        Permission::firstOrCreate(['name' => 'Dealer-BOM-View']);
        Permission::firstOrCreate(['name' => 'Dealer-BOM-Delete']);

        // ===================================== Payment ===========================//

           // ------------------------------ Inventory Master-----------------------------------------//

        // ------------------------------ Item Store-----------------------------------------//
        Permission::firstOrCreate(['name' => 'ItemStore-Index']);
        Permission::firstOrCreate(['name' => 'ItemStore-Create']);
        Permission::firstOrCreate(['name' => 'ItemStore-Edit']);
        Permission::firstOrCreate(['name' => 'ItemStore-View']);
        Permission::firstOrCreate(['name' => 'ItemStore-Delete']);

     

        // ------------------------------ Stock Adjustment-----------------------------------------//
        Permission::firstOrCreate(['name' => 'StockAdjustment-Index']);
        Permission::firstOrCreate(['name' => 'StockAdjustment-Create']);
        // Permission::firstOrCreate(['name' => 'StockAdjustment-Edit']);
        Permission::firstOrCreate(['name' => 'StockAdjustment-View']);
        // Permission::firstOrCreate(['name' => 'StockAdjustment-Delete']);
        Permission::firstOrCreate(['name' => 'StockAdjustment-Add_opening_Stock']);

        // ------------------------------ Stock Transaction History-----------------------------------------//
        Permission::firstOrCreate(['name' => 'StockTransactionHistory-Index']);

     

          // ------------------------------ Dispatch -----------------------------------------//
        Permission::firstOrCreate(['name' => 'Dispatch-Index']);
        Permission::firstOrCreate(['name' => 'Dispatch-Create']);
        Permission::firstOrCreate(['name' => 'Dispatch-Edit']);
        Permission::firstOrCreate(['name' => 'Dispatch-View']);
        Permission::firstOrCreate(['name' => 'Dispatch-Delete']);


        // -----------------------------------Item Master---------------------------------------//

        Permission::firstOrCreate(['name' => 'ItemMaster-Index']);
        Permission::firstOrCreate(['name' => 'ItemMaster-Create']);
        Permission::firstOrCreate(['name' => 'ItemMaster-Edit']);
        Permission::firstOrCreate(['name' => 'ItemMaster-View']);
        Permission::firstOrCreate(['name' => 'ItemMaster-Delete']);
        Permission::firstOrCreate(['name' => 'ItemMaster-Active']);
        Permission::firstOrCreate(['name' => 'ItemMaster-Inactive']);
        Permission::firstOrCreate(['name' => 'ItemMaster-Change-Price']);

        // --------------------------Kit Master-------------------------------//
        Permission::firstOrCreate(['name' => 'KitMaster-Index']);
        Permission::firstOrCreate(['name' => 'KitMaster-Create']);
        Permission::firstOrCreate(['name' => 'KitMaster-Edit']);
        Permission::firstOrCreate(['name' => 'KitMaster-View']);
        Permission::firstOrCreate(['name' => 'KitMaster-Delete']);
        Permission::firstOrCreate(['name' => 'KitMaster-Active']);
        Permission::firstOrCreate(['name' => 'KitMaster-Inactive']);
        Permission::firstOrCreate(['name' => 'KitMaster-Change-Price']);

        // -----------------------------HSN Code Master----------------------//
        Permission::firstOrCreate(['name' => 'HSNCode-Index']);
        Permission::firstOrCreate(['name' => 'HSNCode-Create']);
        Permission::firstOrCreate(['name' => 'HSNCode-Edit']);
        Permission::firstOrCreate(['name' => 'HSNCode-View']);
        Permission::firstOrCreate(['name' => 'HSNCode-Delete']);
        Permission::firstOrCreate(['name' => 'HSNCode-Active']);
        Permission::firstOrCreate(['name' => 'HSNCode-Inactive']);

        // ------------------------Item Category Master-------------------------//
        Permission::firstOrCreate(['name' => 'ItemCategory-Index']);
        Permission::firstOrCreate(['name' => 'ItemCategory-Create']);
        Permission::firstOrCreate(['name' => 'ItemCategory-Edit']);
        Permission::firstOrCreate(['name' => 'ItemCategory-View']);
        Permission::firstOrCreate(['name' => 'ItemCategory-Delete']);
        Permission::firstOrCreate(['name' => 'ItemCategory-Active']);
        Permission::firstOrCreate(['name' => 'ItemCategory-Inactive']);

        // ------------------------Brand Master------------------------//
        Permission::firstOrCreate(['name' => 'Brand-Index']);
        Permission::firstOrCreate(['name' => 'Brand-Create']);
        Permission::firstOrCreate(['name' => 'Brand-Edit']);
        Permission::firstOrCreate(['name' => 'Brand-View']);
        Permission::firstOrCreate(['name' => 'Brand-Delete']);
        Permission::firstOrCreate(['name' => 'Brand-Active']);
        Permission::firstOrCreate(['name' => 'Brand-Inactive']);

        // ------------------------Unit Master------------------------//
        Permission::firstOrCreate(['name' => 'Unit-Index']);
        Permission::firstOrCreate(['name' => 'Unit-Create']);
        Permission::firstOrCreate(['name' => 'Unit-Edit']);
        Permission::firstOrCreate(['name' => 'Unit-View']);
        Permission::firstOrCreate(['name' => 'Unit-Delete']);
        Permission::firstOrCreate(['name' => 'Unit-Active']);
        Permission::firstOrCreate(['name' => 'Unit-Inactive']);

          // ------------------------------ Dispatch -----------------------------------------//
        Permission::firstOrCreate(['name' => 'Dispatch-Index']);
        Permission::firstOrCreate(['name' => 'Dispatch-Create']);
        Permission::firstOrCreate(['name' => 'Dispatch-Edit']);
        Permission::firstOrCreate(['name' => 'Dispatch-View']);
        Permission::firstOrCreate(['name' => 'Dispatch-Delete']);

        //================================Dealer Report==========================//

         Permission::firstOrCreate(['name' => 'Report-Sales_Dispatch']);

        // ------------------------------ WhatsApp Template -----------------------------------------//
        Permission::firstOrCreate(['name' => 'WhatsAppTemplate-Index']);
        Permission::firstOrCreate(['name' => 'WhatsAppTemplate-Create']);
        Permission::firstOrCreate(['name' => 'WhatsAppTemplate-Edit']);
        Permission::firstOrCreate(['name' => 'WhatsAppTemplate-View']);
        Permission::firstOrCreate(['name' => 'WhatsAppTemplate-Active']);
        Permission::firstOrCreate(['name' => 'WhatsAppTemplate-Inactive']);
        Permission::firstOrCreate(['name' => 'WhatsAppTemplate-Delete']);


        // ------------------------------ Retail Enquiry Master  -----------------------------------------//

          Permission::firstOrCreate(['name' => 'Retail-Dashboard']);
        // ------------------------------ Sales Funnel  -----------------------------------------//
        Permission::firstOrCreate(['name' => 'Retail-Enquiry-Index']);
        Permission::firstOrCreate(['name' => 'Retail-Enquiry-Create']);
        Permission::firstOrCreate(['name' => 'Retail-Enquiry-Edit']);
        Permission::firstOrCreate(['name' => 'Retail-Enquiry-View']);
        Permission::firstOrCreate(['name' => 'Retail-Enquiry-Lost']);
        Permission::firstOrCreate(['name' => 'Retail-Enquiry-Create-Quotation']);
        Permission::firstOrCreate(['name' => 'Retail-Enquiry-Follow-up']);

        // ------------------------------ Retail Quotation Master  -----------------------------------------//
        Permission::firstOrCreate(['name' => 'Retail-Quotation-Index']);
        Permission::firstOrCreate(['name' => 'Retail-Quotation-Create']);
        Permission::firstOrCreate(['name' => 'Retail-Quotation-Edit']);
        Permission::firstOrCreate(['name' => 'Retail-Quotation-View']);
        Permission::firstOrCreate(['name' => 'Retail-Quotation-Revise']);
        Permission::firstOrCreate(['name' => 'Retail-Quotation-Pdf']);
        Permission::firstOrCreate(['name' => 'Retail-Quotation-Follow-up']);
        Permission::firstOrCreate(['name' => 'Retail-Quotation-Convert-Sales-Order']);
        Permission::firstOrCreate(['name' => 'Retail-Quotation-Rejected']);

        // ------------------------------ Retail Follow-Up Master  -----------------------------------------//
        Permission::firstOrCreate(['name' => 'Retail-Follow-up-Index']);
        Permission::firstOrCreate(['name' => 'Retail-Follow-up-Create']);
        Permission::firstOrCreate(['name' => 'Retail-Follow-up-Edit']);
        Permission::firstOrCreate(['name' => 'Retail-Follow-up-View']);
        Permission::firstOrCreate(['name' => 'Retail-Follow-up-Delete']);

        // ------------------------------ Retail Sales Order  -----------------------------------------//
        Permission::firstOrCreate(['name' => 'Retail-Sales-Order-Index']);
        Permission::firstOrCreate(['name' => 'Retail-Sales-Order-Create']);
        Permission::firstOrCreate(['name' => 'Retail-Sales-Order-Edit']);
        Permission::firstOrCreate(['name' => 'Retail-Sales-Order-View']);
        Permission::firstOrCreate(['name' => 'Retail-Sales-Order-Delete']);
        Permission::firstOrCreate(['name' => 'Retail-Sales-Order-Pdf']);
        Permission::firstOrCreate(['name' => 'Retail-Sales-Order-Approved']);
        Permission::firstOrCreate(['name' => 'Retail-Sales-Order-Dispatch']);
        Permission::firstOrCreate(['name' => 'Retail-Sales-Order-ChangeStatus']);

        // ------------------------------ Retail Sales Order Payment  -----------------------------------------//
        Permission::firstOrCreate(['name' => 'Retail-SalesOrder-Payment-Index']);
        Permission::firstOrCreate(['name' => 'Retail-SalesOrder-Payment-Create']);
        Permission::firstOrCreate(['name' => 'Retail-SalesOrder-Payment-Edit']);
        Permission::firstOrCreate(['name' => 'Retail-SalesOrder-Payment-View']);
        Permission::firstOrCreate(['name' => 'Retail-SalesOrder-Payment-Delete']);
        Permission::firstOrCreate(['name' => 'Retail-SalesOrder-Payment-Pdf']);

        // ------------------------------ Retail Project Templates Master---------------------------------//
        Permission::firstOrCreate(['name' => 'Retail-Project-Templates-Index']);
        Permission::firstOrCreate(['name' => 'Retail-Project-Templates-Create']);
        Permission::firstOrCreate(['name' => 'Retail-Project-Templates-Edit']);
        Permission::firstOrCreate(['name' => 'Retail-Project-Templates-View']);
        Permission::firstOrCreate(['name' => 'Retail-Project-Templates-Active']);
        Permission::firstOrCreate(['name' => 'Retail-Project-Templates-Inactive']);

        // ------------------------------ Retail Phase Master---------------------------------//
        Permission::firstOrCreate(['name' => 'Retail-Phase-Master-Index']);
        Permission::firstOrCreate(['name' => 'Retail-Phase-Master-Create']);
        Permission::firstOrCreate(['name' => 'Retail-Phase-Master-Edit']);
        Permission::firstOrCreate(['name' => 'Retail-Phase-Master-View']);
        Permission::firstOrCreate(['name' => 'Retail-Phase-Master-Active']);
        Permission::firstOrCreate(['name' => 'Retail-Phase-Master-Inactive']);

        // ------------------------------ Retail Task Master---------------------------------//
        Permission::firstOrCreate(['name' => 'Retail-Task-Master-Index']);
        Permission::firstOrCreate(['name' => 'Retail-Task-Master-Create']);
        Permission::firstOrCreate(['name' => 'Retail-Task-Master-Edit']);
        Permission::firstOrCreate(['name' => 'Retail-Task-Master-View']);
        Permission::firstOrCreate(['name' => 'Retail-Task-Master-Active']);
        Permission::firstOrCreate(['name' => 'Retail-Task-Master-Inactive']);

        // ------------------------------ Retail BOM Master---------------------------------//
        Permission::firstOrCreate(['name' => 'Retail-BOM-Master-Index']);
        Permission::firstOrCreate(['name' => 'Retail-BOM-Master-Create']);
        Permission::firstOrCreate(['name' => 'Retail-BOM-Master-Edit']);
        Permission::firstOrCreate(['name' => 'Retail-BOM-Master-View']);
        Permission::firstOrCreate(['name' => 'Retail-BOM-Master-Active']);
        Permission::firstOrCreate(['name' => 'Retail-BOM-Master-Inactive']);


        // ------------------------------ Retail Contact Master---------------------------------//
        Permission::firstOrCreate(['name' => 'Retail-Contact-Index']);
        Permission::firstOrCreate(['name' => 'Retail-Contact-Create']);
        Permission::firstOrCreate(['name' => 'Retail-Contact-Edit']);
        Permission::firstOrCreate(['name' => 'Retail-Contact-View']);
        Permission::firstOrCreate(['name' => 'Retail-Contact-Active']);
        Permission::firstOrCreate(['name' => 'Retail-Contact-Inactive']);

          // ------------------------------ Retail Project Master---------------------------------//
        Permission::firstOrCreate(['name' => 'Retail-Project-Index']);
        Permission::firstOrCreate(['name' => 'Retail-Project-Create']);
        Permission::firstOrCreate(['name' => 'Retail-Project-Edit']);
        Permission::firstOrCreate(['name' => 'Retail-Project-View']);
        Permission::firstOrCreate(['name' => 'Retail-Project-Delete']);
        
        // ------------------------------ Retail Inbox---------------------------------//
        Permission::firstOrCreate(['name' => 'Retail-Inbox-Index']);

        // ------------------------------ Retail Project-BOM---------------------------------//
        Permission::firstOrCreate(['name' => 'Retail-Project-BOM-Index']);
        Permission::firstOrCreate(['name' => 'Retail-Project-BOM-View']);

        // ------------------------------ Retail Form Submission---------------------------------//
        Permission::firstOrCreate(['name' => 'Retail-Dispatch-Index']);
        Permission::firstOrCreate(['name' => 'Retail-Dispatch-Create']);
        Permission::firstOrCreate(['name' => 'Retail-Dispatch-Edit']);
        Permission::firstOrCreate(['name' => 'Retail-Dispatch-View']);
        Permission::firstOrCreate(['name' => 'Retail-Dispatch-Delete']);
        Permission::firstOrCreate(['name' => 'Retail-Dispatch-Approve']);
        Permission::firstOrCreate(['name' => 'Retail-Dispatch-PDF']);

        // ------------------------------ Employee Management Tab ---------------------------------//

        // Employee Dashboard
        Permission::firstOrCreate(['name' => 'EmployeeDashboard-Dashboard']);

        // ------------------------------ Employee Master ---------------------------------//
        Permission::firstOrCreate(['name' => 'EmployeeMaster-Index']);
        Permission::firstOrCreate(['name' => 'EmployeeMaster-Create']);
        Permission::firstOrCreate(['name' => 'EmployeeMaster-Edit']);
        Permission::firstOrCreate(['name' => 'EmployeeMaster-View']);
        Permission::firstOrCreate(['name' => 'EmployeeMaster-Active']);
        Permission::firstOrCreate(['name' => 'EmployeeMaster-Inactive']);

        // ------------------------------ Department Master ---------------------------------//
        Permission::firstOrCreate(['name' => 'Employee-DepartmentMaster-Index']);
        Permission::firstOrCreate(['name' => 'Employee-DepartmentMaster-Create']);
        Permission::firstOrCreate(['name' => 'Employee-DepartmentMaster-Edit']);
        Permission::firstOrCreate(['name' => 'Employee-DepartmentMaster-View']);
        Permission::firstOrCreate(['name' => 'Employee-DepartmentMaster-Active']);
        Permission::firstOrCreate(['name' => 'Employee-DepartmentMaster-Inactive']);

        // ------------------------------ Employee Task ---------------------------------//
        Permission::firstOrCreate(['name' => 'EmployeeTaskMgmt-Index']);
        Permission::firstOrCreate(['name' => 'EmployeeTaskMgmt-Create']);
        Permission::firstOrCreate(['name' => 'EmployeeTaskMgmt-Edit']);
        Permission::firstOrCreate(['name' => 'EmployeeTaskMgmt-View']);
        Permission::firstOrCreate(['name' => 'EmployeeTaskMgmt-Delete']);

        // ------------------------------ Employee Attendance ---------------------------------//
        Permission::firstOrCreate(['name' => 'EmployeeAttendance-Index']);
        Permission::firstOrCreate(['name' => 'EmployeeAttendance-Create']);
        Permission::firstOrCreate(['name' => 'EmployeeAttendance-Edit']);
        Permission::firstOrCreate(['name' => 'EmployeeAttendance-View']);

         // ------------------------------ Task Inbox---------------------------------//
        Permission::firstOrCreate(['name' => 'Employee-TaskInbox-Index']);


        $admin = Role::where('name', 'Admin')->first();
        $operator = Role::where('name', 'Operator')->first();

        $superAdmin = Role::where('name', 'Super Admin')->first();
        $permissions = Permission::all();

        $superAdmin->syncPermissions($permissions);

    }
}
