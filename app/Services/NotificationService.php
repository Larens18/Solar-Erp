<?php

namespace App\Services;

use App\Models\Notifications;
use App\Models\FcmToken;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Specifically for Student Admission / Updates
     */
    public function student_create(int $studentId, ?int $hostelId)
    {
        // 1. Student Table se User ID aur Hostel ID nikaalo
        $student = \App\Models\Student::find($studentId);
        if (!$student) return;

        // 2. Parent (Guardian) ki User ID nikaalo
        $parentId = \App\Models\Guardian::where('student_id', $studentId)->value('user_id');

        // 3. Warden ki ID nikaalo (Is hostel ka assigned warden)
        // Agar Multiple Wardens hain toh first one, ya logic change kar sakte hain
        $wardenId = \App\Models\User::where('hostel_id', $hostelId)
            ->value('id');

        // 4. Notification Store karein
        return \App\Models\Notifications::create([
            'name'            => 'New Student Assigned', // Excel Title
            'model_type'      => \App\Models\Student::class,
            'student_id'      => $studentId,      // Old Column (Safe Side)
            'hostel_id'       => $hostelId,

            // --- PERFECT ID MAPPING ---
            'warden_id'       => $wardenId,       // Warden targeting
            'parent_id'       => $parentId,       // Parent targeting
            'student_user_id' => $student->user_id, // Student targeting (Users Table ID)

            // --- STATUS FLAGS (Sabke liye Unread) ---
            'is_view_admin'   => 0,
            'is_view_warden'  => 0,
            'is_view_student' => 0,
            'is_view_parent'  => 0,

        ]);
    }



    /**
     * Future use: Leave request ke liye alag function
     */
    public function sendLeaveNotification(int $leaveId, int $studentId, ?int $hostelId, ?string $leaveCreated = null)
    {
        // 1. Student aur Parent ki IDs fetch karein (Robust targeting ke liye)
        $student = \App\Models\Student::find($studentId);
        $studentUserId = $student ? $student->user_id : null;

        // Guardian table se Parent ki User ID nikaalo
        $parentUserId = \App\Models\Guardian::where('student_id', $studentId)->value('user_id');

        // 2. Is hostel ke Warden ki ID nikaalo
        $wardenId = \App\Models\User::where('hostel_id', $hostelId)
            ->value('id');

        // 3. Database Entry with Dedicated Columns
        $notification = \App\Models\Notifications::create([
            'name'            => 'New Leave Request',
            'model_type'      => \App\Models\Leave::class,
            'leave_id'        => $leaveId,
            'student_id'      => $studentId,      // Old reference
            'hostel_id'       => $hostelId,
            'leave_created'   => $leaveCreated,   // 'Warden' ya null
            'user_id'         => auth()->id(),    // Kisne trigger kiya (Admin/Warden/Student)

            // --- NAYE TARGETING COLUMNS ---
            'warden_id'       => $wardenId,
            'parent_id'       => $parentUserId,
            'student_user_id' => $studentUserId,

            // --- NAYE STATUS FLAGS (Unread by default) ---
            'is_view_admin'   => 0,
            'is_view_warden'  => 0,
            'is_view_student' => 0,
            'is_view_parent'  => 0,
        ]);

        // 4. Real-time Trigger (If enabled)
        // broadcast(new \App\Events\HostelNotificationEvent($notification))->toOthers();

        return $notification;
    }

    /**
     * Specifically for New Enquiries
     */
    public function enquiry_create(int $enqId, int $hostelId, string $name = 'New Hostel Enquiry'): Notifications
    {
        // 1. Is hostel ke Warden ki ID fetch karein taaki uske portal par unread dikhe
        $wardenId = \App\Models\User::where('hostel_id', $hostelId)
            ->value('id');

        return Notifications::create([
            'name'            => $name,
            'enq_id'          => $enqId,
            'hostel_id'       => $hostelId,
            'model_type'      => \App\Models\Enquiry::class,
            'user_id'         => auth()->id() ?? null, // Agar website se enquiry aayi toh null hoga

            // --- TARGETING (Sirf Warden/Admin ke liye) ---
            'warden_id'       => $wardenId,
            'parent_id'       => null, // Enquiry mein parent nahi hota
            'student_user_id' => null, // Enquiry mein student nahi hota

            // --- STATUS FLAGS ---
            'is_view_admin'   => 0, // Admin portal par unread dikhega
            'is_view_warden'  => 0, // Warden portal par unread dikhega
            'is_view_student' => 1, // Student app par dikhana hi nahi hai
            'is_view_parent'  => 1, // Parent app par dikhana hi nahi hai
        ]);
    }

    /**
     * Specifically for Attendance Alerts (Absentees)
     */
    public function attendance_alert(int $attendanceId, ?int $studentUserId, int $hostelId, string $status): ?Notifications
    {
        // Alert sirf tab bhejo jab status absent ho
        if (strtolower($status) !== 'absent') {
            return null;
        }

        // 1. Parent ki User ID nikaalo (Guardian table se)
        $parentUserId = \App\Models\Guardian::where('user_id', $studentUserId)
            ->orWhere('student_id', function ($query) use ($studentUserId) {
                $query->select('id')->from('students')->where('user_id', $studentUserId);
            })
            ->value('user_id');

        // 2. Is hostel ke Warden ki ID nikaalo
        $wardenId = \App\Models\User::where('hostel_id', $hostelId)
            ->value('id');

        // 3. Database Entry with All Dedicated Columns
        return \App\Models\Notifications::create([
            'name'            => 'Student Absent Alert', // Excel Title
            'attendance_id'   => $attendanceId,
            'model_type'      => \App\Models\Attendance::class,
            'hostel_id'       => $hostelId,
            'user_id'         => auth()->id() ?? null, // Kisne attendance mark ki (Warden/Admin)

            // --- PERFECT TARGETING IDs ---
            'student_user_id' => $studentUserId, // Student ko target karne ke liye
            'parent_id'       => $parentUserId,   // Parent ko target karne ke liye
            'warden_id'       => $wardenId,       // Warden ko target karne ke liye

            // --- STATUS FLAGS (Sabke liye Unread) ---
            'is_view_admin'   => 0,
            'is_view_warden'  => 0,
            'is_view_student' => 0,
            'is_view_parent'  => 0,

            // Purane columns backup ke liye (Optional)
            'student_id'      => $studentUserId,
        ]);
    }

    /**
     * Specifically for Payments (Rent, Deposit, Fine, etc.)
     */
    public function payment_created(int $paymentId, ?int $studentUserId, ?int $hostelId, string $type, float $amount): Notifications
    {
        // 1. Parent ki User ID nikaalo (Guardian table se)
        $parentUserId = \App\Models\Guardian::where('user_id', $studentUserId)
            ->orWhere('student_id', function ($query) use ($studentUserId) {
                $query->select('id')->from('students')->where('user_id', $studentUserId);
            })
            ->value('user_id');

        // 2. Warden ki ID nikaalo (Check karne ke liye ki uske hostel ka payment hai)
        $wardenId = \App\Models\User::where('hostel_id', $hostelId)
            ->value('id');

        // 3. Payment type ke hisaab se Title set karein
        $notificationTitle = match (strtolower($type)) {
            'emi_plan'    => 'EMI Installment Received',
            'rent'        => 'Rent Payment Received',
            'fine'        => 'Fine Payment Received',
            'deposit'     => 'Security Deposit Received',
            default       => 'Payment Received',
        };

        return \App\Models\Notifications::create([
            'name'            => $notificationTitle,
            'payment_id'      => $paymentId,
            'model_type'      => \App\Models\Payment::class,
            'hostel_id'       => $hostelId,
            'user_id'         => auth()->id() ?? null,

            // --- PERFECT TARGETING IDs ---
            'student_user_id' => $studentUserId, // Student ko target karne ke liye
            'parent_id'       => $parentUserId,   // Parent ko target karne ke liye
            'warden_id'       => $wardenId,       // Warden ko target karne ke liye

            // --- STATUS FLAGS ---
            'is_view_admin'   => 0, // Super Admin ke liye unread
            'is_view_warden'  => 0, // Warden dashboard ke liye unread
            'is_view_student' => 0, // Student mobile app ke liye unread
            'is_view_parent'  => 0, // Parent mobile app ke liye unread

            // Purana backup column
            'student_id'      => $studentUserId,
        ]);
    }
    /**
     * Notification for EMI Plan Creation
     */
    public function emi_plan_created(int $paymentId, ?int $studentUserId, ?int $hostelId): Notifications
    {
        // 1. Parent ki User ID nikaalo (Guardian table se)
        $parentUserId = \App\Models\Guardian::where('user_id', $studentUserId)
            ->orWhere('student_id', function ($query) use ($studentUserId) {
                $query->select('id')->from('students')->where('user_id', $studentUserId);
            })
            ->value('user_id');

        // 2. Is hostel ke Warden ki ID nikaalo
        $wardenId = \App\Models\User::where('hostel_id', $hostelId)
            ->value('id');

        return \App\Models\Notifications::create([
            'name'            => 'EMI Plan Generated', // Excel title match
            'payment_id'      => $paymentId,
            'model_type'      => \App\Models\Payment::class,
            'hostel_id'       => $hostelId,
            'user_id'         => auth()->id() ?? null, // Admin jisne plan banaya

            // --- PERFECT TARGETING IDs ---
            'student_user_id' => $studentUserId, // Student app target
            'parent_id'       => $parentUserId,   // Parent app target
            'warden_id'       => $wardenId,       // Warden dashboard target

            // --- STATUS FLAGS (Sabke liye Unread) ---
            'is_view_admin'   => 0,
            'is_view_warden'  => 0,
            'is_view_student' => 0,
            'is_view_parent'  => 0,

            // Purana backup column
            'student_id'      => $studentUserId,
        ]);
    }


    /**
     * Specifically for Complaints (New, Assigned, Resolved, etc.)
     */
    public function complaint_created(int $complaintId, ?int $studentUserId, ?int $hostelId, ?string $complaintType): Notifications
    {
        // 1. Parent/Guardian ID nikaalo
        $parentUserId = \App\Models\Guardian::where('user_id', $studentUserId)
            ->orWhere('student_id', function ($query) use ($studentUserId) {
                $query->select('id')->from('students')->where('user_id', $studentUserId);
            })
            ->value('user_id');

        // 2. Warden ki ID nikaalo (Check karne ke liye ki uske hostel ki complaint hai)
        // Multiple wardens ho sakte hain to value() ki jagah logic adjust kar sakte hain
        $wardenId = \App\Models\User::where('hostel_id', $hostelId)
            ->whereHas('roles', function ($q) {
                $q->where('name', 'Warden');
            })
            ->value('id');

        return \App\Models\Notifications::create([
            'name'            => 'New Complaint Registered',
            'complaint_id'    => $complaintId, // Complaint ID set ho rahi hai
            'complaint_type'    => $complaintType, // Complaint Type set ho rahi hai
            'model_type'      => \App\Models\Complaint::class,
            'hostel_id'       => $hostelId,
            'user_id'         => auth()->id(),

            // --- TARGETING IDs ---
            'student_user_id' => $studentUserId,
            'parent_id'       => $parentUserId,
            'warden_id'       => $wardenId,

            // --- STATUS FLAGS ---
            'is_view_admin'   => 0,
            'is_view_warden'  => 0,
            'is_view_student' => 0,
            'is_view_parent'  => 0,

            'student_id'      => $studentUserId,
        ]);
    }


    /**
     * Kisi bhi User ID par push notification bhejne ke liye.
     */
    public function sendPushNotification($userId, $title, $body, $data = [])
    {
        // 1. Us User ke saare active tokens nikaalein (Multiple devices support)
        $tokens = FcmToken::where('user_id', $userId)->pluck('token')->toArray();

        if (empty($tokens)) {
            Log::info("No FCM tokens found for User ID: {$userId}. Skipping notification.");
            return false;
        }

        // 2. Firebase Messaging Instance lein (Package automatically handle karega)
        $messaging = app('firebase.messaging');

        // 3. Message structure taiyar karein
        $message = CloudMessage::new()
            ->withNotification(FirebaseNotification::create($title, $body))
            ->withData(array_merge(['click_action' => 'FLUTTER_NOTIFICATION_CLICK'], $data));

        try {
            $report = $messaging->sendMulticast($message, $tokens);

            if ($report->hasFailures()) {
                // Naya tareeka: seedha failures() par loop chalayein
                foreach ($report->failures() as $failure) {
                    Log::warning("FCM Individual Failure: " . $failure->error()->getMessage());
                }
            }

            return true;
        } catch (\Exception $e) {
            Log::error("Firebase Sending Error: " . $e->getMessage());
            return false;
        }
    }
}
