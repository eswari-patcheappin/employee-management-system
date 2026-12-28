<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed departments, employees and employee login accounts.
        $this->call([
            EmployeeDataSeeder::class,
            PermissionSeeder::class,
            FeatureDemoSeeder::class,
        ]);
    }
}
