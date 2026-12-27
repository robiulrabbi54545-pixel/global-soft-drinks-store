<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'string',
                'email',
                'max:180',
                Rule::unique(User::class),
            ],
            'phone' => ['nullable', 'string', 'max:40'],
            'password' => $this->passwordRules(),
        ])->validate();

        // Always enforce customer role and active status server-side
        $user = new User([
            'name' => trim($input['name']),
            'email' => strtolower(trim($input['email'])),
            'phone' => isset($input['phone']) ? trim((string) $input['phone']) : null,
            'password' => Hash::make($input['password']),
        ]);
        $user->role = User::ROLE_CUSTOMER;
        $user->is_active = true;
        $user->save();

        return $user;
    }
}
