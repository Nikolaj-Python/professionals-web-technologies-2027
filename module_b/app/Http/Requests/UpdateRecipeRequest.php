<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRecipeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:20'],
            'description' => ['sometimes', 'string', 'min:50', 'max:250'],
            'cooking_time' => ['sometimes', 'integer', 'min:1'],
            'difficulty' => ['sometimes', 'in:легко,средне,сложно'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'category_id' => ['sometimes', 'exists:categories,id'],
            'images' => ['sometimes', 'array'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'default_image_id' => ['sometimes', 'exists:recipe_images,id'],
            'ingredients' => ['sometimes', 'array', 'min:1'],
            'steps' => ['sometimes', 'array', 'min:1'],
        ];
    }
}
