<?php

use App\Http\Controllers\BattleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/play', [BattleController::class, 'play']);

Route::get('/history', [BattleController::class, 'history']);

Route::get('/history/{id}', [BattleController::class, 'show']);
