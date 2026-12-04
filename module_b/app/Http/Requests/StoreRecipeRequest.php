<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRecipeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:20'],
            'description' => ['required', 'string', 'min:50', 'max:250'],
            'cooking_time' => ['required', 'integer', 'min:1'],
            'difficulty' => ['required', 'in:легко,средне,сложно'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'images' => ['required', 'array', 'min:2'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*.id' => ['required', 'exists:ingredients,id'],
            'ingredients.*.quantity' => ['nullable', 'string'],
            'steps' => ['required', 'array', 'min:1'],
            'steps.*.title' => ['required', 'string', 'max:40'],
            'steps.*.description' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.max' => 'Название не должно превышать 20 символов',
            'description.min' => 'Описание должно содержать минимум 50 символов',
            'description.max' => 'Описание не должно превышать 250 символов',
            'images.min' => 'Необходимо загрузить минимум 2 изображения',
            'ingredients.min' => 'Добавьте хотя бы один ингредиент',
            'steps.min' => 'Добавьте хотя бы один шаг',
        ];
    }
}
