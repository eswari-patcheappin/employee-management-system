<?php

use App\Http\Controllers\AdminPasswordController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyHolidayController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeProfileController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Support\Facades\Route;

// Home Route
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Guest Routes
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [
        AuthController::class,
        'showLogin',
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login',
    ])->middleware('throttle:5,1')
        ->name('login.submit');

    // Forgot Password
    Route::get('/forgot-password', [
        PasswordResetController::class,
        'showForgotPasswordForm',
    ])->name('password.request');

    Route::post('/forgot-password', [
        PasswordResetController::class,
        'sendResetLink',
    ])->middleware('throttle:5,1')
        ->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [
        PasswordResetController::class,
        'showResetPasswordForm',
    ])->name('password.reset');

    Route::post('/reset-password', [
        PasswordResetController::class,
        'resetPassword',
    ])->middleware('throttle:5,1')
        ->name('password.update');
});

// Protected Routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [
        DashboardController::class,
        'index',
    ])->name('dashboard');

    Route::middleware('role:employee,hr')->group(function () {
        Route::get('/my-attendance', [
            AttendanceController::class,
            'mine',
        ])->name('attendance.mine');

        Route::post('/attendance/clock-in', [
            AttendanceController::class,
            'clockIn',
        ])->name('attendance.clock-in');

        Route::post('/attendance/clock-out', [
            AttendanceController::class,
            'clockOut',
        ])->name('attendance.clock-out');
    });

    Route::get('/attendance', [
        AttendanceController::class,
        'index',
    ])->middleware('role:admin,hr')->name('attendance.index');

    Route::get('/audit-history', [
        AuditLogController::class,
        'index',
    ])->middleware('role:admin,hr')->name('audit-logs.index');

    Route::middleware('role:employee,hr')->group(function () {
        Route::post('/my-profile/photo', [
            EmployeeProfileController::class,
            'updatePhoto',
        ])->name('employee.profile.photo.update');

        Route::delete('/my-profile/photo', [
            EmployeeProfileController::class,
            'removePhoto',
        ])->name('employee.profile.photo.destroy');

        Route::get('/my-profile/edit', [
            EmployeeProfileController::class,
            'editProfile',
        ])->name('profile.edit');

        Route::put('/my-profile/update', [
            EmployeeProfileController::class,
            'updateProfile',
        ])->name('profile.update');

        Route::get('/my-profile/change-password', function () {
            return view('profile.change-password');
        })->name('profile.password.edit');

        Route::put('/my-profile/change-password', [
            EmployeeProfileController::class,
            'changePassword',
        ])->name('profile.password.update');

        Route::get('/leave-requests/create', [
            LeaveRequestController::class,
            'create',
        ])->name('leave-requests.create');

        Route::post('/leave-requests', [
            LeaveRequestController::class,
            'store',
        ])->name('leave-requests.store');

        Route::delete('/leave-requests/{leaveRequest}', [
            LeaveRequestController::class,
            'destroy',
        ])->name('leave-requests.destroy');
    });

    Route::get('/leave-requests', [
        LeaveRequestController::class,
        'index',
    ])->name('leave-requests.index');

    Route::patch('/leave-requests/{leaveRequest}/review', [
        LeaveRequestController::class,
        'review',
    ])->middleware('role:admin,hr')->name('leave-requests.review');

    Route::middleware('role:admin')->group(function () {

        // Department Management
        Route::resource(
            'departments',
            DepartmentController::class
        )->except(['show']);

        // Admin Change Own Password
        Route::get('/admin/change-password', [
            AdminPasswordController::class,
            'edit',
        ])->name('admin.password.edit');

        Route::put('/admin/change-password', [
            AdminPasswordController::class,
            'update',
        ])->name('admin.password.update');
        Route::patch('/employees/{employee}/role', [
            EmployeeController::class,
            'updateRole',
        ])->name('employees.role.update');
    });

    Route::middleware('role:admin,hr')->group(function () {
        Route::resource(
            'company-holidays',
            CompanyHolidayController::class
        )->except(['show']);

        Route::post('/employees/{employee}/reset-password', [
            EmployeeController::class,
            'resetPassword',
        ])->name('employees.password.reset');

        Route::resource(
            'employees',
            EmployeeController::class
        )->except(['show']);
    });

    // Logout
    Route::post('/logout', [
        AuthController::class,
        'logout',
    ])->name('logout');
});
