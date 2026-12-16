<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\CompanyHoliday;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AttendanceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_clock_in_once_per_workday_using_server_time(): void
    {
        Carbon::setTestNow('2026-12-16 08:55:00');
        [$user, $employee] = $this->createEmployee('attendance@example.test');

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Clock In');

        $this->actingAs($user)
            ->post(route('attendance.clock-in'))
            ->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Clock Out');

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'check_in_at' => '2026-12-16 08:55:00',
            'status' => 'present',
        ]);
        $this->assertTrue(
            $employee->attendances()->whereDate('work_date', '2026-12-16')->exists()
        );

        $this->from(route('dashboard'))
            ->post(route('attendance.clock-in'))
            ->assertSessionHasErrors('attendance');

        $this->assertDatabaseCount('attendances', 1);
        Carbon::setTestNow();
    }

    public function test_clock_in_after_shift_start_is_marked_late(): void
    {
        Carbon::setTestNow('2026-12-16 09:01:00');
        [$user, $employee] = $this->createEmployee('late@example.test');

        $this->actingAs($user)
            ->post(route('attendance.clock-in'))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'status' => 'late',
        ]);

        Carbon::setTestNow();
    }

    public function test_employee_can_clock_out_once_after_clocking_in(): void
    {
        Carbon::setTestNow('2026-12-16 08:55:00');
        [$user, $employee] = $this->createEmployee('clockout@example.test');

        $this->actingAs($user)
            ->post(route('attendance.clock-in'))
            ->assertRedirect(route('dashboard'));

        Carbon::setTestNow('2026-12-16 17:05:00');

        $this->post(route('attendance.clock-out'))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'check_out_at' => '2026-12-16 17:05:00',
        ]);

        $this->from(route('dashboard'))
            ->post(route('attendance.clock-out'))
            ->assertSessionHasErrors('attendance');

        Carbon::setTestNow();
    }

    public function test_hr_monthly_report_counts_absences_and_excludes_approved_leave(): void
    {
        Carbon::setTestNow('2026-12-16 20:00:00');
        [$employeeUser, $employee] = $this->createEmployee('report@example.test');
        $employeeUser->update(['role' => 'hr']);
        Attendance::create([
            'employee_id' => $employee->id,
            'work_date' => '2026-12-15',
            'check_in_at' => '2026-12-15 08:55:00',
            'check_out_at' => '2026-12-15 17:05:00',
            'status' => 'present',
        ]);
        LeaveRequest::create([
            'employee_id' => $employee->id,
            'type' => 'annual',
            'start_date' => '2026-12-14',
            'end_date' => '2026-12-14',
            'reason' => 'Approved day off',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($employeeUser)
            ->get(route('attendance.index', ['month' => '2026-12']))
            ->assertOk()
            ->assertSee('December')
            ->assertSee('Approved leave');

        $this->assertSame('2026-12-16', $response->viewData('reportEnd')->toDateString());
        $this->assertSame(10, $response->viewData('rows')[0]['absent_days']);
        $this->assertSame(8.2, $response->viewData('rows')[0]['worked_hours']);

        Carbon::setTestNow();
    }

    public function test_company_holiday_is_not_counted_as_an_absence(): void
    {
        Carbon::setTestNow('2026-12-16 20:00:00');
        [$employeeUser] = $this->createEmployee('holiday-report@example.test');
        $employeeUser->update(['role' => 'hr']);
        CompanyHoliday::create([
            'name' => 'Office Closure',
            'date' => '2026-12-14',
        ]);

        $response = $this->actingAs($employeeUser)
            ->get(route('attendance.index', ['month' => '2026-12']))
            ->assertOk();

        $this->assertSame(11, $response->viewData('rows')[0]['absent_days']);

        Carbon::setTestNow();
    }

    public function test_employee_cannot_open_attendance_report(): void
    {
        [$user] = $this->createEmployee('private-report@example.test');

        $this->actingAs($user)
            ->get(route('attendance.index'))
            ->assertForbidden();
    }

    public function test_hr_without_linked_employee_does_not_receive_admin_dashboard(): void
    {
        $hrUser = User::factory()->create(['role' => 'hr']);

        $this->actingAs($hrUser)
            ->get(route('dashboard'))
            ->assertNotFound();
    }

    public function test_employee_history_only_shows_their_own_records(): void
    {
        [$user, $employee] = $this->createEmployee('history@example.test');
        [, $otherEmployee] = $this->createEmployee('other-history@example.test');
        Attendance::create([
            'employee_id' => $employee->id,
            'work_date' => '2026-12-15',
            'check_in_at' => '2026-12-15 08:15:00',
            'status' => 'present',
        ]);
        Attendance::create([
            'employee_id' => $otherEmployee->id,
            'work_date' => '2026-12-15',
            'check_in_at' => '2026-12-15 09:20:00',
            'status' => 'late',
        ]);

        $this->actingAs($user)
            ->get(route('attendance.mine', ['month' => '2026-12']))
            ->assertOk()
            ->assertSee('08:15')
            ->assertDontSee('09:20');
    }

    private function createEmployee(string $email): array
    {
        $user = User::factory()->create([
            'email' => $email,
            'role' => 'employee',
        ]);
        $department = Department::create([
            'name' => fake()->unique()->company(),
            'description' => 'Attendance test department',
        ]);
        $employee = Employee::create([
            'user_id' => $user->id,
            'department_id' => $department->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '555-0101',
            'designation' => 'Specialist',
            'salary' => 50000,
            'joining_date' => now()->subYear()->toDateString(),
            'status' => 'Active',
        ]);

        return [$user, $employee];
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }
}
