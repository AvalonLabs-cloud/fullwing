<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobSeekerRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'photo' => [
                'sometimes',
                'nullable',
                // 'image',
                // 'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'location' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'bio' => [
                'sometimes',
                'nullable',
                'string',
                'max:300',
            ],

            'work_experience' => [
                'sometimes',
                'nullable',
                'string',
                'max:300',
            ],

            'industry' => [
                'sometimes',
                'nullable',
                'string',
                Rule::in(config('supportedJobCategories')),
            ],

            'skills' => [
                'sometimes',
                'nullable',
                // 'array',
                'max:30',
            ],

            'skills.*' => [
                'required',
                'string',
                'max:50',
                'distinct:ignore_case',
            ],

            'portfolioUrl' => [
                'sometimes',
                'nullable',
                // 'url',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'photo.image' => 'The uploaded file must be an image.',
            'photo.mimes' => 'The photo must be a JPG, JPEG, PNG, or WEBP image.',
            'photo.max' => 'The photo size must not exceed 2MB.',

            'location.max' => 'The location may not exceed 255 characters.',
            'bio.max' => 'The bio may not exceed 1,000 characters.',
            'industry.max' => 'The industry may not exceed 100 characters.',

            'skills.max' => 'You may not specify more than 30 skills.',
            'skills.*.max' => 'Each skill may not exceed 50 characters.',
            'skills.*.distinct' => 'Duplicate skills are not allowed.',

            'portfolioUrl.url' => 'Please provide a valid portfolio URL.',
            'portfolioUrl.max' => 'The portfolio URL may not exceed 2048 characters.',
        ];
    }
}
