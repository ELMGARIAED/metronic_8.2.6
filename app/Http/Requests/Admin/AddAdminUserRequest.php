<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddAdminUserRequest extends FormRequest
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
     * Modify input data before validation.
     */
    protected function prepareForValidation(): void
    {
        $data = $this->all();

        $this->email_validation = [
            'required',
            'email',
            Rule::unique('users', 'email')->where(function ($query) use ($data) {
                return $query->whereNotIn('role_id', [2, 3]);
            }),
        ];

        $this->replace($data);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array|string>
     */
    public function rules(): array
    {
        return [
            'first_name'    => ['required', 'min:2'],
            'last_name'     => ['required', 'min:2'],
            'email'         => $this->email_validation,
            'main_language' => ['required'],
            'country_id'    => ['required'],
            'phone_code_id' => ['required'],
            'currency_id'   => ['required'],
            'role_id'       => ['required'],
            'password'      => ['required', 'min:6'],
        ];
    }

    /**
     * Get the validation messages.
     */
    public function messages(): array
    {
        return [
            'email.required'         => admin('Email is required'),
            'email.email'            => admin('Email is not correct'),
            'email.unique'           => admin('Email is exist'),
            'first_name.required'    => admin('First Name is required'),
            'first_name.min'         => admin('First Name at least must be 2 digits'),
            'last_name.required'     => admin('Last Name is required'),
            'last_name.min'          => admin('Last Name at least must be 2 digits'),
            'main_language.required' => admin('Language is required'),
            'country_id.required'    => admin('Country is required'),
            'phone_code_id.required' => admin('Phone Code is required'),
            'currency_id.required'   => admin('Currency is required'),
            'role_id.required'       => admin('Role is required'),
            'password.required'      => admin('Password is required'),
            'password.min'           => admin('Password at least must be 6 digits'),
        ];
    }
}
