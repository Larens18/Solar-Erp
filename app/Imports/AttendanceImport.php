<?php

namespace App\Imports;

use App\Models\Attendance;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Carbon\Carbon;

class AttendanceImport implements ToModel, WithHeadingRow, WithCustomCsvSettings
{
    protected $userId;
    protected $hostelId;
    protected $overwrite;

    protected $stats = [
        'created' => 0,
        'skipped' => 0,
        'updated' => 0,
        'failed'  => 0,
        'processed' => 0
    ];

    protected $errors = [];

    public function __construct($userId, $hostelId, $overwrite = false)
    {
        $this->userId = $userId;
        $this->hostelId = $hostelId;
        $this->overwrite = $overwrite;
    }

    public function model(array $row)
    {
        $this->stats['processed']++;
        $rowNumber = $this->stats['processed'] + 1; // correct Excel row number

        // Read values
        $date_raw   = trim((string) ($row['date'] ?? $row[0] ?? ''));
        $mobile_raw = trim((string) ($row['mobile_number'] ?? $row[1] ?? ''));
        $session    = strtolower(trim($row['session'] ?? $row[2] ?? ''));
        $status     = strtolower(trim($row['status'] ?? $row[3] ?? ''));
        $time_raw   = trim((string) ($row['time'] ?? $row[4] ?? ''));
        $late_raw   = strtolower(trim((string) ($row['late'] ?? $row[5] ?? 'no')));
        $remarks    = trim((string) ($row['remarks'] ?? $row[6] ?? ''));

        // Fix scientific notation
        if (strpos($mobile_raw, 'E') !== false && is_numeric($mobile_raw)) {
            $mobile_raw = number_format((float) $mobile_raw, 0, '', '');
        }

        $mobile_clean = preg_replace('/[^0-9]/', '', $mobile_raw);
        $mobile_number = ltrim($mobile_clean, '0');

        // Handle Excel serial values
        $date_str = is_numeric($date_raw) ? $this->excelSerialToDate($date_raw) : $date_raw;
        $time_str = is_numeric($time_raw) ? $this->excelSerialToTime($time_raw) : $time_raw;

        $errors = [];

        // Validation
        if (empty($date_str)) $errors[] = 'Date is required';
        if (empty($mobile_number)) $errors[] = 'Mobile number is required';
        if (empty($session)) $errors[] = 'Session is required';
        if (empty($status)) $errors[] = 'Status is required';

        if (!in_array($session, ['morning', 'evening', 'night'])) {
            $errors[] = 'Invalid session (morning, evening, night only)';
        }

        if (!in_array($status, ['present', 'absent', 'leave'])) {
            $errors[] = 'Invalid status (present, absent, leave only)';
        }

        if (!in_array($late_raw, ['yes', 'no', 'y', 'n', '0', '1', 'true', 'false'])) {
            $errors[] = 'Invalid late value (yes/no)';
        }

        try {
            $dateCarbon = Carbon::parse($date_str);
        } catch (\Exception $e) {
            $errors[] = 'Invalid date format';
        }

        if (!empty($time_str)) {
            try {
                Carbon::parse($time_str);
            } catch (\Exception $e) {
                $errors[] = 'Invalid time format (HH:MM)';
            }
        }

        // If errors → store
        if (!empty($errors)) {
            $this->errors[] = "Row {$rowNumber}: " . implode(', ', $errors);
            $this->stats['failed']++;
            return null;
        }

        // Find student
        $student = User::where('hostel_id', $this->hostelId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Hosteller'))
            ->where(function ($q) use ($mobile_number) {
                $q->where('mobile', $mobile_number)
                  ->orWhere('mobile', '0'.$mobile_number)
                  ->orWhere('mobile', '91'.$mobile_number)
                  ->orWhere('mobile', '+91'.$mobile_number);
            })
            ->first();

        if (!$student) {
            $this->errors[] = "Row {$rowNumber}: Student not found for mobile {$mobile_number}";
            $this->stats['failed']++;
            return null;
        }

        $existing = Attendance::where('student_id', $student->id)
            ->whereDate('attendance_date', $dateCarbon)
            ->where('attendance_session', $session)
            ->first();

        if ($existing && !$this->overwrite) {
            $this->stats['skipped']++;
            return null;
        }

        $attendanceId = $existing
            ? $existing->attendance_id
            : $this->generateAttendanceId($dateCarbon);

        $data = [
            'attendance_id'      => $attendanceId,
            'student_id'         => $student->id,
            'hostel_id'          => $this->hostelId,
            'room_id'            => $student->currentBed?->room_id,
            'bed_id'             => $student->currentBed?->id,
            'mobile_no'          => $student->mobile,
            'attendance_date'    => $dateCarbon,
            'attendance_time'    => $time_str
                ? Carbon::parse($time_str)->format('H:i:s')
                : now()->format('H:i:s'),
            'status'             => $status,
            'attendance_session' => $session,
            'attendance_type'    => 'manual',
            'attendance_source'  => 'excel_import',
            'late_mark'          => in_array($late_raw, ['yes', 'y', 'true', '1']),
            'remarks'            => $remarks,
            'marked_by'          => $this->userId,
        ];

        if ($existing) {
            $existing->update($data);
            $this->stats['updated']++;
            return null;
        }

        $this->stats['created']++;
        return new Attendance($data);
    }

    protected function generateAttendanceId(Carbon $date)
    {
        $prefix = "ATD-" . $date->format('ym') . "-";

        $last = Attendance::where('attendance_id', 'LIKE', $prefix . '%')
            ->orderBy('attendance_id', 'desc')
            ->first();

        $next = $last ? (int)substr($last->attendance_id, -4) + 1 : 1;

        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    private function excelSerialToDate($serial)
    {
        if (!is_numeric($serial)) return (string) $serial;

        return Carbon::create(1899, 12, 30)
            ->addDays((int)$serial)
            ->format('Y-m-d');
    }

    private function excelSerialToTime($serial)
    {
        if (!is_numeric($serial)) return (string) $serial;

        $seconds = (int)(($serial - floor($serial)) * 86400);

        return sprintf('%02d:%02d:%02d',
            floor($seconds / 3600),
            floor(($seconds % 3600) / 60),
            $seconds % 60
        );
    }

    public function getCsvSettings(): array
    {
        return [
            'delimiter' => ',',
            'input_encoding' => 'UTF-8',
            'ignore_empty_lines' => true
        ];
    }

    public function getImportStats()
    {
        return $this->stats;
    }

    public function getErrors()
    {
        return $this->errors;
    }
}
