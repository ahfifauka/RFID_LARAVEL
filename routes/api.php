<?php

use App\Http\Controllers\RFIDController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/rfid', [RFIDController::class, 'cek']);
Route::post('/rfid', [RFIDController::class, 'checkUser']);
Route::get('/latest-user', [RFIDController::class, 'getLatestUser']);
