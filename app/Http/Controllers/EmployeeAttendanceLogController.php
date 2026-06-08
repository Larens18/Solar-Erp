<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeAttendanceLog;
use App\Models\Department;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class EmployeeAttendanceLogController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-EmployeeManagement');
        $this->middleware('permission:EmployeeAttendance-Index', ['only' => ['index']]);
        $this->middleware('permission:EmployeeAttendance-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:EmployeeAttendance-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:EmployeeAttendance-View', ['only' => ['show']]);
    }

    /**
     * Display a listing of the attendance logs.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $todayStr = now()->toDateString();
                $startDate = $request->input('start_date');
                $endDate = $request->input('end_date');
                $departmentId = $request->input('department_id');
                $employeeId = $request->input('employee_id');
                $status = $request->input('status');
                $attendanceFrom = $request->input('attendance_from');
                $attendanceType = $request->input('attendance_type');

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
                        DB::raw("COUNT(CASE WHEN l.status != 'Absent' THEN 1 END) as total_punches"),
                        DB::raw("MIN(CASE WHEN l.status != 'Absent' THEN l.punch_time END) as first_punch"),
                        DB::raw("MAX(CASE WHEN l.status != 'Absent' THEN l.punch_time END) as last_punch"),
                        DB::raw("GROUP_CONCAT(CASE WHEN l.status != 'Absent' THEN l.punch_time END ORDER BY l.punch_time ASC) as all_punches"),
                        DB::raw("GROUP_CONCAT(CASE WHEN l.status != 'Absent' THEN l.attendance_from END ORDER BY l.punch_time ASC) as all_attendance_from"),
                        DB::raw("GROUP_CONCAT(CASE WHEN l.status != 'Absent' THEN l.attendance_type END ORDER BY l.punch_time ASC) as all_attendance_types"),
                        DB::raw("CASE WHEN COUNT(CASE WHEN l.status != 'Absent' THEN 1 END) = 0 THEN 1 ELSE 0 END as is_absent")
                    ]);

                if ($startDate) {
                    $firstQuery->whereDate('l.punch_date', '>=', $startDate);
                }
                if ($endDate) {
                    $firstQuery->whereDate('l.punch_date', '<=', $endDate);
                }
                if ($employeeId) {
                    $firstQuery->where('l.employee_id', '=', $employeeId);
                }
                if ($departmentId) {
                    $firstQuery->where('e.department_id', '=', $departmentId);
                }

                $firstQuery->groupBy('l.employee_id', 'l.punch_date', 'l.employee_name', 'l.employee_mobile', 'e.designation', 'd.name');

                // Check if today falls within date range filter
                $includeSecond = true;
                if ($startDate && $todayStr < $startDate) {
                    $includeSecond = false;
                }
                if ($endDate && $todayStr > $endDate) {
                    $includeSecond = false;
                }

                if ($includeSecond) {
                    $secondQuery = DB::table('employees as e')
                        ->leftJoin('departments as d', 'e.department_id', '=', 'd.id')
                        ->select([
                            'e.id as employee_id',
                            DB::raw("CAST('{$todayStr}' AS DATE) as punch_date"),
                            DB::raw("CONCAT(e.first_name, ' ', COALESCE(e.last_name, '')) as employee_name"),
                            'e.mobile as employee_mobile',
                            'e.designation',
                            'd.name as department_name',
                            DB::raw('0 as total_punches'),
                            DB::raw('NULL as first_punch'),
                            DB::raw('NULL as last_punch'),
                            DB::raw('NULL as all_punches'),
                            DB::raw('NULL as all_attendance_from'),
                            DB::raw('NULL as all_attendance_types'),
                            DB::raw('1 as is_absent')
                        ])
                        ->where('e.status', '=', 'Active')
                        ->whereNotExists(function ($query) use ($todayStr) {
                            $query->select(DB::raw(1))
                                ->from('employee_attendance_logs as l2')
                                ->whereColumn('l2.employee_id', 'e.id')
                                ->whereDate('l2.punch_date', '=', $todayStr);
                        });

                    if ($employeeId) {
                        $secondQuery->where('e.id', '=', $employeeId);
                    }
                    if ($departmentId) {
                        $secondQuery->where('e.department_id', '=', $departmentId);
                    }

                    $unionQuery = (clone $firstQuery)->unionAll($secondQuery);
                } else {
                    $unionQuery = clone $firstQuery;
                }

                $query = DB::table(DB::raw("({$unionQuery->toSql()}) as att"))
                    ->mergeBindings($unionQuery);

                if ($status === 'Present') {
                    $query->where('att.is_absent', '=', 0);
                } elseif ($status === 'Absent') {
                    $query->where('att.is_absent', '=', 1);
                }

                if ($attendanceFrom) {
                    $query->where('att.all_attendance_from', 'like', "%{$attendanceFrom}%");
                }

                if ($attendanceType) {
                    $query->where('att.all_attendance_types', 'like', "%{$attendanceType}%");
                }

                // Reorder bindings to fix Laravel Union Query binding compilation order bug
                $allBindings = $query->getBindings();
                $n1 = count($firstQuery->getBindings());
                $n2 = $includeSecond ? count($secondQuery->getBindings()) : 0;

                $firstQueryBindings = array_slice($allBindings, 0, $n1);
                $outerQueryBindings = array_slice($allBindings, $n1, count($allBindings) - $n1 - $n2);
                $secondQueryBindings = array_slice($allBindings, count($allBindings) - $n2);

                $flatBindings = array_merge($firstQueryBindings, $secondQueryBindings, $outerQueryBindings);

                $query->setBindings($flatBindings, 'where');
                $query->setBindings([], 'union');

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('employee_name_mobile', function ($row) {
                        $name = e($row->employee_name);
                        $mobile = e($row->employee_mobile);
                        return '<div><strong>' . $name . '</strong></div><small class="text-muted">' . $mobile . '</small>';
                    })
                    ->addColumn('designation', function ($row) {
                        return $row->designation ? e($row->designation) : 'N/A';
                    })
                    ->addColumn('department', function ($row) {
                        return $row->department_name ? e($row->department_name) : 'N/A';
                    })
                    ->editColumn('punch_date', function ($row) {
                        if (!$row->punch_date) return 'N/A';
                        $date = $row->punch_date;
                        if (!$date instanceof \DateTimeInterface) {
                            $date = \Carbon\Carbon::parse($date);
                        }
                        return $date->format('d M Y');
                    })
                    ->addColumn('punch_times', function ($row) {
                        if ($row->is_absent) {
                            return '<span class="text-muted">N/A</span>';
                        }
                        if (!$row->all_punches) return 'N/A';
                        $times = explode(',', $row->all_punches);
                        $types = $row->all_attendance_types ? explode(',', $row->all_attendance_types) : [];
                        $froms = $row->all_attendance_from ? explode(',', $row->all_attendance_from) : [];
                        
                        $formattedTimes = [];
                        foreach ($times as $index => $time) {
                            $timeStr = date('h:i A', strtotime($time));
                            $type = isset($types[$index]) ? trim($types[$index]) : 'Manual';
                            $from = isset($froms[$index]) ? trim($froms[$index]) : 'in_office';
                            
                            $typeStr = ucfirst(strtolower($type));
                            $fromStr = ($from === 'in_office') ? 'In Office' : (($from === 'out_office') ? 'Out Office' : ucwords(str_replace('_', ' ', strtolower($from))));
                            
                            $formattedTimes[] = "{$timeStr} ({$typeStr}, {$fromStr})";
                        }
                        
                        $count = count($formattedTimes);
                        if ($count <= 2) {
                            $html = '';
                            foreach ($formattedTimes as $t) {
                                $html .= '<span class="badge bg-primary-light text-primary border border-primary me-1">' . $t . '</span>';
                            }
                            return $html;
                        } else {
                            $first = $formattedTimes[0];
                            $last = $formattedTimes[$count - 1];
                            $tooltipText = implode(', ', $formattedTimes);
                            
                            $html = '<span class="badge bg-primary-light text-primary border border-primary me-1">' . $first . '</span>';
                            $html .= '<button type="button" class="btn btn-sm btn-secondary p-0 rounded-circle text-white me-1 d-inline-flex align-items-center justify-content-center" style="width: 20px; height: 20px; font-size: 10px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-container="body" title="' . e($tooltipText) . '">...</button>';
                            $html .= '<span class="badge bg-primary-light text-primary border border-primary">' . $last . '</span>';
                            
                            return $html;
                        }
                    })
                    ->addColumn('total_punches_badge', function ($row) {
                        if ($row->is_absent) {
                            return '<span class="badge bg-info-light text-info border border-info px-4 py-2" style="border-radius: 20px;">0</span>';
                        }
                        return '<span class="badge bg-info-light text-info border border-info px-4 py-2" style="border-radius: 20px;">' . $row->total_punches . '</span>';
                    })
                    ->addColumn('last_punch_time', function ($row) {
                        if ($row->is_absent) {
                            return '<span class="text-muted">N/A</span>';
                        }
                        if (!$row->last_punch) return 'N/A';

                        $times = $row->all_punches ? explode(',', $row->all_punches) : [];
                        $types = $row->all_attendance_types ? explode(',', $row->all_attendance_types) : [];
                        $froms = $row->all_attendance_from ? explode(',', $row->all_attendance_from) : [];

                        $count = count($times);
                        if ($count > 0) {
                            $lastTime = $times[$count - 1];
                            $lastType = isset($types[$count - 1]) ? trim($types[$count - 1]) : 'Manual';
                            $lastFrom = isset($froms[$count - 1]) ? trim($froms[$count - 1]) : 'in_office';

                            $timeStr = date('h:i A', strtotime($lastTime));
                            $typeStr = ucfirst(strtolower($lastType));
                            $fromStr = ($lastFrom === 'in_office') ? 'In Office' : (($lastFrom === 'out_office') ? 'Out Office' : ucwords(str_replace('_', ' ', strtolower($lastFrom))));

                            return '<span class="badge bg-primary-light text-primary border border-primary">' . "{$timeStr} ({$typeStr}, {$fromStr})" . '</span>';
                        }

                        return date('h:i A', strtotime($row->last_punch));
                    })
                    ->addColumn('attendance_from', function ($row) {
                        if ($row->is_absent) {
                            return '<span class="text-muted">N/A</span>';
                        }
                        if (!$row->all_attendance_from) {
                            return '<span class="text-muted">N/A</span>';
                        }
                        
                        $modes = explode(',', $row->all_attendance_from);
                        $uniqueModes = array_unique(array_filter($modes));
                        
                        $html = '';
                        foreach ($uniqueModes as $mode) {
                            if ($mode === 'in_office') {
                                $html .= '<span class="badge bg-success-light text-success border border-success me-1">In Office</span>';
                            } elseif ($mode === 'out_office') {
                                $html .= '<span class="badge bg-warning-light text-warning border border-warning me-1">Out Office</span>';
                            }
                        }
                        return $html ?: '<span class="text-muted">N/A</span>';
                    })
                    ->addColumn('attendance_type', function ($row) {
                        if ($row->is_absent) {
                            return '<span class="text-muted">N/A</span>';
                        }
                        if (empty($row->all_attendance_types)) {
                            return '<span class="text-muted">N/A</span>';
                        }
                        
                        $types = explode(',', $row->all_attendance_types);
                        $uniqueTypes = array_unique(array_filter($types));
                        
                        $html = '';
                        foreach ($uniqueTypes as $type) {
                            if ($type === 'App') {
                                $html .= '<span class="badge bg-primary-light text-primary border border-primary me-1">App</span>';
                            } elseif ($type === 'Manual') {
                                $html .= '<span class="badge bg-secondary-light text-secondary border border-secondary me-1">Manual</span>';
                            } else {
                                $html .= '<span class="badge bg-light text-dark border me-1">' . e($type) . '</span>';
                            }
                        }
                        return $html ?: '<span class="text-muted">N/A</span>';
                    })
                    ->addColumn('status_badge', function ($row) {
                        if ($row->is_absent) {
                            return '<span class="badge bg-danger-light text-danger border border-danger px-3 py-2" style="border-radius: 20px;">Absent</span>';
                        }
                        return '<span class="badge bg-success-light text-success border border-success px-3 py-2" style="border-radius: 20px;">Present</span>';
                    })
                    ->addColumn('action', function ($row) {
                        if ($row->is_absent) {
                            return '<button type="button" class="btn btn-light rounded-circle border shadow-sm btn-sm" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.5; pointer-events: none;" disabled><i class="bi bi-eye text-muted"></i></button>';
                        }
                        $date = $row->punch_date;
                        if ($date && !$date instanceof \DateTimeInterface) {
                            $date = \Carbon\Carbon::parse($date);
                        }
                        $url = route('employee-attendance.show', [
                            $row->employee_id, 
                            'date' => $date ? $date->format('Y-m-d') : ''
                        ]);
                        return '<a href="' . $url . '" class="btn btn-light rounded-circle border shadow-sm btn-sm" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-eye"></i></a>';
                    })
                    ->filterColumn('employee_name_mobile', function ($q, $keyword) {
                        $q->where(function ($sq) use ($keyword) {
                            $sq->where('employee_name', 'like', "%{$keyword}%")
                               ->orWhere('employee_mobile', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('designation', function ($q, $keyword) {
                        $q->where('designation', 'like', "%{$keyword}%");
                    })
                    ->filterColumn('department', function ($q, $keyword) {
                        $q->where('department_name', 'like', "%{$keyword}%");
                    })
                    ->orderColumn('employee_name_mobile', 'employee_name')
                    ->orderColumn('department', 'department_name')
                    ->rawColumns(['employee_name_mobile', 'punch_times', 'total_punches_badge', 'attendance_from', 'attendance_type', 'status_badge', 'action', 'last_punch_time'])
                    ->make(true);
            }

            $departments = Department::orderBy('name')->get();
            $employees = Employee::with('department')->where('status', 'Active')->orderBy('first_name')->get();
            return view('employee_attendance.index', compact('departments', 'employees'));
        } catch (\Exception $e) {
            Log::error('Attendance Index Error: ' . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Unable to load attendance logs.'], 500);
            }

            return back()->with('error', 'Could not load attendance logs.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Load active employees for the dropdown
        $employees = Employee::where('status', 'Active')->orderBy('first_name')->get();

        return view('employee_attendance.create', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'punch_date' => 'required|date',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'location' => 'nullable|string|max:255',
            'entries' => 'required|array|min:1',
            'entries.*.employee_id' => 'required|exists:employees,id',
            'entries.*.time_hour' => 'required|integer|between:1,12',
            'entries.*.time_minute' => 'required|integer|between:0,59',
            'entries.*.time_ampm' => 'required|in:AM,PM',
            'entries.*.remarks' => 'nullable|string|max:1000',
            'entries.*.attendance_from' => 'nullable|in:in_office,out_office',
        ], [
            'entries.required' => 'At least one staff member attendance entry is required.',
            'entries.*.employee_id.required' => 'Please select a staff member.',
            'entries.*.employee_id.exists' => 'Selected staff member is invalid.',
        ]);

        try {
            DB::beginTransaction();

            // Find the starting sequential ID sequence
            $lastLog = EmployeeAttendanceLog::orderByDesc('id')->first();
            if ($lastLog && preg_match('/ATT(\d+)/', $lastLog->attendance_id, $m)) {
                $nextSeq = (int) $m[1] + 1;
            } else {
                $nextSeq = 1;
            }

            $punchDate = $request->punch_date;

            foreach ($request->entries as $entry) {
                $employee = Employee::findOrFail($entry['employee_id']);

                // Format 12-hour clock inputs into 24-hour time string
                $hour = intval($entry['time_hour']);
                $minute = intval($entry['time_minute']);
                $ampm = $entry['time_ampm'];

                if ($ampm === 'PM' && $hour < 12) {
                    $hour += 12;
                } elseif ($ampm === 'AM' && $hour === 12) {
                    $hour = 0;
                }

                $punchTime = sprintf('%02d:%02d:00', $hour, $minute);
                $attendanceId = 'ATT'.str_pad((string) $nextSeq++, 6, '0', STR_PAD_LEFT);

                EmployeeAttendanceLog::create([
                    'attendance_id' => $attendanceId,
                    'employee_id' => $employee->id,
                    'employee_name' => $employee->full_name,
                    'employee_mobile' => $employee->mobile,
                    'punch_date' => $punchDate,
                    'punch_time' => $punchTime,
                    'attendance_type' => 'Manual',
                    'latitude' => $request->latitude ?? null,
                    'longitude' => $request->longitude ?? null,
                    'location' => $request->location ?? null,
                    'remarks' => $entry['remarks'] ?? null,
                    'attendance_from' => $entry['attendance_from'] ?? 'in_office',
                    'created_by' => Auth::id(),
                ]);
            }

            DB::commit();

            return redirect()->route('employee-attendance.index')->with('success', 'Attendance recorded successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Attendance Store Error: '.$e->getMessage());

            return back()->withInput()->with('error', 'Failed to save attendance logs: '.$e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id, Request $request)
    {
        try {
            $employee = Employee::with('department')->findOrFail($id);
            $dateStr = $request->query('date');

            if (! $dateStr) {
                return redirect()->route('employee-attendance.index')->with('error', 'Invalid date selected.');
            }

            $date = Carbon::parse($dateStr);

            $allLogs = EmployeeAttendanceLog::with(['creator'])
                ->where('employee_id', $id)
                ->whereDate('punch_date', $date)
                ->orderBy('punch_time', 'asc')
                ->get();

            $hasPunches = $allLogs->contains(function ($log) {
                return $log->status !== 'Absent';
            });
            $status = $hasPunches ? 'Present' : 'Absent';

            $logs = $allLogs->filter(function ($log) {
                return $log->status !== 'Absent';
            });

            return view('employee_attendance.show', compact('employee', 'date', 'logs', 'status'));
        } catch (\Exception $e) {
            Log::error('Attendance Show Error: '.$e->getMessage());

            return redirect()->route('employee-attendance.index')->with('error', 'Could not load attendance details.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id, Request $request)
    {
        try {
            $employee = Employee::with('department')->findOrFail($id);
            $dateStr = $request->query('date');

            if (!$dateStr) {
                return redirect()->route('employee-attendance.index')->with('error', 'Invalid date selected.');
            }

            $date = Carbon::parse($dateStr);

            $allLogs = EmployeeAttendanceLog::where('employee_id', $id)
                ->whereDate('punch_date', $date)
                ->orderBy('punch_time', 'asc')
                ->get();

            $hasPunches = $allLogs->contains(function ($log) {
                return $log->status !== 'Absent';
            });
            $status = $hasPunches ? 'Present' : 'Absent';

            // Filter logs to show only the actual punches for editing
            $logs = $allLogs->filter(function ($log) {
                return $log->status !== 'Absent';
            });

            return view('employee_attendance.edit', compact('employee', 'date', 'logs', 'status'));
        } catch (\Exception $e) {
            Log::error('Attendance Edit Error: ' . $e->getMessage());
            return redirect()->route('employee-attendance.index')->with('error', 'Could not load attendance edit form.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'punch_date' => 'required|date',
            'status' => 'required|in:Present,Absent',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'location' => 'nullable|string|max:255',
            'entries' => 'nullable|array',
            'entries.*.id' => 'nullable|exists:employee_attendance_logs,id',
            'entries.*.time_hour' => 'required_if:status,Present|integer|between:1,12',
            'entries.*.time_minute' => 'required_if:status,Present|integer|between:0,59',
            'entries.*.time_ampm' => 'required_if:status,Present|in:AM,PM',
            'entries.*.remarks' => 'nullable|string|max:1000',
            'entries.*.attendance_from' => 'required_if:status,Present|in:in_office,out_office',
        ]);

        try {
            DB::beginTransaction();

            $employee = Employee::findOrFail($id);
            $punchDate = Carbon::parse($request->punch_date)->toDateString();

            if ($request->status === 'Absent') {
                // Delete all logs for this employee on this date
                EmployeeAttendanceLog::where('employee_id', $id)
                    ->whereDate('punch_date', $punchDate)
                    ->delete();

                // Create a single Absent log
                EmployeeAttendanceLog::create([
                    'attendance_id'   => EmployeeAttendanceLog::generateAttendanceId(),
                    'employee_id'     => $employee->id,
                    'employee_name'   => trim($employee->first_name . ' ' . $employee->last_name),
                    'employee_mobile' => $employee->mobile,
                    'punch_date'      => $punchDate,
                    'punch_time'      => '00:00:00',
                    'attendance_type' => null,
                    'status'          => 'Absent',
                    'latitude'        => null,
                    'longitude'       => null,
                    'location'        => 'System Generated',
                    'remarks'         => 'Auto Absent',
                    'attendance_from' => 'in_office',
                    'created_by'      => null,
                ]);
            } else {
                // Status is Present
                // If there are no entries, throw validation error
                if (!$request->has('entries') || empty($request->entries)) {
                    return back()->withInput()->with('error', 'At least one punch time entry is required to mark status as Present.');
                }

                // Delete any existing Absent record
                EmployeeAttendanceLog::where('employee_id', $id)
                    ->whereDate('punch_date', $punchDate)
                    ->where('status', 'Absent')
                    ->delete();

                // Find sequential ID sequence
                $lastLog = EmployeeAttendanceLog::orderByDesc('id')->first();
                if ($lastLog && preg_match('/ATT(\d+)/', $lastLog->attendance_id, $m)) {
                    $nextSeq = (int) $m[1] + 1;
                } else {
                    $nextSeq = 1;
                }

                $keepIds = [];

                foreach ($request->entries as $entry) {
                    $hour = intval($entry['time_hour']);
                    $minute = intval($entry['time_minute']);
                    $ampm = $entry['time_ampm'];

                    if ($ampm === 'PM' && $hour < 12) {
                        $hour += 12;
                    } elseif ($ampm === 'AM' && $hour === 12) {
                        $hour = 0;
                    }

                    $punchTime = sprintf('%02d:%02d:00', $hour, $minute);

                    if (!empty($entry['id'])) {
                        // Update existing punch log
                        $log = EmployeeAttendanceLog::findOrFail($entry['id']);
                        $log->update([
                            'punch_time' => $punchTime,
                            'remarks'    => $entry['remarks'] ?? null,
                            'attendance_from' => $entry['attendance_from'] ?? 'in_office',
                            'status'     => 'Present',
                            'latitude'   => $log->latitude ?? $request->latitude ?? null,
                            'longitude'  => $log->longitude ?? $request->longitude ?? null,
                            'location'   => $log->location ?? $request->location ?? null,
                        ]);
                        $keepIds[] = $log->id;
                    } else {
                        // Create new punch log
                        $attendanceId = 'ATT' . str_pad((string) $nextSeq++, 6, '0', STR_PAD_LEFT);
                        $newLog = EmployeeAttendanceLog::create([
                            'attendance_id'   => $attendanceId,
                            'employee_id'     => $employee->id,
                            'employee_name'   => trim($employee->first_name . ' ' . $employee->last_name),
                            'employee_mobile' => $employee->mobile,
                            'punch_date'      => $punchDate,
                            'punch_time'      => $punchTime,
                            'attendance_type' => 'Manual',
                            'status'          => 'Present',
                            'remarks'         => $entry['remarks'] ?? null,
                            'attendance_from' => $entry['attendance_from'] ?? 'in_office',
                            'latitude'        => $request->latitude ?? null,
                            'longitude'       => $request->longitude ?? null,
                            'location'        => $request->location ?? null,
                            'created_by'      => Auth::id(),
                        ]);
                        $keepIds[] = $newLog->id;
                    }
                }

                // Delete any present punches that were removed on the UI
                EmployeeAttendanceLog::where('employee_id', $id)
                    ->whereDate('punch_date', $punchDate)
                    ->where('status', 'Present')
                    ->whereNotIn('id', $keepIds)
                    ->delete();
            }

            DB::commit();

            return redirect()->route('employee-attendance.index')->with('success', 'Attendance logs updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Attendance Update Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to update attendance logs: ' . $e->getMessage());
        }
    }
}
