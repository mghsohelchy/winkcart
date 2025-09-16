<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only allow admins (already gated by middleware)
        return true;
    }

    public function rules(): array
    {
        return [
            'name'              => 'required|string|max:255',
            'category_id'       => 'nullable|exists:categories,id',
            'price'             => 'required|integer|min:0',
            'old_price'         => 'nullable|integer|min:0',
            'stock'             => 'nullable|integer|min:0',
            'brand'             => 'nullable|string|max:255',
            'color'             => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:255',
            'description'       => 'nullable|string',
            'status'            => 'required|in:active,draft',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'image_url'         => 'nullable|string|max:255',
        ];
    }
}
