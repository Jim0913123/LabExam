<?php

namespace Database\Seeders;

use App\Models\Rice;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Rice::create([
            'name' => 'Sinandomeng Rice',
            'price' => 50,
            'stock' => 1000,
            'description' => 'Premium white rice with excellent taste and nutrition'
        ]);

        Rice::create([
            'name' => 'Jasmine Rice',
            'price' => 60,
            'stock' => 800,
            'description' => 'Fragrant jasmine rice perfect for daily meals'
        ]);

        Rice::create([
            'name' => 'Brown Rice',
            'price' => 55,
            'stock' => 600,
            'description' => 'Nutritious whole grain brown rice'
        ]);

        Rice::create([
            'name' => 'Sticky Rice',
            'price' => 65,
            'stock' => 400,
            'description' => 'Traditional sticky rice for special occasions'
        ]);

        Rice::create([
            'name' => 'Basmati Rice',
            'price' => 75,
            'stock' => 500,
            'description' => 'Long grain basmati rice for biryani and pilau dishes'
        ]);
    }
}
