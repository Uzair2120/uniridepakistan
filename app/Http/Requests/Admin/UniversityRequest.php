<?php

namespace App\Http\Requests\Admin;

use App\Models\University;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UniversityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name', '')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var University|null $university */
        $university = $this->route('university');

        return [
            'city_id' => ['required', 'integer', Rule::exists('cities', 'id')],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('universities', 'name')
                    ->where('city_id', (int) $this->input('city_id'))
                    ->ignore($university?->id),
            ],
        ];
    }
}
