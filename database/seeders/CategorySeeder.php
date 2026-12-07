<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Bagues',
                'description' => 'Découvrez notre collection de bagues élégantes et raffinées pour toutes les occasions.',
            ],
            [
                'name' => 'Colliers',
                'description' => 'Une sélection de colliers délicats, pendentifs et chaînes pour sublimer votre style.',
            ],
            [
                'name' => 'Bracelets',
                'description' => 'Des bracelets modernes et intemporels pour apporter une touche d’élégance.',
            ],
            [
                'name' => 'Boucles d’oreilles',
                'description' => 'Des boucles d’oreilles élégantes, des créoles classiques aux modèles délicats.',
            ],
            [
                'name' => 'Parures',
                'description' => 'Des ensembles de bijoux harmonieux pour vos événements et occasions spéciales.',
            ],
            [
                'name' => 'Montres',
                'description' => 'Une collection de montres élégantes alliant style et fonctionnalité.',
            ],
            [
                'name' => 'Bijoux pour hommes',
                'description' => 'Des bijoux masculins au design moderne et intemporel.',
            ],
            [
                'name' => 'Bijoux personnalisés',
                'description' => 'Des bijoux personnalisables pour offrir un cadeau unique et personnel.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
