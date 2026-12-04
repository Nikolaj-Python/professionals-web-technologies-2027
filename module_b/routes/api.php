<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RecipeController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\PurchaseController;
use App\Http\Controllers\Api\WebhookController;

/*
|--------------------------------------------------------------------------
| API Routes (prefix: /recipe-api или /api)
|--------------------------------------------------------------------------
*/

// Публичные
Route::post('/register', [AuthController::class, 'register']);
Route::post('/auth', [AuthController::class, 'login']);
Route::post('/webhook', [WebhookController::class, 'handle']);

// Только авторизованный user
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/recipes', [RecipeController::class, 'index']);
    Route::get('/recipes/{id}', [RecipeController::class, 'show']);

    Route::post('/favorites', [FavoriteController::class, 'store']);
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::delete('/favorites/{recipeId}', [FavoriteController::class, 'destroy']);

    Route::post('/purchase', [PurchaseController::class, 'store']);
    Route::get('/purchases', [PurchaseController::class, 'index']);
    Route::get('/purchase/{id}', [PurchaseController::class, 'show']);
    Route::get('/purchase/{id}/progress', [PurchaseController::class, 'progress']);
    Route::post('/steps/{stepId}/complete', [PurchaseController::class, 'completeStep']);
});
