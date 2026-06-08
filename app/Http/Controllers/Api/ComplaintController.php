<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintAttachment;
use App\Models\ComplaintCategory;
use App\Models\Guardian;
use App\Models\Hostel;
use App\Models\HostelNoticeBoard;
use App\Models\Staff;
use App\Models\Student;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ComplaintController extends Controller
{
    // Property define karo
    protected $notificationService;

    // Constructor mein inject karo
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }
    /**
     * Fetch hostelList .
     */
    public function hostelList(): JsonResponse
    {
        try {
            $user = auth()->user();

            // Agar user login hai aur uska hostel_id set hai
            // ERP standards ke hisab se query ko optimize rakhein
            $hostels = Hostel::where('id', $user->hostel_id)
                ->get();

            if ($hostels->isEmpty()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'No hostel assigned to this user.',
                ], 404);
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Hostel details retrieved successfully.',
                'data'    => $hostels
            ], 200);
        } catch (\Exception $e) {
            // Error logging for debugging
            Log::error("Hostel List API Error: " . $e->getMessage());

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to fetch hostel details.',
                'error'   => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function complaintList(Request $request): JsonResponse
    {
        try {
            $perPage = $request->query('per_page', 10);
            $user = auth()->user();

            // 1. Base Query with Relationships
            $query = Complaint::with([
                'category:id,name',
                'student:id,first_name,last_name',
                'assignedTo:id,first_name,last_name'
            ])->select([
                'id',
                'description',
                'complaint_datetime',
                'complaint_category_id',
                'student_id',
                'assigned_to',
                'priority',
                'status',
                'hostel_id'
            ]);

            // 2. Role-based Logic
            // Agar "Hostel Manager" hai toh uske hostel ki saari complaints dikhao
            if ($user->hasRole('Hostel Manager')) {
                $query->where('hostel_id', $user->hostel_id);
            } else if ($user->hasRole('Parent')) {
                // Parent: Apne bache (student) ki complaints
                $guardian = Guardian::where('user_id', $user->id)->first();

                if (!$guardian || !$guardian->student_id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Guardian or linked student record not found.'
                    ], 404);
                }

                // Student fetch karke uska user_id filter mein daalna
                $student = Student::find($guardian->student_id);

                if (!$student) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Linked student not found.'
                    ], 404);
                }
                // Agar normal student hai toh sirf uski apni complaints
                $query->where('student_id', $student->user_id);
            } else {
                // Agar normal student hai toh sirf uski apni complaints
                $query->where('student_id', $user->id);
            }

            // 3. Execution with Pagination
            $complaints = $query->latest('id')
                ->paginate($perPage)
                ->withQueryString();


            // --- FLATTENING LOGIC ---
            $complaints->getCollection()->transform(function ($item) {
                // Student Name Flat
                $item->student_name = $item->student
                    ? trim($item->student->first_name . ' ' . $item->student->last_name)
                    : 'N/A';

                // Assigned To Name Flat
                $item->assigned_to_name = $item->assignedTo
                    ? trim($item->assignedTo->first_name . ' ' . $item->assignedTo->last_name)
                    : 'Not Assigned';

                // Category Name Flat
                $item->category_name = $item->category->name ?? 'General';

                // Relationship objects ko delete kar do taaki output saaf dikhe
                unset($item->student, $item->assignedTo, $item->category);

                return $item;
            });

            return response()->json([
                'status'  => 'success',
                'message' => 'Complaints retrieved successfully.',
                'data'    => $complaints->items(),
                'meta'    => [
                    'current_page'  => $complaints->currentPage(),
                    'last_page'     => $complaints->lastPage(),
                    'per_page'      => $complaints->perPage(),
                    'total'         => $complaints->total(),
                    'next_page_url' => $complaints->nextPageUrl(),
                    'prev_page_url' => $complaints->previousPageUrl(), // Fixed
                ]
            ], 200);
        } catch (\Exception $e) {
            Log::error("Complaint List API Error: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Failed to fetch complaints.'], 500);
        }
    }

    public function complaintDetails(Request $request, $id): JsonResponse
    {
        try {
            // Single record fetch kar rahe hain, isliye Pagination ki zarurat nahi details mein
            $complaint = Complaint::where('id', $id)
                ->with([
                    'hostel:id,name,type', // Sahi tarika: sirf columns select karein
                    'category:id,name',
                    'student:id,first_name,last_name',
                    'assignedTo:id,first_name,last_name'
                ])
                ->select([
                    'id',
                    'description',
                    'complaint_datetime',
                    'hostel_id',
                    'complaint_category_id',
                    'student_id',
                    'priority',
                    'status',
                    'assigned_to',
                    'assigned_date',
                    'approval_remarks',
                    'rejection_remarks',
                    'close_remarks',
                    'resolution_notes',
                    'expected_resolution_date',
                    'resolution_date',
                    'student_feedback'
                ])
                ->first(); // Details hamesha first() hoti hain

            if (!$complaint) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Complaint not found.'
                ], 404);
            }

            // --- FLATTENING LOGIC (Single Object ke liye) ---
            $data = $complaint->toArray();

            // 1. Name Formatting
            $data['student_name'] = $complaint->student
                ? trim($complaint->student->first_name . ' ' . $complaint->student->last_name)
                : 'N/A';

            $data['assigned_to_name'] = $complaint->assignedTo
                ? trim($complaint->assignedTo->first_name . ' ' . $complaint->assignedTo->last_name)
                : 'Not Assigned';

            $data['category_name'] = $complaint->category->name ?? 'General';
            $data['hostel_name']   = $complaint->hostel->name ?? 'N/A';
            $data['hostel_type']   = $complaint->hostel->type ?? 'N/A';

            // 2. Date Formatting (Carbon use karke)
            // Format: d-M-Y h:i A => 02-Apr-2026 05:33 PM
            $data['complaint_datetime'] = $complaint->complaint_datetime
                ? \Carbon\Carbon::parse($complaint->complaint_datetime)->format('d-M-Y h:i A')
                : null;

            $data['assigned_date'] = $complaint->assigned_date
                ? \Carbon\Carbon::parse($complaint->assigned_date)->format('d-M-Y h:i A')
                : null;

            $data['expected_resolution_date'] = $complaint->expected_resolution_date
                ? \Carbon\Carbon::parse($complaint->expected_resolution_date)->format('d-M-Y') // Time zaruri nahi expected date me
                : null;

            $data['resolution_date'] = $complaint->resolution_date
                ? \Carbon\Carbon::parse($complaint->resolution_date)->format('d-M-Y h:i A')
                : null;

            // Clean up
            unset($data['student'], $data['assigned_to'], $data['category'], $data['hostel']);

            return response()->json([
                'status'  => 'success',
                'message' => 'Complaint details retrieved successfully.',
                'data'    => $data
            ], 200);
        } catch (\Exception $e) {
            Log::error("Complaint Details API Error: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch details.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function staffList(Request $request): JsonResponse
    {
        try {
            $authUser = $request->user(); // Authenticated user context

            // 1. Base Query with Relations
            $staffsQuery = Staff::with(['user:id,first_name,last_name', 'hostels:id']);

            // 2. Role-based Filtering
            // Agar Global Admin nahi hai, to sirf uske hostel ke staff dikhao ya wo staff jinka koi hostel assigned nahi hai
            if (!$authUser->hasRole('Global Admin')) {
                $staffsQuery->where(function ($q) use ($authUser) {
                    $q->whereHas('hostels', function ($q2) use ($authUser) {
                        $q2->where('hostels.id', $authUser->hostel_id);
                    })->orWhereDoesntHave('hostels');
                });
            }

            $staffs = $staffsQuery->get();

            // 3. Data Transformation (Flattening)
            $staffsJson = $staffs->map(fn($s) => [
                'id'          => $s->user_id, // Isse hi complaint assign hogi
                'user_id'     => $s->user_id,
                'name'        => trim(($s->user->first_name ?? '') . ' ' . ($s->user->last_name ?? '')) . ' - ' . ($s->designation ?? 'Staff'),
                'designation' => $s->designation,
                'hostel_ids'  => $s->hostels->pluck('id')->toArray(),
            ])->values();

            return response()->json([
                'status'  => 'success',
                'message' => 'Staff list retrieved successfully.',
                'data'    => $staffsJson
            ], 200);
        } catch (\Exception $e) {
            Log::error("Staff List API Error: " . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to fetch staff list.'
            ], 500);
        }
    }


    public function assignTo(Request $request, $id): JsonResponse
    {
        $complaint = Complaint::find($id);

        if (!$complaint) {
            return response()->json(['status' => 'error', 'message' => 'Complaint not found.'], 404);
        }

        // 1. Validation: Ab assigned_date bhi check hogi
        $validator = Validator::make($request->all(), [
            'assigned_to'              => 'required|exists:users,id',
            'assigned_date'            => 'nullable|date', // Request se aayegi
            'expected_resolution_date' => 'nullable|date|after_or_equal:assigned_date', // Assigned date ke baad ki honi chahiye
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation Failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            // 2. Update Complaint Table using Request Dates
            $complaint->update([
                'status'                   => 'in_progress',
                'assigned_to'              => $request->assigned_to,
                'assigned_date'            => $request->assigned_date,
                'expected_resolution_date' => $request->expected_resolution_date,
            ]);

            DB::commit();

            // 4. Formatted Response
            return response()->json([
                'status'  => 'success',
                'message' => 'Complaint assigned successfully.',
                'data'    => [
                    'complaint_id'             => $complaint->id,
                    'assigned_to_id'           => $request->assigned_to,
                    'assigned_date'            => $request->assigned_date
                        ? \Carbon\Carbon::parse($request->assigned_date)->format('d-M-Y')
                        : null,
                    'expected_resolution_date' => $request->expected_resolution_date
                        ? \Carbon\Carbon::parse($request->expected_resolution_date)->format('d-M-Y')
                        : null,
                    'status'                   => 'assigned'
                ]
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Complaint Assign API Error: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Failed to assign complaint.'], 500);
        }
    }

    /**
     * Fetch categories and user status for creating a complaint.
     */
    public function create(): JsonResponse
    {
        try {
            $user = auth()->user();

            // Eager load hostel to avoid N+1 issues
            $categories = ComplaintCategory::with('hostel')
                ->where(function ($query) use ($user) {
                    $query->whereNull('hostel_id')
                        ->orWhere('hostel_id', $user?->hostel_id);
                })
                ->get();

            return response()->json([
                'status'  => 'success',
                'message' => 'Data retrieved successfully',
                // Resource ke bina data ko yahan filter kar sakte hain
                'categories' => $categories->map(function ($category) {
                    if ($category->hostel_id === null) {
                        $category->name .= ' (Global)';
                    }
                    return [
                        'id'   => $category->id,
                        'name' => $category->name,
                        'priority' => $category->priority,
                    ];
                }),
            ], 200);
        } catch (\Exception $e) {
            // Error logging
            Log::error("Complaint Category Fetch Error: " . $e->getMessage());

            return response()->json([
                'status'  => 'error',
                'message' => 'Internal Server Error',
            ], 500);
        }
    }


    public function store(Request $request): JsonResponse
    {
        $user = auth()->user();

        // 1. Validation (student_id ab request se hat gaya hai)
        $request->validate([
            'complaint_category_id' => 'required|exists:complaint_categories,id',
            'description'           => 'required|string|min:10',
            'priority'              => 'required|in:low,medium,high',
            'student_remarks'       => 'nullable|string',
            'attachments.*'         => 'nullable|file|max:10240',
        ]);

        DB::beginTransaction();

        try {
            // Students cannot assign staff; only admins/managers can
            // 2. Create Complaint using Auth data
            $complaint = Complaint::create([
                'student_id'               => $user->id, // Auth se utha liya
                'hostel_id'                => $user->hostel_id, // User ke profile se sync
                'complaint_category_id'    => $request->complaint_category_id,
                'complaint_datetime'       => $request->complaint_datetime,
                'description'              => $request->description,
                'priority'                 => $request->priority,
                'student_remarks'          => $request->student_remarks,
                'status'                   => 'pending',
                'created_by'               => $user->id,
                'assigned_to'              => null,
                'assigned_date'            => null,
            ]);

            // 3. Handle File Attachments
            if ($request->hasFile('attachments')) {
                // Postman key 'remark[]' ke hisab se yahan 'remark' use karein
                $remarks = $request->input('remark', []);

                foreach ($request->file('attachments') as $index => $file) {
                    $path = $file->store('complaints/attachments', 'public');

                    ComplaintAttachment::create([
                        'complaint_id' => $complaint->id,
                        'file_path'    => $path,
                        'file_name'    => $file->getClientOriginalName(),
                        'mime_type'    => $file->getMimeType(),
                        'file_size'    => $file->getSize(),
                        // Index wise remark uthayega (0 ka 0, 1 ka 1)
                        'remark'       => $remarks[$index] ?? null,
                        'uploaded_by'  => auth()->id(),
                    ]);
                }
            }

            // 3. TRIGGER NOTIFICATION (Jaise aapne manga tha)
            $this->notificationService->complaint_created(
                $complaint->id,
                $user->id,
                $user->hostel_id,
                'create' // Complaint Type
            );

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Complaint registered successfully',
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("API Complaint Store Error: " . $e->getMessage());

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to process complaint registration.',
                'error'   => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function approve(Request $request, $id): JsonResponse
    {
        $complaint = Complaint::find($id);

        if (!$complaint) {
            return response()->json(['status' => 'error', 'message' => 'Complaint not found.'], 404);
        }

        if ($complaint->status !== 'pending') {
            return response()->json(['status' => 'error', 'message' => 'Only pending complaints can be approved.'], 422);
        }

        $validator = Validator::make($request->all(), [
            'approval_remarks' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => 'Validation Failed'], 422);
        }

        // Ek variable me current time save kar lo safety ke liye
        $approvedAt = now();

        DB::beginTransaction();
        try {
            $complaint->update([
                'status'           => 'approved',
                'approval_remarks' => $request->approval_remarks,
                'approved_at'      => $approvedAt,
            ]);

            $this->notificationService->complaint_created(
                $complaint->id,
                $complaint->student_id,
                $complaint->hostel_id,
                'approve'
            );

            DB::commit();

            // Response bhejte waqt direct $approvedAt variable use karo taaki format() error na de
            return response()->json([
                'status'  => 'success',
                'message' => 'Complaint approved successfully.',
                'data'    => [
                    'complaint_id' => $complaint->id,
                    'status'       => $complaint->status,
                    'approved_at'  => $approvedAt->format('d-M-Y h:i A') // No more null error
                ]
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Complaint Approval API Error: " . $e->getMessage());

            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong during approval.',
                'error'   => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }



    /**
     * Reject complaint with remarks via API
     */
    public function reject(Request $request, $id): JsonResponse
    {
        // 1. Complaint Check
        $complaint = Complaint::find($id);

        if (!$complaint) {
            return response()->json(['status' => 'error', 'message' => 'Complaint not found.'], 404);
        }

        // 2. Business Logic: Only pending can be rejected
        if ($complaint->status !== 'pending') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Only pending complaints can be rejected.'
            ], 422);
        }

        // 3. Validation
        $validator = Validator::make($request->all(), [
            'rejection_remarks' => 'required|string|min:5|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation Failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        $rejectedAt = now();

        DB::beginTransaction();
        try {
            // 4. Update Status
            $complaint->update([
                'status'            => 'rejected',
                'rejection_remarks' => $request->rejection_remarks,
                'rejected_at'       => $rejectedAt,
            ]);

            // 5. Trigger Notification (Reject Type)
            if (isset($this->notificationService)) {
                $this->notificationService->complaint_created(
                    $complaint->id,
                    $complaint->student_id,
                    $complaint->hostel_id,
                    'reject'
                );
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Complaint rejected successfully.',
                'data'    => [
                    'complaint_id' => $complaint->id,
                    'status'       => 'rejected',
                    'rejected_at'  => $rejectedAt->format('d-M-Y h:i A'),
                    'remarks'      => $request->rejection_remarks
                ]
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Complaint Rejection API Error: " . $e->getMessage());

            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong while rejecting the complaint.'
            ], 500);
        }
    }


    /**
     * Resolve complaint via API
     */
    public function resolve(Request $request, $id): JsonResponse
    {
        // 1. Find Complaint
        $complaint = Complaint::find($id);

        if (!$complaint) {
            return response()->json(['status' => 'error', 'message' => 'Complaint not found.'], 404);
        }

        // 2. Authorization (Optional check)
        // $this->authorizeManagerOrAdmin();

        // 3. Validation: resolution_notes are mandatory
        $validator = Validator::make($request->all(), [
            'resolution_notes' => 'required|string|min:5|max:1000',
            'resolution_date'  => 'nullable|date' // Agar request se date leni ho
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation Failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        // Resolution time set karein (Request se ya Current time)
        $resolutionDate = $request->resolution_date ? \Carbon\Carbon::parse($request->resolution_date) : now();

        DB::beginTransaction();
        try {
            // 4. Update Complaint Table
            $complaint->update([
                'status'           => 'resolved',
                'resolution_notes' => $request->resolution_notes,
                'resolution_date'  => $resolutionDate,
            ]);

            // 5. Trigger Notification
            if (isset($this->notificationService)) {
                $this->notificationService->complaint_created(
                    $complaint->id,
                    $complaint->student_id,
                    $complaint->hostel_id,
                    'resolved'
                );
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Complaint resolved successfully.',
                'data'    => [
                    'complaint_id'    => $complaint->id,
                    'status'          => 'resolved',
                    'resolution_date' => $resolutionDate->format('d-M-Y h:i A'),
                    'notes'           => $request->resolution_notes
                ]
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Complaint Resolve API Error: " . $e->getMessage());

            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong while resolving the complaint.',
                'error'   => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Close complaint via API
     */
    public function close(Request $request, $id): JsonResponse
    {
        // 1. Find Complaint
        $complaint = Complaint::find($id);

        if (!$complaint) {
            return response()->json(['status' => 'error', 'message' => 'Complaint not found.'], 404);
        }

        // 2. Validation: close_remarks are optional but good for history
        $validator = Validator::make($request->all(), [
            'close_remarks' => 'nullable|string|max:1000',
            'closed_at'     => 'nullable|date' // Agar request se date bheji jaye
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation Failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        // Closed time logic
        $closedAt = $request->closed_at ? \Carbon\Carbon::parse($request->closed_at) : now();

        DB::beginTransaction();
        try {
            // 3. Update status to 'closed'
            $complaint->update([
                'status'        => 'closed',
                'close_remarks' => $request->close_remarks,
                'closed_at'     => $closedAt,
            ]);


            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Complaint closed successfully.',
                'data'    => [
                    'complaint_id' => $complaint->id,
                    'status'       => 'closed',
                    'closed_at'    => $closedAt->format('d-M-Y h:i A'),
                    'remarks'      => $request->close_remarks
                ]
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Complaint Close API Error: " . $e->getMessage());

            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong while closing the complaint.'
            ], 500);
        }
    }


    public function notice_details(Request $request)
    {
        try {
            // Hamesha pehla record hi uthayenge kyunki single row maintain karni hai
            $notice = HostelNoticeBoard::first();

            // VALIDATION: Agar table khali hai ya record nahi mila
            if (!$notice) {
                return response()->json([
                    'success' => false,
                    'message' => 'No notice found at the moment.',
                ], 404);
            }

            // Check if request is from API or AJAX
            return response()->json([
                'success' => true,
                'message' => 'Notice fetched successfully.',
                'data' => [
                    'id'         => $notice->id,
                    'title'      => $notice->title,
                    'raw_content' => $notice->content, // HTML for web/app view
                    'plain_text'  => strip_tags($notice->content), // Plain text if needed
                    'updated_at'  => $notice->updated_at->format('d-m-Y H:i'),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error("Notice Board Fetch Error: " . $e->getMessage());
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to load notice data.'
                ], 500);
            }
        }
    }
}
