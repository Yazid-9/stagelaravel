<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => "huile d'arachide",
            'references' => '#h10',
            'brand' => 'Vitalor',
            'unit_measure' => 'l',
            'price' => '1500',
            'Value' => 'FCFA',
            'description' => 'Oil',
        ]);

        Product::create([
            'name' => "lait entier",
            'references' => '#l13',
            'brand' => 'President',
            'unit_measure' => 'l',
            'price' => '600',
            'Value' => 'FCFA',
            'description' => 'Milk',
        ]);
    }
}
