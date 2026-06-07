<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrator Kelurahan',
            'email' => 'admin@inhoftank.go.id',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);

        UserRole::create([
            'user_id' => $admin->id,
            'role' => 'admin',
        ]);
    }
}
