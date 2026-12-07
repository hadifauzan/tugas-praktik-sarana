<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceActionRequest;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    /**
     * Display the attendance dashboard, employee list, and filtered history.
     */
    public function index(Request $request): View
    {
        $today = Carbon::today()->toDateString();

        $dateFilter = $request->query('date');
        $siteFilter = $request->query('site');

        $dateFilter = is_string($dateFilter) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFilter) === 1
            ? $dateFilter
            : null;
        $siteFilter = is_string($siteFilter) && trim($siteFilter) !== ''
            ? trim($siteFilter)
            : null;

        $employees = Employee::query()
            ->with(['todayAttendance'])
            ->orderBy('employee_code')
            ->get();

        $sites = Employee::query()
            ->select('site')
            ->distinct()
            ->orderBy('site')
            ->pluck('site');

        $attendances = Attendance::query()
            ->with('employee')
            ->filter($dateFilter, $siteFilter)
            ->orderByDesc('attendance_date')
            ->orderByDesc('check_in_at')
            ->paginate(15)
            ->withQueryString();

        $todayPresentCount = Attendance::query()
            ->whereDate('attendance_date', $today)
            ->whereNotNull('check_in_at')
            ->count();

        $todayCheckedOutCount = Attendance::query()
            ->whereDate('attendance_date', $today)
            ->whereNotNull('check_out_at')
            ->count();

        $employeeStatuses = $employees->mapWithKeys(function (Employee $employee): array {
            $todayRecord = $employee->todayAttendance;

            return [
                $employee->id => [
                    'code' => $employee->employee_code,
                    'name' => $employee->name,
                    'site' => $employee->site,
                    'has_checked_in' => $todayRecord?->check_in_at !== null,
                    'has_checked_out' => $todayRecord?->check_out_at !== null,
                    'check_in_time' => $todayRecord?->check_in_at?->format('H:i:s'),
                    'check_out_time' => $todayRecord?->check_out_at?->format('H:i:s'),
                ],
            ];
        });

        return view('attendance.index', [
            'employees' => $employees,
            'sites' => $sites,
            'attendances' => $attendances,
            'dateFilter' => $dateFilter,
            'siteFilter' => $siteFilter,
            'todayDateFormatted' => Carbon::today()->locale('id')->translatedFormat('l, d F Y'),
            'todayPresentCount' => $todayPresentCount,
            'todayCheckedOutCount' => $todayCheckedOutCount,
            'employeeStatuses' => $employeeStatuses,
        ]);
    }

    /**
     * Record automatic check-in timestamp for the selected employee today.
     */
    public function checkIn(AttendanceActionRequest $request): RedirectResponse
    {
        $employee = Employee::findOrFail($request->integer('employee_id'));
        $now = Carbon::now();
        $today = $now->toDateString();

        $result = DB::transaction(function () use ($employee, $now, $today): array {
            $attendance = Attendance::query()
                ->where('employee_id', $employee->id)
                ->whereDate('attendance_date', $today)
                ->lockForUpdate()
                ->first();

            if ($attendance !== null && $attendance->check_in_at !== null) {
                return [
                    'ok' => false,
                    'message' => sprintf(
                        'Absen masuk ditolak: %s (%s) sudah melakukan absen masuk hari ini pada pukul %s WIB.',
                        $employee->name,
                        $employee->employee_code,
                        $attendance->check_in_at->format('H:i:s')
                    ),
                ];
            }

            if ($attendance === null) {
                $attendance = Attendance::create([
                    'employee_id' => $employee->id,
                    'attendance_date' => $today,
                    'check_in_at' => $now,
                ]);
            } else {
                $attendance->update(['check_in_at' => $now]);
            }

            return [
                'ok' => true,
                'message' => sprintf(
                    'Absen masuk berhasil untuk %s (%s) — %s pada %s WIB.',
                    $employee->name,
                    $employee->employee_code,
                    $employee->site,
                    $now->format('H:i:s')
                ),
            ];
        });

        return redirect()
            ->route('attendance.index')
            ->with($result['ok'] ? 'success' : 'error', $result['message'])
            ->with('selected_employee_id', $employee->id);
    }

    /**
     * Record automatic check-out timestamp for the selected employee today.
     */
    public function checkOut(AttendanceActionRequest $request): RedirectResponse
    {
        $employee = Employee::findOrFail($request->integer('employee_id'));
        $now = Carbon::now();
        $today = $now->toDateString();

        $result = DB::transaction(function () use ($employee, $now, $today): array {
            $attendance = Attendance::query()
                ->where('employee_id', $employee->id)
                ->whereDate('attendance_date', $today)
                ->lockForUpdate()
                ->first();

            if ($attendance === null || $attendance->check_in_at === null) {
                return [
                    'ok' => false,
                    'message' => sprintf(
                        'Absen pulang ditolak: %s (%s) belum melakukan absen masuk hari ini.',
                        $employee->name,
                        $employee->employee_code
                    ),
                ];
            }

            if ($attendance->check_out_at !== null) {
                return [
                    'ok' => false,
                    'message' => sprintf(
                        'Absen pulang ditolak: %s (%s) sudah melakukan absen pulang hari ini pada pukul %s WIB.',
                        $employee->name,
                        $employee->employee_code,
                        $attendance->check_out_at->format('H:i:s')
                    ),
                ];
            }

            $attendance->update(['check_out_at' => $now]);

            return [
                'ok' => true,
                'message' => sprintf(
                    'Absen pulang berhasil untuk %s (%s) — %s pada %s WIB.',
                    $employee->name,
                    $employee->employee_code,
                    $employee->site,
                    $now->format('H:i:s')
                ),
            ];
        });

        return redirect()
            ->route('attendance.index')
            ->with($result['ok'] ? 'success' : 'error', $result['message'])
            ->with('selected_employee_id', $employee->id);
    }
}
