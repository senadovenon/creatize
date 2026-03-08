<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Catégories de campagnes
            ['name' => 'Beauté', 'type' => 'campaign_category', 'sort_order' => 1],
            ['name' => 'Mode', 'type' => 'campaign_category', 'sort_order' => 2],
            ['name' => 'Tech', 'type' => 'campaign_category', 'sort_order' => 3],
            ['name' => 'Food', 'type' => 'campaign_category', 'sort_order' => 4],
            ['name' => 'Gaming', 'type' => 'campaign_category', 'sort_order' => 5],
            ['name' => 'Éducation', 'type' => 'campaign_category', 'sort_order' => 6],

            // Plateformes
            ['name' => 'Instagram', 'type' => 'platform', 'sort_order' => 1],
            ['name' => 'TikTok', 'type' => 'platform', 'sort_order' => 2],
            ['name' => 'YouTube', 'type' => 'platform', 'sort_order' => 3],
            ['name' => 'Facebook', 'type' => 'platform', 'sort_order' => 4],

            // Types de contenus
            ['name' => 'Post', 'type' => 'content_type', 'sort_order' => 1],
            ['name' => 'Story', 'type' => 'content_type', 'sort_order' => 2],
            ['name' => 'Reel', 'type' => 'content_type', 'sort_order' => 3],
            ['name' => 'Vidéo', 'type' => 'content_type', 'sort_order' => 4],
            ['name' => 'Live', 'type' => 'content_type', 'sort_order' => 5],

            // Secteurs annonceurs
            ['name' => 'E-commerce', 'type' => 'advertiser_sector', 'sort_order' => 1],
            ['name' => 'Agence', 'type' => 'advertiser_sector', 'sort_order' => 2],
            ['name' => 'Marque', 'type' => 'advertiser_sector', 'sort_order' => 3],
            ['name' => 'Startup', 'type' => 'advertiser_sector', 'sort_order' => 4],

            // Pays / zones
            ['name' => 'Bénin', 'type' => 'country_zone', 'sort_order' => 1],
            ['name' => 'Togo', 'type' => 'country_zone', 'sort_order' => 2],
            ['name' => 'Côte d’Ivoire', 'type' => 'country_zone', 'sort_order' => 3],
            ['name' => 'Sénégal', 'type' => 'country_zone', 'sort_order' => 4],
            ['name' => 'Cameroun', 'type' => 'country_zone', 'sort_order' => 5],
            ['name' => 'Burkina Faso', 'type' => 'country_zone', 'sort_order' => 6],
            ['name' => 'Mali', 'type' => 'country_zone', 'sort_order' => 7],
            ['name' => 'Niger', 'type' => 'country_zone', 'sort_order' => 8],
            ['name' => 'Guinée', 'type' => 'country_zone', 'sort_order' => 9],
            ['name' => 'Zone UEMOA', 'type' => 'country_zone', 'sort_order' => 10],
            ['name' => 'Afrique francophone', 'type' => 'country_zone', 'sort_order' => 11],
        ];

        foreach ($items as $item) {
            Category::updateOrCreate(
                [
                    'slug' => Str::slug($item['name'] . '-' . $item['type']),
                ],
                [
                    'name' => $item['name'],
                    'type' => $item['type'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}