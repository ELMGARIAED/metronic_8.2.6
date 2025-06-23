<?php

namespace App\Http\Requests\AdminAuth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LoginRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email',
                Rule::exists('users', 'email')->where(fn ($query) =>
                $query->whereNotIn('role_id', [2, 3])
                ),
            ],
            'password' => ['required', 'min:6'],
        ];
    }

    /**
     * Get the validation messages.
     */
    public function messages(): array
    {
        return [
            'email.required' => admin('Email is required'),
            'email.exists' => admin('Email is not exists'),
            'email.email' => admin('Email is not correct'),
            'password.required' => admin('Password is required'),
            'password.min' => admin('Password at least must be 6 digits'),
        ];
    }
}
