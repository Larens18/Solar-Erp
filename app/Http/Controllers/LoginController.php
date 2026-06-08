<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function permissionRedirect(User $user, $section = null)
    {
        $mainDashboardRoutes = [
            'Dashboard' => 'dashboard',
            'Contractor-Index' => 'contractor.index',
            'Supplier-Index' => 'supplier.index',
            'Customer-Index' => 'customer.index',
            'UserManagement-Index' => 'users.index',
            'AccessManagement-Index' => 'roles.index',
            'Warehouse-Index' => 'warehouse.index',
            'Godown-Index' => 'godowns.index',
            'State-Index' => 'states.index',
            'CompanySetting-Index' => 'setting.company_create',
             'District-Index'         => 'districts.index',
            'Specialization-Index'   => 'specializations.index',
            'LocationLatLongMaster-Index' => 'location-lat-long-master.index',
            'LeadSource-Index'       => 'lead-sources.index',
             'StockTransactionHistory-Index' => 'stock-transactions.index',
            'ItemMaster-Index' => 'item-master.index',
            'KitMaster-Index' => 'kit-master.index',
            'HSNCode-Index' => 'hsn-masters.index',
            'ItemCategory-Index' => 'categories.index',
            'Brand-Index' => 'brands.index',
            'Unit-Index' => 'units.index',
            'ItemStore-Index' => 'item-store.index',
            'StockAdjustment-Index' => 'stock-adjustment.create'
        ];

        $dealerRoutes = [
            'DealerDashboard-Dashboard' => 'dealer.dashboard.dealer',
            'DealerMaster-Index' => 'dealer.index',
            'Enquiry-Index' => 'enquiry.index',
            'Quotation-Index' => 'quotation.index',
            'Follow-up-Index' => 'follow_up.index',
            'Sales-Order-Index' => 'sales-order.index',
            'Payment-Index' => 'dealer.sales-payment.index',
            'Inward-Index' => 'inward.index',
           
            'Dealer-BOM-Index'=> 'dealer-bom.index',
            'Dispatch-Index' => 'dispatch.index',
           
        ];

        $retailerRoutes = [
            'Retail-Dashboard' => 'dashboard',
            'Retail-Enquiry-Index' => 'enquiry.index',
            'Retail-Quotation-Index' => 'quotation.index',
            'Retail-Follow-up-Index' => 'follow-up.index',
            'Retail-Sales-Order-Index' => 'sales-order.index',
            'Retail-SalesOrder-Payment-Index' => 'sales-payment.index',
            'Retail-Project-Templates-Index' => 'project-master.index',
            'Retail-Phase-Master-Index' => 'phase-master.index',
            'Retail-Task-Master-Index' => 'task-master.index',
            'Retail-BOM-Master-Index' => 'bom-master.index',
            'Retail-Contact-Index' => 'contacts.index',
            'Retail-Project-Index' => 'engagements.index',
            'Retail-Inbox-Index' => 'inbox.index',
            'Retail-Project-BOM-Index' => 'project-boms.index',
            'Retail-Dispatch-Index' => 'dispatches.index',
        ];

        $employeeRoutes = [
            'EmployeeDashboard-Dashboard' => 'employee.dashboard',
            'EmployeeMaster-Index' => 'employees.index',
            'EmployeeAttendance-Index' => 'employee-attendance.index',
            'EmployeeTaskMgmt-Index' => 'employee.tasks.index',
            'Employee-TaskInbox-Index' => 'employee.tasks.inbox',
            'Employee-DepartmentMaster-Index' => 'department.index',
        ];

        // 1. Agar specific "Main Dashboard" tab se check aaya hai
        if ($section === 'main') {
            foreach ($mainDashboardRoutes as $permission => $route) {
                if ($user->can($permission) && \Route::has($route)) {
                    return redirect()->route($route);
                }
            }

            return redirect()->route('dashboard');
        }

        // 2. Agar specific "Dealer" tab se check aaya hai
        if ($section === 'dealer') {
            foreach ($dealerRoutes as $permission => $route) {
                if ($user->can($permission) && \Route::has($route)) {
                    return redirect()->route($route);
                }
            }

            return redirect()->route('dealer.dashboard.dealer');
        }
        // 2. Agar specific "Dealer" tab se check aaya hai
        if ($section === 'retail') {
            foreach ($retailerRoutes as $permission => $route) {
                if ($user->can($permission) && \Route::has($route)) {
                    return redirect()->route($route);
                }
            }

            return redirect()->route('retail.dashboard');
        }

        // 4. Agar specific "Employee" tab se check aaya hai
        if ($section === 'employee') {
            foreach ($employeeRoutes as $permission => $route) {
                if ($user->can($permission) && \Route::has($route)) {
                    return redirect()->route($route);
                }
            }

            return redirect()->route('employee.dashboard');
        }

        // 3. Global redirect (Jab login submit ho raha ho)
        $allRoutes = array_merge($mainDashboardRoutes, $dealerRoutes, $retailerRoutes, $employeeRoutes);
        foreach ($allRoutes as $permission => $route) {
            if ($user->can($permission) && \Route::has($route)) {
                return redirect()->route($route);
            }
        }

        return redirect()->route('dashboard');
    }

    // public function authenticate(Request $request)
    // {
    //     $credentials = $request->validate([
    //         'email' => ['required'],
    //         'password' => ['required'],
    //     ]);

    //     if (Auth::attempt($credentials)) {
    //         $request->session()->regenerate();
    //         return redirect('dashboard');
    //     }

    //     return back()->withErrors([
    //         'login' => 'Username and password incorrect.',
    //     ])->withInput($request->only('name'));
    // }

    public function login(Request $request)
    {
        // Destroy session completely
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $credentials = $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // Permission based redirect
            return $this->permissionRedirect(auth()->user());
        }

        return back()->withErrors([
            'login' => 'Username and password incorrect.',
        ])->withInput($request->only('email'));
    }

   public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        DB::disconnect();

        return redirect('/login');
    }
}
