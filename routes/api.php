<?php

use App\Http\Controllers\Api\PublicController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public API
Route::get('/news', [PublicController::class, 'news'])->name('api.news');
Route::get('/news/{slug}', [PublicController::class, 'newsShow'])->name('api.news.show');
Route::get('/members', [PublicController::class, 'members'])->name('api.members');
Route::get('/gallery', [PublicController::class, 'gallery'])->name('api.gallery');
Route::get('/categories', [PublicController::class, 'categories'])->name('api.categories');

// Protected API (requires token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
