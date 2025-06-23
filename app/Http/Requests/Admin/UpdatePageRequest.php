<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePageRequest extends FormRequest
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
            'ar_name' => ['required', 'min:2'],
            'en_name' => ['required', 'min:2'],
            'ar_value' => ['required', 'min:2'],
            'en_value' => ['required', 'min:2'],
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
            'ar_name.required' => admin('Arabic Name is required'),
            'ar_name.min' => admin('Arabic Name at least must be 2 digits'),
            'en_name.required' => admin('English Name is required'),
            'en_name.min' => admin('English Name at least must be 2 digits'),
            'ar_value.required' => admin('Arabic Content is required'),
            'ar_value.min' => admin('Arabic Content at least must be 2 digits'),
            'en_value.required' => admin('English Content is required'),
            'en_value.min' => admin('English Content at least must be 2 digits'),
        ];
    }
}
