<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;

Route::post('/rent/calculate', CalculatorController::class)
    ->name('rent.calculate');

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
