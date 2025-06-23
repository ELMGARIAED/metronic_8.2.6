<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCountryRequest extends FormRequest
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
     * @return array<string, array|string>
     */
    public function rules(): array
    {
        return [
            'en_name' => ['required', 'min:2'],
            'ar_name' => ['required', 'min:2'],
            'native_name' => ['required'],
            'continent_id' => ['required'],
            'iso_code' => ['required'],
            'flag_image' => photo_role(),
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
            'en_name.required' => admin('English Name is required'),
            'en_name.min' => admin('English Name at least must be 2 digits'),
            'ar_name.required' => admin('Arabic Name is required'),
            'ar_name.min' => admin('Arabic Name at least must be 2 digits'),
            'native_name.required' => admin('Native Name is required'),
            'continent_id.required' => admin('Continent is required'),
            'iso_code.required' => admin('Country Code is required'),
            'flag_image.image' => admin('Image is not correct'),
            'flag_image.max' => admin('Image is too big'),
        ];
    }
}
