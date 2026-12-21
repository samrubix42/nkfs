<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Create (or update) the admin panel login from config('site.admin').
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => config('site.admin.email')]);

        $admin->forceFill([
            'name' => config('site.admin.name'),
            'password' => config('site.admin.password'),
            'email_verified_at' => $admin->email_verified_at ?? now(),
            'is_admin' => true,
        ])->save();
    }
}
