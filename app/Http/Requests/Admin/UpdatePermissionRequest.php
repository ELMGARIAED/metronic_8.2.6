<?php

namespace App\Http\Requests\Admin;

use AllowDynamicProperties;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

/**
 * @property array $key_validation
 */
#[AllowDynamicProperties] class UpdatePermissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    /**
     * validation instance if we want to modify data before validation
     */
    protected function getValidatorInstance(): Validator|JsonResponse
    {
        $data = $this->all();
        $this->key_validation = ['required', 'min: 2', Rule::unique('permissions', 'key')->where(function ($query) use ($data) {
            return $query->where('id', '!=', $data['id']);
        })];
        $this->getInputSource()->replace($data);
        return parent::getValidatorInstance();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'tag' => 'min: 2|required',
            'key' =>  $this->key_validation,
            'en_name' => 'min: 2|required',
            'ar_name' => 'min: 2|required',
        ];
    }

    /**
     * Get the validation messages
     * @return array
     */
    public function messages(): array
    {
        return [
            'tag.required' => admin('Tag is required'),
            'tag.min' => admin('Tag at least must be 2 digits'),
            'key.required' => admin('Key is required'),
            'key.min' => admin('Key at least must be 2 digits'),
            'key.unique' => admin('Key is already used'),
            'en_name.required' => admin('English Name is required'),
            'en_name.min' => admin('English Name at least must be 2 digits'),
            'ar_name.required' => admin('Arabic Name is required'),
            'ar_name.min' => admin('Arabic Name at least must be 2 digits'),
        ];
    }
}
