<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/season', [GameController::class, 'season']);
Route::get('/seasons', [GameController::class, 'seasons']);
Route::post('/players', [GameController::class, 'storePlayer']);
Route::get('/leaderboard', [GameController::class, 'leaderboard']);
Route::post('/scores', [GameController::class, 'storeScore']);
