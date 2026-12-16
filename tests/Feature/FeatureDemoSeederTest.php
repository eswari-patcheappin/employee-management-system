<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\CompanyHoliday;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Database\Seeders\FeatureDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeatureDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_feature_demo_seeder_populates_feature_records_and_is_repeatable(): void
    {
        User::factory()->create(['role' => 'admin']);

        for ($index = 1; $index <= 4; $index++) {
            $user = User::factory()->create([
                'email' => "demo{$index}@example.test",
                'role' => 'employee',
            ]);
            $department = Department::create([
                'name' => "Demo Department {$index}",
                'description' => 'Seeder test department',
            ]);

            Employee::create([
                'user_id' => $user->id,
                'department_id' => $department->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => '555-'.str_pad((string) $index, 4, '0', STR_PAD_LEFT),
                'designation' => 'Demo Specialist',
                'salary' => 50000,
                'joining_date' => now()->subYear()->toDateString(),
                'status' => 'Active',
            ]);
        }

        $this->seed(FeatureDemoSeeder::class);

        $this->assertDatabaseCount('company_holidays', 3);
        $this->assertDatabaseCount('leave_requests', 3);
        $this->assertGreaterThanOrEqual(30, Attendance::count());
        $this->assertGreaterThanOrEqual(5, AuditLog::count());

        $counts = [
            'company_holidays' => CompanyHoliday::count(),
            'leave_requests' => LeaveRequest::count(),
            'attendances' => Attendance::count(),
            'audit_logs' => AuditLog::count(),
        ];

        $this->seed(FeatureDemoSeeder::class);

        $this->assertSame($counts, [
            'company_holidays' => CompanyHoliday::count(),
            'leave_requests' => LeaveRequest::count(),
            'attendances' => Attendance::count(),
            'audit_logs' => AuditLog::count(),
        ]);
    }
}
