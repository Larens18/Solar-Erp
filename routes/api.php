<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DealerAuthController;
use App\Http\Controllers\Api\EmployeeAuthApiController;
use App\Http\Controllers\Api\EmployeeTaskApiController;
use App\Http\Controllers\Api\DealerEnquiryApiController;
use App\Http\Controllers\Api\ItemMasterApiController;
use App\Http\Controllers\Api\KitMasterApiController;
use App\Http\Controllers\Api\ItemKitPriceMasterApiController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\Api\DealerQuotationApiController;
use App\Http\Controllers\Api\DealerSalesOrderApiController;
use App\Http\Controllers\Api\DealerPaymentApiController;
use App\Http\Controllers\Api\DealerDashboardApiController;
use App\Http\Controllers\Api\EmployeeAttendanceLogApiController;
use Illuminate\Support\Facades\Route;

// Public auth   routes (no auth required)
Route::prefix('auth')->group(function () {

    // ── Login ──────────────────────────────────────────────────────
    Route::post('/login', [AuthController::class, 'login'])
        ->name('api.auth.login');

    // ── Dealer Login ───────────────────────────────────────────────
    Route::post('/dealer/login', [DealerAuthController::class, 'login'])
        ->name('api.dealer.login');

    // ── Employee Login ─────────────────────────────────────────────
    Route::post('/employee/login', [EmployeeAuthApiController::class, 'login'])
        ->name('api.employee.login');

    // ── Forgot Password (send reset link / OTP) ────────────────────
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])
        ->name('api.password.email')
        ->middleware('throttle:5,1');   // rate limit

    // ── Reset Password (after receiving link or OTP) ───────────────
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('api.password.reset')
        ->middleware('throttle:5,1');
});

