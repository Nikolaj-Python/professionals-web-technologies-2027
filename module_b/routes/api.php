<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RecipeController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\PurchaseController;
use App\Http\Controllers\Api\WebhookController;

/*
|--------------------------------------------------------------------------
| API Routes — префикс /recipe-api (и дубль /api для удобства)
|--------------------------------------------------------------------------
*/

$registerApi = function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/auth', [AuthController::class, 'login']);
    Route::post('/webhook', [WebhookController::class, 'handle']);

    Route::middleware(['auth:sanctum', 'api.user'])->group(function () {
        Route::get('/recipes', [RecipeController::class, 'index']);
        Route::get('/recipes/{id}', [RecipeController::class, 'show'])->whereNumber('id');

        Route::post('/favorites', [FavoriteController::class, 'store']);
        Route::get('/favorites', [FavoriteController::class, 'index']);
        Route::delete('/favorites/{recipeId}', [FavoriteController::class, 'destroy'])->whereNumber('recipeId');

        Route::post('/purchase', [PurchaseController::class, 'store']);
        Route::get('/purchases', [PurchaseController::class, 'index']);
        Route::get('/purchase/{id}', [PurchaseController::class, 'show'])->whereNumber('id');
        Route::get('/purchase/{id}/progress', [PurchaseController::class, 'progress'])->whereNumber('id');
        Route::post('/steps/{stepId}/complete', [PurchaseController::class, 'completeStep'])->whereNumber('stepId');
    });
};

Route::prefix('recipe-api')->group($registerApi);
Route::prefix('api')->group($registerApi);
