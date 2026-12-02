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
            'firstName' => ['required', 'string', 'max:50'],
            'lastName' => ['required', 'string', 'max:70'],

            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username'),
            ],

            'phone' => [
                'required',
                'string',
                'size:11',
                Rule::unique('users', 'phone'),
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],

            'password' => $this->passwordRules(),

            'password_confirmation' => ['required', 'same:password'],

            'terms' => ['accepted'],
        ])->validate();

        $user = User::create([
            'first_name' => $input['firstName'],
            'last_name' => $input['lastName'],
            'username' => $input['username'],
//            'name' => $input['firstName'] . ' ' . $input['lastName'],
            'phone' => $input['phone'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
        ]);

        $user->assignRole('Specialist');

        return $user;
    }
}
