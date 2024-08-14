<?php

namespace App\Http\Requests\API\V1;

use AllowDynamicProperties;
use Exception;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @property array $email_validation
 */
#[AllowDynamicProperties] class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * validation instance if we want to modify data before validation
     * @throws Exception
     */
    protected function getValidatorInstance(): Validator
    {
        $data = $this->all();
        $data['email'] = strtolower(@$data['email']);
        $this->email_validation = ['required', 'email', Rule::exists('users', 'email')->where(function ($query) use ($data) {
            return $query->whereIn('role_id', [2, 3]);
        })];
        $this->getInputSource()->replace($data);
        return parent::getValidatorInstance();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'email' => $this->email_validation,
            'password' => 'required|min:6',
        ];
    }

    /**
     * Get the validation messages
     * @return array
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
