<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\Step;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Администратор
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@champ2026.lan',
            'password' => Hash::make('champ2026'),
            'role' => 'admin',
        ]);

        // Обычный пользователь
        $user = User::create([
            'name' => 'Test User',
            'email' => 'user@champ2026.lan',
            'password' => Hash::make('Champ2026'),
            'role' => 'user',
        ]);

        // Категории
        $categories = [
            'Первые блюда',
            'Вторые блюда',
            'Салаты',
            'Десерты',
            'Выпечка',
        ];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }

        // Ингредиенты
        $ingredients = [
            ['title' => 'Свекла', 'unit' => 'шт'],
            ['title' => 'Картофель', 'unit' => 'шт'],
            ['title' => 'Морковь', 'unit' => 'шт'],
            ['title' => 'Лук', 'unit' => 'шт'],
            ['title' => 'Капуста', 'unit' => 'кг'],
            ['title' => 'Говядина', 'unit' => 'кг'],
            ['title' => 'Рис', 'unit' => 'кг'],
            ['title' => 'Курица', 'unit' => 'кг'],
            ['title' => 'Сметана', 'unit' => 'л'],
            ['title' => 'Мука', 'unit' => 'кг'],
            ['title' => 'Сахар', 'unit' => 'кг'],
            ['title' => 'Яйцо', 'unit' => 'шт'],
        ];

        foreach ($ingredients as $ing) {
            Ingredient::create($ing);
        }

        // Пример рецепта
        $borscht = Recipe::create([
            'title' => 'Борщ',
            'description' => 'Классический украинский борщ с говядиной, свеклой и сметаной. Насыщенный вкус и аромат.',
            'cooking_time' => 120,
            'difficulty' => 'средне',
            'price' => 0,
            'category_id' => 1,
            'user_id' => $admin->id,
        ]);

        $borscht->ingredients()->attach([
            1 => ['quantity' => '2', 'unit' => 'шт'],
            2 => ['quantity' => '3', 'unit' => 'шт'],
            3 => ['quantity' => '1', 'unit' => 'шт'],
            4 => ['quantity' => '1', 'unit' => 'шт'],
            6 => ['quantity' => '0.5', 'unit' => 'кг'],
        ]);

        $steps = [
            ['title' => 'Подготовка', 'description' => 'Промыть мясо, очистить овощи.', 'order' => 1],
            ['title' => 'Бульон', 'description' => 'Сварить бульон из говядины 1–1.5 часа.', 'order' => 2],
            ['title' => 'Овощи', 'description' => 'Натереть свеклу, нарезать картофель и капусту.', 'order' => 3],
            ['title' => 'Варка', 'description' => 'Добавить овощи в бульон и варить 30 минут.', 'order' => 4],
            ['title' => 'Подача', 'description' => 'Подавать со сметаной и зеленью.', 'order' => 5],
        ];

        foreach ($steps as $step) {
            $borscht->steps()->create($step);
        }

        // Ещё один рецепт
        $plov = Recipe::create([
            'title' => 'Плов',
            'description' => 'Ароматный узбекский плов с говядиной, морковью и рисом. Готовится в казане.',
            'cooking_time' => 90,
            'difficulty' => 'средне',
            'price' => 350.00,
            'category_id' => 2,
            'user_id' => $admin->id,
        ]);

        $plov->ingredients()->attach([
            7 => ['quantity' => '0.5', 'unit' => 'кг'],
            6 => ['quantity' => '0.6', 'unit' => 'кг'],
            3 => ['quantity' => '3', 'unit' => 'шт'],
            4 => ['quantity' => '2', 'unit' => 'шт'],
        ]);

        $plov->steps()->createMany([
            ['title' => 'Зирвак', 'description' => 'Обжарить мясо с луком и морковью.', 'order' => 1],
            ['title' => 'Рис', 'description' => 'Добавить рис, залить водой и томить до готовности.', 'order' => 2],
        ]);
    }
}
