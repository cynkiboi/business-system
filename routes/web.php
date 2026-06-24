<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Module Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/hr', [App\Http\Controllers\EmployeeController::class, 'index']);
    Route::post('/hr', [App\Http\Controllers\EmployeeController::class, 'store']);
    Route::delete('/hr/{id}', [App\Http\Controllers\EmployeeController::class, 'destroy']);
    Route::get('/payroll', function () {
        return view('modules.payroll');
    });
    Route::get('/accounting', function () {
        return view('modules.accounting');
    });
    Route::get('/clients', function () {
        return view('modules.clients');
    });
});

require __DIR__.'/auth.php';