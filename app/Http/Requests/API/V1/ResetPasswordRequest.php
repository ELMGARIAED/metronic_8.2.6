<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResetPasswordRequest extends FormRequest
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
                Rule::exists('users', 'email')->where(fn($query) => $query->whereIn('role_id', [2, 3])),
            ],
            'code' => ['required'],
            'password' => ['required', 'min:6', 'confirmed'],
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
            'code.required' => api('Code is required'),
            'password.required' => api('Password is required'),
            'password.min' => api('Password must be 6 characters or more'),
            'password.confirmed' => api('Password not match with confirmation'),
        ];
    }
}
