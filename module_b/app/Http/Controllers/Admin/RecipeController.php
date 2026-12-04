<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRecipeRequest;
use App\Http\Requests\UpdateRecipeRequest;
use App\Models\Recipe;
use App\Models\RecipeImage;
use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $query = Recipe::with(['category', 'images'])->withTrashed();

        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('time')) {
            match ($request->time) {
                'to15' => $query->where('cooking_time', '<=', 15),
                '60-120' => $query->whereBetween('cooking_time', [60, 120]),
                'over120' => $query->where('cooking_time', '>', 120),
                default => null,
            };
        }
        if ($request->filled('price')) {
            if ($request->price == 0) {
                $query->where('price', 0);
            } else {
                $query->where('price', '>', 0);
            }
        }

        $sort = $request->get('sort', 'newest_desc');
        match ($sort) {
            'newest_asc' => $query->orderBy('created_at', 'asc'),
            'time_asc' => $query->orderBy('cooking_time', 'asc'),
            'time_desc' => $query->orderBy('cooking_time', 'desc'),
            default => $query->orderBy('created_at', 'desc'),
        };

        $recipes = $query->paginate(5)->withQueryString();

        return view('admin.recipes.index', compact('recipes'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $ingredients = Ingredient::orderBy('title')->get();
        return view('admin.recipes.create', compact('categories', 'ingredients'));
    }

    public function store(StoreRecipeRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $recipe = Recipe::create(collect($data)->except(['images', 'ingredients', 'steps'])->toArray());

        // Изображения + миниатюры + водяной знак
        $this->handleImages($recipe, $request->file('images'));

        // Ингредиенты
        if (!empty($data['ingredients'])) {
            $sync = [];
            foreach ($data['ingredients'] as $ing) {
                $sync[$ing['id']] = [
                    'quantity' => $ing['quantity'] ?? null,
                    'unit' => $ing['unit'] ?? null,
                ];
            }
            $recipe->ingredients()->sync($sync);
        }

        // Шаги
        if (!empty($data['steps'])) {
            foreach ($data['steps'] as $i => $step) {
                $recipe->steps()->create([
                    'title' => $step['title'],
                    'description' => $step['description'],
                    'order' => $i + 1,
                ]);
            }
        }

        return redirect()->route('admin.recipes.index')
            ->with('success', 'Рецепт успешно создан');
    }

    public function edit(Recipe $recipe)
    {
        $recipe->load(['images', 'ingredients', 'steps']);
        $categories = Category::orderBy('name')->get();
        $ingredients = Ingredient::orderBy('title')->get();
        return view('admin.recipes.edit', compact('recipe', 'categories', 'ingredients'));
    }

    public function update(UpdateRecipeRequest $request, Recipe $recipe)
    {
        $data = $request->validated();

        $oldTitle = $recipe->title;
        $recipe->update(collect($data)->except(['images', 'ingredients', 'steps', 'default_image_id'])->toArray());

        // Если название изменилось — пересоздаём водяные знаки
        if (isset($data['title']) && $data['title'] !== $oldTitle) {
            $this->refreshWatermarks($recipe);
        }

        if ($request->hasFile('images')) {
            $this->handleImages($recipe, $request->file('images'));
        }

        if (isset($data['default_image_id'])) {
            $recipe->images()->update(['is_default' => false]);
            $recipe->images()->where('id', $data['default_image_id'])->update(['is_default' => true]);
        }

        if (isset($data['ingredients'])) {
            $sync = [];
            foreach ($data['ingredients'] as $ing) {
                $sync[$ing['id']] = [
                    'quantity' => $ing['quantity'] ?? null,
                    'unit' => $ing['unit'] ?? null,
                ];
            }
            $recipe->ingredients()->sync($sync);
        }

        if (isset($data['steps'])) {
            $recipe->steps()->delete();
            foreach ($data['steps'] as $i => $step) {
                $recipe->steps()->create([
                    'title' => $step['title'],
                    'description' => $step['description'],
                    'order' => $i + 1,
                ]);
            }
        }

        return redirect()->route('admin.recipes.index')
            ->with('success', 'Рецепт обновлён');
    }

    public function destroy(Recipe $recipe)
    {
        $recipe->delete(); // soft delete
        return back()->with('success', 'Рецепт перемещён в корзину');
    }

    public function forceDestroy($id)
    {
        $recipe = Recipe::withTrashed()->findOrFail($id);

        // Удаляем файлы
        foreach ($recipe->images as $img) {
            Storage::disk('public')->delete([$img->path, $img->thumbnail]);
        }

        $recipe->forceDelete();

        return back()->with('success', 'Рецепт окончательно удалён');
    }

    public function restore($id)
    {
        $recipe = Recipe::withTrashed()->findOrFail($id);
        $recipe->restore();
        return back()->with('success', 'Рецепт восстановлен');
    }

    /** Обработка изображений: оригинал + миниатюра 350x200 + водяной знак */
    private function handleImages(Recipe $recipe, array $files): void
    {
        $manager = new ImageManager(new Driver());

        foreach ($files as $index => $file) {
            $path = $file->store("recipes/{$recipe->id}", 'public');

            // Миниатюра 350x200 (contain)
            $thumb = $manager->read(Storage::disk('public')->path($path))
                ->contain(350, 200);

            // Водяной знак — название рецепта в правом нижнем углу
            $thumb->text($recipe->title, 340, 190, function ($font) {
                $font->size(14);
                $font->color('ffffff');
                $font->align('right');
                $font->valign('bottom');
            });

            $thumbPath = "recipes/{$recipe->id}/thumb_" . basename($path, '.' . $file->extension()) . '.webp';
            $thumb->toWebp(80)->save(Storage::disk('public')->path($thumbPath));

            RecipeImage::create([
                'recipe_id' => $recipe->id,
                'path' => $path,
                'thumbnail' => $thumbPath,
                'is_default' => $index === 0 && $recipe->images()->count() === 0,
            ]);
        }
    }

    private function refreshWatermarks(Recipe $recipe): void
    {
        $manager = new ImageManager(new Driver());

        foreach ($recipe->images as $img) {
            if (!$img->path || !Storage::disk('public')->exists($img->path)) continue;

            $thumb = $manager->read(Storage::disk('public')->path($img->path))
                ->contain(350, 200);

            $thumb->text($recipe->title, 340, 190, function ($font) {
                $font->size(14);
                $font->color('ffffff');
                $font->align('right');
                $font->valign('bottom');
            });

            $thumb->toWebp(80)->save(Storage::disk('public')->path($img->thumbnail));
        }
    }
}
