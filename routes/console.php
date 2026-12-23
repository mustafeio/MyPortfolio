<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Public registration is off, so the site owner's account is created here.
Artisan::command('portfolio:make-admin', function () {
    $email = strtolower(trim((string) $this->ask('Email')));
    $user = User::where('email', $email)->first();

    if (! $user) {
        $data = [
            'email' => $email,
            'name' => $this->ask('Name'),
            'password' => $this->secret('Password (at least 8 characters)'),
        ];

        $validator = Validator::make($data, [
            'email' => 'required|email|max:255',
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return 1;
        }

        $user = new User($data);
    }

    $user->is_admin = true;
    $user->email_verified_at ??= now();
    $user->save();

    $this->info("{$email} is now an admin.");
})->purpose('Create an admin account, or make an existing user an admin');
