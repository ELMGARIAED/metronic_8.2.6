<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWalkthroughRequest extends FormRequest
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
     * @return array<string, string|array>
     */
    public function rules(): array
    {
        return [
            'en_title' => ['required', 'min:2'],
            'ar_title' => ['required', 'min:2'],
            'en_description' => ['required', 'min:2'],
            'ar_description' => ['required', 'min:2'],
            'image' => photo_role(),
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
            'en_title.required' => admin('English Title is required'),
            'en_title.min' => admin('English Title at least must be 2 digits'),
            'ar_title.required' => admin('Arabic Title is required'),
            'ar_title.min' => admin('Arabic Title at least must be 2 digits'),
            'en_description.required' => admin('English Description is required'),
            'en_description.min' => admin('English Description at least must be 2 digits'),
            'ar_description.required' => admin('Arabic Description is required'),
            'ar_description.min' => admin('Arabic Description at least must be 2 digits'),
            'image.image' => admin('Image is not correct'),
            'image.max' => admin('Image is too big'),
        ];
    }
}
