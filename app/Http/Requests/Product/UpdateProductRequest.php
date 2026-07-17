<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateProductRequest
 *
 * Handles validation and authorization logic for modifying an existing product.
 * Supports partial updates via 'sometimes' rules.
 *
 * @package App\Http\Requests\Product
 */
class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'        => ['sometimes', 'required', 'string', 'max:255'],
            'price'       => ['sometimes', 'required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            // Ensures the promotional offer price is less than the original retail price when provided
            'offer'       => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
