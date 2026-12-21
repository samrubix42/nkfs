<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 | Create (or reset the password of) an admin panel user:
 |   php artisan admin:create admin@example.com --name="Navin Kumar"
 */
Artisan::command('admin:create {email} {--name=Admin} {--password=}', function (string $email) {
    $password = $this->option('password') ?: $this->secret('Password (min 8 characters)');

    if (strlen((string) $password) < 8) {
        $this->error('Password must be at least 8 characters.');

        return 1;
    }

    $user = User::firstOrNew(['email' => $email]);
    $user->forceFill(['name' => $this->option('name'), 'password' => $password, 'is_admin' => true])->save();

    $this->info(($user->wasRecentlyCreated ? 'Created' : 'Updated')." admin user {$user->email}. Sign in at ".route('admin.login'));
})->purpose('Create or update an admin panel user');
