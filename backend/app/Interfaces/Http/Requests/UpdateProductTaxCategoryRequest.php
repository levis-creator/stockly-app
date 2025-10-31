<?php

namespace App\Interfaces\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductTaxCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('edit_product_tax_category');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $taxCategoryId = $this->route('product_tax_category');
        
        return [
            'company_id' => [
                'required',
                'uuid',
                'exists:companies,id',
            ],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('product_tax_categories', 'code')->ignore($taxCategoryId),
            ],
            'rate_percent' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
                'regex:/^\d+(\.\d{1,2})?$/',
            ],
            'description' => [
                'required',
                'string',
                'max:500',
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'company_id.required' => 'Company is required.',
            'company_id.uuid' => 'Company must be a valid UUID.',
            'company_id.exists' => 'Selected company does not exist.',
            'code.required' => 'Tax code is required.',
            'code.unique' => 'This tax code is already in use.',
            'code.max' => 'Tax code cannot exceed 50 characters.',
            'rate_percent.required' => 'Tax rate is required.',
            'rate_percent.numeric' => 'Tax rate must be a number.',
            'rate_percent.min' => 'Tax rate cannot be negative.',
            'rate_percent.max' => 'Tax rate cannot exceed 100%.',
            'rate_percent.regex' => 'Tax rate must have at most 2 decimal places.',
            'description.required' => 'Description is required.',
            'description.max' => 'Description cannot exceed 500 characters.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Set company_id to user's company if not provided and user has a company
        if (!$this->has('company_id') && $this->user()->company_id) {
            $this->merge([
                'company_id' => $this->user()->company_id,
            ]);
        }
    }
}

