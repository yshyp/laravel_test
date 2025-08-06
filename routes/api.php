<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Request Logs API Routes
Route::prefix('logs')->group(function () {
    Route::get('/', [App\Http\Controllers\RequestLogController::class, 'index']);
    Route::get('/stats', [App\Http\Controllers\RequestLogController::class, 'stats']);
    Route::get('/{requestLog}', [App\Http\Controllers\RequestLogController::class, 'show']);
    Route::delete('/clear', [App\Http\Controllers\RequestLogController::class, 'clear']);
});
