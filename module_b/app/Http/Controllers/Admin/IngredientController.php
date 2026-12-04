<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIngredientRequest;
use App\Models\Ingredient;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::orderBy('title')->paginate(15);
        return view('admin.ingredients.index', compact('ingredients'));
    }

    public function store(StoreIngredientRequest $request)
    {
        Ingredient::create($request->validated());
        return back()->with('success', 'Ингредиент добавлен');
    }

    public function update(StoreIngredientRequest $request, Ingredient $ingredient)
    {
        $ingredient->update($request->validated());
        return back()->with('success', 'Ингредиент обновлён');
    }

    public function destroy(Ingredient $ingredient)
    {
        // При удалении ингредиент убирается из всех рецептов (cascade через pivot)
        $ingredient->recipes()->detach();
        $ingredient->delete();

        return back()->with('success', 'Ингредиент удалён');
    }
}
