<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\LogManagementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SecurityFindingController;
use App\Http\Controllers\SecurityMonitoringController;
use App\Models\Application;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalApplications = Application::count();

    $activeApplications = Application::where('status', 'active')->count();

    $inactiveApplications = Application::where('status', 'inactive')->count();

    $recentApplications = Application::latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalApplications',
        'activeApplications',
        'inactiveApplications',
        'recentApplications'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Application Inventory
    Route::resource('applications', ApplicationController::class);

    // Security Monitoring
    Route::get('/security-monitoring', [SecurityMonitoringController::class, 'index'])
        ->name('security.monitoring');

    Route::post('/security-monitoring/scan', [SecurityMonitoringController::class, 'runScan'])
        ->name('security.monitoring.scan');

    // Security Findings (Temuan Keamanan)
    Route::get('/security-findings', [SecurityFindingController::class, 'index'])
        ->name('findings.index');

    Route::patch('/security-findings/{securityEvent}/action', [SecurityFindingController::class, 'updateAction'])
        ->name('findings.update-action');

    Route::delete('/security-findings/{securityEvent}', [SecurityFindingController::class, 'destroy'])
        ->name('findings.destroy');

    // Log Management
    Route::get('/log-management', [LogManagementController::class, 'index'])
        ->name('logs.index');

    Route::delete('/log-management/{securityEvent}', [LogManagementController::class, 'destroy'])
        ->name('logs.destroy');

    Route::delete('/log-management', [LogManagementController::class, 'clear'])
        ->name('logs.clear');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';