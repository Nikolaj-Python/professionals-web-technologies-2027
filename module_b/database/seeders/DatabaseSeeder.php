<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Пользователи площадки + демо-данные «Кухни мира».
     * Запуск: php artisan migrate --seed
     * или:     php artisan db:seed
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@champ2026.lan'],
            [
                'name' => 'Admin',
                'password' => Hash::make('champ2026'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'user@champ2026.lan'],
            [
                'name' => 'Test User',
                'password' => Hash::make('Champ2026'),
                'role' => 'user',
            ]
        );

        $categoryNames = ['Первые блюда', 'Вторые блюда', 'Салаты', 'Десерты', 'Выпечка'];
        $categories = [];
        foreach ($categoryNames as $name) {
            $categories[$name] = Category::firstOrCreate(['name' => $name]);
        }

        $ingredientDefs = [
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
        $ingredients = [];
        foreach ($ingredientDefs as $def) {
            $ingredients[$def['title']] = Ingredient::firstOrCreate(
                ['title' => $def['title']],
                ['unit' => $def['unit']]
            );
        }

        if (!Recipe::where('title', 'Борщ')->exists()) {
            $borscht = Recipe::create([
                'title' => 'Борщ',
                'description' => 'Классический украинский борщ с говядиной, свеклой и сметаной. Насыщенный вкус и аромат домашнего супа.',
                'cooking_time' => 120,
                'difficulty' => 'средне',
                'price' => 0,
                'category_id' => $categories['Первые блюда']->id,
                'user_id' => $admin->id,
            ]);

            $borscht->ingredients()->attach([
                $ingredients['Свекла']->id => ['quantity' => '2', 'unit' => 'шт'],
                $ingredients['Картофель']->id => ['quantity' => '3', 'unit' => 'шт'],
                $ingredients['Морковь']->id => ['quantity' => '1', 'unit' => 'шт'],
                $ingredients['Лук']->id => ['quantity' => '1', 'unit' => 'шт'],
                $ingredients['Говядина']->id => ['quantity' => '0.5', 'unit' => 'кг'],
            ]);

            foreach (
                [
                    ['title' => 'Подготовка', 'description' => 'Промыть мясо, очистить овощи.', 'order' => 1],
                    ['title' => 'Бульон', 'description' => 'Сварить бульон из говядины 1–1.5 часа.', 'order' => 2],
                    ['title' => 'Овощи', 'description' => 'Натереть свеклу, нарезать картофель и капусту.', 'order' => 3],
                    ['title' => 'Варка', 'description' => 'Добавить овощи в бульон и варить 30 минут.', 'order' => 4],
                    ['title' => 'Подача', 'description' => 'Подавать со сметаной и зеленью.', 'order' => 5],
                ] as $step
            ) {
                $borscht->steps()->create($step);
            }
        }

        if (!Recipe::where('title', 'Плов')->exists()) {
            $plov = Recipe::create([
                'title' => 'Плов',
                'description' => 'Ароматный узбекский плов с говядиной, морковью и рисом. Готовится в казане по традиционному рецепту.',
                'cooking_time' => 90,
                'difficulty' => 'средне',
                'price' => 350.00,
                'category_id' => $categories['Вторые блюда']->id,
                'user_id' => $admin->id,
            ]);

            $plov->ingredients()->attach([
                $ingredients['Рис']->id => ['quantity' => '0.5', 'unit' => 'кг'],
                $ingredients['Говядина']->id => ['quantity' => '0.6', 'unit' => 'кг'],
                $ingredients['Морковь']->id => ['quantity' => '3', 'unit' => 'шт'],
                $ingredients['Лук']->id => ['quantity' => '2', 'unit' => 'шт'],
            ]);

            $plov->steps()->createMany([
                ['title' => 'Зирвак', 'description' => 'Обжарить мясо с луком и морковью.', 'order' => 1],
                ['title' => 'Рис', 'description' => 'Добавить рис, залить водой и томить до готовности.', 'order' => 2],
            ]);
        }
    }
}
