<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTechRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->tokenCan('tech:create') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('techs', 'name')
            ],
            'skill_id' => [
                'required',
                'exists:skills,id'
            ],
            'image_url' => [
                'nullable',
                'url',
                'max:255'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The tech name is required.',
            'name.unique' => 'A tech with this name already exists.',
            'skill_id.required' => 'Please select a skill category.',
            'skill_id.exists' => 'The selected skill category is invalid.',
            'image_url.url' => 'The image URL must be a valid URL.'
        ];
    }
}
