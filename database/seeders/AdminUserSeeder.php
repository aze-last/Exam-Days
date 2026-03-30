<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@examdays.test'],
            [
                'name' => 'Administrator',
                'email_verified_at' => now(),
                'password' => 'password',
            ]
        );
    }
}
