<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Recipe;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $ids = Favorite::where('user_id', $request->user()->id)->pluck('recipe_id');
        $recipes = Recipe::with(['category', 'images'])
            ->whereIn('id', $ids)
            ->whereNull('deleted_at')
            ->get()
            ->map(function (Recipe $recipe) {
                $default = $recipe->defaultImage();
                return [
                    'id' => $recipe->id,
                    'title' => $recipe->title,
                    'description' => $recipe->description,
                    'cooking_time' => $recipe->cooking_time,
                    'difficulty' => $recipe->difficulty,
                    'price' => (float) $recipe->price,
                    'formatted_time' => $recipe->formatted_time,
                    'default_image' => $default?->thumbnail ?? $default?->path,
                ];
            });

        return response()->json($recipes);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'recipe_id' => ['required', 'integer', 'exists:recipes,id'],
        ]);

        $recipe = Recipe::whereNull('deleted_at')->find($data['recipe_id']);
        if (!$recipe) {
            return response()->json(['message' => 'Recipe not found'], 404);
        }

        Favorite::firstOrCreate([
            'user_id' => $request->user()->id,
            'recipe_id' => $recipe->id,
        ]);

        return response()->json(['success' => true], 201);
    }

    public function destroy(Request $request, int $recipeId)
    {
        Favorite::where('user_id', $request->user()->id)
            ->where('recipe_id', $recipeId)
            ->delete();

        return response()->json(['success' => true]);
    }
}