// Protected routes (require valid token)
Route::middleware('auth:sanctum')->group(function () {

    // ── Dealer Dashboard Summary ───────────────────────────────────
    Route::get('/dealer/dashboard/summary', [DealerDashboardApiController::class, 'summary'])
        ->name('api.dealer.dashboard.summary');

    // ── Dealer Enquiries ───────────────────────────────────────────
    Route::get('/dealer/enquiries', [DealerEnquiryApiController::class, 'index'])
        ->name('api.dealer.enquiries.index');
    Route::post('/dealer/enquiries', [DealerEnquiryApiController::class, 'store'])
        ->name('api.dealer.enquiries.store');

    // ── Dealer Quotations ──────────────────────────────────────────
    Route::get('/dealer/quotations', [DealerQuotationApiController::class, 'index'])
        ->name('api.dealer.quotations.index');
    Route::get('/dealer/quotations/{id}', [DealerQuotationApiController::class, 'show'])
        ->name('api.dealer.quotations.show');
    Route::post('/dealer/quotations/{id}/action', [DealerQuotationApiController::class, 'action'])
        ->name('api.dealer.quotations.action');

    // ── Dealer Sales Orders ────────────────────────────────────────
    Route::get('/dealer/sales-orders', [DealerSalesOrderApiController::class, 'index'])
        ->name('api.dealer.sales-orders.index');
    Route::get('/dealer/sales-orders/{id}', [DealerSalesOrderApiController::class, 'show'])
        ->name('api.dealer.sales-orders.show');

    // ── Dealer Payments ────────────────────────────────────────────
    Route::get('/dealer/payments', [DealerPaymentApiController::class, 'index'])
        ->name('api.dealer.payments.index');
    Route::get('/dealer/payments/{id}', [DealerPaymentApiController::class, 'show'])
        ->name('api.dealer.payments.show');
    Route::post('/dealer/payments', [DealerPaymentApiController::class, 'store'])
        ->name('api.dealer.payments.store');
    Route::get('/dealer/sales-orders/{id}/payments', [DealerPaymentApiController::class, 'salesOrderPayments'])
        ->name('api.dealer.sales-orders.payments');

    // ── Dealer Profile ─────────────────────────────────────────────
    Route::get('/dealer/profile', [DealerAuthController::class, 'profile'])
        ->name('api.dealer.profile');
    Route::post('/dealer/change-password', [DealerAuthController::class, 'changePassword'])
        ->name('api.dealer.change-password');
    Route::post('/dealer/profile/update', [DealerAuthController::class, 'updateProfile'])
        ->name('api.dealer.profile.update');

    // ── Item Master ────────────────────────────────────────────────
    Route::get('/item-master', [ItemMasterApiController::class, 'index'])
        ->name('api.item-master.index');

    // ── Kit Master ─────────────────────────────────────────────────
    Route::get('/kit-master', [KitMasterApiController::class, 'index'])
        ->name('api.kit-master.index');

    // ── Item Price Master ──────────────────────────────────────────
    Route::get('/item-price-master', [ItemKitPriceMasterApiController::class, 'index'])
        ->name('api.item-price-master.index');

    // ── Employee Task Management ───────────────────────────────────
    Route::prefix('employee')->name('api.employee.')->group(function () {
        Route::post('/logout',                    [EmployeeAuthApiController::class, 'logout'])->name('logout');

        Route::get('/me',                         [EmployeeTaskApiController::class, 'me'])->name('me');
        Route::get('/mentionables',               [EmployeeTaskApiController::class, 'mentionables'])->name('mentionables');

        Route::get('/tasks',                      [EmployeeTaskApiController::class, 'index'])->name('tasks.index');
        Route::post('/tasks',                     [EmployeeTaskApiController::class, 'store'])->name('tasks.store');
        Route::get('/tasks/inbox',                [EmployeeTaskApiController::class, 'inbox'])->name('tasks.inbox');
        Route::get('/tasks/{task}',               [EmployeeTaskApiController::class, 'show'])->name('tasks.show');
        Route::put('/tasks/{task}',               [EmployeeTaskApiController::class, 'update'])->name('tasks.update');
        Route::post('/tasks/{task}/status',       [EmployeeTaskApiController::class, 'updateStatus'])->name('tasks.status');
        Route::get('/tasks/{task}/history',       [EmployeeTaskApiController::class, 'history'])->name('tasks.history');
        Route::get('/tasks/{task}/messages',      [EmployeeTaskApiController::class, 'messages'])->name('tasks.messages');
        Route::post('/tasks/{task}/messages',     [EmployeeTaskApiController::class, 'sendMessage'])->name('tasks.messages.send');
        Route::post('/tasks/{task}/mark-read',    [EmployeeTaskApiController::class, 'markRead'])->name('tasks.mark-read');

        // ── Employee Attendance Management ──────────────────────────────
        Route::get('/attendance',                 [EmployeeAttendanceLogApiController::class, 'index'])->name('attendance.index');
        Route::get('/attendance/day-wise',        [EmployeeAttendanceLogApiController::class, 'dayWise'])->name('attendance.day-wise');
        Route::get('/attendance/all',             [EmployeeAttendanceLogApiController::class, 'allAttendance'])->name('attendance.all');
        Route::post('/attendance',                [EmployeeAttendanceLogApiController::class, 'store'])->name('attendance.store');
        Route::get('/attendance/location-lat-long', [EmployeeAttendanceLogApiController::class, 'locationLatLong'])->name('attendance.location-lat-long');

        // ── Employee Profile Management ─────────────────────────────────
        Route::post('/change-password',           [EmployeeAuthApiController::class, 'changePassword'])->name('change-password');
        Route::post('/profile/update',            [EmployeeAuthApiController::class, 'updateProfile'])->name('profile.update');
    });

    // Route For Notification
    // FCM Token Update karne ka route
    Route::post('/update-fcm-token', [NotificationApiController::class, 'updateToken']);

    // 1. Get All Notifications (Filtered by Role: Warden/Student/Parent)
    Route::get('/notifications', [NotificationApiController::class, 'getNotifications']);
    // 2. Mark a Specific Notification as Read
    Route::post('/notifications/{id}/read', [NotificationApiController::class, 'markAsRead']);
    // 3. Delete a Single Notification
    Route::delete('/notifications/{id}', [NotificationApiController::class, 'delete']);
    // 4. Clear All Notifications
    Route::delete('/notifications/clear-all', [NotificationApiController::class, 'deleteAll']);
});
