<?php

namespace App\Http\Requests\Admin;

use AllowDynamicProperties;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

/**
 * @property array $email_validation
 */
#[AllowDynamicProperties] class UpdateCurrencyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    /**
     * validation instance if we want to modify data before validation
     */
    protected function getValidatorInstance(): Validator|JsonResponse
    {
        return parent::getValidatorInstance();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'en_name' => 'min: 2|required',
            'ar_name' => 'min: 2|required',
            'iso' => 'required',
            'change_factor' => 'required',
        ];
    }

    /**
     * Get the validation messages
     * @return array
     */
    public function messages(): array
    {
        return [
            'en_name.required' => admin('English Name is required'),
            'en_name.min' => admin('English Name at least must be 2 digits'),
            'ar_name.required' => admin('Arabic Name is required'),
            'ar_name.min' => admin('Arabic Name at least must be 2 digits'),
            'iso.required' => admin('ISO is required'),
            'change_factor.required' => admin('Change Factor is required'),
        ];
    }
}
