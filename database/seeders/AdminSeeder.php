<?php

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@toner.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin'
        ]);
    }
}

