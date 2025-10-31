<?php

namespace App\Interfaces\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sku' => 'required|string|max:100|unique:products,sku',
            'barcode' => 'nullable|string|max:100|unique:products,barcode',
            'barcode_type' => 'nullable|in:Code128,EAN13,QR',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:50',
            'tax_category_id' => 'nullable|uuid|exists:product_tax_categories,id',
            'product_category_id' => 'nullable|uuid|exists:product_categories,id',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'sku.required' => 'SKU is required',
            'sku.unique' => 'SKU already exists',
            'barcode.unique' => 'Barcode already exists',
            'name.required' => 'Product name is required',
            'unit.required' => 'Unit is required',
        ];
    }
}
