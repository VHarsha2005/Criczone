<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'CricZone Admin',
            'email' => 'admin@criczone.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '9999999999',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Team Manager',
            'email' => 'manager@criczone.test',
            'password' => Hash::make('password'),
            'role' => 'team_manager',
            'phone' => '8888888888',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Demo Player',
            'email' => 'player@criczone.test',
            'password' => Hash::make('password'),
            'role' => 'player',
            'phone' => '7777777777',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Demo Viewer',
            'email' => 'viewer@criczone.test',
            'password' => Hash::make('password'),
            'role' => 'viewer',
            'phone' => '6666666666',
            'email_verified_at' => now(),
        ]);

        User::factory(15)->create();
    }
}
