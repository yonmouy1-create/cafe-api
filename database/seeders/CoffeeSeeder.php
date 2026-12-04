<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class CoffeeSeeder extends Seeder
{
    public function run(): void
    {
        $coffee = Category::create(['name' => 'Coffee', 'description' => 'Hot and iced coffee']);
        $tea = Category::create(['name' => 'Tea', 'description' => 'Various teas']);
        $dessert = Category::create(['name' => 'Dessert', 'description' => 'Cakes and snacks']);

        $items = [
            [$coffee, 'Iced Latte', 2.50],
            [$coffee, 'Americano', 2.00],
            [$coffee, 'Cappuccino', 2.75],
            [$tea, 'Green Tea', 1.50],
            [$tea, 'Milk Tea', 2.00],
            [$dessert, 'Cheesecake', 3.00],
            [$dessert, 'Croissant', 1.80],
        ];

        foreach ($items as [$category, $name, $price]) {
            MenuItem::create([
                'category_id' => $category->id,
                'name' => $name,
                'price' => $price,
            ]);
        }
    }
}