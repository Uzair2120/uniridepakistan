<?php

namespace App\Actions\Fortify;

use App\Enums\Gender;
use App\Enums\UserRole;
use App\Models\User;
use App\Support\PhoneNormalizer;
use Closure;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered student account.
     *
     * @param  array<string, mixed>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        $normalizedInput = [
            'name' => trim((string) ($input['name'] ?? '')),
            'email' => strtolower(trim((string) ($input['email'] ?? ''))),
            'password' => $input['password'] ?? '',
            'password_confirmation' => $input['password_confirmation'] ?? '',
            'phone' => preg_replace('/\s+/', '', trim((string) ($input['phone'] ?? ''))) ?? '',
            'gender' => $input['gender'] ?? '',
            'city_id' => $input['city_id'] ?? '',
            'university_id' => $input['university_id'] ?? '',
            'student_id' => strtoupper(trim((string) ($input['student_id'] ?? ''))),
        ];

        $allowedDomains = config('uniride.allowed_email_domains', []);

        Validator::make($normalizedInput, [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class, 'email'),
                function (string $attribute, mixed $value, Closure $fail) use ($allowedDomains): void {
                    if ($allowedDomains === []) {
                        return;
                    }

                    $domain = strtolower((string) Str::after((string) $value, '@'));
                    foreach ($allowedDomains as $allowed) {
                        if ($domain === $allowed || str_ends_with($domain, '.'.$allowed)) {
                            return;
                        }
                    }

                    $fail('Please register with a valid university email address ('.implode(', ', $allowedDomains).').');
                },
            ],
            'password' => $this->passwordRules(),
            'phone' => ['required', 'string', 'max:20', 'regex:'.PhoneNormalizer::REGEX],
            'gender' => ['required', Rule::enum(Gender::class)],
            'city_id' => ['required', 'integer', Rule::exists('cities', 'id')],
            'university_id' => [
                'required',
                'integer',
                Rule::exists('universities', 'id')->where('city_id', (int) $normalizedInput['city_id']),
            ],
            'student_id' => [
                'required',
                'string',
                'max:30',
                Rule::unique('users', 'student_id'),
            ],
        ], [
            'phone.regex' => 'Phone number must be a valid Pakistani mobile number (03XXXXXXXXX or +923XXXXXXXXX).',
            'university_id.exists' => 'Please select a valid university within the chosen city.',
            'student_id.unique' => 'This student ID is already registered.',
        ])->validate();

        $user = new User([
            'name' => $normalizedInput['name'],
            'email' => $normalizedInput['email'],
            'password' => Hash::make((string) $normalizedInput['password']),
            'phone' => PhoneNormalizer::normalize($normalizedInput['phone']),
            'gender' => $normalizedInput['gender'],
            'student_id' => $normalizedInput['student_id'],
        ]);

        // Security-sensitive columns stay outside $fillable and are assigned explicitly.
        $user->university_id = (int) $normalizedInput['university_id'];
        $user->role = UserRole::Student;
        $user->is_blocked = false;
        $user->save();

        return $user;
    }
}
