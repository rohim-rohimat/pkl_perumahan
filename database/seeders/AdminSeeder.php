<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // email admin
            [
                'name' => 'Admin',
                'password' => bcrypt('admin123'), // password admin
                'role' => 'admin' // kalau kamu pakai role
            ]
        );
    }
}
