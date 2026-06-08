<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;

class EmployeeDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-EmployeeManagement');
        $this->middleware('permission:EmployeeDashboard-Dashboard', ['only' => ['index']]);
    }

    public function index()
    {
        $totalEmployees    = Employee::count();
        $activeEmployees   = Employee::where('status', 'Active')->count();
        $inactiveEmployees = Employee::where('status', 'Inactive')->count();
        $totalDepartments  = Department::count();

        return view('employee.dashboard', compact(
            'totalEmployees',
            'activeEmployees',
            'inactiveEmployees',
            'totalDepartments'
        ));
    }
}
