<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Christian Sipayung',
                'email' => 'admin@warungcs.local',
                'password' => Hash::make('123456'),
            ]
        );
    }
}