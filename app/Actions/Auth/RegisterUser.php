<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;

class RegisterUser
{
    /**
     * Execute the user registration.
     */
    public function execute(string $name, string $email, string $password): User
    {
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        // Event Registered memicu listener bawaan Laravel untuk mengirim
        // email verifikasi (SendEmailVerificationNotification).
        event(new Registered($user));

        return $user;
    }
}
