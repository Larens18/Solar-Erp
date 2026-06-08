<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FcmToken;
use App\Models\Notifications;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class NotificationApiController extends Controller
{

    /**
     * Mobile App se FCM Token receive karke database mein save karna.
     */
    public function updateToken(Request $request)
    {
        // 1. Validation
        $request->validate([
            'token' => 'required|string',
            'device_type' => 'nullable|string', // android, ios, web
        ]);

        try {
            // 2. Token Save/Update Logic
            // updateOrCreate isliye taaki agar wahi token pehle se hai toh duplicate na ho
            FcmToken::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'token'   => $request->token
                ],
                [
                    'device_type' => $request->device_type,
                    'updated_at'  => now()
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'FCM Token updated successfully.'
            ], 200);
        } catch (\Exception $e) {
            // Kuch error aaye toh log mein check kar sakein
            Log::error("FCM Token Update Error: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to update token.'
            ], 500);
        }
    }


    public function getNotifications(Request $request)
    {
        $user = auth()->user();
        $query = Notifications::query();

        // 1. Role-Based Targeting & Delete Filter
        if ($user->hasAnyRole(['Global Admin', 'Hostel Manager'])) {
            $query->where('is_deleted_admin', 0);
            if (!$user->hasRole('Global Admin')) {
                $query->where('hostel_id', $user->hostel_id);
            }
            $viewColumn = 'is_view_admin';
        } elseif ($user->hasAnyRole(['Hostel Guard', 'Hostel Staff', 'Warden', 'Attendance Admin'])) {
            // In roles ko humne warden columns par map kiya hai
            $query->where('warden_id', $user->id)
                ->orWhere(fn($q) => $q->where('hostel_id', $user->hostel_id)->whereNull('warden_id'))
                ->where('is_deleted_warden', 0);
            $viewColumn = 'is_view_warden';
        } elseif ($user->hasRole('Hosteller')) {
            // Direct matching with Student User ID
            $query->where('student_user_id', $user->id)
                ->where('is_deleted_student', 0);
            $viewColumn = 'is_view_student';
        } elseif ($user->hasRole('Parent')) {
            // Direct matching with Parent ID
            $query->where('parent_id', $user->id)
                ->where('is_deleted_parent', 0);
            $viewColumn = 'is_view_parent';
        }

        // 2. Fetch with eager loading for performance (N+1 fix)
        $notifications = $query->with(['attendance.student', 'leave.user', 'payment.student'])
            ->latest()
            ->paginate(20);

        // 3. Format Data for Mobile App
        $formattedData = collect($notifications->items())->map(function ($item) use ($user, $viewColumn) {
            $mapped = $this->getExcelMappedData($item, $user);

            return [
                'id'             => $item->id,
                'title'          => $mapped['title'] ?? $item->name,
                'message'        => $mapped['message'] ?? '',
                'icon'           => $item->icon,
                'is_read'        => (bool)$item->$viewColumn, // Role specific read status
                'time'           => $item->created_at->diffForHumans(),
                'details'        => $item->details,
                'student_name'   => $this->extractStudentName($item),
                'formatted_date' => $item->created_at->format('d-M-Y h:i A'),
                'model_type'     => class_basename($item->model_type), // App side logic ke liye useful
            ];
        });

        return response()->json([
            'success' => true,
            'data'    => $formattedData,
            'meta'    => [
                'current_page' => $notifications->currentPage(),
                'last_page'    => $notifications->lastPage(),
                'total'        => $notifications->total(),
                'unread_count' => (clone $query)->where($viewColumn, 0)->count(), // Live unread count
            ]
        ]);
    }

    public function markAsRead($id)
    {
        $user = auth()->user();
        $notification = Notifications::find($id);

        if (!$notification) {
            return response()->json(['success' => false, 'message' => 'Notification not found'], 404);
        }

        // 1. Role identify karke sahi column decide karein
        $column = match (true) {
            $user->hasAnyRole(['Global Admin', 'Hostel Manager']) => 'is_view_admin',

            // Guard, Staff, Attendance Admin, Warden ke liye
            $user->hasAnyRole(['Hostel Guard', 'Hostel Staff', 'Attendance Admin', 'Warden']) => 'is_view_warden',

            $user->hasRole('Hosteller') => 'is_view_student',
            $user->hasRole('Parent')    => 'is_view_parent',

            default => 'is_view', // Legacy support
        };

        // 2. Sirf us specific role ka view status update karein
        $notification->update([
            $column   => 1,
            'is_view' => 1 // Purana column backup ke liye 1 rakhenge
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Marked as read for ' . $user->roles->first()->name
        ]);
    }


    public function delete($id)
    {
        $user = auth()->user();
        $notification = Notifications::find($id);

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found'
            ], 404);
        }

        // 1. Role-Based Column & Authorization Check
        $column = null;
        $isAuthorized = false;

        if ($user->hasAnyRole(['Global Admin', 'Hostel Manager'])) {
            $column = 'is_deleted_admin';
            // Global Admin sab kar sakta hai, Manager sirf apne hostel ka
            $isAuthorized = $user->hasRole('Global Admin') || ($notification->hostel_id == $user->hostel_id);
        } elseif ($user->hasAnyRole(['Hostel Guard', 'Hostel Staff', 'Attendance Admin', 'Warden'])) {
            $column = 'is_deleted_warden';
            // Check if notification belongs to their hostel
            $isAuthorized = ($notification->hostel_id == $user->hostel_id);
        } elseif ($user->hasRole('Hosteller')) {
            $column = 'is_deleted_student';
            // Check if it's their notification
            $isAuthorized = ($notification->student_user_id == $user->id);
        } elseif ($user->hasRole('Parent')) {
            $column = 'is_deleted_parent';
            // Check if notification belongs to their child
            $isAuthorized = ($notification->parent_id == $user->id);
        }

        // 2. Perform Role-Specific "Hide" (Instead of physical delete)
        if ($isAuthorized && $column) {
            $notification->update([$column => 1]);

            return response()->json([
                'success' => true,
                'message' => 'Notification hidden successfully'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Unauthorized to delete this notification'
        ], 403);
    }


    public function deleteAll()
    {
        $user = auth()->user();
        $query = Notifications::query();

        // 1. Role identified karke target column aur scope set karein
        $column = match (true) {
            $user->hasAnyRole(['Global Admin', 'Hostel Manager']) => 'is_deleted_admin',

            $user->hasAnyRole(['Hostel Guard', 'Hostel Staff', 'Attendance Admin', 'Warden']) => 'is_deleted_warden',

            $user->hasRole('Hosteller') => 'is_deleted_student',

            $user->hasRole('Parent')    => 'is_deleted_parent',

            default => null,
        };

        if (!$column) {
            return response()->json(['success' => false, 'message' => 'Unauthorized role'], 403);
        }

        // 2. Scope Filtering (Kisko kitna clear karne ki permission hai)
        if ($user->hasRole('Global Admin')) {
            // Global Admin poora table (saare hostels) apne liye clear kar sakta hai
        } elseif ($user->hasAnyRole(['Hostel Manager', 'Hostel Guard', 'Hostel Staff', 'Attendance Admin', 'Warden'])) {
            // Sirf apne hostel ke notifications
            $query->where('hostel_id', $user->hostel_id);
        } elseif ($user->hasRole('Hosteller')) {
            // Sirf apne notifications
            $query->where('student_user_id', $user->id);
        } elseif ($user->hasRole('Parent')) {
            // Sirf apne bache ke notifications
            $query->where('parent_id', $user->id);
        }

        // 3. Sirf unhi ko update karo jo abhi tak hide nahi hue hain
        $query->where($column, 0);
        $count = $query->count();

        if ($count > 0) {
            $query->update([$column => 1]);
        }

        return response()->json([
            'success' => true,
            'message' => "Cleared $count notifications for your account."
        ]);
    }


    /**
     * Helper function to get student name from various models
     */
    private function extractStudentName($item)
    {
        return match ($item->model_type) {
            \App\Models\Enquiry::class    => trim($item->enquiry?->first_name . ' ' . $item->enquiry?->last_name),
            \App\Models\Attendance::class => trim($item->attendance?->student?->first_name . ' ' . $item->attendance?->student?->last_name),
            \App\Models\Payment::class    => trim($item->payment?->student?->first_name . ' ' . $item->payment?->student?->last_name),
            \App\Models\Student::class    => trim($item->student?->user?->first_name . ' ' . $item->student?->user?->last_name),
            \App\Models\Complaint::class    => trim(($item->complaint->student->first_name ?? '') . ' ' . ($item->complaint->student->last_name ?? '')) ?: $item->complaint->student->name,

            default                       => 'N/A',
        };
    }

    private function getExcelMappedData($item, $user)
    {
        return match ($item->model_type) {
            \App\Models\Enquiry::class => [
                'title'   => 'New Enquiry Received',
                'message' => 'A new enquiry has been submitted',
            ],
            \App\Models\Student::class => [
                'title'   => 'New Student Assigned',
                'message' => 'A new student has been assigned to your hostel',
            ],
            \App\Models\Attendance::class => [
                'title'   => 'Student Absent Alert',
                'message' => $user->hasRole('Parent') ? 'Your ward is marked absent today' : 'A student is marked absent today',
            ],
            \App\Models\Leave::class => match ($item->leave_created) {
                'Warden' => [
                    'title'   => 'Leave Approved',
                    'message' => 'Leave request has been approved',
                ],
                'Reject' => [
                    'title'   => 'Leave Rejected',
                    'message' => 'Your leave request has been rejected',
                ],
                default => [
                    'title'   => 'New Leave Request',
                    'message' => 'A student has applied for leave',
                ],
            },
            \App\Models\Payment::class => [
                'title'   => $item->payment?->type === 'emi_plan' ? 'New EMI Plan' : 'Payment Received',
                'message' => 'Payment update for ' . (int)$item->payment?->amount,
            ],


            \App\Models\Complaint::class => match ($item->complaint_type) {
                'approve' => [
                    'title'   => 'Complaint Approved',
                    'message' => $item->approval_remarks ?? 'Your complaint has been approved',
                ],
                'resolved' => [
                    'title'   => 'Complaint Resolved',
                    'message' => $item->resolution_notes ?? 'Your complaint has been resolved',
                ],
                'reject' => [
                    'title'   => 'Complaint Rejected',
                    'message' => $item->rejection_remarks ?? 'Your complaint has been rejected',
                ],

                default => [
                    'title'   => $item->name,
                    'message' => 'New update available',
                ],
            }
        };
    }
}
