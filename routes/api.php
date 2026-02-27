<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CafeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelsController;
use App\Http\Controllers\UserController;

Route::apiResource('hotels', HotelsController::class);
Route::apiResource('cafes', CafeController::class);
Route::post('/login', [AuthController::class, 'login']);



Route::apiResource('users', UserController::class);