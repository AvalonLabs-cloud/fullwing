<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'candidate_name' => ['required', 'string', 'max:255'],
            'email'          => ['required', 'string', 'email', 'max:255'],
            'portfolio_link' => ['nullable', 'url', 'max:500'],
            'cover_letter'   => ['nullable', 'string', 'max:3000'],
            'resume_file'    => [
                'required',
         File::default()->max(13 * 1024),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'candidate_name.required' => 'Please provide your full name.',
            'email.required'          => 'A valid email address is required.',
            'email.email'             => 'Please enter a valid email address.',
            'resume_file.required'    => 'Please upload your curriculum vitae / resume.',
            'resume_file.max'         => 'Resume file size cannot exceed 10MB.',
            'resume_file.mimes'       => 'Resume must be a PDF, DOC, or DOCX document.',
            'portfolio_link.url'      => 'Please provide a valid portfolio or GitHub URL (including https://).',
        ];
    }
}
