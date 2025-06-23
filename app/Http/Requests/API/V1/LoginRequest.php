<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LoginRequest extends FormRequest
{
    protected array $email_validation = [];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower($this->input('email')),
            ]);
        }
        $this->email_validation = [
            'required',
            'email',
            Rule::exists('users', 'email')->where(fn ($query) => $query->whereIn('role_id', [2, 3]))
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'email' => $this->email_validation,
            'password' => ['required', 'min:6'],
        ];
    }

    /**
     * Get the validation messages.
     */
    public function messages(): array
    {
        return [
            'email.required' => api('Email is required'),
            'email.exists' => api('Email is not exists'),
            'email.email' => api('Email is invalid'),
            'password.required' => api('Password is required'),
            'password.min' => api('Password must be 6 characters or more'),
        ];
    }
}
