<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    protected array $email_validation = [];
    protected array $mobile_validation = [];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare data for validation.
     */
    protected function prepareForValidation(): void
    {
        $data = $this->all();

        // Normalize mobile number: convert Arabic numerals to English
        if (isset($data['mobile'])) {
            $data['mobile'] = convert_numbers_to_english($data['mobile']);
        }

        // Normalize email to lowercase
        if (isset($data['email'])) {
            $data['email'] = strtolower($data['email']);
        }

        $this->merge($data);

        // Define dynamic validation rules
        $this->email_validation = [
            'required',
            'email',
            Rule::unique('users', 'email')->where(fn($query) => $query->whereIn('role_id', [2, 3]))
        ];

        $this->mobile_validation = [
            'required',
            'numeric',
            'digits_between:7,12',
            Rule::unique('users')->where(fn($query) =>
            $query->where('phone_code_id', $this->input('phone_code_id'))
                ->whereIn('role_id', [2, 3])
            )
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'min:2'],
            'last_name' => ['required', 'min:2'],
            'email' => $this->email_validation,
            'password' => ['required', 'min:6', 'confirmed'],
            'mobile' => $this->mobile_validation,
            'phone_code_id' => ['required', Rule::exists('country_phone_codes', 'id')],
        ];
    }

    /**
     * Get the validation messages.
     */
    public function messages(): array
    {
        return [
            'first_name.required' => api('First name is required'),
            'first_name.min' => api('First name must be 2 characters or more'),
            'last_name.required' => api('Last name is required'),
            'last_name.min' => api('Last name must be 2 characters or more'),
            'email.required' => api('Email is required'),
            'email.unique' => api('Email is already taken'),
            'email.email' => api('Email is invalid'),
            'password.required' => api('Password is required'),
            'password.min' => api('Password must be 6 characters or more'),
            'password.confirmed' => api('Password not match with confirmation'),
            'mobile.required' => api('Mobile number is required'),
            'mobile.numeric' => api('Mobile number must be a number'),
            'mobile.unique' => api('Mobile number is already taken'),
            'mobile.digits_between' => api('Mobile number must be at least 7 digits and at most 12 digits'),
            'phone_code_id.required' => api('Phone Code is required'),
            'phone_code_id.exists' => api('Phone Code is not exists'),
        ];
    }
}
