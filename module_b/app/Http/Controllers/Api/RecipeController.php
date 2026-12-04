<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    /**
     * GET /recipes
     * Query: page, per_page, category_id, difficulty, time_min, time_max, price_min, price_max, sort
     */
    public function index(Request $request)
    {
        $query = Recipe::with(['category', 'images'])
            ->whereNull('deleted_at'); // мягко удалённые не показываем

        // Фильтры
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
            // 0 = без ограничений по заданию
            if ($priceMax > 0) {
                $query->where('price', '<=', $priceMax);
            }
        }

        // Сортировка
        $sort = $request->get('sort', 'newest_desc');

        match ($sort) {
            'newest_asc'  => $query->orderBy('created_at', 'asc'),
            'time_asc'    => $query->orderBy('cooking_time', 'asc'),
            'time_desc'   => $query->orderBy('cooking_time', 'desc'),
            default       => $query->orderBy('created_at', 'desc'), // newest_desc
        };

        $perPage = min((int) $request->get('per_page', 5), 50);

        $recipes = $query->paginate($perPage);

        // Добавляем formatted_time и default_image
        $recipes->getCollection()->transform(function ($recipe) {
            $recipe->formatted_time = $recipe->formatted_time;
            $default = $recipe->defaultImage();
            $recipe->default_image = $default?->thumbnail ?? $default?->path;
            return $recipe;
        });

        return response()->json($recipes);
    }

    /**
     * GET /recipes/{id}
     */
    public function show(int $id)
    {
        $recipe = Recipe::with(['category', 'images', 'ingredients', 'steps'])
            ->whereNull('deleted_at')
            ->find($id);

        if (!$recipe) {
            return response()->json(['message' => 'Recipe not found'], 404);
        }

        $recipe->formatted_time = $recipe->formatted_time;

        return response()->json($recipe);
    }
}
