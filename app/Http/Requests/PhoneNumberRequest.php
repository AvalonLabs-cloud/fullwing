<?php

namespace App\Http\Requests;

use App\RegistrationPhase;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PhoneNumberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return  true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        $countryCodes = config('countryCode', []);
        return [
            'countryCode' => [
                'required',
                'string',
                Rule::in(array_values($countryCodes)),
            ],

            'phoneNumber' => [
                'required',
                'string',
                'regex:/^[1-9][0-9]{6,14}$/',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'countryCode.required' => 'Please select your country code.',
            'countryCode.in' => 'The selected country code is invalid.',

            'phoneNumber.required' => 'Your phone number is required.',
            'phoneNumber.regex' => 'Enter a valid phone number without the leading zero. Use 7–15 digits.',
        ];
    }
}
