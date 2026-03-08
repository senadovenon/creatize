<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\AdvertiserProfile;
use Illuminate\Support\Facades\Hash;

class AdvertiserUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Advertiser Test',
            'email' => 'advertiser@test.com',
            'password' => Hash::make('password'),
            'role' => 'advertiser',
        ]);

        AdvertiserProfile::create([
            'user_id' => $user->id,
            'country' => 'Côte d’Ivoire',
            'company_name' => 'Creatize Agency',
            'website' => 'https://creatize.com',
            'description' => 'Agence spécialisée dans les campagnes marketing avec créateurs de contenu.',
        ]);
    }
}