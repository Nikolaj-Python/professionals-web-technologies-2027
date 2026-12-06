<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    /**
     * GET /recipe-api/recipes
     */
    public function index(Request $request)
    {
        $query = Recipe::with(['category', 'images'])
            ->whereNull('deleted_at');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }
        if ($request->filled('time_min')) {
            $query->where('cooking_time', '>=', (int) $request->time_min);
        }
        if ($request->filled('time_max')) {
            $query->where('cooking_time', '<=', (int) $request->time_max);
        }
        if ($request->filled('price_min')) {
            $query->where('price', '>=', (float) $request->price_min);
        }
        if ($request->filled('price_max')) {
            $priceMax = (float) $request->price_max;
            if ($priceMax > 0) {
                $query->where('price', '<=', $priceMax);
            }
        }

        $sort = $request->get('sort', 'newest_desc');
        match ($sort) {
            'newest_asc' => $query->orderBy('created_at', 'asc'),
            'time_asc' => $query->orderBy('cooking_time', 'asc'),
            'time_desc' => $query->orderBy('cooking_time', 'desc'),
            default => $query->orderBy('created_at', 'desc'),
        };

        $perPage = min(max((int) $request->get('per_page', 5), 1), 50);
        $recipes = $query->paginate($perPage);

        $recipes->getCollection()->transform(function (Recipe $recipe) {
            $default = $recipe->defaultImage();
            return [
                'id' => $recipe->id,
                'title' => $recipe->title,
                'description' => $recipe->description,
                'cooking_time' => $recipe->cooking_time,
                'difficulty' => $recipe->difficulty,
                'price' => (float) $recipe->price,
                'category' => $recipe->category
                    ? ['id' => $recipe->category->id, 'name' => $recipe->category->name]
                    : null,
                'default_image' => $default?->thumbnail ?? $default?->path,
                'formatted_time' => $recipe->formatted_time,
                'created_at' => $recipe->created_at?->toISOString(),
            ];
        });

        return response()->json($recipes);
    }

    /**
     * GET /recipe-api/recipes/{id}
     */
    public function show(int $id)
    {
        $recipe = Recipe::with(['category', 'images', 'ingredients', 'steps'])
            ->whereNull('deleted_at')
            ->find($id);

        if (!$recipe) {
            return response()->json(['message' => 'Recipe not found'], 404);
        }

        return response()->json([
            'id' => $recipe->id,
            'title' => $recipe->title,
            'description' => $recipe->description,
            'cooking_time' => $recipe->cooking_time,
            'difficulty' => $recipe->difficulty,
            'price' => (float) $recipe->price,
            'category' => $recipe->category
                ? ['id' => $recipe->category->id, 'name' => $recipe->category->name]
                : null,
            'images' => $recipe->images->map(fn ($img) => [
                'id' => $img->id,
                'path' => $img->path,
                'thumbnail' => $img->thumbnail,
                'is_default' => (bool) $img->is_default,
            ]),
            'ingredients' => $recipe->ingredients->map(fn ($ing) => [
                'id' => $ing->id,
                'title' => $ing->title,
                'unit' => $ing->unit,
                'quantity' => $ing->pivot->quantity ?? null,
            ]),
            'steps' => $recipe->steps->map(fn ($s) => [
                'id' => $s->id,
                'title' => $s->title,
                'description' => $s->description,
                'order' => $s->order,
            ]),
            'formatted_time' => $recipe->formatted_time,
            'created_at' => $recipe->created_at?->toISOString(),
        ]);
    }
}
