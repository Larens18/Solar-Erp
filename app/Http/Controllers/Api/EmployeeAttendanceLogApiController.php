<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeAttendanceLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmployeeAttendanceLogApiController extends Controller
{
    /**
     * Get attendance history for the authenticated employee.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $employee = Employee::where('user_id', $user->id)->first();

            if (! $employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'No employee profile is linked to this account.',
                ], 403);
            }

            $logs = EmployeeAttendanceLog::where('employee_id', $employee->id)
                ->orderBy('punch_date', 'desc')
                ->orderBy('punch_time', 'desc')
                ->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $logs,
            ]);
        } catch (\Exception $e) {
            Log::error('API Attendance Index Error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to load attendance history.',
            ], 500);
        }
    }

    /**
     * Store employee attendance log from mobile app.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'location' => 'required|string|max:255',
            'punch_date' => 'nullable|date_format:Y-m-d',
            'punch_time' => 'nullable|date_format:H:i:s',
            'remarks' => 'nullable|string|max:1000',
            'attendance_from' => 'nullable|in:in_office,out_office',
        ]);

        try {
            DB::beginTransaction();

            $user = $request->user();
            $employee = Employee::where('user_id', $user->id)->first();

            if (! $employee) {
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

            $attendanceId = EmployeeAttendanceLog::generateAttendanceId();
            $punchDate = $request->punch_date ?? now()->toDateString();
            $punchTime = $request->punch_time ?? now()->toTimeString();

            $log = EmployeeAttendanceLog::create([
                'attendance_id' => $attendanceId,
                'employee_id' => $employee->id,
                'employee_name' => $employee->full_name,
                'employee_mobile' => $employee->mobile,
                'punch_date' => $punchDate,
                'punch_time' => $punchTime,
                'attendance_type' => 'App',
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'location' => $request->location,
                'remarks' => $request->remarks ?? null,
                'attendance_from' => $request->attendance_from ?? 'in_office',
                'created_by' => $user->id,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Attendance logged successfully.',
                'data' => [
                    'attendance_id' => $log->attendance_id,
                    'punch_date' => $log->punch_date->format('Y-m-d'),
                    'punch_time' => date('h:i A', strtotime($log->punch_time)),
                    'location' => $log->location,
                    'attendance_from' => $log->attendance_from,
                ],
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('API Attendance Store Error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to log attendance: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get day-wise aggregated attendance for the authenticated employee.
     */
    public function dayWise(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $employee = Employee::where('user_id', $user->id)->first();

            if (! $employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'No employee profile is linked to this account.',
                ], 403);
            }

            // Find the earliest attendance log date for this employee
            $earliestLog = EmployeeAttendanceLog::where('employee_id', $employee->id)
                ->orderBy('punch_date', 'asc')
                ->first();

            $today = \Carbon\Carbon::today();
            $earliestDate = $earliestLog ? \Carbon\Carbon::parse($earliestLog->punch_date) : $today;
            
            // Calculate total days from earliest date to today
            $totalDays = $today->diffInDays($earliestDate) + 1;

            $perPage = 15;
            $page = (int) $request->input('page', 1);
            if ($page < 1) $page = 1;
            
            $startOffset = ($page - 1) * $perPage;
            
            $dates = [];
            if ($startOffset < $totalDays) {
                $daysCount = min($perPage, $totalDays - $startOffset);
                for ($i = 0; $i < $daysCount; $i++) {
                    $dates[] = (clone $today)->subDays($startOffset + $i)->toDateString();
                }
            }

            // Fetch details for all logs in these dates
            $allLogs = collect();
            if (! empty($dates)) {
                $allLogs = EmployeeAttendanceLog::where('employee_id', $employee->id)
                    ->whereIn('punch_date', $dates)
                    ->orderBy('punch_time', 'asc')
                    ->get();
            }

            // Group logs by formatted date
            $groupedLogs = $allLogs->groupBy(function ($log) {
                return $log->punch_date instanceof \DateTimeInterface
                    ? $log->punch_date->format('Y-m-d')
                    : date('Y-m-d', strtotime($log->punch_date));
            });

            $pageItems = [];
            foreach ($dates as $dateStr) {
                $dayLogs = $groupedLogs->get($dateStr) ?? collect();
                $totalPunches = $dayLogs->count();
                
                $isAbsent = ($totalPunches === 0) ? 1 : 0;

                $firstPunchLog = $dayLogs->first();
                $lastPunchLog = $dayLogs->last();

                $formattedTimes = [];
                $punchesDetail = [];

                foreach ($dayLogs as $dl) {
                    $formattedTime = date('h:i A', strtotime($dl->punch_time));
                    $formattedTimes[] = $formattedTime;
                    $punchesDetail[] = [
                        'punch_time' => $formattedTime,
                        'latitude' => $dl->latitude,
                        'longitude' => $dl->longitude,
                        'location' => $dl->location,
                        'attendance_from' => $dl->attendance_from,
                        'remarks' => $dl->remarks,
                    ];
                }

                $pageItems[] = [
                    'punch_date' => $dateStr,
                    'total_punches' => $totalPunches,
                    'first_punch' => $firstPunchLog ? date('h:i A', strtotime($firstPunchLog->punch_time)) : 'N/A',
                    'first_punch_latitude' => $firstPunchLog ? $firstPunchLog->latitude : null,
                    'first_punch_longitude' => $firstPunchLog ? $firstPunchLog->longitude : null,
                    'first_punch_location' => $firstPunchLog ? $firstPunchLog->location : null,
                    'first_punch_attendance_from' => $firstPunchLog ? $firstPunchLog->attendance_from : null,
                    'last_punch' => $lastPunchLog ? date('h:i A', strtotime($lastPunchLog->punch_time)) : 'N/A',
                    'last_punch_latitude' => $lastPunchLog ? $lastPunchLog->latitude : null,
                    'last_punch_longitude' => $lastPunchLog ? $lastPunchLog->longitude : null,
                    'last_punch_location' => $lastPunchLog ? $lastPunchLog->location : null,
                    'last_punch_attendance_from' => $lastPunchLog ? $lastPunchLog->attendance_from : null,
                    'all_punches' => $formattedTimes,
                    'punches_detail' => $punchesDetail,
                    'is_absent' => $isAbsent,
                ];
            }

            $paginatedDates = new \Illuminate\Pagination\LengthAwarePaginator(
                $pageItems,
                $totalDays,
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            return response()->json([
                'success' => true,
                'data' => $paginatedDates,
            ]);
        } catch (\Exception $e) {
            Log::error('API Attendance Day-wise Error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to load day-wise attendance: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get day-wise aggregated attendance for all employees (Manager/Admin use case).
     */
    public function allAttendance(Request $request): JsonResponse
    {
        try {
            $dateFilter = $request->input('date', now()->toDateString());
            $employeeId = $request->input('employee_id');

            $firstQuery = DB::table('employee_attendance_logs as l')
                ->leftJoin('employees as e', 'l.employee_id', '=', 'e.id')
                ->leftJoin('departments as d', 'e.department_id', '=', 'd.id')
                ->select([
                    'l.employee_id',
                    'l.punch_date',
                    'l.employee_name',
                    'l.employee_mobile',
                    'e.designation',
                    'd.name as department_name',
                    DB::raw('COUNT(*) as total_punches'),
                    DB::raw('MIN(punch_time) as first_punch'),
                    DB::raw('MAX(punch_time) as last_punch'),
                    DB::raw('0 as is_absent')
                ]);

            if ($dateFilter) {
                $firstQuery->whereDate('l.punch_date', '=', $dateFilter);
            }
            if ($employeeId) {
                $firstQuery->where('l.employee_id', '=', $employeeId);
            }

            $firstQuery->groupBy('l.employee_id', 'l.punch_date', 'l.employee_name', 'l.employee_mobile', 'e.designation', 'd.name');

            $secondQuery = DB::table('employees as e')
                ->leftJoin('departments as d', 'e.department_id', '=', 'd.id')
                ->select([
                    'e.id as employee_id',
                    DB::raw("CAST('{$dateFilter}' AS DATE) as punch_date"),
                    DB::raw("CONCAT(e.first_name, ' ', COALESCE(e.last_name, '')) as employee_name"),
                    'e.mobile as employee_mobile',
                    'e.designation',
                    'd.name as department_name',
                    DB::raw('0 as total_punches'),
                    DB::raw('NULL as first_punch'),
                    DB::raw('NULL as last_punch'),
                    DB::raw('1 as is_absent')
                ])
                ->where('e.status', '=', 'Active')
                ->whereNotExists(function ($q) use ($dateFilter) {
                    $q->select(DB::raw(1))
                        ->from('employee_attendance_logs as l2')
                        ->whereColumn('l2.employee_id', 'e.id')
                        ->whereDate('l2.punch_date', '=', $dateFilter);
                });

            if ($employeeId) {
                $secondQuery->where('e.id', '=', $employeeId);
            }

            $unionQuery = (clone $firstQuery)->unionAll($secondQuery);

            $query = DB::table(DB::raw("({$unionQuery->toSql()}) as att"))
                ->mergeBindings($unionQuery);

            // Reorder bindings to fix Laravel Union query binding compilation bug
            $allBindings = $query->getBindings();
            $n1 = count($firstQuery->getBindings());
            $n2 = count($secondQuery->getBindings());

            $firstQueryBindings = array_slice($allBindings, 0, $n1);
            $outerQueryBindings = array_slice($allBindings, $n1, count($allBindings) - $n1 - $n2);
            $secondQueryBindings = array_slice($allBindings, count($allBindings) - $n2);

            $flatBindings = array_merge($firstQueryBindings, $secondQueryBindings, $outerQueryBindings);

            $query->setBindings($flatBindings, 'where');
            $query->setBindings([], 'union');

            $logs = $query->paginate(15);

            // Collect employee_id and punch_date pairs on the page
            $employeeDates = [];
            foreach ($logs as $row) {
                if ($row->is_absent) {
                    continue;
                }
                $dateStr = $row->punch_date instanceof \DateTimeInterface
                    ? $row->punch_date->format('Y-m-d')
                    : date('Y-m-d', strtotime($row->punch_date));
                $employeeDates[] = [
                    'employee_id' => $row->employee_id,
                    'punch_date' => $dateStr,
                ];
            }

            // Fetch detail logs for these combinations in one query
            $detailLogs = collect();
            if (! empty($employeeDates)) {
                $detailQuery = EmployeeAttendanceLog::query();
                $detailQuery->where(function ($q) use ($employeeDates) {
                    foreach ($employeeDates as $pair) {
                        $q->orWhere(function ($sq) use ($pair) {
                            $sq->where('employee_id', $pair['employee_id'])
                                ->whereDate('punch_date', $pair['punch_date']);
                        });
                    }
                });
                $detailLogs = $detailQuery->orderBy('punch_time', 'asc')->get();
            }

            // Group detail logs by employee_id and punch_date
            $groupedDetailLogs = $detailLogs->groupBy(function ($log) {
                $dateStr = $log->punch_date instanceof \DateTimeInterface
                    ? $log->punch_date->format('Y-m-d')
                    : date('Y-m-d', strtotime($log->punch_date));

                return $log->employee_id.'_'.$dateStr;
            });

            $logs->getCollection()->transform(function ($row) use ($groupedDetailLogs) {
                $punchDateFormatted = $row->punch_date;
                if ($punchDateFormatted instanceof \DateTimeInterface) {
                    $punchDateFormatted = $punchDateFormatted->format('Y-m-d');
                } else {
                    $punchDateFormatted = date('Y-m-d', strtotime($punchDateFormatted));
                }

                $key = $row->employee_id.'_'.$punchDateFormatted;
                $dayLogs = $groupedDetailLogs->get($key) ?? collect();

                $firstPunchLog = $dayLogs->first();
                $lastPunchLog = $dayLogs->last();

                $formattedTimes = [];
                $punchesDetail = [];

                foreach ($dayLogs as $dl) {
                    $formattedTime = date('h:i A', strtotime($dl->punch_time));
                    $formattedTimes[] = $formattedTime;
                    $punchesDetail[] = [
                        'punch_time' => $formattedTime,
                        'latitude' => $dl->latitude,
                        'longitude' => $dl->longitude,
                        'location' => $dl->location,
                        'attendance_from' => $dl->attendance_from,
                        'remarks' => $dl->remarks,
                    ];
                }

                return [
                    'employee_id' => $row->employee_id,
                    'employee_name' => $row->employee_name,
                    'employee_mobile' => $row->employee_mobile,
                    'designation' => $row->designation ?: 'N/A',
                    'department' => $row->department_name ?: 'N/A',
                    'punch_date' => $punchDateFormatted,
                    'total_punches' => (int) $row->total_punches,
                    'first_punch' => $row->first_punch ? date('h:i A', strtotime($row->first_punch)) : 'N/A',
                    'first_punch_latitude' => $firstPunchLog ? $firstPunchLog->latitude : null,
                    'first_punch_longitude' => $firstPunchLog ? $firstPunchLog->longitude : null,
                    'first_punch_location' => $firstPunchLog ? $firstPunchLog->location : null,
                    'first_punch_attendance_from' => $firstPunchLog ? $firstPunchLog->attendance_from : null,
                    'last_punch' => $row->last_punch ? date('h:i A', strtotime($row->last_punch)) : 'N/A',
                    'last_punch_latitude' => $lastPunchLog ? $lastPunchLog->latitude : null,
                    'last_punch_longitude' => $lastPunchLog ? $lastPunchLog->longitude : null,
                    'last_punch_location' => $lastPunchLog ? $lastPunchLog->location : null,
                    'last_punch_attendance_from' => $lastPunchLog ? $lastPunchLog->attendance_from : null,
                    'all_punches' => $formattedTimes,
                    'punches_detail' => $punchesDetail,
                    'is_absent' => (int) $row->is_absent
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $logs,
            ]);
        } catch (\Exception $e) {
            Log::error('API All Attendance Error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to load attendance logs: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get location configuration (Latitude, Longitude, Radius, Remark) for attendance check.
     */
    public function locationLatLong(): JsonResponse
    {
        try {
            $locations = \App\Models\LocationLatLongMaster::all();
            $first = $locations->first();

            return response()->json([
                'success' => true,
                'data' => [
                    'latitude' => $first ? $first->latitude : 0,
                    'longitude' => $first ? $first->longitude : 0,
                    'radius' => $first ? $first->radius : 0,
                    'remark' => $first ? $first->description : '',
                    'offices' => $locations->map(function ($loc) {
                        return [
                            'id' => $loc->id,
                            'office_name' => $loc->office_name ?? 'Default Office',
                            'latitude' => $loc->latitude,
                            'longitude' => $loc->longitude,
                            'radius' => $loc->radius,
                            'remark' => $loc->description,
                        ];
                    }),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('API Location Fetch Error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to load location settings.',
            ], 500);
        }
    }
}
