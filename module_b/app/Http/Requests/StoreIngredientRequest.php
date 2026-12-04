<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreIngredientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:20', 'unique:ingredients,title'],
            'unit' => ['required', 'string', 'in:шт,л,кг,мг,ст.л.'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.unique' => 'Ингредиент с таким названием уже существует',
            'title.max' => 'Название не должно превышать 20 символов',
            'unit.in' => 'Допустимые единицы: шт, л, кг, мг, ст.л.',
        ];
    }
}
