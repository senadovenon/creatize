<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'Creatize',
            'admin_email' => 'admin@creatize.com',
            'site_logo' => '',
            'welcome_text' => 'Bienvenue sur Creatize, plateforme de mise en relation entre créateurs et annonceurs.',

            'registration_status' => 'open', // open / closed
            'account_approval_required' => '1', // 1 oui / 0 non
            'email_notifications_enabled' => '1',

            'platform_commission' => '10',
            'transaction_currency' => 'XOF',
            'minimum_transaction_amount' => '5000',

            'max_image_size' => '2048', // en Ko
            'allowed_image_formats' => 'jpg,jpeg,png,webp',

            'seo_title' => 'Creatize - Plateforme créateurs & annonceurs',
            'seo_description' => 'Creatize est une plateforme de mise en relation entre créateurs de contenu et annonceurs.',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}