<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('properties', PropertyController::class);
Route::resource('units', UnitController::class);
Route::resource('tenants', TenantController::class);
Route::resource('payments', PaymentController::class);
