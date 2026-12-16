
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\DepartmentController;

Route::name('api.')->group(function () {

    // Public API
    Route::post('/login', [
        AuthController::class,
        'login'
    ])->middleware('throttle:5,1')->name('login');

    // Authenticated APIs
    Route::middleware([
        'auth:sanctum',
        'throttle:60,1'
    ])->group(function () {

        // Admin and HR: View departments
        Route::get('/departments', [
            DepartmentController::class,
            'index'
        ])->middleware('role:admin,hr');

        // Admin and HR: Employee management
        Route::middleware('role:admin,hr')->group(function () {

            Route::get('/employees', [
                EmployeeController::class,
                'index'
            ]);

            Route::post('/employees', [
                EmployeeController::class,
                'store'
            ]);

            Route::get('/employees/{employee}', [
                EmployeeController::class,
                'show'
            ]);

            Route::put('/employees/{employee}', [
                EmployeeController::class,
                'update'
            ]);

            Route::patch('/employees/{employee}', [
                EmployeeController::class,
                'update'
            ]);
        });

        // Admin only: Delete employees
        Route::delete('/employees/{employee}', [
            EmployeeController::class,
            'destroy'
        ])->middleware('role:admin');

        // Logout
        Route::post('/logout', [
            AuthController::class,
            'logout'
        ])->name('logout');

    });

});
