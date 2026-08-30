<?php

namespace Database\Seeders;

use App\Models\Produit;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Produit::create([
            'nom' => 'T-shirt Digital',
            'slug' => 't-shirt-digital',
            'description' => 'T-shirt personnalisé pour les passionnés du digital.',
            'prix' => 1500,
            'stock' => 20,
            'est_visible' => true,
        ]);

        Produit::create([
            'nom' => 'Mug personnalisé',
            'slug' => 'mug-personnalise',
            'description' => 'Mug personnalisé pour entreprise ou événement.',
            'prix' => 1000,
            'stock' => 12,
            'est_visible' => true,
        ]);

        Produit::create([
            'nom' => 'Carnet professionnel',
            'slug' => 'carnet-professionnel',
            'description' => 'Carnet pratique pour prendre des notes au quotidien.',
            'prix' => 800,
            'stock' => 0,
            'est_visible' => false,
        ]);
    }
}