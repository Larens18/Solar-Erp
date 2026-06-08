<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:UserManagement-Index', ['only' => ['index']]);
        $this->middleware('permission:UserManagement-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:UserManagement-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:UserManagement-Inactive', ['only' => ['destroy']]);
        $this->middleware('permission:UserManagement-View', ['only' => ['show']]);
    }

    public function index(Request $request): View
    {
        // $data = User::where('user_type', 'web')->latest('updated_at')->withTrashed()->get();
        $data = User::where(function ($q) {
            $q->where('id', 1)
                ->orWhere('id', '!=', Auth::id());
        })
            // ->latest('updated_at')
            ->withTrashed()
               ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
                ->orderBy('created_at', 'desc')       // latest first
                ->get();

           
        return view('users.index', compact('data'));
    }

    public function create(): View
    {
        $roles = Role::pluck('name', 'name')->all();

        return view('users.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {

        Log::info('User creation request received.', $request->all());

        $this->validate($request, [
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'mobile' => 'required|digits:10|unique:users,mobile',
            'email' => 'required|email|unique:users,email',
            'roles' => 'required|array',
            'password' => 'required|string|min:8|same:confirm-password',
            'confirm-password' => 'required|string|min:8',
        ]);

        $input = $request->all();

        $input['password'] = Hash::make($input['password']);
        // $lastEmployee = User::whereNotNull('employee_id')
        //     ->orderByDesc('employee_id')
        //     ->withTrashed()
        //     ->first();

        // if ($lastEmployee && preg_match('/EMP(\d+)/', $lastEmployee->employee_id, $matches)) {
        //     $lastNumber = (int) $matches[1];
        //     $nextNumber = $lastNumber + 1;

        //     // Use same padding length as last number's digit count
        //     $padLength = strlen($matches[1]);

        //     $newEmployeeId = 'EMP' . str_pad($nextNumber, $padLength, '0', STR_PAD_LEFT);
        // } else {
        //     $newEmployeeId = 'EMP0001';
        // }

        $user = User::create([
            'first_name' => $input['name'],
            'last_name' => $input['last_name'],
            'mobile' => $input['mobile'],
            'email' => $input['email'],
            'password' => $input['password'],
            'user_type' => 'web',
        ]);

        $user->assignRole($request->input('roles'));

        return redirect()->route('users.index')
            ->with('success', 'User created successfully');
    }

    public function show($id): View
    {
        $user = User::withTrashed()->find($id);

        return view('users.show', compact('user'));
    }

    public function edit($id): View
    {
        $user = User::findOrFail($id);

        $roles = Role::pluck('name', 'id'); // key=id value=name

        $userRoles = $user->roles->pluck('id')->toArray();

        return view('users.edit', compact('user', 'roles', 'userRoles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'mobile' => 'required|digits:10|unique:users,mobile,'.$id,
            'password' => 'nullable|min:8|same:confirm-password',
            'roles' => 'required|array', // Ensure roles is an array
        ]);

        $user = User::findOrFail($id);

        $userData = [
            'first_name' => $request->input('name'),
            'last_name' => $request->input('last_name'),
            'email' => $request->input('email'),
            'mobile' => $request->input('mobile'),
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->input('password'));
        }

        $user->update($userData);

        // Ensure proper role IDs are passed
        $roleIds = array_map('intval', $validate['roles']);

        // Sync roles
        $user->syncRoles($roleIds);

        return redirect()->route('users.index')
            ->with('update', 'User Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $user->delete(); // ✅ This performs a soft delete if SoftDeletes is used

        return redirect()->route('users.index')
            ->with('success', 'User deactivate successfully');
    }

    public function resoter($id): RedirectResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('users.index')
            ->with('success', 'User restored successfully');
    }
}
