<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\MediaController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// YE LINE ADD KARO - /api/user route
Route::get('/user', [AuthController::class, 'me'])->middleware('auth:sanctum');

// Rest routes
Route::apiResource('posts', PostController::class)->middleware('auth:sanctum');
Route::patch('posts/{post}/publish', [PostController::class, 'publish'])->middleware('auth:sanctum');
Route::apiResource('pages', PageController::class)->middleware('auth:sanctum');
Route::post('media/upload', [MediaController::class, 'upload'])->middleware('auth:sanctum');
// Page Routes
Route::apiResource('pages', \App\Http\Controllers\Api\PageController::class);

// Additional page routes
Route::get('pages/menu/list', [\App\Http\Controllers\Api\PageController::class, 'menuPages']);
Route::get('pages/public/list', [\App\Http\Controllers\Api\PageController::class, 'publicPages']);
Route::patch('pages/{page}/toggle-publish', [\App\Http\Controllers\Api\PageController::class, 'togglePublish']);
Route::patch('pages/{page}/toggle-menu', [\App\Http\Controllers\Api\PageController::class, 'toggleMenuVisibility']);
// Page Routes
Route::apiResource('pages', \App\Http\Controllers\Api\PageController::class);

// Additional page routes
Route::get('pages/menu/list', [\App\Http\Controllers\Api\PageController::class, 'menuPages']);
Route::get('pages/public/list', [\App\Http\Controllers\Api\PageController::class, 'publicPages']);
Route::patch('pages/{page}/toggle-publish', [\App\Http\Controllers\Api\PageController::class, 'togglePublish']);
Route::patch('pages/{page}/toggle-menu', [\App\Http\Controllers\Api\PageController::class, 'toggleMenuVisibility']);
Route::patch('pages/{page}/menu-order', [\App\Http\Controllers\Api\PageController::class, 'updateMenuOrder']);

Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');

// Fallback routes for about and contact
Route::get('/about', [PageController::class, 'about'])->name('page.about');
Route::get('/contact', [PageController::class, 'contact'])->name('page.contact');
