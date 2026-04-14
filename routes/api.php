<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CafeController;
use App\Http\Controllers\CafesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelsController;
use App\Http\Controllers\PlacesController;
use App\Http\Controllers\RestaurantsController;
use App\Http\Controllers\TripsController;
use App\Http\Controllers\UserController;

use Illuminate\Http\Request;

use App\Models\Hotel;
use App\Models\Cafe;
use App\Models\Restaurant;
use App\Models\Trip;
use App\Models\Place;
Route::apiResource('users', UserController::class);
Route::apiResource('hotels', HotelsController::class);
Route::apiResource('cafes', CafesController::class);
Route::apiResource('restaurants', RestaurantsController::class);
Route::apiResource('trips', TripsController::class);
Route::apiResource('places', PlacesController::class);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->get('/my-items', function (Request $request) {

    $userId = $request->user()->id;

    $hotels = Hotel::where('user_id', $userId)->get()->map(function ($item) {
        $item->type = 'hotels';
        return $item;
    });

    $cafes = Cafe::where('user_id', $userId)->get()->map(function ($item) {
        $item->type = 'cafes';
        return $item;
    });

    $restaurants = Restaurant::where('user_id', $userId)->get()->map(function ($item) {
        $item->type = 'restaurants';
        return $item;
    });

    $trips = Trip::where('user_id', $userId)->get()->map(function ($item) {
        $item->type = 'trips';
        return $item;
    });

    $places = Place::where('user_id', $userId)->get()->map(function ($item) {
        $item->type = 'places';
        return $item;
    });

    return collect()
        ->merge($hotels)
        ->merge($cafes)
        ->merge($restaurants)
        ->merge($trips)
        ->merge($places)
        ->values();
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});