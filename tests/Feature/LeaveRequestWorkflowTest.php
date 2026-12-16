<?php

namespace Tests\Feature;

use App\Models\CompanyHoliday;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_submit_and_only_view_their_own_leave_requests(): void
    {
        [$employeeUser, $employee] = $this->createEmployee('owner@example.test');
        [, $otherEmployee] = $this->createEmployee('other@example.test');
        $leaveDate = now()->nextWeekday()->toDateString();

        $this->actingAs($employeeUser)
            ->post(route('leave-requests.store'), [
                'type' => 'annual',
                'start_date' => $leaveDate,
                'end_date' => $leaveDate,
                'reason' => 'Family trip',
            ])
            ->assertRedirect(route('leave-requests.index'));

        $request = LeaveRequest::query()->firstOrFail();
        $this->assertSame($employee->id, $request->employee_id);
        $this->assertDatabaseHas('leave_requests', [
            'id' => $request->id,
            'status' => 'pending',
        ]);

        $this->createLeaveRequest($otherEmployee, [
            'reason' => 'Private medical appointment',
        ]);

        $this->get(route('leave-requests.index'))
            ->assertOk()
            ->assertSee('Family trip')
            ->assertDontSee('Private medical appointment');
    }

    public function test_employee_cannot_review_a_leave_request(): void
    {
        [$employeeUser, $employee] = $this->createEmployee('staff@example.test');
        $leaveRequest = $this->createLeaveRequest($employee);

        $this->actingAs($employeeUser)
            ->patch(route('leave-requests.review', $leaveRequest), [
                'status' => 'approved',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'pending',
        ]);
    }

    public function test_hr_can_approve_a_pending_leave_request(): void
    {
        [, $employee] = $this->createEmployee('staff@example.test');
        $hrUser = User::factory()->create(['role' => 'hr']);
        $leaveRequest = $this->createLeaveRequest($employee);

        $this->actingAs($hrUser)
            ->patch(route('leave-requests.review', $leaveRequest), [
                'status' => 'approved',
                'review_note' => 'Coverage confirmed.',
            ])
            ->assertRedirect(route('leave-requests.index'));

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'approved',
            'reviewed_by' => $hrUser->id,
            'review_note' => 'Coverage confirmed.',
        ]);
    }

    public function test_employee_cannot_submit_overlapping_pending_or_approved_leave(): void
    {
        [$employeeUser, $employee] = $this->createEmployee('staff@example.test');
        $this->createLeaveRequest($employee, [
            'status' => 'approved',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
        ]);

        $this->actingAs($employeeUser)
            ->from(route('leave-requests.create'))
            ->post(route('leave-requests.store'), [
                'type' => 'personal',
                'start_date' => now()->addDays(7)->toDateString(),
                'end_date' => now()->addDays(8)->toDateString(),
                'reason' => 'Personal matter',
            ])
            ->assertSessionHasErrors('start_date');

        $this->assertDatabaseCount('leave_requests', 1);
    }

    public function test_employee_cannot_submit_leave_above_the_configured_balance(): void
    {
        [$employeeUser] = $this->createEmployee('balance@example.test');
        config(['leave.types.annual.days' => 0]);
        $leaveDate = now()->nextWeekday()->toDateString();

        $this->actingAs($employeeUser)
            ->from(route('leave-requests.create'))
            ->post(route('leave-requests.store'), [
                'type' => 'annual',
                'start_date' => $leaveDate,
                'end_date' => $leaveDate,
                'reason' => 'Annual day off',
            ])
            ->assertSessionHasErrors('leave_balance');

        $this->assertDatabaseCount('leave_requests', 0);
    }

    public function test_leave_balance_counts_pending_days_and_excludes_company_holidays(): void
    {
        [$employeeUser, $employee] = $this->createEmployee('balance-summary@example.test');
        CompanyHoliday::create([
            'name' => 'Office Closure',
            'date' => '2026-12-08',
        ]);
        $this->createLeaveRequest($employee, [
            'status' => 'approved',
            'start_date' => '2026-12-07',
            'end_date' => '2026-12-09',
        ]);
        $this->createLeaveRequest($employee, [
            'status' => 'pending',
            'start_date' => '2026-12-10',
            'end_date' => '2026-12-10',
        ]);

        $response = $this->actingAs($employeeUser)
            ->get(route('leave-requests.index'))
            ->assertOk();

        $annualBalance = $response->viewData('balances')['annual'];
        $this->assertSame(2, $annualBalance['approved']);
        $this->assertSame(1, $annualBalance['pending']);
        $this->assertSame(17, $annualBalance['remaining']);
    }

    public function test_leave_submission_does_not_charge_a_company_holiday(): void
    {
        [$employeeUser] = $this->createEmployee('holiday-balance@example.test');
        config(['leave.types.annual.days' => 1]);
        CompanyHoliday::create([
            'name' => 'Office Closure',
            'date' => '2026-12-22',
        ]);

        $this->actingAs($employeeUser)
            ->post(route('leave-requests.store'), [
                'type' => 'annual',
                'start_date' => '2026-12-21',
                'end_date' => '2026-12-22',
                'reason' => 'Two-day interval with one closure day',
            ])
            ->assertRedirect(route('leave-requests.index'));

        $this->assertDatabaseCount('leave_requests', 1);
    }

    public function test_hr_cannot_approve_a_request_that_exceeds_a_revised_balance(): void
    {
        [$employeeUser, $employee] = $this->createEmployee('revised-balance@example.test');
        $reviewer = User::factory()->create(['role' => 'hr']);
        $leaveDate = now()->nextWeekday()->toDateString();
        $leaveRequest = $this->createLeaveRequest($employee, [
            'start_date' => $leaveDate,
            'end_date' => $leaveDate,
        ]);
        config(['leave.types.annual.days' => 0]);

        $this->actingAs($reviewer)
            ->from(route('leave-requests.index'))
            ->patch(route('leave-requests.review', $leaveRequest), [
                'status' => 'approved',
            ])
            ->assertSessionHasErrors('leave_balance');

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'pending',
        ]);
    }

    public function test_only_admin_can_assign_hr_access_to_an_employee_account(): void
    {
        [$employeeUser, $employee] = $this->createEmployee('staff@example.test');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch(route('employees.role.update', $employee), ['role' => 'hr'])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $employeeUser->id,
            'role' => 'hr',
        ]);

        $this->actingAs($employeeUser)
            ->patch(route('employees.role.update', $employee), ['role' => 'employee'])
            ->assertForbidden();
    }

    public function test_hr_staff_can_request_leave_but_cannot_review_their_own_request(): void
    {
        [$hrUser, $employee] = $this->createEmployee('hr@example.test');
        $hrUser->update(['role' => 'hr']);
        $ownRequest = $this->createLeaveRequest($employee);

        $this->actingAs($hrUser)
            ->post(route('leave-requests.store'), [
                'type' => 'personal',
                'start_date' => now()->addDays(20)->toDateString(),
                'end_date' => now()->addDays(20)->toDateString(),
                'reason' => 'Personal appointment',
            ])
            ->assertRedirect(route('leave-requests.index'));

        $this->patch(route('leave-requests.review', $ownRequest), [
            'status' => 'approved',
        ])->assertForbidden();

        $this->assertDatabaseCount('leave_requests', 2);
        $this->assertDatabaseHas('leave_requests', [
            'id' => $ownRequest->id,
            'status' => 'pending',
        ]);
    }

    public function test_hr_can_manage_employees_and_review_leave_but_not_manage_departments(): void
    {
        [$hrUser] = $this->createEmployee('hr@example.test');
        $hrUser->update(['role' => 'hr']);

        $this->actingAs($hrUser)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('My Profile')
            ->assertSee('Employees')
            ->assertDontSee(route('departments.create'))
            ->assertDontSee(route('admin.password.edit'));

        $this->get(route('employees.index'))->assertOk();
        $this->get(route('leave-requests.index'))->assertOk();
        $this->get(route('departments.index'))->assertForbidden();
    }

    public function test_department_description_is_optional_and_department_name_is_unique(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('departments.store'), ['name' => 'Product'])
            ->assertRedirect(route('departments.index'));

        $this->assertDatabaseHas('departments', [
            'name' => 'Product',
            'description' => null,
        ]);

        $this->expectException(QueryException::class);

        Department::create([
            'name' => 'Product',
            'description' => null,
        ]);
    }

    private function createEmployee(string $email): array
    {
        $user = User::factory()->create([
            'email' => $email,
            'role' => 'employee',
        ]);
        $department = Department::create([
            'name' => fake()->unique()->company(),
            'description' => 'Test department',
        ]);
        $employee = Employee::create([
            'user_id' => $user->id,
            'department_id' => $department->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '555-0100',
            'designation' => 'Specialist',
            'salary' => 50000,
            'joining_date' => now()->subYear()->toDateString(),
            'status' => 'Active',
        ]);

        return [$user, $employee];
    }

    private function createLeaveRequest(Employee $employee, array $attributes = []): LeaveRequest
    {
        return LeaveRequest::create(array_merge([
            'employee_id' => $employee->id,
            'type' => 'annual',
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(11)->toDateString(),
            'reason' => 'Annual leave',
            'status' => 'pending',
        ], $attributes));
    }
}
