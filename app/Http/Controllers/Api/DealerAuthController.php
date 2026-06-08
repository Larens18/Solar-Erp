<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Dealer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DealerAuthController extends Controller
{
    /**
     * Authenticate a dealer and return token along with profile and contact persons.
     */
    public function login(Request $request)
    {
        // 1. Validate incoming data
        $validator = Validator::make($request->all(), [
            'login'       => ['required', 'string', 'max:255'],
            'password'    => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();

        // 2. Decide which column to query (email or mobile)
        $field = filter_var($validated['login'], FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'mobile';

        // 3. Find user with user_type as 'dealer'
        $user = User::where($field, $validated['login'])
            ->where('user_type', 'dealer')
            ->first();

        // 4. Check credentials
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid credentials.',
            ], 401);
        }

        // 5. Check account status if status column exists
        if (isset($user->status) && strtolower($user->status) !== 'active') {
            return response()->json([
                'status'  => false,
                'message' => 'Your account is not active. Please contact support.',
            ], 403);
        }

        // 6. Get the dealer profile along with contact persons
        $dealer = Dealer::with('contactPersons')
            ->where('user_id', $user->id)
            ->first();

        if (!$dealer) {
            return response()->json([
                'status'  => false,
                'message' => 'Associated dealer profile not found for this user.',
            ], 404);
        }

        // 7. Create Sanctum token
        $device = $validated['device_name'] ?? 'Dealer Device - ' . now()->format('Y-m-d H:i');
        $token  = $user->createToken($device)->plainTextToken;

        // 8. Return success response with token, user, and dealer data
        return response()->json([
            'status'  => true,
            'message' => 'Login successful',
            'token'   => $token,
            'user'    => $user->makeHidden(['password', 'remember_token', 'email_verified_at']),
            'dealer'  => $dealer,
        ], 200);
    }

    /**
     * Retrieve authenticated dealer's full profile details (same as view page).
     */
    public function profile(Request $request)
    {
        try {
            $user = $request->user();

            // Fetch the dealer record along with contact persons
            $dealer = Dealer::with('contactPersons')
                ->where('user_id', $user->id)
                ->first();

            if (!$dealer) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Dealer profile not found for this user.',
                ], 404);
            }

            // Append additional computed status
            $dealer->account_status = $dealer->deleted_at === null ? 'Active' : 'Inactive';

            return response()->json([
                'status'  => true,
                'message' => 'Dealer details fetched successfully.',
                'data'    => $dealer,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Dealer Profile Fetch API Error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Failed to retrieve dealer profile.',
            ], 500);
        }
    }

    /**
     * Change password for the currently authenticated dealer (no old password required).
     */
    public function changePassword(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation failed.',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $user = $request->user();
            $user->password = Hash::make($request->password);
            $user->save();

            return response()->json([
                'status'  => true,
                'message' => 'Password changed successfully.'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Dealer Password Change API Error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Failed to change password.',
            ], 500);
        }
    }

    /**
     * Update the authenticated dealer's profile details.
     * Allows editing name, mobile, gst_no, and pan.
     */
    public function updateProfile(Request $request)
    {
        try {
            $user = $request->user();

            $validator = Validator::make($request->all(), [
                'name'    => ['required', 'string', 'max:255'],
                'mobile'  => ['required', 'string', 'max:20', 'unique:users,mobile,' . $user->id],
                'gst_no'  => ['nullable', 'string', 'max:25'],
                'pan'     => ['nullable', 'string', 'max:15'],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation failed.',
                    'errors'  => $validator->errors()
                ], 422);
            }

            // Fetch the dealer record
            $dealer = Dealer::where('user_id', $user->id)->first();

            if (!$dealer) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Dealer profile not found.',
                ], 404);
            }

            // Update both User and Dealer records in a transaction to ensure data integrity
            DB::transaction(function () use ($user, $dealer, $request) {
                // Split single name input into first_name and last_name for the users table
                $nameParts = explode(' ', trim($request->name), 2);
                $firstName = $nameParts[0];
                $lastName = isset($nameParts[1]) ? $nameParts[1] : null;

                // Update User record (for synchronized logins/mobile)
                $user->update([
                    'first_name' => $firstName,
                    'last_name'  => $lastName,
                    'mobile'     => $request->mobile,
                ]);

                // Update Dealer record
                $dealer->update([
                    'name'   => $request->name,
                    'mobile' => $request->mobile,
                    'gst_no' => $request->gst_no,
                    'pan'    => $request->pan,
                ]);
            });

            // Reload profile data with contact persons
            $dealer->refresh();
            $dealer->load('contactPersons');
            $dealer->account_status = $dealer->deleted_at === null ? 'Active' : 'Inactive';

            return response()->json([
                'status'  => true,
                'message' => 'Profile updated successfully.',
                'data'    => $dealer
            ], 200);

        } catch (\Exception $e) {
            Log::error('Dealer Profile Update API Error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Failed to update profile.',
            ], 500);
        }
    }
}

