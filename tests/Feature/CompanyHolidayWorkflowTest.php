<?php

namespace Tests\Feature;

use App\Models\CompanyHoliday;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyHolidayWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_can_manage_company_holidays_but_employees_cannot(): void
    {
        $hrUser = User::factory()->create(['role' => 'hr']);
        $employeeUser = User::factory()->create(['role' => 'employee']);

        $this->actingAs($hrUser)
            ->post(route('company-holidays.store'), [
                'name' => 'New Year Holiday',
                'date' => '2027-01-01',
                'description' => 'Office closed',
            ])
            ->assertRedirect(route('company-holidays.index'));

        $this->assertDatabaseHas('company_holidays', [
            'name' => 'New Year Holiday',
        ]);
        $this->assertTrue(
            CompanyHoliday::query()->whereDate('date', '2027-01-01')->exists()
        );

        $this->from(route('company-holidays.create'))
            ->actingAs($hrUser)
            ->post(route('company-holidays.store'), [
                'name' => 'Duplicate Holiday',
                'date' => '2027-01-01',
            ])
            ->assertSessionHasErrors('date');

        $this->assertDatabaseCount('company_holidays', 1);

        $this->actingAs($employeeUser)
            ->get(route('company-holidays.index'))
            ->assertForbidden();
    }
}
