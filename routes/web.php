<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CitizenController;

// ─── ADMIN ROUTES ────────────────────────────────────────────────────────────

Route::get('/admin/login',  [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout',[AdminController::class, 'logout'])->name('admin.logout');

Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Complaints
Route::patch('/admin/complaints/{id}', [AdminController::class, 'updateComplaint'])->name('admin.complaints.update');

// Vehicles
Route::post('/admin/vehicles',        [AdminController::class, 'storeVehicle'])->name('admin.vehicles.store');
Route::patch('/admin/vehicles/{id}',  [AdminController::class, 'updateVehicle'])->name('admin.vehicles.update');
Route::delete('/admin/vehicles/{id}', [AdminController::class, 'deleteVehicle'])->name('admin.vehicles.delete');

// Schedules
Route::post('/admin/schedules',        [AdminController::class, 'storeSchedule'])->name('admin.schedules.store');
Route::patch('/admin/schedules/{id}',  [AdminController::class, 'updateSchedule'])->name('admin.schedules.update');
Route::delete('/admin/schedules/{id}', [AdminController::class, 'deleteSchedule'])->name('admin.schedules.delete');

// Areas
Route::post('/admin/areas',        [AdminController::class, 'storeArea'])->name('admin.areas.store');
Route::patch('/admin/areas/{id}',  [AdminController::class, 'updateArea'])->name('admin.areas.update');
Route::delete('/admin/areas/{id}', [AdminController::class, 'deleteArea'])->name('admin.areas.delete');

// Categories
Route::post('/admin/categories',        [AdminController::class, 'storeCategory'])->name('admin.categories.store');
Route::patch('/admin/categories/{id}',  [AdminController::class, 'updateCategory'])->name('admin.categories.update');
Route::delete('/admin/categories/{id}', [AdminController::class, 'deleteCategory'])->name('admin.categories.delete');

// Councils
Route::post('/admin/councils',       [AdminController::class, 'storeCouncil'])->name('admin.councils.store');
Route::patch('/admin/councils/{id}', [AdminController::class, 'updateCouncil'])->name('admin.councils.update');

// Account & Admins
Route::post('/admin/account/update', [AdminController::class, 'updateAccount'])->name('admin.account.update');
Route::post('/admin/admins',         [AdminController::class, 'storeAdmin'])->name('admin.admins.store');

// Truck & Boundary (GIS)
Route::post('/admin/truck-location',   [AdminController::class, 'saveTruckLocation'])->name('admin.truck.save');
Route::get('/truck-location',          [AdminController::class, 'getTruckLocation'])->name('truck.location');
Route::post('/admin/council-boundary', [AdminController::class, 'saveBoundary'])->name('admin.boundary.save');
Route::get('/admin/boundary',          [AdminController::class, 'getBoundary'])->name('admin.boundary.get');

// ─── CITIZEN ROUTES ──────────────────────────────────────────────────────────

Route::get('/',                        [CitizenController::class, 'index'])->name('citizen.home');
Route::post('/citizen/register',       [CitizenController::class, 'register'])->name('citizen.register');
Route::post('/citizen/login',          [CitizenController::class, 'login'])->name('citizen.login');
Route::post('/citizen/logout',         [CitizenController::class, 'logout'])->name('citizen.logout');
Route::post('/citizen/complaints',     [CitizenController::class, 'storeComplaint'])->name('citizen.complaints.store');
Route::post('/citizen/account/update', [CitizenController::class, 'updateAccount'])->name('citizen.account.update');
Route::post('/admin/vehicle-routes',        [AdminController::class, 'storeVehicleRoute'])->name('admin.vehicle_routes.store');
Route::delete('/admin/vehicle-routes/{id}', [AdminController::class, 'deleteVehicleRoute'])->name('admin.vehicle_routes.delete');