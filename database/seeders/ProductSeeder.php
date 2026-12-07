<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // BAGUES
            [
                'category' => 'Bagues',
                'name' => 'Bague Solitaire Élégance',
                'description' => 'Bague raffinée avec une pierre centrale brillante et un anneau délicat.',
                'price' => 349.00,
                'stock' => 15,
            ],
            [
                'category' => 'Bagues',
                'name' => 'Bague Anneau Doré',
                'description' => 'Anneau doré au design minimaliste, idéal pour un usage quotidien.',
                'price' => 219.00,
                'stock' => 20,
            ],
            [
                'category' => 'Bagues',
                'name' => 'Bague Éclat Cristal',
                'description' => 'Bague élégante ornée de détails lumineux pour une touche sophistiquée.',
                'price' => 279.00,
                'stock' => 12,
            ],

            // COLLIERS
            [
                'category' => 'Colliers',
                'name' => 'Collier Pendentif Cœur',
                'description' => 'Collier délicat avec pendentif en forme de cœur, parfait pour offrir.',
                'price' => 299.00,
                'stock' => 18,
            ],
            [
                'category' => 'Colliers',
                'name' => 'Chaîne Dorée Fine',
                'description' => 'Chaîne dorée élégante et discrète, facile à associer avec vos tenues.',
                'price' => 189.00,
                'stock' => 25,
            ],
            [
                'category' => 'Colliers',
                'name' => 'Collier Perle Classique',
                'description' => 'Collier inspiré de l’élégance intemporelle des perles.',
                'price' => 399.00,
                'stock' => 10,
            ],

            // BRACELETS
            [
                'category' => 'Bracelets',
                'name' => 'Bracelet Jonc Doré',
                'description' => 'Bracelet jonc au style épuré pour une allure élégante.',
                'price' => 249.00,
                'stock' => 16,
            ],
            [
                'category' => 'Bracelets',
                'name' => 'Bracelet Chaîne Délicate',
                'description' => 'Bracelet fin avec une chaîne délicate et une finition brillante.',
                'price' => 179.00,
                'stock' => 22,
            ],
            [
                'category' => 'Bracelets',
                'name' => 'Bracelet Perles Élégance',
                'description' => 'Bracelet composé de perles décoratives pour un style raffiné.',
                'price' => 229.00,
                'stock' => 14,
            ],

            // BOUCLES D’OREILLES
            [
                'category' => 'Boucles d’oreilles',
                'name' => 'Créoles Dorées',
                'description' => 'Créoles classiques au fini doré, adaptées aux looks quotidiens.',
                'price' => 199.00,
                'stock' => 20,
            ],
            [
                'category' => 'Boucles d’oreilles',
                'name' => 'Puces Cristal',
                'description' => 'Petites boucles d’oreilles ornées de cristaux lumineux.',
                'price' => 149.00,
                'stock' => 24,
            ],
            [
                'category' => 'Boucles d’oreilles',
                'name' => 'Boucles Goutte Élégantes',
                'description' => 'Boucles d’oreilles pendantes au design délicat pour les occasions spéciales.',
                'price' => 269.00,
                'stock' => 11,
            ],

            // PARURES
            [
                'category' => 'Parures',
                'name' => 'Parure Éclat Doré',
                'description' => 'Ensemble harmonieux comprenant un collier et des boucles d’oreilles assorties.',
                'price' => 599.00,
                'stock' => 8,
            ],
            [
                'category' => 'Parures',
                'name' => 'Parure Perles Classiques',
                'description' => 'Ensemble élégant de bijoux inspirés de la beauté intemporelle des perles.',
                'price' => 749.00,
                'stock' => 6,
            ],
            [
                'category' => 'Parures',
                'name' => 'Parure Cristal Lumière',
                'description' => 'Parure raffinée avec des détails brillants pour les événements élégants.',
                'price' => 679.00,
                'stock' => 7,
            ],

            // MONTRES
            [
                'category' => 'Montres',
                'name' => 'Montre Classique Dorée',
                'description' => 'Montre élégante avec bracelet doré et cadran au design classique.',
                'price' => 899.00,
                'stock' => 9,
            ],
            [
                'category' => 'Montres',
                'name' => 'Montre Minimaliste',
                'description' => 'Montre au cadran épuré et au bracelet fin pour un style moderne.',
                'price' => 749.00,
                'stock' => 12,
            ],
            [
                'category' => 'Montres',
                'name' => 'Montre Élégance Argentée',
                'description' => 'Montre raffinée avec finition argentée et design intemporel.',
                'price' => 829.00,
                'stock' => 8,
            ],

            // BIJOUX POUR HOMMES
            [
                'category' => 'Bijoux pour hommes',
                'name' => 'Bracelet Homme Acier',
                'description' => 'Bracelet masculin en acier au design moderne et résistant.',
                'price' => 299.00,
                'stock' => 15,
            ],
            [
                'category' => 'Bijoux pour hommes',
                'name' => 'Chaîne Homme Argentée',
                'description' => 'Chaîne masculine au style sobre et élégant.',
                'price' => 349.00,
                'stock' => 12,
            ],
            [
                'category' => 'Bijoux pour hommes',
                'name' => 'Bracelet Cuir Homme',
                'description' => 'Bracelet en cuir au style décontracté avec une finition soignée.',
                'price' => 229.00,
                'stock' => 10,
            ],

            // BIJOUX PERSONNALISÉS
            [
                'category' => 'Bijoux personnalisés',
                'name' => 'Collier Initiale',
                'description' => 'Collier avec pendentif en forme d’initiale pour un bijou personnel.',
                'price' => 329.00,
                'stock' => 10,
            ],
            [
                'category' => 'Bijoux personnalisés',
                'name' => 'Bracelet Prénom',
                'description' => 'Bracelet personnalisable avec un prénom ou un mot de votre choix.',
                'price' => 279.00,
                'stock' => 8,
            ],
            [
                'category' => 'Bijoux personnalisés',
                'name' => 'Collier Message',
                'description' => 'Collier personnalisable avec une inscription courte et symbolique.',
                'price' => 359.00,
                'stock' => 7,
            ],
        ];

        foreach ($products as $product) {
            $category = Category::where('name', $product['category'])->firstOrFail();

            Product::updateOrCreate(
                ['name' => $product['name']],
                [
                    'category_id' => $category->id,
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                ]
            );
        }
    }
}
