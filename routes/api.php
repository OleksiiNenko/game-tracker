<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('game-matches', \App\Http\Controllers\Api\GameMatchController::class);
Route::apiResource('players', \App\Http\Controllers\Api\PlayerController::class);
