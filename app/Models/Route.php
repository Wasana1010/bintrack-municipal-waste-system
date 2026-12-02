<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CitizenController;

// Admin Login & Logout
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Admin Dashboard
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Admin - Schedules
Route::post('/admin/schedules', [AdminController::class, 'storeSchedule'])->name('admin.schedules.store');
Route::patch('/admin/schedules/{id}', [AdminController::class, 'updateSchedule'])->name('admin.schedules.update');
Route::delete('/admin/schedules/{id}', [AdminController::class, 'deleteSchedule'])->name('admin.schedules.delete');

// Admin - Assign Vehicle to Area
Route::post('/admin/assign-vehicle', [AdminController::class, 'assignVehicleToArea'])->name('admin.vehicles.assign');

// Admin - Complaints
Route::patch('/admin/complaints/{id}', [AdminController::class, 'updateComplaint'])->name('admin.complaints.update');

// Admin - Vehicles, Areas, Categories, Councils
Route::post('/admin/vehicles', [AdminController::class, 'storeVehicle'])->name('admin.vehicles.store');
Route::post('/admin/areas', [AdminController::class, 'storeArea'])->name('admin.areas.store');
Route::post('/admin/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
Route::post('/admin/councils', [AdminController::class, 'storeCouncil'])->name('admin.councils.store');

// Admin - Account Management
Route::post('/admin/account/update', [AdminController::class, 'updateAccount'])->name('admin.account.update');
Route::post('/admin/admins', [AdminController::class, 'storeAdmin'])->name('admin.admins.store');

// Admin - Vehicle Tracking
Route::post('/admin/tracking', [AdminController::class, 'storeTracking'])->name('admin.tracking.store');
Route::get('/admin/tracking/{vid}', [AdminController::class, 'getTracking'])->name('admin.tracking.get');

// Citizen Portal
Route::get('/', [CitizenController::class, 'index'])->name('citizen.home');
Route::post('/citizen/register', [CitizenController::class, 'register'])->name('citizen.register');
Route::post('/citizen/login', [CitizenController::class, 'login'])->name('citizen.login');
Route::post('/citizen/logout', [CitizenController::class, 'logout'])->name('citizen.logout');
Route::post('/citizen/complaints', [CitizenController::class, 'storeComplaint'])->name('citizen.complaints.store');
Route::post('/citizen/account/update', [CitizenController::class, 'updateAccount'])->name('citizen.account.update');