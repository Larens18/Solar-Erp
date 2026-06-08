<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Hostel;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ReportController extends Controller
{
    public function hostelRevenue()
    {
        // Dropdown ke liye hostels hamesha chahiye
        $hostels = Hostel::latest('id')->get(['id', 'name']);
        // dd($hostels);
        return view('reports.hostel_revenue', compact('hostels'));
    }


    public function getHostelRevenueData(Request $request)
    {
        $year     = $request->filterYear;
        $month    = $request->filterMonth;
        $hostelId = $request->hostel_id;

        $query = Payment::query()
            ->where('payments.type', '!=', 'emi_plan') // Ambiguity se bachne ke liye table name
            ->with('hostel:id,name')
            ->select([
                'hostel_id',
                DB::raw('MONTH(payment_date) as month_num'),
                // NON-EMI COLLECTION
                DB::raw("SUM(CASE WHEN status='paid' AND type!='emi_installment' THEN amount ELSE 0 END) as total_collected"),
                // EMI COLLECTION
                DB::raw("SUM(CASE WHEN status='paid' AND type='emi_installment' THEN amount ELSE 0 END) as emi_paid_sum"),
                DB::raw('COUNT(DISTINCT student_id) as total_students_count')
            ]);

        // Filters
        if ($year && $year !== 'all') {
            $query->whereYear('payment_date', $year);
        }
        if ($month && $month !== 'all') {
            $query->whereMonth('payment_date', $month);
        }
        if ($hostelId && $hostelId !== 'all') {
            $query->where('hostel_id', $hostelId);
        }

        $query->groupBy('hostel_id', 'month_num');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('month', function ($row) {
                return \Carbon\Carbon::create()->month($row->month_num)->format('F');
            })
            ->addColumn('hostel', function ($row) {
                return $row->hostel->name ?? '-';
            })
            ->addColumn('total_revenue', function ($row) {
                return number_format($row->total_collected + $row->emi_paid_sum, 2, '.', '');
            })
            ->editColumn('collected', function ($row) {
                return number_format($row->total_collected, 2, '.', '');
            })
            ->editColumn('emi_revenue', function ($row) {
                return number_format($row->emi_paid_sum, 2, '.', '');
            })
            ->make(true);
    }


    public function emi_tracking()
    {
        // Dropdown ke liye hostels fetch karein
        $hostels = Hostel::orderBy('name')->get(['id', 'name']);

        $students = User::role('Hosteller')
            ->orderBy('first_name')->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name']);

        return view('reports.emi_tracking', compact('hostels', 'students'));
    }


    public function getRoomsByHostel($hostelId)
    {
        // Eager loading use karenge taaki details fetch ho sakein
        $rooms = Room::where('hostel_id', $hostelId)
            ->with(['hostel', 'roomType', 'beds'])
            ->latest('id')
            ->get();

        return response()->json($rooms);
    }



    public function getEmiTrackingReport(Request $request)
    {
        // Filter values
        $year = $request->filterYear;
        $month = $request->filterMonth;
        $hostelId = $request->hostel_id;
        $studentId = $request->student_id;
        $bedId = $request->bed_id;

        // Base query using Joins for better grouping performance
        $query = Payment::query()
            ->join('users', 'payments.student_id', '=', 'users.id')
            ->join('hostels', 'payments.hostel_id', '=', 'hostels.id')
            ->leftJoin('bed_allocations', function ($join) {
                $join->on('users.id', '=', 'bed_allocations.student_id')
                    ->where('bed_allocations.status', '=', 'active');
                // 'deleted_at' condition is ignored to avoid column-not-found error
            })
            ->leftJoin('beds', 'bed_allocations.bed_id', '=', 'beds.id')
            ->leftJoin('rooms', 'beds.room_id', '=', 'rooms.id')
            ->where('payments.type', 'emi_installment');

        // 1. Date Filters (Handling NULL due_date with payment_date)
        $query->whereYear(DB::raw("COALESCE(payments.due_date, payments.payment_date)"), $year);
        if ($month && $month !== 'all') {
            $query->whereMonth(DB::raw("COALESCE(payments.due_date, payments.payment_date)"), $month);
        }

        // 2. Applied Dynamic Filters
        if ($hostelId && $hostelId !== 'all') $query->where('payments.hostel_id', $hostelId);
        if ($studentId && $studentId !== 'all') $query->where('payments.student_id', $studentId);
        if ($bedId && $bedId !== 'all') $query->where('beds.id', $bedId);

        // 3. SELECT with Sum Aggregation for Single Row per Student
        $query->select([
            'users.id as student_primary_id',
            'users.user_id as student_uid_code', // Displaying Student ID Card No.
            'users.first_name',
            'users.last_name',
            'users.mobile',
            'users.email',
            'hostels.name as hostel_name',
            'rooms.room_number',
            'beds.bed_number',
            // Logic: Calculate Paid, Pending, and Grand Total per month/year
            DB::raw("SUM(CASE WHEN payments.status = 'paid' THEN payments.amount ELSE 0 END) as total_paid"),
            DB::raw("SUM(CASE WHEN payments.status = 'pending' THEN payments.amount ELSE 0 END) as total_pending"),
            DB::raw("SUM(payments.amount) as total_emi_amount"),
            // Sabse purani pending EMI ki date nikalne ke liye
            DB::raw("MIN(CASE WHEN payments.status = 'pending' THEN payments.due_date END) as earliest_pending_date"),

            // Report mein dikhane ke liye latest due date
            DB::raw("MAX(payments.due_date) as last_emi_date")
        ])
            ->groupBy(
                'users.id',
                'users.user_id',
                'users.first_name',
                'users.last_name',
                'users.mobile',
                'users.email',
                'hostels.name',
                'rooms.room_number',
                'beds.bed_number'
            );

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('student_uid', function ($row) {
                $url = route('students.show', $row->student_primary_id);
                return '<a href="' . $url . '" class="fw-bold text-primary" target="_blank">' . $row->student_uid_code . '</a>';
            })
            ->addColumn('student_name', fn($row) => $row->first_name . ' ' . ($row->last_name ?? ''))
            ->addColumn('mobile', fn($row) => $row->mobile ?? '-')
            ->addColumn('email', fn($row) => $row->email ?? '-')
            ->addColumn('hostel', fn($row) => $row->hostel_name ?? '-')
            ->addColumn('room_no', fn($row) => $row->room_number ?? '-')
            ->addColumn('bed_no', fn($row) => $row->bed_number ?? '-')

            // Date formatting based on your table image
            ->addColumn('emi_date', fn($row) => $row->last_emi_date ? \Carbon\Carbon::parse($row->last_emi_date)->format('d-M-Y') : '-')

            // Final Amount Sums
            ->addColumn('total_emi', fn($row) => number_format($row->total_emi_amount, 2, '.', ''))
            ->addColumn('paid', fn($row) => number_format($row->total_paid, 2, '.', ''))
            ->addColumn('pending', fn($row) => number_format($row->total_pending, 2, '.', ''))


            ->addColumn('next_due_date', function ($row) {
                // Agar koi EMI pending hai, toh sabse purani pending date dikhayega (Red color mein)
                if ($row->total_pending > 0 && $row->earliest_pending_date) {
                    return '<span class="text-danger fw-bold">' . \Carbon\Carbon::parse($row->earliest_pending_date)->format('d-M-Y') . '</span>';
                }

                // Agar sab paid hai
                return '<span class="badge bg-success">Paid</span>';
            })
            ->rawColumns(['student_uid', 'next_due_date'])
            ->make(true);
    }



    public function emi_overdue()
    {
        // Dropdown ke liye hostels fetch karein
        $hostels = Hostel::orderBy('name')->get(['id', 'name']);

        $students = User::role('Hosteller')
            ->orderBy('first_name')->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name']);

        return view('reports.emi_overdue', compact('hostels', 'students'));
    }

    public function getOverdueDetailsReport(Request $request)
    {
        $query = Payment::query()
            ->select([
                'payments.student_id',
                'users.first_name',
                'users.last_name',
                'users.user_id as student_id_card',
                'hostels.name as hostel_name',
                'rooms.room_number',
                'beds.bed_number',
                // Sabse purani pending date dikhao (Next Due Date)
                DB::raw("MIN(CASE WHEN payments.status = 'pending' THEN payments.due_date END) as next_due_date"),
                // Total Plan Sum
                DB::raw("SUM(payments.amount) as total_emi_plan"),
                // Total Pending Sum
                DB::raw("SUM(CASE WHEN payments.status = 'pending' THEN payments.amount ELSE 0 END) as total_pending_amount")
            ])
            ->join('users', 'payments.student_id', '=', 'users.id')
            ->join('hostels', 'payments.hostel_id', '=', 'hostels.id')
            ->leftJoin('bed_allocations', function ($join) {
                $join->on('users.id', '=', 'bed_allocations.student_id')
                    ->where('bed_allocations.status', '=', 'active');
            })
            ->leftJoin('beds', 'bed_allocations.bed_id', '=', 'beds.id')
            ->leftJoin('rooms', 'beds.room_id', '=', 'rooms.id')
            ->where('payments.type', 'emi_installment')
            ->groupBy([
                'payments.student_id',
                'users.first_name',
                'users.last_name',
                'users.user_id',
                'hostels.name',
                'rooms.room_number',
                'beds.bed_number'
            ]);

        // Filter logic same rahega...
        if ($request->filled('hostel_id') && $request->hostel_id !== 'all') {
            $query->where('payments.hostel_id', $request->hostel_id);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('student_name', fn($row) => trim("{$row->first_name} {$row->last_name}"))
            // Yahan 'emi_date' column mein ab sahi date aayegi
            ->addColumn('emi_date', function ($row) {
                return $row->next_due_date
                    ? \Carbon\Carbon::parse($row->next_due_date)->format('d-M-Y')
                    : 'All Paid';
            })
            ->addColumn('total_emi', fn($row) => '₹' . number_format($row->total_emi_plan, 2))
            ->addColumn('pending', fn($row) => '₹' . number_format($row->total_pending_amount, 2))
            ->addColumn('overdue_days', function ($row) {
                if (!$row->next_due_date || $row->total_pending_amount <= 0) {
                    return "<span class='badge bg-success'>Up to Date</span>";
                }

                $nextDue = \Carbon\Carbon::parse($row->next_due_date);
                if ($nextDue->isPast()) {
                    $days = $nextDue->diffInDays(now());
                    return "<span class='badge bg-danger'>{$days} Days Overdue</span>";
                }
                return "<span class='badge bg-info'>Upcoming</span>";
            })
            ->rawColumns(['student_id_card', 'overdue_days'])
            ->make(true);
    }

    public function student_details()
    {
        // Dropdown ke liye hostels fetch karein
        $hostels = Hostel::orderBy('name')->get(['id', 'name']);

        $students = User::role('Hosteller')
            ->orderBy('first_name')->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name']);

        return view('reports.student_details', compact('hostels', 'students'));
    }

    // public function getStudentDetailsReport(Request $request)
    // {
    //     try {
    //         // 1. Base Query with Joins (Student aur Room ko connect karne ke liye)
    //         $query = User::role('Hosteller')
    //             ->withTrashed()
    //             ->join('students', 'users.id', '=', 'students.user_id')
    //             ->leftJoin('bed_allocations', function ($join) {
    //                 $join->on('users.id', '=', 'bed_allocations.student_id')
    //                     ->where('bed_allocations.status', '=', 'active');
    //             })
    //             ->leftJoin('beds', 'bed_allocations.bed_id', '=', 'beds.id') // Bed join zaroori hai
    //             ->leftJoin('rooms', 'beds.room_id', '=', 'rooms.id')
    //             ->select([
    //                 'users.*',
    //                 'students.admission_date as actual_admission_date',
    //                 'rooms.room_number',
    //                 'beds.bed_number',
    //                 'beds.id as bed_db_id' // Reference ke liye
    //             ])
    //             ->orderBy('users.id', 'desc');
    //         // 2. Filters Apply Karein
    //         if ($request->filterYear && $request->filterYear !== 'all') {
    //             $query->whereYear('students.admission_date', $request->filterYear);
    //         }
    //         if ($request->filterMonth && $request->filterMonth !== 'all') {
    //             $query->whereMonth('students.admission_date', $request->filterMonth);
    //         }

    //         if ($request->hostel_id && $request->hostel_id !== 'all') {
    //             $query->where('users.hostel_id', $request->hostel_id);
    //         }

    //         // Room Search/Filter Fix
    //         if ($request->bed_id && $request->bed_id !== 'all') {
    //             $query->where('beds.id', $request->bed_id); // Bed ID check
    //         }

    //         if ($request->status && $request->status !== 'all') {
    //             $request->status === 'active'
    //                 ? $query->whereNull('users.deleted_at')
    //                 : $query->whereNotNull('users.deleted_at');
    //         }

    //         if ($request->student_id && $request->student_id !== 'all') {
    //             $query->where('users.id', $request->student_id);
    //         }

    //         // 3. Yajra DataTables Processing
    //         return DataTables::of($query)
    //             ->addIndexColumn() // Ye automatically 'sno' handle karega
    //             ->addColumn('student_uid', function ($row) {
    //                 // Agar row ke paas user_id nahi hai to '-' dikhao
    //                 if (!$row->user_id) return '-';

    //                 // Route generate karo (Yahan $row->id student ki primary key honi chahiye)
    //                 $url = route('students.show', $row->id);

    //                 // HTML Anchor tag return karo
    //                 return '<a href="' . $url . '" class="fw-bold text-primary" target="_blank">' . $row->user_id . '</a>';
    //             })
    //             ->addColumn('student_name', fn($row) => $row->first_name . ' ' . ($row->last_name ?? ''))
    //             ->addColumn('mobile', fn($row) => $row->mobile ?? '-')
    //             ->addColumn('email_id', fn($row) => $row->email ?? '-')
    //             ->addColumn('hostel', fn($row) => $row->hostel->name ?? '-')
    //             ->addColumn('room_no', function ($row) {
    //                 return $row->bedAllocations->where('status', 'active')->first()->bed->room->room_number ?? '-';
    //             })
    //             ->addColumn('bed_no', function ($row) {
    //                 return $row->bedAllocations->where('status', 'active')->first()->bed->bed_number ?? '-';
    //             })
    //             ->editColumn('course_name', function ($row) {
    //                 return $row->course_name ?? '-';
    //             })
    //             ->editColumn('admission_date', function ($row) {
    //                 return $row->actual_admission_date ? Carbon::parse($row->actual_admission_date)->format('d-M-Y') : '-';
    //             })
    //             // Isko replace karein
    //             ->editColumn('course_duration', function ($row) {
    //                 return $row->course_duration ? $row->course_duration : '-';
    //             })
    //             ->addColumn('total_fees_paid', function ($row) {
    //                 return number_format($row->payments->where('status', 'paid')->sum('amount'), 2);
    //             })
    //             ->addColumn('emi', function ($row) {
    //                 $hasEmi = $row->payments->where('type', 'emi_installment')->count() > 0;
    //                 return $hasEmi ? '<span class="badge bg-info text-dark">Yes</span>' : '<span class="badge bg-secondary">No</span>';
    //             })
    //             ->addColumn('pending_amount', function ($row) {
    //                 return number_format($row->payments->where('status', 'pending')->where('type', 'emi_installment')->sum('amount'), 2);
    //             })
    //             ->editColumn('status', function ($row) {
    //                 return $row->trashed()
    //                     ? '<span class="badge bg-danger">Inactive</span>'
    //                     : '<span class="badge bg-success">Active</span>';
    //             })
    //             ->rawColumns(['status', 'emi', 'student_uid'])
    //             ->make(true);
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }

    public function getStudentDetailsReport(Request $request)
    {
        try {
            $query = User::role('Hosteller')
                ->withTrashed()
                // Join students to get admission details
                ->join('students', 'users.id', '=', 'students.user_id')
                // Join hostels to enable searching by hostel name
                ->leftJoin('hostels', 'users.hostel_id', '=', 'hostels.id')
                // Join bed allocations and related tables
                ->leftJoin('bed_allocations', function ($join) {
                    $join->on('users.id', '=', 'bed_allocations.student_id')
                        ->where('bed_allocations.status', '=', 'active');
                })
                ->leftJoin('beds', 'bed_allocations.bed_id', '=', 'beds.id')
                ->leftJoin('rooms', 'beds.room_id', '=', 'rooms.id')
                ->select([
                    'users.*',
                    'students.admission_date as actual_admission_date',
                    'students.course_name',
                    'students.course_duration',
                    'rooms.room_number',
                    'beds.bed_number',
                    'beds.id as bed_db_id',
                    'hostels.name as hostel_name' // Alias for hostel name
                ])
                // Eager load relationships for the aggregate columns (sum, count)
                ->with(['payments', 'bedAllocations.bed.room', 'hostel'])
                ->orderBy('users.id', 'desc');

            // --- Filters ---
            if ($request->filterYear && $request->filterYear !== 'all') {
                $query->whereYear('students.admission_date', $request->filterYear);
            }
            if ($request->filterMonth && $request->filterMonth !== 'all') {
                $query->whereMonth('students.admission_date', $request->filterMonth);
            }
            if ($request->hostel_id && $request->hostel_id !== 'all') {
                $query->where('users.hostel_id', $request->hostel_id);
            }
            if ($request->bed_id && $request->bed_id !== 'all') {
                $query->where('beds.id', $request->bed_id);
            }
            if ($request->status && $request->status !== 'all') {
                $request->status === 'active'
                    ? $query->whereNull('users.deleted_at')
                    : $query->whereNotNull('users.deleted_at');
            }
            if ($request->student_id && $request->student_id !== 'all') {
                $query->where('users.id', $request->student_id);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('student_uid', function ($row) {
                    if (!$row->user_id) return '-';
                    $url = route('students.show', $row->id);
                    return '<a href="' . $url . '" class="fw-bold text-primary" target="_blank">' . $row->user_id . '</a>';
                })
                ->addColumn('student_name', fn($row) => trim($row->first_name . ' ' . $row->last_name))
                ->addColumn('mobile', fn($row) => $row->mobile ?? '-')
                ->addColumn('email_id', fn($row) => $row->email ?? '-')
                // Use the joined column for speed and searchability
                ->addColumn('hostel', fn($row) => $row->hostel_name ?? '-')
                ->addColumn('room_no', fn($row) => $row->room_number ?? '-')
                ->addColumn('bed_no', fn($row) => $row->bed_number ?? '-')
                ->editColumn('admission_date', function ($row) {
                    return $row->actual_admission_date ? \Carbon\Carbon::parse($row->actual_admission_date)->format('d-M-Y') : '-';
                })
                ->addColumn('total_fees_paid', function ($row) {
                    return number_format($row->payments->where('status', 'paid')->sum('amount'), 2);
                })
                ->addColumn('emi', function ($row) {
                    $hasEmi = $row->payments->where('type', 'emi_installment')->count() > 0;
                    return $hasEmi ? '<span class="badge bg-info text-dark">Yes</span>' : '<span class="badge bg-secondary">No</span>';
                })
                ->addColumn('pending_amount', function ($row) {
                    return number_format($row->payments->where('status', 'pending')->where('type', 'emi_installment')->sum('amount'), 2);
                })
                ->editColumn('status', function ($row) {
                    return $row->trashed()
                        ? '<span class="badge bg-danger">Inactive</span>'
                        : '<span class="badge bg-success">Active</span>';
                })
                ->filterColumn('hostel', function ($query, $keyword) {
                    $query->where('hostels.name', 'like', "%{$keyword}%");
                })
                ->rawColumns(['status', 'emi', 'student_uid'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function attendance_details()
    {
        // Dropdown ke liye hostels fetch karein
        $hostels = Hostel::orderBy('name')->get(['id', 'name']);

        $students = User::role('Hosteller')
            ->orderBy('first_name')->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name']);

        return view('reports.attendance', compact('hostels', 'students'));
    }

    public function getAttendanceDetailsReport(Request $request)
    {
        try {
            $query = \App\Models\Attendance::with(['student', 'hostel', 'room', 'bed'])
                ->select([
                    'student_id',
                    'hostel_id',
                    'room_id',
                    'bed_id',
                    // SQL se hi Month aur Year extract karein grouping ke liye
                    DB::raw("MONTH(attendance_date) as month_num"),
                    DB::raw("YEAR(attendance_date) as year_num"),
                    DB::raw("COUNT(CASE WHEN status = 'present' THEN 1 END) as total_present"),
                    DB::raw("COUNT(CASE WHEN status = 'absent' THEN 1 END) as total_absent"),
                    DB::raw("COUNT(CASE WHEN status = 'leave' THEN 1 END) as total_leave"),
                    DB::raw("MAX(attendance_date) as last_date")
                ])->orderBy('attendances.id', 'desc');

            // Filters
            if ($request->filterYear && $request->filterYear !== 'all') {
                $query->whereYear('attendance_date', $request->filterYear);
            }
            if ($request->filterMonth && $request->filterMonth !== 'all') {
                $query->whereMonth('attendance_date', $request->filterMonth);
            }
            if ($request->hostel_id && $request->hostel_id !== 'all') {
                $query->where('hostel_id', $request->hostel_id);
            }
            if ($request->student_id && $request->student_id !== 'all') {
                $query->where('student_id', $request->student_id);
            }
            if ($request->bed_id && $request->bed_id !== 'all') {
                $query->where('bed_id', $request->bed_id);
            }

            // CRITICAL CHANGE: Group by Month and Year also
            $query->groupBy('student_id', 'hostel_id', 'room_id', 'bed_id', 'month_num', 'year_num');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('student_uid', function ($row) {
                    // Agar row ke paas user_id nahi hai to '-' dikhao
                    if (!$row->student->user_id) return '-';

                    // Route generate karo (Yahan $row->id student ki primary key honi chahiye)
                    $url = route('students.show', $row->student->id);

                    // HTML Anchor tag return karo
                    return '<a href="' . $url . '" class="fw-bold text-primary" target="_blank">' . $row->student->user_id . '</a>';
                })
                ->addColumn('student_name', fn($row) => ($row->student->first_name ?? '') . ' ' . ($row->student->last_name ?? ''))
                ->addColumn('mobile', fn($row) => $row->student->mobile ?? '-')
                ->addColumn('email_id', fn($row) => $row->student->email ?? '-')
                ->addColumn('hostel', fn($row) => $row->hostel->name ?? '-')
                ->addColumn('room_no', fn($row) => $row->room->room_number ?? '-')
                ->addColumn('bed_no', fn($row) => $row->bed->bed_number ?? '-')

                ->addColumn('month_display', function ($row) {
                    // Ab ye sahi mahina dikhayega kyunki grouping month-wise hai
                    return \Carbon\Carbon::create()->month($row->month_num)->format('F') . ' ' . $row->year_num;
                })
                ->addColumn('total_days', function ($row) {
                    return \Carbon\Carbon::create($row->year_num, $row->month_num)->daysInMonth;
                })

                ->editColumn('present', fn($row) => '<span class="badge bg-success p-2">' . $row->total_present . '</span>')
                ->editColumn('absent', fn($row) => '<span class="badge bg-danger p-2">' . $row->total_absent . '</span>')
                ->editColumn('leave', fn($row) => '<span class="badge bg-warning text-dark p-2">' . $row->total_leave . '</span>')
                ->rawColumns(['student_uid', 'present', 'absent', 'leave'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
