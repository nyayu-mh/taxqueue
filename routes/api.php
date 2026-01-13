<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\QueueController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route untuk mengambil status antrian
Route::get('/current-status', [QueueController::class, 'currentQueue']);

Route::get('/check-status/{nomor_antrian}', [QueueController::class, 'checkStatus']);

Route::get('/all-status', [QueueController::class, 'getAllCurrentStatus']);

// Ganti baris di api.php menjadi:
Route::post('/batalkan-antrian/{nomor_antrian}', [QueueController::class, 'batalkanAntrian']);

Route::post('/chat-ai', [App\Http\Controllers\Api\QueueController::class, 'chatAI']);
