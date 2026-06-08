<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EmployeeAuthApiController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'login'       => ['required', 'string', 'max:255'],
            'password'    => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ]);

        $field = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';

        $user = User::where($field, $data['login'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials.',
            ], 401);
        }

        if ($user->trashed()) {
            return response()->json([
                'success' => false,
                'message' => 'Your account has been deactivated. Please contact your administrator.',
            ], 403);
        }

        $employee = Employee::with('department')->where('user_id', $user->id)->first();
        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'No employee profile is linked to this account.',
            ], 403);
        }

        if ($employee->status !== 'Active') {
            return response()->json([
                'success' => false,
                'message' => 'Your employee profile is inactive.',
            ], 403);
        }

        $device = $data['device_name'] ?? ('App - ' . now()->format('Y-m-d H:i'));
        $token  = $user->createToken($device)->plainTextToken;
        $roles  = $user->getRoleNames();

        return response()->json([
            'success'  => true,
            'message'  => 'Login successful',
            'token'    => $token,
            'user'     => [
                'id'         => $user->id,
                'first_name' => $user->first_name,
                'last_name'  => $user->last_name,
                'email'      => $user->email,
                'mobile'     => $user->mobile,
            ],
            'employee' => [
                'id'          => $employee->id,
                'employee_id' => $employee->employee_id,
                'first_name'  => $employee->first_name,
                'last_name'   => $employee->last_name,
                'full_name'   => trim($employee->first_name . ' ' . $employee->last_name),
                'mobile'      => $employee->mobile,
                'email'       => $employee->email,
                'designation' => $employee->designation,
                'department'  => $employee->department ? [
                    'id'   => $employee->department->id,
                    'name' => $employee->department->name,
                ] : null,
                'status'      => $employee->status,
            ],
            'roles'    => $roles,
            'role'     => $roles->first(),
        ], 200);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()?->currentAccessToken();
        if ($token) {
            $token->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logged out.',
        ]);
    }


    /**
     * Change password for the currently authenticated employee.
     */
    public function changePassword(Request $request): JsonResponse
    {
        try {
            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $user = $request->user();
            $user->password = Hash::make($request->password);
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully.'
            ], 200);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Employee Change Password API Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to change password.',
            ], 500);
        }
    }

    /**
     * Update the authenticated employee's profile details.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $employee = Employee::where('user_id', $user->id)->first();

            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'Employee profile not found.',
                ], 404);
            }

            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'first_name' => ['required', 'string', 'max:255'],
                'last_name'  => ['required', 'string', 'max:255'],
                'mobile'     => ['required', 'string', 'max:20', 'unique:users,mobile,' . $user->id, 'unique:employees,mobile,' . $employee->id],
                'email'      => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id, 'unique:employees,email,' . $employee->id],
                'gender'     => ['nullable', 'string', 'in:Male,Female,Other'],
                'dob'        => ['nullable', 'date'],
                'address'    => ['nullable', 'string', 'max:500'],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors'  => $validator->errors()
                ], 422);
            }

            \Illuminate\Support\Facades\DB::transaction(function () use ($user, $employee, $request) {
                // Update User record
                $user->update([
                    'first_name' => $request->first_name,
                    'last_name'  => $request->last_name,
                    'mobile'     => $request->mobile,
                    'email'      => $request->email,
                ]);

                // Update Employee record
                $employee->update([
                    'first_name' => $request->first_name,
                    'last_name'  => $request->last_name,
                    'mobile'     => $request->mobile,
                    'email'      => $request->email,
                    'gender'     => $request->gender,
                    'dob'        => $request->dob,
                    'address'    => $request->address,
                ]);
            });

            $employee->refresh();
            $employee->load('department');

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully.',
                'employee' => [
                    'id'          => $employee->id,
                    'employee_id' => $employee->employee_id,
                    'first_name'  => $employee->first_name,
                    'last_name'   => $employee->last_name,
                    'full_name'   => trim($employee->first_name . ' ' . $employee->last_name),
                    'mobile'      => $employee->mobile,
                    'email'       => $employee->email,
                    'gender'      => $employee->gender,
                    'dob'         => $employee->dob,
                    'address'     => $employee->address,
                    'designation' => $employee->designation,
                    'department'  => $employee->department ? [
                        'id'   => $employee->department->id,
                        'name' => $employee->department->name,
                    ] : null,
                    'status'      => $employee->status,
                ]
            ], 200);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Employee Profile Update API Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile details.',
            ], 500);
        }
    }
}
