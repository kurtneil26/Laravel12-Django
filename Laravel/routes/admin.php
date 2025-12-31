<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\GuestsController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\AmenitiesController;
use App\Http\Controllers\Admin\RoomController;


// Admin routes
Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard.index');
Route::resource('/reservations', ReservationController::class, ['as' => 'admin']);
Route::resource('/guests', GuestsController::class, ['as' => 'admin']);
Route::resource('/payments', PaymentController::class, ['as' => 'admin']);
Route::resource('/amenities', AmenitiesController::class, ['as' => 'admin']);
Route::resource('/rooms', RoomController::class, ['as' => 'admin']);
