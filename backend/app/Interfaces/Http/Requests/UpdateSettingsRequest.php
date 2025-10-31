<?php

namespace App\Interfaces\Http\Requests;

use App\Application\User\Services\SettingsService;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
        $availableSettings = SettingsService::getAvailableSettings();
        $rules = [];

        foreach ($availableSettings as $key => $config) {
            $rules[$key] = $this->getValidationRuleForType($config['type']);
        }

        return $rules;
    }

    /**
     * Get validation rule based on setting type
     */
    private function getValidationRuleForType(string $type): string
    {
        return match ($type) {
            'boolean' => 'sometimes|boolean',
            'integer' => 'sometimes|integer',
            'string' => 'sometimes|string',
            'json' => 'sometimes|array',
            default => 'sometimes',
        };
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            '*.boolean' => 'This setting must be true or false.',
            '*.integer' => 'This setting must be a number.',
            '*.string' => 'This setting must be text.',
            '*.array' => 'This setting must be an object.',
        ];
    }
}
