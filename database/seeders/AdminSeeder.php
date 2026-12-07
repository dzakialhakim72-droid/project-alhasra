<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Akun admin awal. Password disimpan dalam bentuk Hash (bcrypt).
     * Login: admin@alhasra.com / admin12345  (segera ganti setelah deploy)
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@alhasra.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin12345'),
            ]
        );
    }
}
