<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook',   'price' => 1.50, 'stock' => 20],
            ['name' => 'Pen',        'price' => 0.25, 'stock' => 50],
            ['name' => 'Folder',     'price' => 0.75, 'stock' => 12],
            ['name' => 'Ruler',      'price' => 0.50, 'stock' => 15],
            ['name' => 'Calculator', 'price' => 6.00, 'stock' => 5],
        ];

        foreach ($items as $item) {
            Item::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}