<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\TmdbProxyController;
use Illuminate\Support\Facades\Route;

// Rotas públicas - Autenticação
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);

// Proxy TMDB (sem CORS no browser; em produção usa isto)
Route::get('/tmdb/{path}', [TmdbProxyController::class, 'proxy'])->where('path', '.*');

// Rotas públicas - Filmes
Route::get('/movies', [MovieController::class, 'index']);
Route::get('/movies/{id}', [MovieController::class, 'show']);
Route::get('/genres', [MovieController::class, 'genres']);
Route::get('/recommendations/trending', [RecommendationController::class, 'getTrending']);

// Rotas protegidas - Requer autenticação
Route::middleware('auth:sanctum')->group(function () {
    // Autenticação
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Filmes (Admin)
    Route::post('/movies', [MovieController::class, 'store']);
    Route::put('/movies/{id}', [MovieController::class, 'update']);
    Route::delete('/movies/{id}', [MovieController::class, 'destroy']);

    // Favoritos
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites', [FavoriteController::class, 'store']);
    Route::delete('/favorites/{movieId}', [FavoriteController::class, 'destroy']);
    Route::get('/favorites/check/{movieId}', [FavoriteController::class, 'isFavorite']);

    // Recomendações
    Route::get('/recommendations', [RecommendationController::class, 'getRecommendations']);
    Route::get('/recommendations/genre/{genreId}', [RecommendationController::class, 'getByGenre']);
    Route::get('/recommendations/similar/{movieId}', [RecommendationController::class, 'getSimilar']);
});