<?php

namespace App\Interfaces\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdjustStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'branch_id' => 'required|uuid|exists:branches,id',
            'product_id' => 'required|uuid|exists:products,id',
            'quantity' => 'required|numeric',
            'type' => [
                'required',
                Rule::in(['addition', 'subtraction', 'adjustment']),
            ],
            'reason' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'branch_id.required' => 'Branch ID is required',
            'branch_id.uuid' => 'Branch ID must be a valid UUID',
            'branch_id.exists' => 'Branch not found',
            'product_id.required' => 'Product ID is required',
            'product_id.uuid' => 'Product ID must be a valid UUID',
            'product_id.exists' => 'Product not found',
            'quantity.required' => 'Quantity is required',
            'quantity.numeric' => 'Quantity must be a number',
            'type.required' => 'Movement type is required',
            'type.in' => 'Movement type must be one of: addition, subtraction, adjustment',
            'reason.max' => 'Reason may not be greater than 500 characters',
        ];
    }
}

