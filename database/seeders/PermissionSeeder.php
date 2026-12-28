<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    private const MODULES = [
        'dashboard' => 'Dashboard',
        'leave_review' => 'Leave Review',
        'my_leave' => 'My Leave',
        'audit_history' => 'Audit History',
        'company_holidays' => 'Company Holidays',
        'attendance' => 'Attendance',
        'employees' => 'Employees',
        'departments' => 'Departments',
        'permissions' => 'Permissions',
    ];

    public function run(): void
    {
        foreach (self::MODULES as $key => $label) {
            Permission::updateOrCreate(['key' => $key], ['label' => $label]);
        }

        $permissions = Permission::query()->get()->keyBy('key');

        User::query()->with('permissions')->each(function (User $user) use ($permissions): void {
            if ($user->role === 'admin' || $user->permissions->isNotEmpty()) {
                return;
            }

            $moduleActions = $user->role === 'hr'
                ? [
                    'dashboard' => ['read'],
                    'leave_review' => ['read', 'edit'],
                    'audit_history' => ['read'],
                    'company_holidays' => ['read', 'edit', 'delete'],
                    'attendance' => ['read', 'edit'],
                    'employees' => ['read', 'edit', 'delete'],
                ]
                : [
                    'dashboard' => ['read'],
                    'my_leave' => ['read', 'edit', 'delete'],
                    'attendance' => ['read', 'edit'],
                ];

            $syncData = [];

            foreach ($moduleActions as $key => $actions) {
                $syncData[$permissions[$key]->id] = [
                    'can_read' => in_array('read', $actions, true),
                    'can_edit' => in_array('edit', $actions, true),
                    'can_delete' => in_array('delete', $actions, true),
                ];
            }

            $user->permissions()->sync($syncData);
        });
    }
}
