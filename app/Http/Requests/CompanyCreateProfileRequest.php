<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class CompanyCreateProfileRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
   public function rules(): array
    {
        return [
            'companyName' => [
                'sometimes',
                'string',
                'min:2',
                'max:150',
            ],

            'companyPhoto' => [
                  'sometimes',
                'nullable',
                File::image()
                    ->max(2 * 1024)
                    ->types(['jpg', 'jpeg', 'png', 'webp']),
            ],

            'companyLocation' => [
                  'sometimes',
                'nullable',
                'string',
                'min:2',
                'max:150',
            ],

            'companyDescription' => [
                  'sometimes',
                'nullable',
                'string',
                'max:3000',
            ],

            'companyWebsite' => [
                  'sometimes',
                'nullable',
                'url:http,https',
                'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'companyName.required' => 'Your company name is required.',
            'companyPhoto.image' => 'Please upload a valid company image.',
            'companyWebsite.url' => 'Please provide a valid website URL.',
        ];
    }
}
