<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Recipe;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * POST /favorites
     */
    public function store(Request $request)
    {
        $request->validate([
            'recipe_id' => ['required', 'integer', 'exists:recipes,id'],
        ]);

        $user = $request->user();
        $recipeId = $request->recipe_id;

        $recipe = Recipe::whereNull('deleted_at')->find($recipeId);

        if (!$recipe) {
            return response()->json(['message' => 'Recipe not found'], 404);
        }

        $exists = Favorite::where('user_id', $user->id)
            ->where('recipe_id', $recipeId)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Recipe already in favorites'], 409);
        }

        Favorite::create([
            'user_id' => $user->id,
            'recipe_id' => $recipeId,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Recipe added to favorites',
        ], 201);
    }

    /**
     * GET /favorites
     */
    public function index(Request $request)
    {
        $favorites = Favorite::with(['recipe.images', 'recipe.category'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(function ($fav) {
                $recipe = $fav->recipe;
                if (!$recipe) return null;

                $default = $recipe->defaultImage();

                return [
                    'id' => $recipe->id,
                    'title' => $recipe->title,
                    'description' => $recipe->description,
                    'cooking_time' => $recipe->cooking_time,
                    'difficulty' => $recipe->difficulty,
                    'price' => $recipe->price,
                    'default_image' => $default?->thumbnail ?? $default?->path,
                    'formatted_time' => $recipe->formatted_time,
                    'favorited_at' => $fav->created_at,
                ];
            })
            ->filter()
            ->values();

        return response()->json($favorites);
    }

    /**
     * DELETE /favorites/{recipeId}
     */
    public function destroy(Request $request, int $recipeId)
    {
        $deleted = Favorite::where('user_id', $request->user()->id)
            ->where('recipe_id', $recipeId)
            ->delete();

        if (!$deleted) {
            return response()->json(['message' => 'Favorite not found'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Recipe removed from favorites',
        ]);
    }
}
