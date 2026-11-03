<?php

use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PluginController;
use App\Http\Controllers\PluginBuilderController;
use App\Http\Controllers\LocationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::post('/calculate', CalculatorController::class)
    ->name('calculate');

Route::post('/plugins', [PluginBuilderController::class, 'store'])
    ->name('plugins.store');

Route::patch('/plugins/{plugin}/status', [PluginController::class, 'toggle'])
    ->name('plugins.status');

Route::get('/plugins/location/settings', [LocationController::class, 'show'])
    ->name('plugins.location.settings');

Route::put('/plugins/location/settings', [LocationController::class, 'update'])
    ->name('plugins.location.settings.update');

Route::post('/login', [UserController::class, 'login'])
    ->name('login');

Route::post('/logout', [UserController::class, 'logout'])
    ->name('logout');

Route::post('/plugins/{plugin}/execute', [PluginController::class, 'execute'])
    ->name('plugins.execute');