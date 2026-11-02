<?php

use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PluginController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::post('/calculate', CalculatorController::class)
    ->name('calculate');

Route::patch('/plugins/{plugin}/status', [PluginController::class, 'toggle'])
    ->name('plugins.status');

Route::post('/login', [UserController::class, 'login'])
    ->name('login');

Route::post('/logout', [UserController::class, 'logout'])
    ->name('logout');