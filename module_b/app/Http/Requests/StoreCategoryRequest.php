<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:40', 'unique:categories,name'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Категория с таким названием уже существует',
            'name.max' => 'Название категории не должно превышать 40 символов',
        ];
    }
}
