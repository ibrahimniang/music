<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CodeController;
use App\Http\Controllers\Api\SongController;
Route::post('/verify-code', [CodeController::class, 'verify']);
Route::get('/songs', [SongController::class, 'index']);
Route::post('/codes', [CodeController::class, 'store']);
