<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\stockController;
use App\Http\Controllers\stockinController;
use App\Http\Controllers\stockoutController;
use Illuminate\Support\Facades\Route;

Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/stocks', [stockController::class, 'index']);
Route::post('/stocks', [stockController::class, 'store']);
Route::put('/stocks/{id}', [stockController::class, 'update']);
Route::delete('/stocks/{id}', [stockController::class, 'destroy']);

Route::post('/stockin', [stockinController::class, 'store']);
Route::post('/stockout', [stockoutController::class, 'store']);
