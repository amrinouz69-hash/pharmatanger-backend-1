<?php

use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\GardeController;
use Illuminate\Support\Facades\Route;

Route::get('/pharmacies/stats',      [PharmacyController::class, 'stats']);
Route::get('/pharmacies/garde',      [PharmacyController::class, 'garde']);
Route::get('/pharmacies',            [PharmacyController::class, 'index']);
Route::get('/pharmacies/{pharmacy}', [PharmacyController::class, 'show']);

Route::get('/gardes/today',          [GardeController::class, 'today']);
Route::get('/gardes/{date}',         [GardeController::class, 'byDate']);
