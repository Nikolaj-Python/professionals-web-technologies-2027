<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('recipes')->orderBy('name')->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function store(StoreCategoryRequest $request)
    {
        Category::create($request->validated());
        return back()->with('success', 'Категория создана');
    }

    public function update(StoreCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());
        return back()->with('success', 'Категория обновлена');
    }

    public function destroy(Category $category)
    {
        if ($category->recipes()->exists()) {
            return back()->with('error', 'Нельзя удалить категорию, в которой есть рецепты');
        }

        $category->delete();
        return back()->with('success', 'Категория удалена');
    }
}
