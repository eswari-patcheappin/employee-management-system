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
use App\Http\Controllers\PermissionController;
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

    Route::middleware(['role:admin', 'module.permission:permissions'])->group(function () {
        Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::get('/permissions/{user}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
        Route::put('/permissions/{user}', [PermissionController::class, 'update'])->name('permissions.update');
    });

    Route::middleware('role:employee,hr')->group(function () {
        Route::get('/my-attendance', [
            AttendanceController::class,
            'mine',
        ])->middleware('module.permission:attendance')->name('attendance.mine');

        Route::post('/attendance/clock-in', [
            AttendanceController::class,
            'clockIn',
        ])->middleware('module.permission:attendance,edit')->name('attendance.clock-in');

        Route::post('/attendance/clock-out', [
            AttendanceController::class,
            'clockOut',
        ])->middleware('module.permission:attendance,edit')->name('attendance.clock-out');
    });

    Route::get('/attendance', [
        AttendanceController::class,
        'index',
    ])->middleware('module.permission:attendance')->name('attendance.index');

    Route::get('/audit-history', [
        AuditLogController::class,
        'index',
    ])->middleware('module.permission:audit_history')->name('audit-logs.index');

    Route::middleware('role:employee,hr')->group(function () {
        Route::get('/my-profile', [
            EmployeeProfileController::class,
            'index',
        ])->name('my-profile.index');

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
        ])->middleware('module.permission:my_leave,edit')->name('leave-requests.create');

        Route::post('/leave-requests', [
            LeaveRequestController::class,
            'store',
        ])->middleware('module.permission:my_leave,edit')->name('leave-requests.store');

        Route::delete('/leave-requests/{leaveRequest}', [
            LeaveRequestController::class,
            'destroy',
        ])->middleware('module.permission:my_leave,delete')->name('leave-requests.destroy');
    });

    Route::get('/leave-requests', [
        LeaveRequestController::class,
        'index',
    ])->middleware('module.permission:leave_review,my_leave')->name('leave-requests.index');

    Route::patch('/leave-requests/{leaveRequest}/review', [
        LeaveRequestController::class,
        'review',
    ])->middleware('module.permission:leave_review,edit')->name('leave-requests.review');

    Route::middleware('role:admin')->group(function () {
        // Admin Change Own Password
        Route::get('/admin/change-password', [
            AdminPasswordController::class,
            'edit',
        ])->name('admin.password.edit');

        Route::put('/admin/change-password', [
            AdminPasswordController::class,
            'update',
        ])->name('admin.password.update');
    });

    Route::get('/company-holidays', [CompanyHolidayController::class, 'index'])
        ->middleware('module.permission:company_holidays')->name('company-holidays.index');
    Route::get('/company-holidays/create', [CompanyHolidayController::class, 'create'])
        ->middleware('module.permission:company_holidays,edit')->name('company-holidays.create');
    Route::post('/company-holidays', [CompanyHolidayController::class, 'store'])
        ->middleware('module.permission:company_holidays,edit')->name('company-holidays.store');
    Route::get('/company-holidays/{companyHoliday}/edit', [CompanyHolidayController::class, 'edit'])
        ->middleware('module.permission:company_holidays,edit')->name('company-holidays.edit');
    Route::put('/company-holidays/{companyHoliday}', [CompanyHolidayController::class, 'update'])
        ->middleware('module.permission:company_holidays,edit')->name('company-holidays.update');
    Route::patch('/company-holidays/{companyHoliday}', [CompanyHolidayController::class, 'update'])
        ->middleware('module.permission:company_holidays,edit')->name('company-holidays.update.patch');
    Route::delete('/company-holidays/{companyHoliday}', [CompanyHolidayController::class, 'destroy'])
        ->middleware('module.permission:company_holidays,delete')->name('company-holidays.destroy');

    Route::get('/employees', [EmployeeController::class, 'index'])
        ->middleware('module.permission:employees')->name('employees.index');
    Route::get('/employees/create', [EmployeeController::class, 'create'])
        ->middleware('module.permission:employees,edit')->name('employees.create');
    Route::post('/employees', [EmployeeController::class, 'store'])
        ->middleware('module.permission:employees,edit')->name('employees.store');
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])
        ->middleware('module.permission:employees,edit')->name('employees.edit');
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])
        ->middleware('module.permission:employees,edit')->name('employees.update');
    Route::patch('/employees/{employee}', [EmployeeController::class, 'update'])
        ->middleware('module.permission:employees,edit')->name('employees.update.patch');
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])
        ->middleware('module.permission:employees,delete')->name('employees.destroy');
    Route::post('/employees/{employee}/reset-password', [EmployeeController::class, 'resetPassword'])
        ->middleware('module.permission:employees,edit')->name('employees.password.reset');

    Route::get('/departments', [DepartmentController::class, 'index'])
        ->middleware('module.permission:departments')->name('departments.index');
    Route::get('/departments/create', [DepartmentController::class, 'create'])
        ->middleware('module.permission:departments,edit')->name('departments.create');
    Route::post('/departments', [DepartmentController::class, 'store'])
        ->middleware('module.permission:departments,edit')->name('departments.store');
    Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])
        ->middleware('module.permission:departments,edit')->name('departments.edit');
    Route::put('/departments/{department}', [DepartmentController::class, 'update'])
        ->middleware('module.permission:departments,edit')->name('departments.update');
    Route::patch('/departments/{department}', [DepartmentController::class, 'update'])
        ->middleware('module.permission:departments,edit')->name('departments.update.patch');
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])
        ->middleware('module.permission:departments,delete')->name('departments.destroy');

    // Logout
    Route::post('/logout', [
        AuthController::class,
        'logout',
    ])->name('logout');
});
