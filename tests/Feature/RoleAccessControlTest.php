<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleAccessControlTest extends TestCase
{
    public function test_role_middleware_allows_any_listed_role_and_denies_others(): void
    {
        Route::middleware(['web', 'auth', 'role:admin,hr'])
            ->get('/rbac-probe', static fn () => response()->noContent());

        $hrUser = new User([
            'name' => 'HR User',
            'email' => 'hr@example.test',
            'password' => 'password',
            'role' => 'hr',
        ]);

        $this->actingAs($hrUser)
            ->get('/rbac-probe')
            ->assertNoContent();

        $employeeUser = new User([
            'name' => 'Employee User',
            'email' => 'employee@example.test',
            'password' => 'password',
            'role' => 'employee',
        ]);

        $this->actingAs($employeeUser)
            ->get('/rbac-probe')
            ->assertForbidden();
    }
}
