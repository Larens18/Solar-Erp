<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;

class Notifications extends Model
{
    protected $table = 'notifications';

    protected $fillable = [
        'name',
        'model_type',
        'is_view',
        'user_id',
        'hostel_id',
        'student_id',
        'enq_id',
        'leave_id',
        'leave_created',
        'attendance_id',
        'complaint_id',
        'complaint_type',
        'payment_id',

        // --- NAYE TARGETING COLUMNS (IDs) ---
        'warden_id',        // Warden ko target karne ke liye
        'parent_id',        // Parent ko target karne ke liye
        'student_user_id',  // Student ko target karne ke liye (User Table ID)

        'is_deleted_admin',
        'is_deleted_warden',
        'is_deleted_student',
        'is_deleted_parent',

        // --- NAYE STATUS FLAGS (VIEW STATUS) ---
        'is_view_admin',    // Admin/Manager ne dekha ya nahi
        'is_view_warden',   // Warden ne dekha ya nahi
        'is_view_student',  // Student ne dekha ya nahi
        'is_view_parent',   // Parent ne dekha ya nahi
    ];

    protected $casts = [
        'details' => 'array',

        'is_view_admin'   => 'boolean',
        'is_view_warden'  => 'boolean',
        'is_view_student' => 'boolean',
        'is_view_parent'  => 'boolean',
        'is_view'         => 'boolean',
    ];

    // app/Models/Notifications.php

    protected $appends = ['title', 'details', 'url', 'icon'];

    // 1. Title Attribute
    public function getTitleAttribute(): string
    {
        return match ($this->model_type) {
            \App\Models\Student::class => 'New Student Assigned',
            \App\Models\Enquiry::class => 'New Enquiry Received',
            \App\Models\Attendance::class => 'Student Absent Alert',
            // Notifications List Title logic
            \App\Models\Complaint::class => match ($this->complaint_type) {
                'approve'  => 'Complaint Approved',
                'resolved' => 'Complaint Resolved',
                'reject'   => 'Complaint Rejected',
                'create'   => 'New Complaint Registered',
                default    => 'Complaint Update',
            },
            // PAYMENT CASE ADDED HERE
            // dd($this->payment?->type),
            \App\Models\Payment::class => match ($this->payment?->type) {
                'emi_plan'         => 'EMI Installment Received',
                'rent'        => 'Rent Payment Received',
                'deposit'     => 'Security Deposit Received',
                'fine'        => 'Fine/Penalty Received',
                'maintenance' => 'Maintenance Fee Received',
                default       => 'Payment Confirmation',
            },
            \App\Models\Leave::class   => match ($this->leave_created) {
                'Warden' => 'Leave Approved',
                'Reject' => 'Leave Rejected',
                default  => 'New Leave Request',
            },
            default                    => 'General Notification',
        };
    }


