<?php

namespace App\Interfaces\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product');
        
        return [
            'sku' => [
                'sometimes',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($productId),
            ],
            'barcode' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products', 'barcode')->ignore($productId),
            ],
            'barcode_type' => 'nullable|in:Code128,EAN13,QR',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'unit' => 'sometimes|string|max:50',
            'tax_category_id' => 'nullable|uuid|exists:product_tax_categories,id',
            'product_category_id' => 'nullable|uuid|exists:product_categories,id',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'sku.unique' => 'SKU already exists',
            'barcode.unique' => 'Barcode already exists',
        ];
    }
}
