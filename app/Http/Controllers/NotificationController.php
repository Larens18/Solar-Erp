<?php

namespace App\Http\Controllers;

use App\Models\Notifications;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function notifications()
    {
        $user = auth()->user();
        $query = Notifications::query();

        // 1. Role-Based Visibility (Kisko kya dikhna chahiye)
        if ($user->hasRole('Global Admin')) {
            // Global Admin sab dekh sakta hai jo usne delete na kiya ho
            $query->where('is_deleted_admin', 0);
        } elseif ($user->hasRole('Hostel Manager')) {
            // Manager sirf apne hostel ka data dekhega
            $query->where('hostel_id', $user->hostel_id)
                ->where('is_deleted_admin', 0);
        } elseif ($user->hasAnyRole(['Hostel Guard', 'Hostel Staff', 'Attendance Admin', 'Warden'])) {
            // Staff/Guard/Warden ko wahi dikhega jo unke hostel ka ho aur unhone delete na kiya ho
            $query->where('hostel_id', $user->hostel_id)
                ->where('is_deleted_warden', 0);

            // Optional: Attendance Admin ko sirf attendance notifications dikhana ho toh:
            // if($user->hasRole('Attendance Admin')) $query->where('model_type', \App\Models\Attendance::class);
        }

        // 2. Fetch with Pagination
        // $notifications = $query->orderByDesc('id')
        //     ->paginate(50);

        $notifications = $query->orderByDesc('id')->get();

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:notifications,id',
        ]);

        $user = auth()->user();
        $notification = Notifications::find($request->id);

        // Naye roles ke hisaab se column mapping
        $column = match (true) {
            $user->hasAnyRole(['Global Admin', 'Hostel Manager']) => 'is_view_admin',

            // Guard, Staff aur Attendance Admin ko hum Warden wale column mein map kar rahe hain
            $user->hasAnyRole(['Hostel Guard', 'Hostel Staff', 'Attendance Admin']) => 'is_view_warden',

            $user->hasRole('Hosteller') => 'is_view_student',
            $user->hasRole('Parent')    => 'is_view_parent',

            default => 'is_view',
        };

        $notification->update([$column => 1]);

        return response()->json(['success' => true]);
    }

    public function markAsReadall()
    {
        $user = auth()->user();
        $query = Notifications::query();

        // Role-based logic for all 7 roles
        if ($user->hasAnyRole(['Global Admin', 'Hostel Manager'])) {
            $column = 'is_view_admin';
            if (!$user->hasRole('Global Admin')) {
                $query->where('hostel_id', $user->hostel_id);
            }
        } elseif ($user->hasAnyRole(['Hostel Guard', 'Hostel Staff', 'Attendance Admin'])) {
            $column = 'is_view_warden';
            // Inhe sirf inke assigned hostel ke notifications dikhenge
            $query->where('hostel_id', $user->hostel_id);
        } elseif ($user->hasRole('Hosteller')) {
            $column = 'is_view_student';
            $query->where('student_user_id', $user->id);
        } elseif ($user->hasRole('Parent')) {
            $column = 'is_view_parent';
            $query->where('parent_id', $user->id);
        }

        // Sirf unread ko update karo
        $query->where($column, 0)->update([$column => 1]);

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:notifications,id',
        ]);

        $user = auth()->user();
        $notification = Notifications::find($request->id);

        // Role ke mutabiq sahi delete column select karein
        $column = match (true) {
            $user->hasAnyRole(['Global Admin', 'Hostel Manager']) => 'is_deleted_admin',
            $user->hasAnyRole(['Hostel Guard', 'Hostel Staff', 'Attendance Admin']) => 'is_deleted_warden',
            $user->hasRole('Hosteller') => 'is_deleted_student',
            $user->hasRole('Parent')    => 'is_deleted_parent',
            default => null,
        };

        if ($column && $notification) {
            $notification->update([$column => 1]);

            return response()->json([
                'success' => true,
                'message' => 'Notification hidden for you',
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Unable to delete'], 400);
    }

    public function clearAll()
    {
        $user = auth()->user();
        $query = Notifications::query();

        // 1. Role identified karke filtering aur target column set karein
        if ($user->hasAnyRole(['Global Admin', 'Hostel Manager'])) {
            $column = 'is_deleted_admin';
            if (!$user->hasRole('Global Admin')) {
                $query->where('hostel_id', $user->hostel_id);
            }
        } elseif ($user->hasAnyRole(['Hostel Guard', 'Hostel Staff', 'Attendance Admin'])) {
            $column = 'is_deleted_warden';
            $query->where('hostel_id', $user->hostel_id);
        } elseif ($user->hasRole('Hosteller')) {
            $column = 'is_deleted_student';
            $query->where('student_user_id', $user->id);
        } elseif ($user->hasRole('Parent')) {
            $column = 'is_deleted_parent';
            $query->where('parent_id', $user->id);
        } else {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // 2. Sirf unhi ko update karo jo abhi tak deleted nahi hain (0)
        $query->where($column, 0)->update([$column => 1]);

        return response()->json([
            'success' => true,
            'message' => 'Inbox cleared for your account',
        ]);
    }
}