    public function getDetailsAttribute(): array
    {
        // Hamesha ensure karo ki har case ek array hi return kare
        return match ($this->model_type) {

            // STUDENT DETAILS
            \App\Models\Student::class => $this->student ? [
                'Type'         => 'A new student has been assigned',
                'Student Name' => trim(($this->student->user->first_name ?? '') . ' ' . ($this->student->user->last_name ?? '')),
                'Aadhar No'    => $this->student->aadhar_number ?? 'N/A',
                'Hostel'       => $this->student->user->hostel->name ?? 'N/A',
                'Date' => $this->created_at->format('d-M-Y h:i A'),
            ] : [],

            // LEAVE DETAILS (Fixed Nesting)
            \App\Models\Leave::class => $this->leave ? [
                'Type' => match ($this->leave_created) {
                    'Warden' => 'Your leave request has been approved',
                    'Reject' => 'Your leave request has been rejected',
                    default  => 'A student has applied for leave',
                },
                'Student Name' => trim(($this->leave->user->first_name ?? '') . ' ' . ($this->leave->user->last_name ?? '')),
                'Leave Type'   => ucfirst($this->leave->leave_type),
                'Dates'        => $this->leave->start_date?->format('d-M-Y') . ' to ' . $this->leave->end_date?->format('d-M-Y'),
                'Hostel'       => $this->leave->user->hostel->name ?? 'N/A',
                'Date' => $this->created_at->format('d-M-Y h:i A'),

            ] : [],

            // ENQUIRY DETAILS
            \App\Models\Enquiry::class => $this->enquiry ? [
                'Type'         => 'A new enquiry has been submitted',
                'Student Name' => trim($this->enquiry->first_name . ' ' . ($this->enquiry->last_name ?? '')),
                'Mobile'       => $this->enquiry->mobile ?? 'N/A',
                'Course'       => $this->enquiry->course_name ?? 'N/A',
                'Hostel'       => $this->hostel->name ?? 'N/A',
                'Date' => $this->created_at->format('d-M-Y h:i A'),

            ] : [],

            // ATTENDANCE DETAILS
            \App\Models\Attendance::class => $this->attendance ? [
                'Type'         => 'Attendance Alert',
                'Student Name' => ($this->attendance->student->first_name ?? '') . ' ' . ($this->attendance->student->last_name ?? ''),
                'Status'       => 'ABSENT',
                'Session'      => ucfirst($this->attendance->attendance_session),
                'Date'         => \Carbon\Carbon::parse($this->attendance->attendance_date)->format('d-M-Y'),
                'Date' => $this->created_at->format('d-M-Y h:i A'),

            ] : [],

            // PAYMENT DETAILS
            \App\Models\Payment::class => $this->payment ? [
                'Student'  => ($this->payment->student->first_name ?? 'N/A') . ' ' . ($this->payment->student->last_name ?? ''),
                'Amount'   => '₹' . number_format($this->payment->amount),
                'Category' => ucfirst($this->payment->type),
                'Hostel'   => $this->hostel?->name ?? 'N/A',
                'Date'     => \Carbon\Carbon::parse($this->payment->payment_date)->format('d-M-Y'),
                'Date' => $this->created_at->format('d-M-Y h:i A'),

            ] : [],


            // COMPLAINT DETAILS
            \App\Models\Complaint::class => $this->complaint ? [
                // 1. Dynamic Type based on complaint_type column
                'Type' => match ($this->complaint_type) {
                    'approve'  => 'Complaint Approved',
                    'resolved' => 'Complaint Resolved',
                    'reject'   => 'Complaint Rejected',
                    'create'   => 'New Complaint Registered',
                    default    => 'Complaint Update',
                },
                'Student'     => ($this->complaint->student->first_name ?? 'N/A') . ' ' . ($this->complaint->student->last_name ?? ''),
                'Category'    => $this->complaint->category->name ?? 'General',
                'Priority'    => strtoupper($this->complaint->priority),
                // --- DYNAMIC DESCRIPTION LOGIC ---
                'Description' => match ($this->complaint_type) {
                    'reject'   => \Illuminate\Support\Str::limit($this->complaint->rejection_remarks, 50) ?? 'No rejection remarks provided.',
                    'resolved' => \Illuminate\Support\Str::limit($this->complaint->resolution_notes, 50) ?? 'Problem has been fixed.',
                    'approve'  => \Illuminate\Support\Str::limit($this->complaint->approval_remarks, 50) ?? 'Your complaint has been approved.',
                    // Default me main description dikhayenge (e.g. for 'create')
                    default    => \Illuminate\Support\Str::limit($this->complaint->description, 50),
                },
                'Hostel'      => $this->hostel?->name ?? 'N/A',
                'Status'      => strtoupper($this->complaint->status),
                'Date'        => $this->created_at->format('d-M-Y h:i A'),
            ] : [],

            default => [], // Default hamesha khali array return karega
        };
    }

    // 3. URL Attribute
    public function getUrlAttribute(): string
    {
        // dd($this->student_id);
        return match ($this->model_type) {
            \App\Models\Student::class => ($this->student && $this->student->user_id)
                ? route('students.show', $this->student->user_id)
                : '#',

            // Leave URL (Specific Leave ID ke saath)
            \App\Models\Leave::class => $this->leave_id
                ? route('leaves.show', $this->leave_id)
                : '#',

            \App\Models\Enquiry::class => $this->enq_id
                ? route('hostels.enquiries.show', [$this->hostel_id, $this->enq_id])
                : '#',

            \App\Models\Attendance::class => route('attendance.show', $this->attendance_id),

            // Payment notification student profile ke payment tab par bhejegi
            \App\Models\Payment::class => ($this->payment && $this->payment->student_id)
                ? route('students.show', [$this->payment->student_id, 'tab' => 'payments']) . '#payments'
                : '#',


            // Complaint notification logic (Naya block)
            \App\Models\Complaint::class => ($this->complaint_id)
                ? route('complaints.show', $this->complaint_id)
                : '#',

            default  => '#',
        };
    }

    // 4. Icon Attribute
    public function getIconAttribute(): string
    {
        return match ($this->model_type) {
            \App\Models\Student::class => 'fa-solid fa-user-graduate',
            \App\Models\Enquiry::class => 'fa-solid fa-clipboard-list',
            \App\Models\Attendance::class => 'fa-solid fa-user-xmark ',
            \App\Models\Payment::class    => 'fa-solid fa-file-invoice-dollar',

            // New Complaint ke liye exclamation circle ya bug icon
            \App\Models\Complaint::class  => 'fa-solid fa-circle-exclamation',

            // Leave ke liye Calendar ya Plane icon (Leave departure ke liye)
            // Leave Icons based on Creator/Status
            \App\Models\Leave::class => match ($this->leave_created) {
                'Warden' => 'fa-solid fa-calendar-check',  // Approved
                'Reject' => 'fa-solid fa-calendar-xmark',   // Rejected
                default  => 'fa-solid fa-calendar-day',    // New Request
            },
            default                    => 'fa-solid fa-bell',
        };
    }

