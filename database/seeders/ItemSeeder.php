<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create([
            'name' => 'Notebook',
            'price' => 3.50,
            'stock' => 20
        ]);

        Item::create([
            'name' => 'Pen',
            'price' => 1.00,
            'stock' => 50
        ]);

        Item::create([
            'name' => 'Pencil',
            'price' => 0.50,
            'stock' => 30
        ]);

        Item::create([
            'name' => 'Eraser',
            'price' => 0.75,
            'stock' => 25
        ]);

        Item::create([
            'name' => 'Ruler',
            'price' => 1.50,
            'stock' => 15
        ]);
    }
}