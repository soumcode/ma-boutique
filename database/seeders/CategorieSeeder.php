<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            'Informatique',
            'Électronique',
            'Maison',
            'Vêtements',
        ] as $nom) {
            Categorie::firstOrCreate([
                'nom' => $nom,
            ]);
        }
    }
}
