<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-EmployeeManagement');
        $this->middleware('permission:EmployeeMaster-Index', ['only' => ['index']]);
        $this->middleware('permission:EmployeeMaster-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:EmployeeMaster-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:EmployeeMaster-View', ['only' => ['show']]);
        $this->middleware('permission:EmployeeMaster-Active|EmployeeMaster-Inactive', ['only' => ['status']]);
    }

    public function index()
    {
        $employees = Employee::with(['department', 'user'])
            ->orderByRaw("status = 'Inactive'") // non-deleted/Active first, Inactive last
            ->orderBy('created_at', 'desc')    // latest first
            ->get();
        return view('employee.index', compact('employees'));
    }

    public function create()
    {
        $departments = Department::where('status', 'Active')->orderBy('name')->get();
        $roles       = Role::pluck('name', 'name')->all();
        $nextEmployeeId = Employee::generateEmployeeId();

        return view('employee.create', compact('departments', 'roles', 'nextEmployeeId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'       => 'required|string|max:255',
            'last_name'        => 'nullable|string|max:255',
            'mobile'           => 'required|digits:10|unique:users,mobile|unique:employees,mobile',
            'email'            => 'required|email|max:255|unique:users,email|unique:employees,email',
            'gender'           => 'nullable|in:Male,Female,Other',
            'dob'              => 'nullable|date',
            'remark'           => 'nullable|string',
            'address'          => 'nullable|string',
            'department_id'    => 'required|exists:departments,id',
            'designation'      => 'required|string|max:255',
            'role'             => 'required|string|exists:roles,name',
            'task_enabled'     => 'nullable|boolean',
            'password'         => 'required|string|min:8|same:confirm_password',
            'confirm_password' => 'required|string|min:8',
        ]);

        $taskEnabled = $request->boolean('task_enabled');

        DB::transaction(function () use ($validated, $taskEnabled) {
            $user = User::create([
                'first_name' => $validated['first_name'],
                'last_name'  => $validated['last_name'] ?? null,
                'mobile'     => $validated['mobile'],
                'email'      => $validated['email'],
                'address'    => $validated['address'] ?? null,
                'user_type'  => 'web',
                'password'   => Hash::make($validated['password']),
            ]);

            $user->assignRole($validated['role']);

            Employee::create([
                'employee_id'   => Employee::generateEmployeeId(),
                'first_name'    => $validated['first_name'],
                'last_name'     => $validated['last_name'] ?? null,
                'mobile'        => $validated['mobile'],
                'email'         => $validated['email'],
                'gender'        => $validated['gender'] ?? null,
                'dob'           => $validated['dob'] ?? null,
                'address'       => $validated['address'] ?? null,
                'remark'        => $validated['remark'] ?? null,
                'department_id' => $validated['department_id'],
                'designation'   => $validated['designation'],
                'user_id'       => $user->id,
                'status'        => 'Active',
                'task_enabled'  => $taskEnabled,
                'created_by'    => Auth::id(),
            ]);
        });

        return redirect()->route('employees.index')->with('success', 'Employee Created Successfully');
    }

  public function show($id)
    {
        $employee = Employee::with(['department', 'user.roles', 'creator'])->findOrFail($id);
        return view('employee.show', compact('employee'));
    }

    public function edit($id)
    {
        $employee    = Employee::with('user.roles')->findOrFail($id);
        $departments = Department::where('status', 'Active')->orderBy('name')->get();
        $roles       = Role::pluck('name', 'name')->all();
        $currentRole = optional($employee->user?->roles->first())->name;

        return view('employee.edit', compact('employee', 'departments', 'roles', 'currentRole'));
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $userId   = $employee->user_id;

        $validated = $request->validate([
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'nullable|string|max:255',
            'mobile'        => [
                'required', 'digits:10',
                Rule::unique('employees', 'mobile')->ignore($employee->id),
                Rule::unique('users', 'mobile')->ignore($userId),
            ],
            'email'         => [
                'required', 'email', 'max:255',
                Rule::unique('employees', 'email')->ignore($employee->id),
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'gender'           => 'nullable|in:Male,Female,Other',
            'dob'              => 'nullable|date',
            'remark'           => 'nullable|string',
            'address'          => 'nullable|string',
            'department_id'    => 'required|exists:departments,id',
            'designation'      => 'required|string|max:255',
            'role'             => 'required|string|exists:roles,name',
            'task_enabled'     => 'nullable|boolean',
            'password'         => 'nullable|string|min:8|same:confirm_password',
            'confirm_password' => 'nullable|string|min:8',
        ]);

        $taskEnabled = $request->boolean('task_enabled');

        DB::transaction(function () use ($validated, $employee, $taskEnabled) {
            $employee->update([
                'first_name'    => $validated['first_name'],
                'last_name'     => $validated['last_name'] ?? null,
                'mobile'        => $validated['mobile'],
                'email'         => $validated['email'],
                'gender'        => $validated['gender'] ?? null,
                'dob'           => $validated['dob'] ?? null,
                'address'       => $validated['address'] ?? null,
                'remark'        => $validated['remark'] ?? null,
                'department_id' => $validated['department_id'],
                'designation'   => $validated['designation'],
                'task_enabled'  => $taskEnabled,
            ]);

            $user = $employee->user;
            if ($user) {
                $userUpdate = [
                    'first_name' => $validated['first_name'],
                    'last_name'  => $validated['last_name'] ?? null,
                    'mobile'     => $validated['mobile'],
                    'email'      => $validated['email'],
                    'address'    => $validated['address'] ?? null,
                ];

                if (!empty($validated['password'])) {
                    $userUpdate['password'] = Hash::make($validated['password']);
                }

                $user->update($userUpdate);

                if (!$user->hasRole('Super Admin')) {
                    $user->syncRoles([$validated['role']]);
                }
            }
        });

        return redirect()->route('employees.index')->with('success', 'Employee Updated Successfully');
    }

    public function status($id)
    {
        $employee = Employee::with('user')->findOrFail($id);

        if ($employee->user && $employee->user->hasRole('Super Admin')) {
            return redirect()->back()->with('error', 'Super Admin status cannot be changed.');
        }

        $employee->status = $employee->status === 'Active' ? 'Inactive' : 'Active';
        $employee->save();

        if ($employee->user) {
            if ($employee->status === 'Inactive' && $employee->user->deleted_at === null) {
                $employee->user->delete();
            } elseif ($employee->status === 'Active' && $employee->user->trashed()) {
                $employee->user->restore();
            }
        }

        return redirect()->back()->with('success', 'Status Updated Successfully');
    }
}
