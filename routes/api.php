<?php

use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\UrlController;
use App\Http\Controllers\Api\TrainingController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (Hanya untuk Consumption/Frontend)
|--------------------------------------------------------------------------
*/

// Public List Artikel (JSON)
Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/articles/koperasi', [ArticleController::class, 'indexKoperasi']);

Route::get('/articles/all-slugs', [ArticleController::class, 'allSlugs']);

// Public Detail Artikel by Slug (JSON)
Route::get('/articles/{slug}', [ArticleController::class, 'showPublic']);
Route::get('/shorturl/{code}', [UrlController::class, 'show']);
Route::get('/trainings', [TrainingController::class, 'index']);
Route::get('/trainings/{path}', [TrainingController::class, 'show']);