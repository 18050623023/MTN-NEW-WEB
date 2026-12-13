<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /** Membuat akun admin pertama dari .env (ADMIN_EMAIL & ADMIN_PASSWORD) jika belum ada. */
    public function run(): void
    {
        $admin = config('mtn.admin');

        if (User::query()->where('email', $admin['email'])->exists()) {
            return;
        }

        User::query()->create([
            'name' => $admin['name'],
            'email' => $admin['email'],
            'password' => $admin['password'],
        ]);
    }
}
