<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 2.50, 'stock' => 20],
            ['name' => 'Pen', 'price' => 0.75, 'stock' => 50],
            ['name' => 'Eraser', 'price' => 0.50, 'stock' => 35],
            ['name' => 'Ruler', 'price' => 1.25, 'stock' => 15],
            ['name' => 'Highlighter', 'price' => 1.80, 'stock' => 25],
        ];

        foreach ($items as $item) {
            Item::firstOrCreate(
                ['name' => $item['name']],
                [
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                ]
            );
        }
    }
}