    // 5. Row Class (Dynamic based on Role)
    public function getRowClassAttribute(): string
    {
        $user = auth()->user();

        // Agar user logged in nahi hai toh default return kar do
        if (!$user) {
            return 'notification-read';
        }

        // Role ke hisaab se sahi column check karo
        $isUnread = match (true) {
            $user->hasAnyRole(['Global Admin', 'Hostel Manager'])
            => $this->is_view_admin == 0,

            $user->hasAnyRole(['Hostel Guard', 'Hostel Staff', 'Attendance Admin', 'Warden'])
            => $this->is_view_warden == 0,

            $user->hasRole('Hosteller')
            => $this->is_view_student == 0,

            $user->hasRole('Parent')
            => $this->is_view_parent == 0,

            default => $this->is_view == 0,
        };

        return $isUnread ? 'notification-unread' : 'notification-read';
    }


    protected static function booted()
    {
        static::created(function ($notification) {
            $service = new \App\Services\NotificationService();

            $title = $notification->name ?? 'Sahyog Hostel Update';

            // Aapka accessor call ho raha hai
            $details = $notification->details;

            // --- YAHAN HAI LOGIC ---
            // 1. Pehle 'Description' check karo (Complaints ke liye)
            // 2. Agar wo nahi hai, toh 'Type' check karo (Leave/Attendance ke liye)
            // 3. Agar wo bhi nahi hai, toh 'Status' ya 'Category' check karo
            $body = $details['Description']
                ?? $details['Type']
                ?? $details['Status']
                ?? $details['Category']
                ?? 'New notification received. Check details in app.';

            // Push bhejte waqt data array bhi bhej sakte hain (Optional)
            $extraData = [
                'model_id' => $notification->id,
                'model_type' => $notification->model_type
            ];

            // --- SENDING ---
            if ($notification->student_user_id) {
                $service->sendPushNotification($notification->student_user_id, $title, $body, $extraData);
            }

            if ($notification->parent_id) {
                $service->sendPushNotification($notification->parent_id, "Parent Alert: " . $title, $body, $extraData);
            }

            if ($notification->warden_id) {
                $service->sendPushNotification($notification->warden_id, "Warden Alert: " . $title, $body, $extraData);
            }
        });
    }


    // Relationship
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /**
     * Relation with Hostel Model
     */
    public function hostel()
    {
        return $this->belongsTo(\App\Models\Hostel::class, 'hostel_id');
    }

    /**
     * Relation with Leave Model
     */
    public function leave()
    {
        return $this->belongsTo(\App\Models\Leave::class, 'leave_id');
    }


    // Relationship Enquiry  Model
    public function enquiry(): BelongsTo
    {
        return $this->belongsTo(Enquiry::class, 'enq_id');
    }

    // Relationship Attendance Model
    public function attendance()
    {
        return $this->belongsTo(Attendance::class, 'attendance_id');
    }


    // Relationship payment Model
    public function payment()
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    public function complaint()
    {
        // 'complaint_id' aapke notifications table ka column name hai
        return $this->belongsTo(\App\Models\Complaint::class, 'complaint_id');
    }



    //     ALTER TABLE `notifications` 
    // -- Dedicated Targeting IDs (Kisko dikhana hai)
    // ADD COLUMN `warden_id` INT(11) NULL AFTER `hostel_id`,
    // ADD COLUMN `parent_id` INT(11) NULL AFTER `warden_id`,
    // ADD COLUMN `student_user_id` INT(11) NULL AFTER `parent_id`,

    // -- Status Flags (Kisne read kiya hai)
    // ADD COLUMN `is_view_admin` TINYINT(1) DEFAULT 0 AFTER `student_user_id`,
    // ADD COLUMN `is_view_warden` TINYINT(1) DEFAULT 0 AFTER `is_view_admin`,
    // ADD COLUMN `is_view_student` TINYINT(1) DEFAULT 0 AFTER `is_view_warden`,
    // ADD COLUMN `is_view_parent` TINYINT(1) DEFAULT 0 AFTER `is_view_student`;

    // -- Optimization ke liye Indexes
    // CREATE INDEX idx_notif_warden ON notifications(warden_id);
    // CREATE INDEX idx_notif_parent ON notifications(parent_id);
    // CREATE INDEX idx_notif_student ON notifications(student_user_id);


    //     ALTER TABLE `notifications` 
    // ADD COLUMN `is_deleted_admin` TINYINT(1) DEFAULT 0 AFTER `is_view_parent`,
    // ADD COLUMN `is_deleted_warden` TINYINT(1) DEFAULT 0 AFTER `is_deleted_admin`,
    // ADD COLUMN `is_deleted_student` TINYINT(1) DEFAULT 0 AFTER `is_deleted_warden`,
    // ADD COLUMN `is_deleted_parent` TINYINT(1) DEFAULT 0 AFTER `is_deleted_student`;

    // -- Performance ke liye indexes (Optional but recommended)
    // CREATE INDEX idx_notif_del_admin ON notifications(is_deleted_admin);
    // CREATE INDEX idx_notif_del_warden ON notifications(is_deleted_warden);
    // CREATE INDEX idx_notif_del_student ON notifications(is_deleted_student);
    // CREATE INDEX idx_notif_del_parent ON notifications(is_deleted_parent);
}
