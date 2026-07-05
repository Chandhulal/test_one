<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusinessController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/add-business', [BusinessController::class, 'store']);
    Route::get('/get-business', [BusinessController::class, 'getBusiness']);
    Route::put('/update-business', [BusinessController::class, 'updateBusiness']);
    Route::delete('/delete-business', [BusinessController::class, 'deleteBusiness']);
});
// Route::post('/add-business', [BusinessController::class, 'store']);
// Route::get('/get-business', [BusinessController::class, 'getBusiness']);
// Route::put('/update-business', [BusinessController::class, 'updateBusiness']);
// Route::delete('/delete-business', [BusinessController::class, 'deleteBusiness']);
