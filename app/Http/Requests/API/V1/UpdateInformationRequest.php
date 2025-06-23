<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInformationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Modify input data before validation.
     */
    protected function prepareForValidation(): void
    {
        $data = $this->all();

        if (isset($data['mobile'])) {
            $data['mobile'] = (int) convert_numbers_to_english($data['mobile']);
        }

        if (isset($data['email'])) {
            $data['email'] = strtolower($data['email']);
        }

        $this->replace($data);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $userId = auth('api')->id();
        return [
            'first_name'    => ['required', 'min:2'],
            'last_name'     => ['required', 'min:2'],
            'email'         => [
                'required',
                'email',
                Rule::unique('users', 'email')
                    ->whereIn('role_id', [2, 3])
                    ->ignore($userId),
            ],
            'password'      => ['nullable', 'min:6'],
            'mobile'        => [
                'required',
                'numeric',
                'digits_between:7,12',
                Rule::unique('users', 'mobile')
                    ->where('phone_code_id', $this->input('phone_code_id'))
                    ->whereIn('role_id', [2, 3])
                    ->ignore($userId),
            ],
            'phone_code_id' => ['required', Rule::exists('country_phone_codes', 'id')],
            'profile_image' => photo_role(),
        ];
    }

    /**
     * Get the validation messages.
     */
    public function messages(): array
    {
        return [
            'first_name.required'        => api('First name is required'),
            'first_name.min'             => api('First name must be 2 characters or more'),
            'last_name.required'         => api('Last name is required'),
            'last_name.min'              => api('Last name must be 2 characters or more'),
            'email.required'             => api('Email is required'),
            'email.unique'               => api('Email is already taken'),
            'email.email'                => api('Email is invalid'),
            'password.min'               => api('Password must be 6 characters or more'),
            'mobile.required'            => api('Mobile number is required'),
            'mobile.numeric'             => api('Mobile number must be a number'),
            'mobile.unique'              => api('Mobile number is already taken'),
            'mobile.digits_between'      => api('Mobile number must be at least 7 digits and at most 12 digits'),
            'phone_code_id.required'     => api('Phone Code is required'),
            'phone_code_id.exists'       => api('Phone Code is not exists'),
            'profile_image.image'        => admin('Image is not correct'),
            'profile_image.max'          => admin('Image is too big'),
        ];
    }
}
