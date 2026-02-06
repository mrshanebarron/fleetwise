<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaintenanceRuleController;
use App\Http\Controllers\MeterReadingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceRecordController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Vehicles
Route::resource('vehicles', VehicleController::class);

// Service Records
Route::resource('services', ServiceRecordController::class);

// Meter Readings
Route::post('meter-readings', [MeterReadingController::class, 'store'])->name('meter-readings.store');
Route::delete('meter-readings/{meterReading}', [MeterReadingController::class, 'destroy'])->name('meter-readings.destroy');

// Maintenance Rules
Route::resource('rules', MaintenanceRuleController::class)->parameters(['rules' => 'rule']);

// Reports
Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('reports/export/services', [ReportController::class, 'exportCsv'])->name('reports.export.services');
Route::get('reports/export/vehicles', [ReportController::class, 'exportVehiclesCsv'])->name('reports.export.vehicles');
