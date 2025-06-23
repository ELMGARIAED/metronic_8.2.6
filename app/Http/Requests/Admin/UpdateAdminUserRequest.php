<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdminUserRequest extends FormRequest
{
    protected array $emailValidationRules = [];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare data or validation rules before validation.
     */
    protected function prepareForValidation(): void
    {
        $data = $this->all();

        $this->emailValidationRules = [
            'required',
            'email',
            Rule::unique('users', 'email')
                ->where(function ($query) use ($data) {
                    return $query->whereNotIn('role_id', [2, 3])
                        ->where('id', '!=', $data['id'] ?? null);
                }),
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
            'first_name' => ['required', 'min:2'],
            'last_name' => ['required', 'min:2'],
            'email' => $this->emailValidationRules,
            'main_language' => ['required'],
            'country_id' => ['required'],
            'phone_code_id' => ['required'],
            'currency_id' => ['required'],
            'role_id' => ['required'],
        ];
    }

    /**
     * Get the validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => admin('Email is required'),
            'email.email' => admin('Email is not correct'),
            'email.unique' => admin('Email is exist'),
            'first_name.required' => admin('First Name is required'),
            'first_name.min' => admin('First Name at least must be 2 digits'),
            'last_name.required' => admin('Last Name is required'),
            'last_name.min' => admin('Last Name at least must be 2 digits'),
            'main_language.required' => admin('Language is required'),
            'country_id.required' => admin('Country is required'),
            'phone_code_id.required' => admin('Phone Code is required'),
            'currency_id.required' => admin('Currency is required'),
            'role_id.required' => admin('Role is required'),
        ];
    }
}
