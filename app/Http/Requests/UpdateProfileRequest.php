<?php

namespace App\Http\Requests;

use App\Support\PhoneNormalizer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('update_type') === 'password') {
            return;
        }

        $this->merge([
            'name' => trim((string) $this->input('name', '')),
            'phone' => $this->filled('phone')
                ? (preg_replace('/\s+/', '', trim((string) $this->input('phone'))) ?? '')
                : null,
            'vehicle_details' => $this->filled('vehicle_details')
                ? trim((string) $this->input('vehicle_details'))
                : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        if ($this->input('update_type') === 'password') {
            return [
                'update_type' => ['required', 'in:password'],
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::default(), 'confirmed'],
            ];
        }

        $isStudent = $this->user()?->isStudent() ?? true;

        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => array_values(array_filter([
                $isStudent ? 'required' : 'nullable',
                'string',
                'max:20',
                'regex:'.PhoneNormalizer::REGEX,
            ])),
            'vehicle_details' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Phone number must be a valid Pakistani mobile number (03XXXXXXXXX or +923XXXXXXXXX).',
        ];
    }
}
