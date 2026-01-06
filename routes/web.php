<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasswordSetupController;
use App\Http\Controllers\EnrollmentRequestController;


Route::get('/', function () {
    return view('auth.login');
});

// Enrollment Request Routes
Route::resource('enrollment-requests', EnrollmentRequestController::class)
    ->only(['index', 'store']);

// Protected Routes
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


// Password Setup Routes
Route::get('/setup-password/{token}', [PasswordSetupController::class, 'show'])->name('password.setup');;
Route::post('/setup-password/{token}', [PasswordSetupController::class, 'store'])->name('password.setup.store');;
