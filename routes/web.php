<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CitizenController;

// 1. Citizen Mobile Portal Routes
Route::get('/', [CitizenController::class, 'index'])->name('citizen.home');
Route::post('/complaints', [CitizenController::class, 'storeComplaint'])->name('citizen.complaints.store');

// 2. Municipal Admin Dashboard Routes
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::post('/admin/schedules', [AdminController::class, 'storeSchedule'])->name('admin.schedules.store');
Route::patch('/admin/complaints/{id}/resolve', [AdminController::class, 'resolveComplaint'])->name('admin.complaints.resolve');