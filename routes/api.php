<?php

use App\Http\Controllers\Api\DeceasedController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::get('deceased/cedula/{cedula}', [DeceasedController::class, 'porCedula']);

Route::apiResource('deceased', DeceasedController::class);