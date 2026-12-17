<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PrintController;
use App\Livewire\AppointmentManager;
use App\Livewire\BillingManager;
use App\Livewire\ConsultationManager;
use App\Livewire\DashboardOverview;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::get('/logout', fn () => redirect()->route('dashboard'));
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardOverview::class)->name('dashboard');
    Route::get('/appointments', AppointmentManager::class)->name('appointments');
    Route::get('/consultations', ConsultationManager::class)->name('consultations');
    Route::get('/billing', BillingManager::class)->name('billing');

    Route::get('/prescriptions/{prescription}/print', [PrintController::class, 'prescription'])
        ->name('prescriptions.print');
    Route::get('/bills/{bill}/print', [PrintController::class, 'receipt'])
        ->name('bills.print');
});
