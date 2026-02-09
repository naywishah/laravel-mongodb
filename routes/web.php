<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ScoreController;
use App\Http\Controllers\Api\LoginController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/score', ScoreController::class);  