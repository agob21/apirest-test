<?php

use App\Http\Controllers\Api\DeceasedController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('deceased/cedula/{cedula}', [DeceasedController::class, 'porCedula']);
