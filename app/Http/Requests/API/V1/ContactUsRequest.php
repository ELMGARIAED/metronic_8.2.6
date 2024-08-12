<?php

namespace App\Http\Requests\API\V1;

use AllowDynamicProperties;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property array $email_validation
 */
#[AllowDynamicProperties] class ContactUsRequest extends FormRequest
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
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'subject' => 'required',
            'content' => 'required',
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
            'email.email' => api('Email is not correct'),
            'subject.required' => api('Subject is required'),
            'content.required' => api('Content is required'),
        ];
    }
}
