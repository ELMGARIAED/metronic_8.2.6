<?php

namespace App\Http\Requests\API\V1;

use AllowDynamicProperties;
use Exception;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * @property array $email_validation
 * @property array $mobile_validation
 */
#[AllowDynamicProperties] class UpdateInformationRequest extends FormRequest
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
        $data['mobile'] = (integer)convert_numbers_to_english(@$data['mobile']);
        $data['email'] = strtolower(@$data['email']);
        $this->email_validation = ['required', 'email', Rule::unique('users', 'email')->where(function ($query) use ($data) {
            return $query->whereIn('role_id', [2,3])->where('id', '!=', Auth::guard('api')->user()->id);
        })];
        $this->mobile_validation = ['required', 'numeric', 'digits_between:7,12', Rule::unique('users')->where(function ($query) {
            return $query->where('phone_code_id', $this['phone_code_id'])->whereIn('role_id', [2,3])->where('id', '!=', Auth::guard('api')->user()->id);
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
            'first_name' => ['required', 'min:2'],
            'last_name' => ['required', 'min:2'],
            'email' => $this->email_validation,
            'password' => 'nullable|min:6',
            'mobile' => $this->mobile_validation,
            'phone_code_id' => ['required', Rule::exists('country_phone_codes', 'id')],
            'profile_image' => photo_role(),
        ];
    }

    /**
     * Get the validation messages
     * @return array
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
            'password.min' => api('Password must be 6 characters or more'),
            'mobile.required' => api('Mobile number is required'),
            'mobile.numeric' => api('Mobile number must be a number'),
            'mobile.unique' => api('Mobile number is already taken'),
            'mobile.digits_between' => api('Mobile number must be at least 7 digits and at most 12 digits'),
            'phone_code_id.required' => api('Phone Code is required'),
            'phone_code_id.exists' => api('Phone Code is not exists'),
            'profile_image.image' => admin('Image is not correct'),
            'profile_image.max' => admin('Image is too big'),
        ];
    }
}
