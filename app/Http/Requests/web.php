
<?php

use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\PluginController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::post('/calculate', CalculatorController::class)
    ->name('calculate');

Route::get('/plugins', [PluginController::class, 'index'])
    ->name('plugins.index');

Route::patch('/plugins/{plugin}', [PluginController::class, 'update'])
    ->name('plugins.update');

Route::post('/login', [UserController::class, 'login'])
    ->name('login');

Route::post('/logout', [UserController::class, 'logout'])
    ->name('logout');
