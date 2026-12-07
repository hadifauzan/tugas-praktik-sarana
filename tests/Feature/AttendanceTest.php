<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\EmployeeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_can_be_run_more_than_once(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('employees', 8);
        $this->assertDatabaseCount('attendances', 6);
    }

    public function test_home_page_displays_seeded_employees_across_two_sites(): void
    {
        $this->seed(EmployeeSeeder::class);

        $employees = Employee::all();
        $sites = Employee::query()->distinct()->pluck('site');

        $this->assertGreaterThanOrEqual(5, $employees->count());
        $this->assertGreaterThanOrEqual(2, $sites->count());

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('OS-001');
        $response->assertSee('Ahmad Fauzi');
        $response->assertSee('Site Jakarta Pusat - Gedung Graha');
        $response->assertSee('Site Cikarang - Kawasan Jababeka');
    }

    public function test_employee_can_check_in_and_timestamp_is_recorded_automatically(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 7, 8, 15, 30, 'Asia/Jakarta'));
        $this->seed(EmployeeSeeder::class);
        $employee = Employee::where('employee_code', 'OS-001')->firstOrFail();

        $response = $this->post(route('attendance.check-in'), [
            'employee_id' => $employee->id,
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('success');

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', '2026-12-07')
            ->first();

        $this->assertNotNull($attendance);
        $this->assertEquals('08:15:30', $attendance->check_in_at?->format('H:i:s'));
        $this->assertNull($attendance->check_out_at);

        Carbon::setTestNow();
    }

    public function test_employee_cannot_check_in_more_than_once_on_the_same_day(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 7, 8, 0, 0, 'Asia/Jakarta'));
        $this->seed(EmployeeSeeder::class);
        $employee = Employee::where('employee_code', 'OS-002')->firstOrFail();

        $this->post(route('attendance.check-in'), ['employee_id' => $employee->id]);

        Carbon::setTestNow(Carbon::create(2026, 12, 7, 9, 30, 0, 'Asia/Jakarta'));
        $secondAttempt = $this->post(route('attendance.check-in'), ['employee_id' => $employee->id]);

        $secondAttempt->assertRedirect(route('attendance.index'));
        $secondAttempt->assertSessionHas('error');

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', '2026-12-07')
            ->firstOrFail();

        $this->assertEquals('08:00:00', $attendance->check_in_at?->format('H:i:s'));
        $this->assertEquals(1, Attendance::where('employee_id', $employee->id)->count());

        Carbon::setTestNow();
    }

    public function test_employee_cannot_check_out_before_checking_in(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 7, 17, 0, 0, 'Asia/Jakarta'));
        $this->seed(EmployeeSeeder::class);
        $employee = Employee::where('employee_code', 'OS-003')->firstOrFail();

        $response = $this->post(route('attendance.check-out'), [
            'employee_id' => $employee->id,
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseCount('attendances', 0);

        Carbon::setTestNow();
    }

    public function test_employee_can_check_out_after_checking_in_and_cannot_check_out_twice(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 7, 8, 5, 0, 'Asia/Jakarta'));
        $this->seed(EmployeeSeeder::class);
        $employee = Employee::where('employee_code', 'OS-005')->firstOrFail();

        $this->post(route('attendance.check-in'), ['employee_id' => $employee->id]);

        Carbon::setTestNow(Carbon::create(2026, 12, 7, 17, 10, 15, 'Asia/Jakarta'));
        $checkOut = $this->post(route('attendance.check-out'), ['employee_id' => $employee->id]);
        $checkOut->assertRedirect(route('attendance.index'));
        $checkOut->assertSessionHas('success');

        Carbon::setTestNow(Carbon::create(2026, 12, 7, 18, 0, 0, 'Asia/Jakarta'));
        $secondCheckOut = $this->post(route('attendance.check-out'), ['employee_id' => $employee->id]);
        $secondCheckOut->assertRedirect(route('attendance.index'));
        $secondCheckOut->assertSessionHas('error');

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', '2026-12-07')
            ->firstOrFail();

        $this->assertEquals('08:05:00', $attendance->check_in_at?->format('H:i:s'));
        $this->assertEquals('17:10:15', $attendance->check_out_at?->format('H:i:s'));

        Carbon::setTestNow();
    }

    public function test_validation_requires_valid_employee_id(): void
    {
        $response = $this->post(route('attendance.check-in'), []);
        $response->assertSessionHasErrors('employee_id');

        $invalid = $this->post(route('attendance.check-out'), ['employee_id' => 999999]);
        $invalid->assertSessionHasErrors('employee_id');
    }

    public function test_attendance_history_can_be_filtered_by_date_and_site(): void
    {
        $this->seed(EmployeeSeeder::class);

        $jakartaEmp = Employee::where('employee_code', 'OS-001')->firstOrFail();
        $cikarangEmp = Employee::where('employee_code', 'OS-005')->firstOrFail();

        Attendance::create([
            'employee_id' => $jakartaEmp->id,
            'attendance_date' => '2026-12-05',
            'check_in_at' => Carbon::parse('2026-12-05 08:00:00'),
            'check_out_at' => Carbon::parse('2026-12-05 17:00:00'),
        ]);

        Attendance::create([
            'employee_id' => $cikarangEmp->id,
            'attendance_date' => '2026-12-06',
            'check_in_at' => Carbon::parse('2026-12-06 07:50:00'),
            'check_out_at' => Carbon::parse('2026-12-06 16:55:00'),
        ]);

        $byDate = $this->get('/?date=2026-12-05');
        $byDate->assertStatus(200);
        $byDate->assertViewHas('attendances', function ($paginator) use ($jakartaEmp): bool {
            return $paginator->total() === 1
                && $paginator->first()->employee_id === $jakartaEmp->id;
        });

        $bySite = $this->get('/?site='.urlencode($cikarangEmp->site));
        $bySite->assertStatus(200);
        $bySite->assertViewHas('attendances', function ($paginator) use ($cikarangEmp): bool {
            return $paginator->total() === 1
                && $paginator->first()->employee_id === $cikarangEmp->id;
        });

        $byBothMismatch = $this->get('/?date=2026-12-05&site='.urlencode($cikarangEmp->site));
        $byBothMismatch->assertStatus(200);
        $byBothMismatch->assertViewHas('attendances', function ($paginator): bool {
            return $paginator->total() === 0;
        });
    }
}
