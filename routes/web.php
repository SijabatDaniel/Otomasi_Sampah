<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [SensorController::class, 'index']);
Route::get('/store', [SensorController::class, 'store']);
Route::get('/sensor-data', [SensorController::class, 'chartData']);