<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    public function update(User $user, array $input): void
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'string',
                'email',
                'max:180',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:40'],
        ])->validateWithBag('updateProfileInformation');

        $email = strtolower(trim($input['email']));

        if ($email !== $user->email && $user instanceof MustVerifyEmail) {
            $user->forceFill([
                'name' => trim($input['name']),
                'email' => $email,
                'phone' => isset($input['phone']) ? trim((string) $input['phone']) : null,
                'email_verified_at' => null,
            ])->save();

            $user->sendEmailVerificationNotification();
        } else {
            $user->forceFill([
                'name' => trim($input['name']),
                'email' => $email,
                'phone' => isset($input['phone']) ? trim((string) $input['phone']) : null,
            ])->save();
        }
    }
}
