<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EmployeeAccountSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_creation_sends_a_password_setup_link_without_a_shared_password(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $department = Department::create([
            'name' => 'People Operations',
            'description' => 'Human resources',
        ]);

        $this->actingAs($admin)
            ->post(route('employees.store'), [
                'department_id' => $department->id,
                'name' => 'Jordan Employee',
                'email' => 'jordan@example.test',
                'phone' => '555-0199',
                'designation' => 'Analyst',
                'salary' => 50000,
                'joining_date' => now()->toDateString(),
                'status' => 'Active',
            ])
            ->assertRedirect(route('employees.index'));

        $user = User::query()->where('email', 'jordan@example.test')->firstOrFail();

        $this->assertFalse(Hash::check('Employee@123', $user->password));
        $this->assertDatabaseHas('employees', ['user_id' => $user->id]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'employee_id' => $user->employee->id,
            'event' => 'employee.created',
        ]);
        $creationAudit = AuditLog::query()->where('event', 'employee.created')->firstOrFail();
        $this->assertArrayNotHasKey('password', $creationAudit->changes);
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_employee_password_reset_sends_a_link_to_the_linked_account(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $department = Department::create([
            'name' => 'Operations',
            'description' => 'Business operations',
        ]);
        $employeeUser = User::factory()->create([
            'email' => 'employee@example.test',
            'role' => 'employee',
        ]);
        $employee = Employee::create([
            'user_id' => $employeeUser->id,
            'department_id' => $department->id,
            'name' => $employeeUser->name,
            'email' => $employeeUser->email,
            'phone' => '555-0100',
            'designation' => 'Coordinator',
            'salary' => 50000,
            'joining_date' => now()->subYear()->toDateString(),
            'status' => 'Active',
        ]);

        $this->actingAs($admin)
            ->post(route('employees.password.reset', $employee))
            ->assertRedirect();

        Notification::assertSentTo($employeeUser, ResetPassword::class);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'employee_id' => $employee->id,
            'event' => 'account.password_reset_link_sent',
        ]);
    }
}
