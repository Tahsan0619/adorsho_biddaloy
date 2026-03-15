<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (v1)
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->name('api.v1.')->group(function () {

    // Public
    Route::post('login', [\App\Http\Controllers\Api\V1\AuthController::class, 'login'])->name('login');

    // Protected
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [\App\Http\Controllers\Api\V1\AuthController::class, 'me'])->name('me');
        Route::post('logout', [\App\Http\Controllers\Api\V1\AuthController::class, 'logout'])->name('logout');

        // Student endpoints
        Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
            Route::get('results', [\App\Http\Controllers\Api\V1\StudentApiController::class, 'results'])->name('results');
            Route::get('attendance', [\App\Http\Controllers\Api\V1\StudentApiController::class, 'attendance'])->name('attendance');
            Route::get('routine', [\App\Http\Controllers\Api\V1\StudentApiController::class, 'routine'])->name('routine');
            Route::get('fees', [\App\Http\Controllers\Api\V1\StudentApiController::class, 'fees'])->name('fees');
            Route::get('notices', [\App\Http\Controllers\Api\V1\StudentApiController::class, 'notices'])->name('notices');
        });

        // Teacher endpoints
        Route::middleware('role:teacher')->prefix('teacher')->name('teacher.')->group(function () {
            Route::get('classes', [\App\Http\Controllers\Api\V1\TeacherApiController::class, 'classes'])->name('classes');
            Route::post('attendance', [\App\Http\Controllers\Api\V1\TeacherApiController::class, 'storeAttendance'])->name('attendance');
            Route::get('routine', [\App\Http\Controllers\Api\V1\TeacherApiController::class, 'routine'])->name('routine');
        });
    });
});
