<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePositionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],

            'requirements' => ['nullable', 'array'],
            'requirements.*' => ['string', 'max:500'],

            'responsibilities' => ['nullable', 'array'],
            'responsibilities.*' => ['string', 'max:500'],

            'employment_type' => [
                'required',
                Rule::in([
                    'full_time',
                    'part_time',
                    'contract',
                    'internship',
                    'temporary',
                ]),
            ],

            'workplace_type' => [
                'required',
                Rule::in(['onsite', 'remote', 'hybrid']),
            ],

            'experience_level' => [
                'required',
                Rule::in([
                    'entry',
                    'intermediate',
                    'senior',
                    'lead',
                    'executive',
                ]),
            ],

            'salary_min' => ['nullable', 'integer', 'min:0'],

            'salary_max' => [
                'nullable',
                'integer',
                'min:0',
                'gte:salary_min',
            ],

            'salary_currency' => ['required', 'string', 'size:3'],
            'category' => ['required', 'string', Rule::in(config('supportedJobCategories'))],
        ];
    }
}
