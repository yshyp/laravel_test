<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Test routes for request logging demonstration
Route::get('/test', function () {
    return response()->json(['message' => 'Test endpoint for request logging']);
});

Route::post('/test', function () {
    return response()->json(['message' => 'POST test endpoint', 'data' => request()->all()]);
});

Route::get('/slow', function () {
    sleep(2); // Simulate slow response
    return response()->json(['message' => 'Slow endpoint']);
});

Route::get('/error', function () {
    abort(500, 'Test error response');
});

// Request Logging UI Routes
Route::prefix('admin/request-logging')->name('request-logging.')->group(function () {
    Route::get('/', [App\Http\Controllers\RequestLoggingUIController::class, 'index'])->name('config');
    Route::post('/update', [App\Http\Controllers\RequestLoggingUIController::class, 'update'])->name('update');
    Route::get('/toggle', [App\Http\Controllers\RequestLoggingUIController::class, 'toggle'])->name('toggle');
    Route::get('/clear', [App\Http\Controllers\RequestLoggingUIController::class, 'clearLogs'])->name('clear');
    Route::get('/cleanup', [App\Http\Controllers\RequestLoggingUIController::class, 'cleanup'])->name('cleanup');
});
