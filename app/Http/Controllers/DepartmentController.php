<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-EmployeeManagement');
        $this->middleware('permission:Employee-DepartmentMaster-Index', ['only' => ['index']]);
        $this->middleware('permission:Employee-DepartmentMaster-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Employee-DepartmentMaster-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Employee-DepartmentMaster-View', ['only' => ['show']]);
        $this->middleware('permission:Employee-DepartmentMaster-Inactive', ['only' => ['destroy']]);
        $this->middleware('permission:Employee-DepartmentMaster-Active|Employee-DepartmentMaster-Inactive', ['only' => ['status']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::with('creator')
            ->orderByRaw("status = 'Inactive'")
            ->orderBy('created_at', 'desc')
            ->get();
        return view('department.index', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('department.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'remarks' => 'nullable|string',
        ]);

        Department::create([
            'name' => $request->name,
            'remarks' => $request->remarks,
            'status' => 'Active',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('department.index')->with('success', 'Department Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $department = Department::with('creator')->findOrFail($id);
        return view('department.show', compact('department'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $department = Department::findOrFail($id);
        return view('department.edit', compact('department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);

        $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('departments', 'name')->ignore($id),
            ],
            'remarks' => 'nullable|string',
        ]);

        $department->update([
            'name' => $request->name,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('department.index')->with('success', 'Department Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();
        return redirect()->route('department.index')->with('success', 'Department Deleted Successfully');
    }

    /**
     * Toggle the active/inactive status.
     */
    public function status($id)
    {
        $department = Department::findOrFail($id);
        $department->status = $department->status === 'Active' ? 'Inactive' : 'Active';
        $department->save();

        return redirect()->back()->with('success', 'Status Updated Successfully');
    }
}
