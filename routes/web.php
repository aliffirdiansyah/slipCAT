<?php

use App\Http\Controllers\payrollController;
use App\Http\Controllers\profileController;
use App\Http\Controllers\roleController;
use App\Http\Controllers\slipController;
use App\Http\Controllers\userController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get(
    '/',
    action: function () {
        return view('auth.login');
    },
);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role.time.limit'])->group(function () {
    Route::get('/payrolls/download-zip', [PayrollController::class, 'downloadZip'])->name('payrolls.downloadZip');
    Route::resource('payrolls', payrollController::class);
    Route::resource('roles', roleController::class);
    Route::resource('users', userController::class);
    Route::resource('profile', profileController::class);

    Route::get('users/trash', [userController::class, 'trash'])->name('users.trash');
    Route::patch('users/{id}/restore', [userController::class, 'restore'])->name('users.restore');
    Route::delete('users/{id}/force-delete', [userController::class, 'forceDelete'])->name('users.forceDelete');

    Route::get('payrolls/trash', [payrollController::class, 'trash'])->name('payrolls.trash');
    Route::patch('payrolls/{id}/restore', [payrollController::class, 'restore'])->name('payrolls.restore');
    Route::delete('payrolls/{id}/force-delete', [payrollController::class, 'forceDelete'])->name('payrolls.forceDelete');

    Route::post('/payrolls/import', [PayrollController::class, 'import'])->name('payrolls.import');
    Route::get('/slip-gaji/{id}', [slipController::class, 'generateSlip'])->name('slip.generate');
    Route::get('/slip', [slipController::class, 'index'])->name('slip.index');
    Route::post('/users/import', [userController::class, 'import'])->name('users.import');
    Route::get('/payrolls/{id}/preview', [PayrollController::class, 'preview'])->name('payrolls.preview');
});
