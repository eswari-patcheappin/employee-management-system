<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Employee and linked HR accounts use the employee workspace.
        if (in_array($user->role, ['employee', 'hr'], true) && $user->employee()->exists()) {

            $employee = $user->employee()
                ->with('department')
                ->first();

            $todayAttendance = $employee->attendances()
                ->whereDate('work_date', today())
                ->first();

            return view('employee-dashboard', compact('employee', 'todayAttendance'));
        }

        if (in_array($user->role, ['employee', 'hr'], true)) {
            abort(404, 'Employee profile not linked to this account.');
        }

        // Admin dashboard
        $totalEmployees = Employee::count();

        $totalDepartments = Department::count();

        $activeEmployees = Employee::where(
            'status', 'Active'
        )->count();

        $inactiveEmployees = Employee::where(
            'status', 'Inactive'
        )->count();

        $activePercentage = $totalEmployees > 0
            ? round(($activeEmployees / $totalEmployees) * 100, 1)
            : 0;

        $inactivePercentage = $totalEmployees > 0
            ? round(($inactiveEmployees / $totalEmployees) * 100, 1)
            : 0;

        $recentEmployees = Employee::with('department')
            ->latest('id')
            ->take(5)
            ->get();

        $departmentStats = Department::withCount('employees')
            ->orderByDesc('employees_count')
            ->get();

        return view('dashboard', compact(
            'totalEmployees',
            'totalDepartments',
            'activeEmployees',
            'inactiveEmployees',
            'activePercentage',
            'inactivePercentage',
            'recentEmployees',
            'departmentStats'
        ));
    }
}
