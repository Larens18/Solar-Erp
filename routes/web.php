<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\CampaignGroupContactsController;
use App\Http\Controllers\CampaignReportController;
use App\Http\Controllers\CampaignsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanySettingController;
use App\Http\Controllers\ContractorController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Dealer\DealerDashboardController;
use App\Http\Controllers\Dealer\DealerReportController;
use App\Http\Controllers\DealerBomController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\DealerSalesOrderPaymentController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DispatchController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\EmployeeAttendanceLogController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDashboardController;
use App\Http\Controllers\EmployeeTaskController;
use App\Http\Controllers\EmployeeTaskInboxController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\GodownController;
use App\Http\Controllers\Government\GovtBomMasterController;
use App\Http\Controllers\Government\GovtDispatchController;
use App\Http\Controllers\Government\GovtPhaseMasterController;
use App\Http\Controllers\Government\GovtProjectController;
use App\Http\Controllers\Government\GovtProjectTemplateController;
use App\Http\Controllers\Government\GovtSiteController;
use App\Http\Controllers\Government\GovtSiteTaskFormController;
use App\Http\Controllers\Government\GovtTaskMasterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HsnMasterController;
use App\Http\Controllers\InwardController;
use App\Http\Controllers\ItemKitPriceMasterController;
use App\Http\Controllers\ItemMasterController;
use App\Http\Controllers\ItemStoreController;
use App\Http\Controllers\KitMasterController;
use App\Http\Controllers\LeadSourceMasterController;
use App\Http\Controllers\LocationLatLongMasterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MentionableController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PackinglistController;
use App\Http\Controllers\PhaseMasterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectNameMasterController;
use App\Http\Controllers\ProjectTypeController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\Retail\BomMasterController;
use App\Http\Controllers\Retail\FormDataSourceController;
use App\Http\Controllers\Retail\RetailAssignmentController;
use App\Http\Controllers\Retail\RetailContactController;
use App\Http\Controllers\Retail\RetailDashboardController;
use App\Http\Controllers\Retail\RetailDispatchController;
use App\Http\Controllers\Retail\RetailEngagementController;
use App\Http\Controllers\Retail\RetailEngagementInboxController;
use App\Http\Controllers\Retail\RetailEngagementTaskChatController;
use App\Http\Controllers\Retail\RetailEngagementTaskFormController;
use App\Http\Controllers\Retail\RetailFormSubmissionController;
use App\Http\Controllers\Retail\RetailPhaseMasterController;
use App\Http\Controllers\Retail\RetailProjectBomController;
use App\Http\Controllers\Retail\RetailProjectController;
use App\Http\Controllers\Retail\RetailTaskMasterController;
use App\Http\Controllers\RetailEnquiryController;
use App\Http\Controllers\RetailFollowUpController;
use App\Http\Controllers\RetailQuotationController;
use App\Http\Controllers\RetailSalesOrderController;
use App\Http\Controllers\RetailSalesOrderPaymentController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\SchemeMasterController;
use App\Http\Controllers\SpecializationController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\StockKitController;
use App\Http\Controllers\StockTransactionsController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TaskMasterController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\WhatsAppScheduleReminderController;
use App\Http\Controllers\WhatsAppSettingController;
use App\Http\Controllers\WhatsAppTemplateController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

Route::get('/quotation-quotationPdf/{id}/proforma-invoice', [QuotationController::class, 'quotationPdf'])->name('quotation.pdf');
Route::get('/sales-order-pdf/{id}', [SalesOrderController::class, 'salesOrderPdf'])->name('sales-order.pdf');
    Route::get('dispatch-pdf/{id}', [DispatchController::class, 'pdf'])->name('dispatch.pdf');


// WhatsApp Message Schedule Reminder logic URL/Route Cron Jop
Route::get('/cron/whatsapp/schedule-reminders', [WhatsAppScheduleReminderController::class, 'sendmessages'])->name('cron.whatsapp.schedule-reminders');

// Web route to trigger Auto-Absent attendance log generation manually or via web-cron
Route::get('/cron/attendance/auto-absent', function () {
    try {
        Artisan::call('attendance:auto-absent');
        $output = Artisan::output();

        return response('Cron Job Completed Successfully!<br><pre>'.e($output).'</pre>');
    } catch (Exception $e) {
        Log::error('Cron Web Route Error: '.$e->getMessage());

        return response('Cron Job Failed: '.e($e->getMessage()), 500);
    }
});
Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('login-post', [LoginController::class, 'login'])->name('login.submit');

