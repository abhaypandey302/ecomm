<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'description' => 'Electronic devices and gadgets including smartphones, laptops, tablets, and accessories.'],
            ['name' => 'Clothing', 'slug' => 'clothing', 'description' => 'Fashion apparel including shirts, pants, dresses, and footwear for all occasions.'],
            ['name' => 'Home & Garden', 'slug' => 'home-garden', 'description' => 'Home improvement, furniture, and garden supplies for your living spaces.'],
            ['name' => 'Sports & Outdoors', 'slug' => 'sports-outdoors', 'description' => 'Sports equipment, outdoor gear, fitness accessories, and camping supplies.'],
            ['name' => 'Books & Media', 'slug' => 'books-media', 'description' => 'Books, music, movies, and entertainment media for all interests.'],
            ['name' => 'Health & Beauty', 'slug' => 'health-beauty', 'description' => 'Personal care, cosmetics, wellness products, and health supplements.'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('Categories seeded successfully.');
    }
}