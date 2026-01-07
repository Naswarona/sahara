<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\LogisticController;

Route::get('/', [DashboardController::class, 'index']);
Route::resource('donations', DonationController::class);
Route::resource('logistics', LogisticController::class);
