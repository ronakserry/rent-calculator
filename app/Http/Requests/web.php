<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/calculate', CalculatorController::class)
    ->name('calculate');