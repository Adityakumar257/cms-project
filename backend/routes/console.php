<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\MediaController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');

Route::apiResource('posts', PostController::class)->middleware('auth:sanctum');
Route::patch('posts/{post}/publish', [PostController::class, 'publish'])->middleware('auth:sanctum');
Route::apiResource('pages', PageController::class)->middleware('auth:sanctum');
Route::post('media/upload', [MediaController::class, 'upload'])->middleware('auth:sanctum');