Route::get('/logs', [HomeController::class, 'logs']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/edit-profile', [ProfileController::class, 'index'])->name('profile_edit');
    Route::post('/profile-update/{id}', [ProfileController::class, 'pro_update'])->name('profile_update');
    Route::post('/password-update/{id}', [ProfileController::class, 'password_reset'])->name('pass_update');

    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::post('/get_city_list', [HomeController::class, 'get_city_list'])->name('get_city_list');

    // ............................................Route For Notification............................................
    Route::get('/notifications', [NotificationController::class, 'notifications'])->name('notifications.index');
    Route::get('/notifications/mark-as-read-all', [NotificationController::class, 'markAsReadall'])->name('notifications.mark-as-read-all');
    Route::post('/notification/read', [NotificationController::class, 'markAsRead'])->name('notification.read');
    Route::delete('/notifications/clear-all', [NotificationController::class, 'clearAll'])->name('notifications.clearAll');
    Route::delete('/notification/delete', [NotificationController::class, 'delete'])
        ->name('notifications.delete');

    // ............................................user............................................
    Route::get('user', [UserController::class, 'index'])->name('users.index');
    Route::get('/user-create', [UserController::class, 'create'])->name('users.create');
    Route::post('user-store', [UserController::class, 'store'])->name('users.store');
    Route::get('user-show-{id}', [UserController::class, 'show'])->name('users.show');
    Route::get('user-edit-{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::put('user-update-{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/user-delete/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::delete('/user-resoter/{id}', [UserController::class, 'resoter'])->name('users.resoter');

    // ............................................role............................................
    Route::get('role', [RoleController::class, 'index'])->name('roles.index');
    Route::get('/role-create', [RoleController::class, 'create'])->name('roles.create');
    Route::post('role-store', [RoleController::class, 'store'])->name('roles.store');
    Route::get('role-show-{id}', [RoleController::class, 'show'])->name('roles.show');
    Route::get('role-edit-{id}', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('role-update-{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::get('/role-delete/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');

    // ............................................Brand............................................
    Route::resource('brands', BrandController::class);
    Route::post('brands/{id}/restore', [BrandController::class, 'restore'])->name('brands.restore');
    Route::delete('brands/{id}/force-delete', [BrandController::class, 'forceDelete'])->name('brands.force-delete');

    // ............................................Unit ............................................
    Route::resource('units', UnitController::class);
    Route::post('units/{id}/restore', [UnitController::class, 'restore'])->name('units.restore');
    Route::delete('units/{id}/force-delete', [UnitController::class, 'forceDelete'])->name('units.force-delete');

    // ............................................State Master Controller .............................................
    Route::resource('states', StateController::class);
    Route::post('states/{id}/restore', [StateController::class, 'restore'])->name('states.restore');
    Route::delete('states/{id}/force-delete', [StateController::class, 'forceDelete'])->name('states.force-delete');

    // ............................................District Master Controller .............................................
    Route::resource('districts', DistrictController::class);
    Route::post('districts/{id}/restore', [DistrictController::class, 'restore'])->name('districts.restore');
    Route::delete('districts/{id}/force-delete', [DistrictController::class, 'forceDelete'])->name('districts.force-delete');

    // ............................................Specialization Master Controller .............................................
    Route::resource('specializations', SpecializationController::class);
    Route::post('specializations/{id}/restore', [SpecializationController::class, 'restore'])->name('specializations.restore');
    Route::delete('specializations/{id}/force-delete', [SpecializationController::class, 'forceDelete'])->name('specializations.force-delete');

    // ............................................Category ............................................
    Route::resource('categories', CategoryController::class);
    Route::post('categories/{id}/restore', [CategoryController::class, 'restore'])->name('categories.restore');
    Route::delete('categories/{id}/force-delete', [CategoryController::class, 'forceDelete'])->name('categories.force-delete');

    // ............................................contractors. ............................................
    Route::resource('contractor', ContractorController::class);
    Route::post('contractor/{id}/restore', [ContractorController::class, 'restore'])->name('contractor.restore');
    Route::delete('contractor/{id}/force-delete', [ContractorController::class, 'forceDelete'])->name('contractor.force-delete');

    // ............................................Godown Controller .............................................
    Route::resource('godowns', GodownController::class);
    Route::post('godowns/{id}/restore', [GodownController::class, 'restore'])->name('godowns.restore');
    Route::delete('godowns/{id}/force-delete', [GodownController::class, 'forceDelete'])->name('godowns.force-delete');

    // ............................................Supplier Controller .............................................
    Route::resource('supplier', SupplierController::class);
    Route::post('supplier/{id}/restore', [SupplierController::class, 'restore'])->name('supplier.restore');

    // ............................................Customer Controller .............................................
    Route::resource('customer', CustomerController::class);
    Route::post('customer/{id}/restore', [CustomerController::class, 'restore'])->name('customer.restore');

    // ............................................Dealer Controller .............................................
    Route::resource('dealer', DealerController::class);
    Route::post('dealer/{id}/restore', [DealerController::class, 'restore'])->name('dealer.restore');

    // ............................................Warehouse Controller .............................................
    Route::resource('warehouse', WarehouseController::class);
    Route::post('warehouse/{id}/restore', [WarehouseController::class, 'restore'])->name('warehouse.restore');

    // ............................................Item Master Controller .............................................
    Route::resource('item-master', ItemMasterController::class);
    Route::post('item-master/{id}/restore', [ItemMasterController::class, 'restore'])->name('item-master.restore');
    Route::delete('item-master/{id}/force-delete', [ItemMasterController::class, 'forceDelete'])->name('item-master.force-delete');
    Route::post('item-master/{id}/update-price', [ItemMasterController::class, 'updatePrice'])->name('item-master.update-price');
    Route::get('/get-hsn-gst/{hsn_code}', [ItemMasterController::class, 'getHsnGst']);

    // ............................................Kit Master Controller .............................................
    Route::get('kit-master/export', [KitMasterController::class, 'exportExcel'])->name('kit-master.export');
    Route::resource('kit-master', KitMasterController::class);
    Route::post('kit-master/{id}/restore', [KitMasterController::class, 'restore'])->name('kit-master.restore');
    Route::delete('kit-master/{id}/force-delete', [KitMasterController::class, 'forceDelete'])->name('kit-master.force-delete');
    Route::post('kit-master/{id}/update-price', [KitMasterController::class, 'updatePrice'])->name('kit-master.update-price');
    Route::get('/get-itemkitpricemaster/{id}', [KitMasterController::class, 'get_itemkitpricemaster']);

    // ............................................Project Name Master Controller .............................................
    Route::resource('project-name-master', ProjectNameMasterController::class);
    Route::post('project-name-master/{id}/restore', [ProjectNameMasterController::class, 'restore'])->name('project-name-master.restore');
    Route::delete('project-name-master/{id}/force-delete', [ProjectNameMasterController::class, 'forceDelete'])->name('project-name-master.force-delete');

    // ............................................Project Type Controller .............................................
    Route::resource('project-type', ProjectTypeController::class);
    Route::post('project-type/{id}/restore', [ProjectTypeController::class, 'restore'])->name('project-type.restore');
    Route::delete('project-type/{id}/force-delete', [ProjectTypeController::class, 'forceDelete'])->name('project-type.force-delete');

    // ............................................Phase Master Controller .............................................
    Route::resource('phase-master', PhaseMasterController::class);
    Route::post('phase-master/{id}/restore', [PhaseMasterController::class, 'restore'])->name('phase-master.restore');
    Route::delete('phase-master/{id}/force-delete', [PhaseMasterController::class, 'forceDelete'])->name('phase-master.force-delete');

    // ............................................Scheme Master Controller .............................................
    Route::resource('scheme-master', SchemeMasterController::class);
    Route::post('scheme-master/{id}/restore', [SchemeMasterController::class, 'restore'])->name('scheme-master.restore');
    Route::delete('scheme-master/{id}/force-delete', [SchemeMasterController::class, 'forceDelete'])->name('scheme-master.force-delete');
    Route::post('scheme-master/{id}/status', [SchemeMasterController::class, 'status'])->name('scheme-master.status');

    // ............................................HSN Master Controller .............................................
    Route::resource('hsn-masters', HsnMasterController::class);
    Route::post('hsn-masters/{id}/restore', [HsnMasterController::class, 'restore'])->name('hsn-masters.restore');
    Route::delete('hsn-masters/{id}/force-delete', [HsnMasterController::class, 'forceDelete'])->name('hsn-masters.force-delete');

    // ........................................Employee Management Module..........................................
    Route::get('employee-management/dashboard', [EmployeeDashboardController::class, 'index'])->name('employee.dashboard');

    Route::resource('department', DepartmentController::class);
    Route::post('department/{id}/status', [DepartmentController::class, 'status'])->name('department.status');

    Route::get('employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('employees/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('employees', [EmployeeController::class, 'store'])->name('employees.store');
    Route::get('employees/{id}', [EmployeeController::class, 'show'])->name('employees.show');
    Route::get('employees/{id}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('employees/{id}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::post('employees/{id}/status', [EmployeeController::class, 'status'])->name('employees.status');

    // Employee Attendance Logs
    Route::resource('employee-attendance', EmployeeAttendanceLogController::class);

    // Employee Task Management
    Route::prefix('employee-management/tasks')->name('employee.tasks.')->group(function () {
        Route::get('/', [EmployeeTaskController::class, 'index'])->name('index');
        Route::get('inbox', [EmployeeTaskInboxController::class, 'index'])->name('inbox');
        Route::get('employee/{employee}', [EmployeeTaskController::class, 'board'])->name('board');
        Route::post('/', [EmployeeTaskController::class, 'store'])->name('store');
        Route::put('{task}', [EmployeeTaskController::class, 'update'])->name('update');
        Route::delete('{task}', [EmployeeTaskController::class, 'delete'])->name('delete');
        Route::post('{task}/restore', [EmployeeTaskController::class, 'restore'])->name('restore');
        Route::post('{task}/status', [EmployeeTaskController::class, 'updateStatus'])->name('update-status');
        Route::post('{task}/mark-read', [EmployeeTaskController::class, 'markRead'])->name('mark-read');
        Route::get('{task}', [EmployeeTaskController::class, 'show'])->name('show');
        Route::get('{task}/history', [EmployeeTaskController::class, 'history'])->name('history');
        Route::get('{task}/messages', [EmployeeTaskController::class, 'messages'])->name('messages');
        Route::post('{task}/messages', [EmployeeTaskController::class, 'sendMessage'])->name('messages.send');
    });

    // ........................................Retail & Commercial Module..........................................
    Route::prefix('retail')->name('retail.')->group(function () {
        Route::get('/dashboard', [RetailDashboardController::class, 'index'])->name('dashboard');

        // __RETAIL ENQUIRY
        Route::get('enquiry/export/excel', [RetailEnquiryController::class, 'exportExcel'])->name('enquiry.export');
        Route::get('enquiry/dealers-details/{id}', [RetailEnquiryController::class, 'getDealer'])->name('enquiry.getDealer');
        Route::get('enquiry/items-list', [RetailEnquiryController::class, 'getItemsList'])->name('enquiry.items-list');
        Route::get('enquiry/kits-list', [RetailEnquiryController::class, 'getKitsList'])->name('enquiry.kits-list');
        Route::resource('enquiry', RetailEnquiryController::class);
        Route::post('enquiry/{id}/restore', [RetailEnquiryController::class, 'restore'])->name('enquiry.restore');
        Route::post('enquiry/{enquiry}/followup', [RetailEnquiryController::class, 'storeFollowup'])->name('enquiry.followup.store');
        Route::get('enquiry/{id}/items', [RetailEnquiryController::class, 'getItems']);
        Route::delete('enquiry/attachment/{id}', [RetailEnquiryController::class, 'deleteAttachment'])->name('enquiry.attachment.delete');

        // __RETAIL __QUOTATION
        Route::resource('quotation', RetailQuotationController::class);
        Route::get('quotation/create/{enquiry?}', [RetailQuotationController::class, 'create'])->name('quotation.create');
        Route::get('quotation/{quotation}/revise', [RetailQuotationController::class, 'revise'])->name('quotation.revise');
        Route::post('quotation/{quotation}/revise_store', [RetailQuotationController::class, 'revise_store'])->name('quotation.revise_store');
        Route::get('quotation/{quotation}/convert', [RetailQuotationController::class, 'convert'])->name('quotation.convert');
        Route::get('get-enquiry/{id}', [RetailEnquiryController::class, 'getEnquiry']);
        Route::get('get-enquiry-full/{id}', [RetailEnquiryController::class, 'getEnquiryFullData']);
        Route::get('quotationPdf/{id}/proforma-invoice', [RetailQuotationController::class, 'quotationPdf'])->name('quotation.pdf');
        Route::delete('quotation/attachment/{id}', [RetailQuotationController::class, 'deleteAttachment'])->name('quotation.attachment.delete');
        Route::get('quotation/revisions/{enquiry_id}', [RetailQuotationController::class, 'getRevisions'])->name('quotation.revisions');

        // __RETAIL Follow Up
        Route::get('follow-up', [RetailFollowUpController::class, 'index'])->name('follow-up.index');
        Route::get('follow-up/create', [RetailFollowUpController::class, 'create'])->name('follow-up.create');
        Route::post('follow-up/store', [RetailFollowUpController::class, 'store'])->name('follow-up.store');
        Route::post('follow-up/get-data-client', [RetailFollowUpController::class, 'get_client_data'])->name('follow-up.get_data_client');
        Route::get('follow-up/edit/{id}', [RetailFollowUpController::class, 'edit'])->name('follow-up.edit');
        Route::post('follow-up/update/{id}', [RetailFollowUpController::class, 'update'])->name('follow-up.update');
        Route::get('follow-up/show/{id}', [RetailFollowUpController::class, 'show'])->name('follow-up.show');
        Route::delete('follow-up/delete/{id}', [RetailFollowUpController::class, 'delete'])->name('follow-up.delete');
        Route::get('follow-up-enquiry/{id}', [RetailFollowUpController::class, 'enquiry_follow_up'])->name('enquiry.follow_up');
        Route::get('follow-up-quotation/{id}', [RetailFollowUpController::class, 'quotation_follow_up'])->name('quotation.follow_up');

        // __RETAIL SALES ORDER
        Route::post('sales-order/change-status', [RetailSalesOrderController::class, 'changeStatus'])->name('sales-order.change-status');
        Route::get('sales-order/quotation/{id}/create', [RetailSalesOrderController::class, 'create'])->name('sales-order.quotation.create');
        Route::get('sales-order/direct/create/{quotation_id}', [RetailSalesOrderController::class, 'directCreate'])->name('sales-order.direct.create');
        Route::get('sales-order/approved/{id}', [RetailSalesOrderController::class, 'approved'])->name('sales-order.approved');
        Route::post('sales-order/dispatch', [RetailSalesOrderController::class, 'dispatch'])->name('sales-order.dispatch');
        Route::resource('sales-order', RetailSalesOrderController::class);
        Route::get('get-retail-quotations/{dealer_id}', [RetailSalesOrderController::class, 'getQuotations']);
        Route::get('sales-order-items/{id}', [RetailSalesOrderController::class, 'getItems']);
        Route::get('sales-order-pdf/{id}', [RetailSalesOrderController::class, 'salesOrderPdf'])->name('sales-order.pdf');
        Route::delete('sales-order/attachment/{id}', [RetailSalesOrderController::class, 'deleteAttachment'])->name('sales-order.attachment.delete');

        // __RETAIL SALES ORDER PAYMENT
        Route::resource('sales-payment', RetailSalesOrderPaymentController::class);
        Route::get('sales-payment-details/{id}', [RetailSalesOrderPaymentController::class, 'getSalesOrderPaymentDetails']);
        Route::get('retail-sales-orders/{contactId}', [RetailSalesOrderPaymentController::class, 'getRetailSalesOrders']);
        Route::get('sales-payment-pdf/{id}', [RetailSalesOrderPaymentController::class, 'pdf'])->name('sales-payment.pdf');

        // Project Template
        Route::resource('project-master', RetailProjectController::class);
        Route::post('project-master/{id}/status', [RetailProjectController::class, 'status'])->name('project-master.status');

        // Phase Master
        Route::resource('phase-master', RetailPhaseMasterController::class);
        Route::post('phase-master/{id}/status', [RetailPhaseMasterController::class, 'status'])->name('phase-master.status');
        Route::post('phase-master-quick-store', [RetailPhaseMasterController::class, 'quickStore'])->name('phase-master.quick-store');

        // Task Master
        Route::resource('task-master', RetailTaskMasterController::class);
        Route::post('task-master/{id}/status', [RetailTaskMasterController::class, 'status'])->name('task-master.status');
        Route::post('task-master-quick-store', [RetailTaskMasterController::class, 'quickStore'])->name('task-master.quick-store');
        Route::get('task-master/by-phase/{phaseId}', [RetailTaskMasterController::class, 'tasksByPhase'])->name('task-master.by-phase');

        // BOM Master (predefined bill of materials)
        Route::resource('bom-master', BomMasterController::class);
        Route::post('bom-master/{id}/status', [BomMasterController::class, 'status'])->name('bom-master.status');
        Route::get('bom-master/{id}/items', [BomMasterController::class, 'itemsJson'])->name('bom-master.items');

        // Contacts
        Route::resource('contacts', RetailContactController::class);
        Route::post('contacts/{id}/status', [RetailContactController::class, 'status'])->name('contacts.status');

        // Confirmed Projects (Engagements) - Projects
        Route::resource('engagements', RetailEngagementController::class);
        Route::get('engagements/{engagement}/phases/{phase}', [RetailEngagementController::class, 'showPhase'])->name('engagements.phases.show');
        Route::put('engagements/{engagement}/phases/{phase}', [RetailEngagementController::class, 'updatePhase'])->name('engagements.phases.update');

        // Engagement Task Chat / History (panel)
        Route::get('engagement-tasks/{task}/history', [RetailEngagementTaskChatController::class, 'history'])->name('engagement-tasks.history');
        Route::get('engagement-tasks/{task}/messages', [RetailEngagementTaskChatController::class, 'messages'])->name('engagement-tasks.messages');
        Route::post('engagement-tasks/{task}/messages', [RetailEngagementTaskChatController::class, 'send'])->name('engagement-tasks.messages.send');

        // My Inbox (chats / mentions across tasks)
        Route::get('inbox', [RetailEngagementInboxController::class, 'index'])->name('inbox.index');

        // Employee / Contractor assignment + tracking side panel
        // ({type} = engagement | phase | task)
        Route::get('assignments/{type}/{id}', [RetailAssignmentController::class, 'show'])->name('assignments.show');
        Route::post('assignments/{type}/{id}', [RetailAssignmentController::class, 'update'])->name('assignments.update');

        // Per-task dynamic form (schema + submission)
        Route::get('engagement-tasks/{task}/form', [RetailEngagementTaskFormController::class, 'show'])->name('engagement-tasks.form.show');
        Route::post('engagement-tasks/{task}/form', [RetailEngagementTaskFormController::class, 'submit'])->name('engagement-tasks.form.submit');

        // Form submissions index (cross-project filterable)
        Route::get('form-submissions', [RetailFormSubmissionController::class, 'index'])->name('form-submissions.index');
        Route::get('form-submissions/project/{engagement}', [RetailFormSubmissionController::class, 'project'])->name('form-submissions.project');

        // Master-table options for "linked dropdown" form fields
        Route::get('form-data-sources/{source}', [FormDataSourceController::class, 'options'])->name('form-data-sources.options');

        // Project BOM index (BOM captured on each project's BOM task)
        Route::get('project-boms', [RetailProjectBomController::class, 'index'])->name('project-boms.index');
        Route::get('project-boms/{id}', [RetailProjectBomController::class, 'show'])->name('project-boms.show');

        // Dispatch (partial dispatches against the project BOM)
        Route::get('dispatches', [RetailDispatchController::class, 'index'])->name('dispatches.index');
        Route::get('dispatches/{id}', [RetailDispatchController::class, 'show'])->name('dispatches.show');
        Route::get('dispatches/{id}/pdf', [RetailDispatchController::class, 'pdf'])->name('dispatches.pdf');
        Route::put('dispatches/{dispatchId}', [RetailDispatchController::class, 'update'])->name('dispatches.update');
        Route::post('dispatches/{dispatchId}/approve', [RetailDispatchController::class, 'approve'])->name('dispatches.approve');
        Route::get('engagement-tasks/{taskId}/dispatch/picklist', [RetailDispatchController::class, 'picklist'])->name('dispatches.picklist');
        Route::post('engagement-tasks/{taskId}/dispatch', [RetailDispatchController::class, 'store'])->name('dispatches.store');
    });

    // Mentionable autocomplete (config-driven)
    Route::get('mentionables/search', [MentionableController::class, 'search'])
        ->name('mentionables.search');

    // ............................................Task Master Controller .............................................
    Route::resource('task-master', TaskMasterController::class);
    Route::post('task-master/{id}/restore', [TaskMasterController::class, 'restore'])->name('task-master.restore');
    Route::delete('task-master/{id}/force-delete', [TaskMasterController::class, 'forceDelete'])->name('task-master.force-delete');

    // __ENQUIRY
    Route::get('enquiry/export/excel', [EnquiryController::class, 'exportExcel'])->name('enquiry.export');
    Route::get('enquiry/dealers-details/{id}', [EnquiryController::class, 'getDealer'])->name('enquiry.getDealer');
    Route::get('enquiry/items-list', [EnquiryController::class, 'getItemsList'])->name('enquiry.items-list');
    Route::get('enquiry/kits-list', [EnquiryController::class, 'getKitsList'])->name('enquiry.kits-list');
    Route::resource('enquiry', EnquiryController::class);
    Route::post('enquiry/{id}/restore', [EnquiryController::class, 'restore'])->name('enquiry.restore');
    Route::post('enquiry/{enquiry}/followup', [EnquiryController::class, 'storeFollowup'])->name('enquiry.followup.store');
    Route::get('/enquiry/{id}/items', [EnquiryController::class, 'getItems']);
    Route::delete('/enquiry/attachment/{id}', [EnquiryController::class, 'deleteAttachment'])->name('enquiry.attachment.delete');

    // __QUOTATION
    Route::resource('quotation', QuotationController::class);
    Route::get('/quotation/create/{enquiry?}', [QuotationController::class, 'create'])->name('quotation.create');
    Route::get('/quotation/{quotation}/revise', [QuotationController::class, 'revise'])->name('quotation.revise');
    Route::post('/quotation/{quotation}/revise_store', [QuotationController::class, 'revise_store'])->name('quotation.revise_store');

    Route::get('/quotation/{quotation}/convert', [QuotationController::class, 'convert'])->name('quotation.convert');
    Route::get('/get-enquiry/{id}', [EnquiryController::class, 'getEnquiry']);

    Route::delete('/quotation/attachment/{id}', [QuotationController::class, 'deleteAttachment'])->name('quotation.attachment.delete');
    Route::get('/quotation/{id}/whatsapp-details', [QuotationController::class, 'whatsappDetails']);
    Route::post('/quotation/send-whatsapp', [QuotationController::class, 'send_whatsapp'])->name('quotation.send_whatsapp');

    // ..................................................Follow Up..................................................
    Route::get('/follow_up', [FollowUpController::class, 'index'])->name('follow_up.index');
    Route::get('/follow_up_create', [FollowUpController::class, 'create'])->name('follow_up.create');
    Route::post('/follow_up_store', [FollowUpController::class, 'store'])->name('follow_up.store');
    Route::post('/get_data_client', [FollowUpController::class, 'get_client_data'])->name('get_data_client');
    Route::get('/follow_up/edit/{id}', [FollowUpController::class, 'edit'])->name('follow_up.edit');
    Route::post('/follow_up/update/{id}', [FollowUpController::class, 'update'])->name('follow_up.update');
    Route::get('/follow_up_show/{id}', [FollowUpController::class, 'show'])->name('follow_up.show');
    Route::delete('follow_up/delete/{id}', [FollowUpController::class, 'delete'])->name('follow_up.delete');
    Route::get('/follow_up-enquiry/{id}', [FollowUpController::class, 'enquiry_follow_up'])->name('enquiry.follow_up');
    Route::get('/follow_up-quotation/{id}', [FollowUpController::class, 'quotation_follow_up'])->name('quotation.follow_up');

    // ............................................Sales Order............................................
    Route::post('/sales-order/change-status', [SalesOrderController::class, 'changeStatus'])->name('sales-order.change-status');
    Route::get('/sales-order/quotation/{id}/create', [SalesOrderController::class, 'create'])->name('sales-order.quotation.create');
    Route::get('/sales-order/direct/create/{quotation_id}', [SalesOrderController::class, 'directCreate'])->name('sales-order.direct.create');
    Route::get('/sales-order/approved/{id}', [SalesOrderController::class, 'approved'])->name('sales-order.approved');
    Route::resource('sales-order', SalesOrderController::class);
    Route::get('/get-quotations/{dealer_id}', [SalesOrderController::class, 'getQuotations'])->name('get-quotations');
    Route::get('/get-sales-orders/{dealer_id}', [SalesOrderController::class, 'getSalesOrders'])->name('get-sales-orders');
    Route::get('/get-sales-order-items/{sales_order_id}', [SalesOrderController::class, 'getSalesOrderItems'])->name('get-sales-order-items');
    Route::get('/check-sales-order-items-for-bom-creation/{sales_order_id}', [SalesOrderController::class, 'checkSalesOrderItemsForBomCreation'])->name('check-sales-order-items-for-bom-creation');
    Route::get('/sales-order-items/{id}', [SalesOrderController::class, 'getItems']);
    Route::delete('/sales-order/attachment/{id}', [SalesOrderController::class, 'deleteAttachment'])->name('sales-order.attachment.delete');
    Route::get('/sales-order/{id}/whatsapp-details', [SalesOrderController::class, 'whatsappDetails']);

    Route::post('/sales-order/send-whatsapp', [SalesOrderController::class, 'send_whatsapp'])->name('sales-order.send_whatsapp');

    // ............................................ Company Setting............................................
    Route::get('/setting', [CompanySettingController::class, 'index'])->name('setting.company_create');
    Route::post('company-edit', [CompanySettingController::class, 'update'])->name('setting.company_update');

    // ..............................................Government Projects Module ......................................
    Route::prefix('government')->name('government.')->group(function () {
        // Dashboard (landing page for the GOVT tab)
        Route::get('dashboard', [\App\Http\Controllers\Government\GovtDashboardController::class, 'index'])
            ->name('dashboard');

        // Masters (separate from retail — no mixing)
        Route::resource('phase-master', GovtPhaseMasterController::class)
            ->except(['show']);
        Route::post('phase-master/{id}/status', [GovtPhaseMasterController::class, 'status'])
            ->name('phase-master.status');
        Route::post('phase-master-quick-store', [GovtPhaseMasterController::class, 'quickStore'])
            ->name('phase-master.quick-store');

        Route::resource('task-master', GovtTaskMasterController::class)
            ->except(['show']);
        Route::post('task-master/{id}/status', [GovtTaskMasterController::class, 'status'])
            ->name('task-master.status');
        Route::get('task-master/by-phase/{phaseId}', [GovtTaskMasterController::class, 'tasksByPhase'])
            ->name('task-master.by-phase');

        // Project Master (template)
        Route::resource('project-master', GovtProjectTemplateController::class);
        Route::post('project-master/{id}/status', [GovtProjectTemplateController::class, 'status'])
            ->name('project-master.status');

        // BOM Master
        Route::resource('bom-master', GovtBomMasterController::class);
        Route::post('bom-master/{id}/status', [GovtBomMasterController::class, 'status'])
            ->name('bom-master.status');
        Route::get('bom-master/{id}/items', [GovtBomMasterController::class, 'itemsJson'])
            ->name('bom-master.items');

        // Government Projects (each holds many sites)
        Route::resource('projects', GovtProjectController::class);

        // Per-project hierarchical reports (Project → Site → items)
        Route::get('projects/{project}/forms', [\App\Http\Controllers\Government\GovtProjectReportController::class, 'forms'])
            ->name('projects.forms');
        Route::get('projects/{project}/boms', [\App\Http\Controllers\Government\GovtProjectReportController::class, 'boms'])
            ->name('projects.boms');
        Route::get('projects/{project}/dispatches', [\App\Http\Controllers\Government\GovtProjectReportController::class, 'dispatches'])
            ->name('projects.dispatches');

        // Dynamic project report (matrix view + AJAX data + PDF/Excel exports)
        Route::get('projects/{project}/report', [\App\Http\Controllers\Government\GovtReportController::class, 'index'])
            ->name('projects.report');
        Route::get('projects/{project}/report/data', [\App\Http\Controllers\Government\GovtReportController::class, 'data'])
            ->name('projects.report.data');
        Route::get('projects/{project}/report/pdf', [\App\Http\Controllers\Government\GovtReportController::class, 'pdf'])
            ->name('projects.report.pdf');
        Route::get('projects/{project}/report/excel', [\App\Http\Controllers\Government\GovtReportController::class, 'excel'])
            ->name('projects.report.excel');

        // Build-your-own (dynamic) report builder — pivot / detailed list + PDF/Excel
        Route::get('projects/{project}/report-builder', [\App\Http\Controllers\Government\GovtDynamicReportController::class, 'index'])
            ->name('projects.report-builder');
        Route::get('projects/{project}/report-builder/data', [\App\Http\Controllers\Government\GovtDynamicReportController::class, 'data'])
            ->name('projects.report-builder.data');
        Route::get('projects/{project}/report-builder/pdf', [\App\Http\Controllers\Government\GovtDynamicReportController::class, 'pdf'])
            ->name('projects.report-builder.pdf');
        Route::get('projects/{project}/report-builder/excel', [\App\Http\Controllers\Government\GovtDynamicReportController::class, 'excel'])
            ->name('projects.report-builder.excel');
        Route::post('projects/{project}/report-builder/save', [\App\Http\Controllers\Government\GovtDynamicReportController::class, 'save'])
            ->name('projects.report-builder.save');
        Route::delete('projects/{project}/report-builder/{report}', [\App\Http\Controllers\Government\GovtDynamicReportController::class, 'destroy'])
            ->name('projects.report-builder.delete');

        // Sites under a project (+ bulk ops + Excel import/export)
        Route::get('sites/import-template', [GovtSiteController::class, 'importTemplate'])
            ->name('sites.import-template');
        Route::post('projects/{project}/sites', [GovtSiteController::class, 'store'])
            ->name('projects.sites.store');
        Route::delete('projects/{project}/sites/{site}', [GovtSiteController::class, 'destroy'])
            ->name('projects.sites.destroy');
        Route::post('projects/{project}/sites/bulk-status', [GovtSiteController::class, 'bulkStatus'])
            ->name('projects.sites.bulk-status');
        Route::post('projects/{project}/sites/bulk-assign', [GovtSiteController::class, 'bulkAssign'])
            ->name('projects.sites.bulk-assign');
        Route::post('projects/{project}/sites/import', [GovtSiteController::class, 'import'])
            ->name('projects.sites.import');
        Route::get('projects/{project}/sites/export', [GovtSiteController::class, 'export'])
            ->name('projects.sites.export');

        // Per-site management (phases / tasks / assignment)
        Route::get('projects/{project}/sites/{site}/manage', [GovtSiteController::class, 'manage'])
            ->name('projects.sites.manage');
        Route::put('projects/{project}/sites/{site}/manage', [GovtSiteController::class, 'updateManage'])
            ->name('projects.sites.manage.update');

        // Per-site task dynamic form (schema + submission)
        Route::get('site-tasks/{task}/form', [GovtSiteTaskFormController::class, 'show'])
            ->name('site-tasks.form.show');
        Route::post('site-tasks/{task}/form', [GovtSiteTaskFormController::class, 'submit'])
            ->name('site-tasks.form.submit');
        Route::get('task-attachments/{id}/download', [GovtSiteTaskFormController::class, 'downloadAttachment'])
            ->name('task-attachments.download');
        Route::delete('task-attachments/{id}', [GovtSiteTaskFormController::class, 'deleteAttachment'])
            ->name('task-attachments.delete');

        // Per-site dispatch (against the site BOM)
        Route::get('site-tasks/{task}/dispatch/picklist', [GovtDispatchController::class, 'picklist'])
            ->name('dispatches.picklist');
        Route::post('site-tasks/{task}/dispatch', [GovtDispatchController::class, 'store'])
            ->name('dispatches.store');
        Route::put('dispatches/{dispatch}', [GovtDispatchController::class, 'update'])
            ->name('dispatches.update');
        Route::post('dispatches/{dispatch}/approve', [GovtDispatchController::class, 'approve'])
            ->name('dispatches.approve');
        Route::get('dispatches/{dispatch}/pdf', [GovtDispatchController::class, 'pdf'])
            ->name('dispatches.pdf');
    });

    // ..............................................Dealer Dashboard ......................................
    Route::prefix('new-dealer')->name('dealer.')->group(function () {

        Route::get('/dashboard-dealer', [DealerDashboardController::class, 'index'])->name('dashboard.dealer');
        Route::get('sales-payment/{id}/pdf', [DealerSalesOrderPaymentController::class, 'pdf'])->name('sales-payment.pdf');
        Route::resource('sales-payment', DealerSalesOrderPaymentController::class);
        Route::resource('packing-lists', PackinglistController::class);

        // BOM routes - specific routes before resource
        Route::get('bom/search/items', [DealerBomController::class, 'searchItems'])->name('bom.search-items');
        Route::get('bom/kit/{kitId}/expand', [DealerBomController::class, 'expandKit'])->name('bom.expand-kit');
        Route::get('bom/{bom}/items', [DealerBomController::class, 'getBomItems']);
        Route::resource('bom', DealerBomController::class);

        // Sales Dispatch Report Route
        Route::get('reports/sales-dispatch', [DealerReportController::class, 'salesDispatchReport'])->name('reports.sales-dispatch');
        Route::get('reports/sales-dispatch/get-options', [DealerReportController::class, 'getFilterOptions'])->name('reports.sales-dispatch.get-options');
    });
    // Route::resource('item_kit_price_master', ItemKitPriceMasterController::class);

    Route::resource('location-lat-long-master', LocationLatLongMasterController::class);
    //  .................................Sales Order Payment  ......................................................................
    Route::get('/get-dealer-sales-orders/{dealerId}', [DealerSalesOrderPaymentController::class, 'getDealerSalesOrders']);
    Route::get('/get-sales-order-payment-details/{id}', [DealerSalesOrderPaymentController::class, 'getSalesOrderPaymentDetails']);

    Route::get('/get-enquiry-full/{id}', [EnquiryController::class, 'getEnquiryFullData']);

    Route::get('/quotation/revisions/{enquiry_id}', [QuotationController::class, 'getRevisions']);

    Route::get('/get-quotation-edit-data/{enquiry_id}', [QuotationController::class, 'getQuotationEditData']);

    // ...........................................Item Store ..............................................
    Route::resource('item-store', ItemStoreController::class);
    Route::get('/get-item-stock/{id}', [ItemStoreController::class, 'getItemStock']);

    // .............................................Stock Transactions..................................................
    Route::resource('stock-transactions', StockTransactionsController::class);

    // ..........................................Stock Kit..............................................................
    Route::resource('stock-kit', StockKitController::class);

    // ...........................................Stock Adjustment ................................................................
    Route::resource('stock-adjustment', StockAdjustmentController::class);
    Route::get('stock-adjustment-items', [StockAdjustmentController::class, 'getItems'])->name('stock-adjustment.items');

    // ...........................................Inward ................................................................
    Route::resource('inward', InwardController::class);
    Route::get('inward-data', [InwardController::class, 'getData'])
        ->name('inward.data');

    // ...........................................Inward ................................................................
    Route::resource('dispatch', DispatchController::class);
    Route::get('/dispatch/{id}/items', [DispatchController::class, 'items'])->name('dispatch.items');
    Route::delete('/dispatch-attachment/{id}', [DispatchController::class, 'deleteAttachment'])->name('dispatch.attachment.delete');
    Route::get('/dispatch/{id}/whatsapp-details', [DispatchController::class, 'whatsappDetails']);
    Route::post('/dispatch/send-whatsapp', [DispatchController::class, 'send_whatsapp'])->name('dispatch.send_whatsapp');

    // ............................................Lead Source Master Controller .............................................
    Route::resource('lead-source-master', LeadSourceMasterController::class);
    Route::post('lead-source-master/{id}/status', [LeadSourceMasterController::class, 'status'])->name('lead-source-master.status');

    // ............................................WhatsApp Template Controller .............................................
    Route::resource('whatsapp-templates', WhatsAppTemplateController::class);
    Route::post('whatsapp-templates/{id}/toggle-status', [WhatsAppTemplateController::class, 'toggleStatus'])->name('whatsapp-templates.toggle-status');
    Route::get('whatsapp-templates-sync-message-templates', [WhatsAppTemplateController::class, 'sync_message_templates'])->name('whatsapp-templates.sync-message-templates');

    // .............................................Campaign Group Contacts.........................................................
    Route::resource('campaign-group-contacts', CampaignGroupContactsController::class);
    Route::get('campaign-group-contacts/{id}/contacts', [CampaignGroupContactsController::class, 'contacts'])->name('campaign-group-contacts.contacts');
    Route::post('campaign-group-contacts/{id}/restore', [CampaignGroupContactsController::class, 'restore'])->name('campaign-group-contacts.restore');

    // .............................................Campaign Master.................................................................
    Route::resource('campaigns', CampaignsController::class);
    Route::post('campaigns/{id}/restore', [CampaignsController::class, 'restore'])->name('campaigns.restore');
    Route::post('campaigns/{id}/send', [CampaignsController::class, 'sendCampaign'])->name('campaigns.send');
    Route::get('campaigns/{id}/contacts', [CampaignsController::class, 'contacts'])->name('campaigns.contacts');
    Route::post('/campaigns/schedule', [CampaignsController::class, 'scheduleCampaign'])->name('campaigns.schedule');

    // ..............................................campaigns Report................................................................
    Route::get('/campaigns-index/report', [CampaignReportController::class, 'index'])->name('campaigns.report');
    Route::post('/campaign-report-filter', [CampaignReportController::class, 'campaignReport'])->name('campaign.report.filter');

    Route::get('/dealer-whatsapp-log-report-index', [CampaignReportController::class, 'dealer_report'])->name('dealer-whatsapp-log.report');
    Route::post('/dealer-whatsapp-log-report-filter', [CampaignReportController::class, 'dealerReport'])->name('dealer-whatsapp-log.report.filter');

    // ..............................................WhatsApp Setting ................................................................
    Route::get('/whatsapp-setting', [WhatsAppSettingController::class, 'index'])->name('whatsapp.setting');
    Route::post('/whatsapp-setting/update', [WhatsAppSettingController::class, 'update'])->name('whatsapp-setting.update');

    // .................................................Campaign Schedule & Reminder .................................................
    Route::get('/campaign-schedule-reminders', [WhatsAppScheduleReminderController::class, 'index'])->name('campaign-schedule-reminders.index');
    Route::post('/campaigns.reschedule', [WhatsAppScheduleReminderController::class, 'reschedule'])->name('campaign-schedule-reminders.reschedule');
    Route::post('/campaign-schedule-cancel', [WhatsAppScheduleReminderController::class, 'cancel'])->name('campaign-schedule-reminders.cancel');
    Route::get('/campaign-contact-status', [WhatsAppScheduleReminderController::class, 'contactStatus'])->name('campaign-contact-status');

});

require __DIR__.'/auth.php';
