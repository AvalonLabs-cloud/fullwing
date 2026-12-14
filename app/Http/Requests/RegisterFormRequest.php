<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('phoneNumber')) {
            $cleanPhone = preg_replace('/[\s\-]/', '', (string) $this->phoneNumber);

            $this->merge([
                'phoneNumber' => $cleanPhone,
                'full_phone'  => $this->countryCode . $cleanPhone,
            ]);
        }
    }

    public function rules(): array
    {
        $countryCodes = config('countryCode', []);

        return [
            'fullName' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
            ],
            'countryCode' => [
                'required',
                'string',
                Rule::in(array_values($countryCodes)),
            ],
            'phoneNumber' => [
                'required',
                'string',
                'regex:/^[1-9][0-9]{6,14}$/',
                // Check uniqueness in the DB using the combined 'full_phone' value
                Rule::unique('users', 'phone_number')->where(function ($query) {
                    return $query->where('phone_number', $this->full_phone);
                }),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'fullName.required'    => 'Your full name is required.',
            'email.required'       => 'Your email address is required.',
            'email.email'          => 'Please enter a valid email address.',
            'email.unique'         => 'An account with this email already exists.',
            'password.min'         => 'Your password must contain at least 8 characters.',
            'countryCode.required' => 'Please select your country code.',
            'countryCode.in'       => 'The selected country code is invalid.',
            'phoneNumber.required' => 'Your phone number is required.',
            'phoneNumber.string'   => 'Enter a valid phone number.',
            'phoneNumber.regex'    => 'Enter a valid phone number without the leading zero. Use 7–15 digits.',
            'phoneNumber.unique'   => 'An account with this phone number already exists.',
        ];
    }
}
