<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/season', [GameController::class, 'season']);
Route::get('/seasons', [GameController::class, 'seasons']);
Route::get('/leaderboard', [GameController::class, 'leaderboard']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/scores', [GameController::class, 'storeScore']);
