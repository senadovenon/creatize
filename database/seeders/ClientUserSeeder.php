<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ClientUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'client@creatize.com'],
            [
                'name' => 'Client Test',
                'password' => Hash::make('password'),
                'role' => 'creator', // ou 'advertiser' selon ton besoin
                'email_verified_at' => now(),
            ]
        );
    }
}