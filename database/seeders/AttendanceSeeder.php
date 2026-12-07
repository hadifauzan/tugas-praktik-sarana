<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AttendanceSeeder extends Seeder
{
    /**
     * Seed sample historical attendance records for previous days.
     */
    public function run(): void
    {
        $employees = Employee::orderBy('employee_code')->get()->keyBy('employee_code');
        $yesterday = Carbon::yesterday();
        $twoDaysAgo = Carbon::today()->subDays(2);

        $records = [
            ['code' => 'OS-001', 'date' => $yesterday, 'in' => '07:52:10', 'out' => '17:04:22'],
            ['code' => 'OS-002', 'date' => $yesterday, 'in' => '07:58:45', 'out' => '17:01:15'],
            ['code' => 'OS-005', 'date' => $yesterday, 'in' => '07:45:00', 'out' => '16:58:30'],
            ['code' => 'OS-006', 'date' => $yesterday, 'in' => '08:03:12', 'out' => null],
            ['code' => 'OS-003', 'date' => $twoDaysAgo, 'in' => '07:55:19', 'out' => '17:05:40'],
            ['code' => 'OS-007', 'date' => $twoDaysAgo, 'in' => '07:49:33', 'out' => '17:00:08'],
        ];

        foreach ($records as $record) {
            $employee = $employees->get($record['code']);

            if ($employee === null) {
                continue;
            }

            $dateString = $record['date']->toDateString();

            Attendance::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'attendance_date' => Carbon::parse($dateString),
                ],
                [
                    'check_in_at' => Carbon::parse($dateString.' '.$record['in']),
                    'check_out_at' => $record['out'] !== null
                        ? Carbon::parse($dateString.' '.$record['out'])
                        : null,
                ]
            );
        }
    }
}
