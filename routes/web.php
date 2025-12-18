<?php

use App\Http\Controllers\Dht22Controller;
use App\Http\Controllers\RFIDController;
use App\Http\Controllers\SmartHomeController;
use App\Models\NilaiMaksimal;
use App\Models\SmartHome;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/update-data/{tmp}/{hmd}', [Dht22Controller::class, 'updateData']);
Route::get('/get-data', [Dht22Controller::class, 'getData']);
Route::post('/update-nilai-maksimal', [Dht22Controller::class, 'updateNilaiMaksimal']);

Route::get('smart-home', [SmartHomeController::class, 'index']);
Route::get('/api-smart-home', function () {
    $smartHomes = SmartHome::all();
    $nm = [
        'nilai' => NilaiMaksimal::first()->nilai_maksimal
    ];

    $query = $smartHomes->prepend($nm);
    return response()->json($query);
});

Route::get('rfid', [RFIDController::class, 'index']);
