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
        $categoryId = $this->route('category')?->id ?? null;

        return [
            'name'      => 'required|string|max:255',
            'slug'      => 'nullable|string|max:255|unique:categories,slug,' . $categoryId,
            'image'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'image_url' => 'nullable|string|max:255',
        ];
    }
}
