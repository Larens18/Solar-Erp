<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateDailyAbsentLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:auto-absent';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate daily absent logs for active employees at midnight';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $employees = \App\Models\Employee::where('status', 'Active')->get();
        $today = now()->toDateString();
        $count = 0;

        foreach ($employees as $employee) {
            $exists = \App\Models\EmployeeAttendanceLog::where('employee_id', $employee->id)
                ->whereDate('punch_date', $today)
                ->exists();

            if (!$exists) {
                \App\Models\EmployeeAttendanceLog::create([
                    'attendance_id'   => \App\Models\EmployeeAttendanceLog::generateAttendanceId(),
                    'employee_id'     => $employee->id,
                    'employee_name'   => trim($employee->first_name . ' ' . $employee->last_name),
                    'employee_mobile' => $employee->mobile,
                    'punch_date'      => $today,
                    'punch_time'      => '00:00:00',
                    'attendance_type' => null,
                    'status'          => 'Absent',
                    'latitude'        => null,
                    'longitude'       => null,
                    'location'        => 'System Generated',
                    'remarks'         => 'Auto Absent',
                    'created_by'      => null,
                ]);
                $count++;
            }
        }

        $this->info("Successfully generated {$count} absent logs for {$today}.");
    }
}
