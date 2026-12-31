<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminRewardController;
use App\Http\Controllers\CustomerEntryController;
use App\Http\Controllers\LuckyDrawController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CustomerEntryController::class, 'showForm'])->name('home');
Route::post('/enter', [CustomerEntryController::class, 'enter'])->name('customer.enter');
Route::post('/logout', [CustomerEntryController::class, 'logout'])->name('customer.logout');

Route::get('/li-xi', [LuckyDrawController::class, 'show'])->name('lucky-draw.show');
Route::post('/li-xi/open', [LuckyDrawController::class, 'open'])->name('lucky-draw.open');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/access', [AdminAuthController::class, 'showAccessForm'])->name('access');
    Route::post('/access', [AdminAuthController::class, 'verify'])->name('verify');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin.phone')->group(function (): void {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/rewards', [AdminRewardController::class, 'index'])->name('rewards.index');
        Route::post('/rewards', [AdminRewardController::class, 'store'])->name('rewards.store');
        Route::put('/rewards/{reward}', [AdminRewardController::class, 'update'])->name('rewards.update');
        Route::patch('/rewards/{reward}/toggle', [AdminRewardController::class, 'toggle'])->name('rewards.toggle');
        Route::delete('/rewards/{reward}', [AdminRewardController::class, 'destroy'])->name('rewards.destroy');

        Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
        Route::patch('/customers/{customer}/toggle-claim', [AdminCustomerController::class, 'toggleClaim'])->name('customers.toggle-claim');
        Route::get('/customers/export', [AdminCustomerController::class, 'export'])->name('customers.export');
    });
});
