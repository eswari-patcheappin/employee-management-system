<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_role_changes_are_logged_with_actor_and_before_after_values(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employeeUser = User::factory()->create(['role' => 'employee']);
        $employee = $this->createEmployee($employeeUser, 'Audit Department');

        $this->actingAs($admin)
            ->patch(route('employees.role.update', $employee), ['role' => 'hr'])
            ->assertRedirect();

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'employee_id' => $employee->id,
            'event' => 'access.role.updated',
        ]);

        $audit = AuditLog::query()->firstOrFail();
        $this->assertSame('employee', $audit->changes['role']['from']);
        $this->assertSame('hr', $audit->changes['role']['to']);

        $this->actingAs($admin)
            ->get(route('audit-logs.index'))
            ->assertOk()
            ->assertSee('Updated account access role for employee #'.$employee->id);
    }

    public function test_employee_detail_changes_are_logged_with_before_and_after_values(): void
    {
        $hrUser = User::factory()->create(['role' => 'hr']);
        $employeeUser = User::factory()->create(['role' => 'employee']);
        $employee = $this->createEmployee($employeeUser, 'Employee Audit Department');

        $this->actingAs($hrUser)
            ->put(route('employees.update', $employee), [
                'department_id' => $employee->department_id,
                'name' => 'Updated Employee Name',
                'email' => $employee->email,
                'phone' => '555-0198',
                'designation' => $employee->designation,
                'salary' => $employee->salary,
                'joining_date' => $employee->joining_date->toDateString(),
                'status' => $employee->status,
            ])
            ->assertRedirect(route('employees.index'));

        $audit = AuditLog::query()
            ->where('event', 'employee.updated')
            ->firstOrFail();

        $this->assertSame('Audit Employee', $audit->changes['name']['from']);
        $this->assertSame('Updated Employee Name', $audit->changes['name']['to']);
        $this->assertSame('555-0130', $audit->changes['phone']['from']);
        $this->assertSame('555-0198', $audit->changes['phone']['to']);
    }

    public function test_employee_deletion_keeps_an_audit_record(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employeeUser = User::factory()->create(['role' => 'employee']);
        $employee = $this->createEmployee($employeeUser, 'Deletion Audit Department');
        $employeeId = $employee->id;

        $this->actingAs($admin)
            ->delete(route('employees.destroy', $employee))
            ->assertRedirect(route('employees.index'));

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'employee_id' => null,
            'subject_id' => $employeeId,
            'event' => 'employee.deleted',
        ]);
    }

    public function test_employee_profile_changes_are_audited(): void
    {
        $employeeUser = User::factory()->create(['role' => 'employee']);
        $employee = $this->createEmployee($employeeUser, 'Profile Audit Department');

        $this->actingAs($employeeUser)
            ->put(route('profile.update'), [
                'name' => 'Employee Profile Update',
                'phone' => '555-0182',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $employeeUser->id,
            'employee_id' => $employee->id,
            'event' => 'employee.profile.updated',
        ]);
    }

    public function test_leave_decisions_are_audited_without_reasons_or_review_notes(): void
    {
        $hrUser = User::factory()->create(['role' => 'hr']);
        $employeeUser = User::factory()->create(['role' => 'employee']);
        $employee = $this->createEmployee($employeeUser, 'Leave Audit Department');
        $leaveRequest = LeaveRequest::create([
            'employee_id' => $employee->id,
            'type' => 'annual',
            'start_date' => now()->nextWeekday()->toDateString(),
            'end_date' => now()->nextWeekday()->toDateString(),
            'reason' => 'Private medical details omitted from audit',
            'status' => 'pending',
        ]);

        $this->actingAs($hrUser)
            ->patch(route('leave-requests.review', $leaveRequest), [
                'status' => 'approved',
                'review_note' => 'Confidential reviewer note omitted from audit',
            ])
            ->assertRedirect(route('leave-requests.index'));

        $audit = AuditLog::query()->where('event', 'leave.approved')->firstOrFail();

        $this->assertSame($hrUser->id, $audit->actor_id);
        $this->assertSame($employee->id, $audit->employee_id);
        $this->assertSame('pending', $audit->changes['status']['from']);
        $this->assertSame('approved', $audit->changes['status']['to']);
        $this->assertStringNotContainsString('Private medical details', json_encode($audit->changes));
        $this->assertStringNotContainsString('Confidential reviewer note', $audit->summary);
    }

    public function test_employee_cannot_view_audit_history(): void
    {
        $employeeUser = User::factory()->create(['role' => 'employee']);

        $this->actingAs($employeeUser)
            ->get(route('audit-logs.index'))
            ->assertForbidden();
    }

    private function createEmployee(User $user, string $departmentName): Employee
    {
        $department = Department::create([
            'name' => $departmentName,
            'description' => 'Audit test records',
        ]);

        return Employee::create([
            'user_id' => $user->id,
            'department_id' => $department->id,
            'name' => 'Audit Employee',
            'email' => $user->email,
            'phone' => '555-0130',
            'designation' => 'Specialist',
            'salary' => 50000,
            'joining_date' => now()->subYear()->toDateString(),
            'status' => 'Active',
        ]);
    }
}
