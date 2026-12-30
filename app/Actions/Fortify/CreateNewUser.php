<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        $normalizedPhone = isset($input['phone']) && trim((string) $input['phone']) !== ''
            ? trim((string) $input['phone'])
            : null;
        $input['phone'] = $normalizedPhone;

        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9\s\-]{10,18}$/', 'unique:users,phone'],
            'password' => $this->passwordRules(),
            'terms' => ['accepted', 'required'],
        ], [
            'phone.regex' => 'Enter a valid 10-digit mobile number (with optional +91).',
            'phone.unique' => 'This mobile number is already registered.',
            'terms.accepted' => 'Please accept the Terms of Service and Privacy Policy to continue.',
            'terms.required' => 'Please accept the Terms of Service and Privacy Policy to continue.',
        ])->validate();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'phone' => $normalizedPhone,
            'password' => Hash::make($input['password']),
        ]);

        // Auto-create dedicated students table record on signup
        $user->student()->firstOrCreate([], [
            'phone' => $normalizedPhone,
            'preferred_language' => 'Hinglish',
            'daily_study_minutes' => 30,
            'status' => 'active',
        ]);

        return $user;
    }
}
