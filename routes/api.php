<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VignetteController;
use App\Models\Vehicle;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('vignettes', VignetteController::class);

Route::get('vehicles', fn() => Vehicle::orderBy('id')->get());