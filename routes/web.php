<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/run-seeder', function () {
    try {
        \Artisan::call('db:seed', ['--force' => true]);
        return 'Seeder ran successfully!<br><pre>' . \Artisan::output() . '</pre>';
    } catch (\Exception $e) {
        return 'Error running seeder: ' . $e->getMessage();
    }
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('approver.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [\App\Http\Controllers\Admin\DashboardController::class, 'chartData'])->name('dashboard.chart-data');
    Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [\App\Http\Controllers\Admin\ReportController::class, 'export'])->name('reports.export');
    Route::get('/activity-logs', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/bookings/check-resources', [\App\Http\Controllers\Admin\BookingController::class, 'checkResources'])->name('bookings.check-resources');
    Route::post('/bookings/{booking}/complete', [\App\Http\Controllers\Admin\BookingController::class, 'complete'])->name('bookings.complete');
    Route::resource('bookings', \App\Http\Controllers\Admin\BookingController::class);
});

// Approver Routes
Route::middleware(['auth', 'role:approver'])->prefix('approver')->name('approver.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Approver\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/approvals', [\App\Http\Controllers\Approver\ApprovalController::class, 'index'])->name('approvals.index');
    Route::get('/approvals/{approval}', [\App\Http\Controllers\Approver\ApprovalController::class, 'show'])->name('approvals.show');
    Route::post('/approvals/{approval}', [\App\Http\Controllers\Approver\ApprovalController::class, 'update'])->name('approvals.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
