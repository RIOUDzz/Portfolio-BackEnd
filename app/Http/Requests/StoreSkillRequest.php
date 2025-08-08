<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSkillRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->tokenCan('skill:create');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('skills')->whereNull('deleted_at')
            ],
            'image_url' => [
                'nullable',
                'url:http,https',
                'max:255',
                'active_url'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The skill name is required.',
            'name.unique' => 'This skill already exists.',
            'image_url.url' => 'The image URL must be a valid URL.',
            'image_url.active_url' => 'The image URL is not a valid active URL.'
        ];
    }
}
