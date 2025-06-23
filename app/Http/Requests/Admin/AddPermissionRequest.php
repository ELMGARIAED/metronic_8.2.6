<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddPermissionRequest extends FormRequest
{
    protected array $keyValidationRules = [];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data or rules before validation.
     * Initialize dynamic validation rules for 'key' field here.
     */
    protected function prepareForValidation(): void
    {
        $this->keyValidationRules = [
            'required',
            'min:2',
            Rule::unique('permissions', 'key'),
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array|string>
     */
    public function rules(): array
    {
        return [
            'tag' => ['required', 'min:2'],
            'key' => $this->keyValidationRules,
            'en_name' => ['required', 'min:2'],
            'ar_name' => ['required', 'min:2'],
        ];
    }

    /**
     * Get the custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tag.required' => admin('Tag is required'),
            'tag.min' => admin('Tag at least must be 2 digits'),
            'key.required' => admin('Key is required'),
            'key.min' => admin('Key at least must be 2 digits'),
            'key.unique' => admin('Key is already used'),
            'en_name.required' => admin('English Name is required'),
            'en_name.min' => admin('English Name at least must be 2 digits'),
            'ar_name.required' => admin('Arabic Name is required'),
            'ar_name.min' => admin('Arabic Name at least must be 2 digits'),
        ];
    }
}
