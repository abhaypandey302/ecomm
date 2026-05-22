<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Electronics (category_id: 1)
            ['category_id' => 1, 'name' => 'Wireless Bluetooth Headphones', 'sku' => 'SKU-ELEC001', 'description' => 'Premium wireless headphones with active noise cancellation, 30-hour battery life, and crystal-clear sound quality. Perfect for music lovers and professionals.', 'price' => 149.99, 'compare_price' => 199.99, 'stock' => 50],
            ['category_id' => 1, 'name' => 'Smart Watch Pro', 'sku' => 'SKU-ELEC002', 'description' => 'Advanced smartwatch with heart rate monitoring, GPS tracking, water resistance up to 50m, and 7-day battery life.', 'price' => 299.99, 'compare_price' => 399.99, 'stock' => 35],
            ['category_id' => 1, 'name' => 'Portable Power Bank 20000mAh', 'sku' => 'SKU-ELEC003', 'description' => 'High-capacity power bank with fast charging support. Charges 3 devices simultaneously.', 'price' => 45.99, 'compare_price' => 59.99, 'stock' => 100],
            ['category_id' => 1, 'name' => 'USB-C Hub 7-in-1', 'sku' => 'SKU-ELEC004', 'description' => 'Multi-port USB-C hub with HDMI, USB-A, SD card reader, and Ethernet port.', 'price' => 59.99, 'compare_price' => 79.99, 'stock' => 2],

            // Clothing (category_id: 2)
            ['category_id' => 2, 'name' => 'Classic Denim Jacket', 'sku' => 'SKU-CLTH001', 'description' => 'Timeless denim jacket with a modern fit. Features classic button closure and chest pockets.', 'price' => 89.99, 'compare_price' => 119.99, 'stock' => 40],
            ['category_id' => 2, 'name' => 'Premium Cotton T-Shirt', 'sku' => 'SKU-CLTH002', 'description' => 'Ultra-soft organic cotton t-shirt. Breathable fabric, relaxed fit, available in multiple colors.', 'price' => 29.99, 'compare_price' => 39.99, 'stock' => 200],
            ['category_id' => 2, 'name' => 'Running Shoes Pro', 'sku' => 'SKU-CLTH003', 'description' => 'Lightweight running shoes with responsive cushioning, breathable mesh upper, and durable rubber outsole.', 'price' => 129.99, 'compare_price' => 169.99, 'stock' => 60],
            ['category_id' => 2, 'name' => 'Winter Wool Sweater', 'sku' => 'SKU-CLTH004', 'description' => 'Warm wool-blend sweater perfect for cold weather. Classic crew neck design.', 'price' => 79.99, 'compare_price' => 99.99, 'stock' => 45],

            // Home & Garden (category_id: 3)
            ['category_id' => 3, 'name' => 'Ergonomic Office Chair', 'sku' => 'SKU-HOME001', 'description' => 'Premium ergonomic chair with lumbar support, adjustable armrests, and breathable mesh back.', 'price' => 349.99, 'compare_price' => 449.99, 'stock' => 25],
            ['category_id' => 3, 'name' => 'LED Desk Lamp with USB', 'sku' => 'SKU-HOME002', 'description' => 'Modern LED desk lamp with adjustable brightness, eye-care technology, and USB charging port.', 'price' => 49.99, 'compare_price' => 64.99, 'stock' => 4],
            ['category_id' => 3, 'name' => 'Indoor Plant Pot Set', 'sku' => 'SKU-HOME003', 'description' => 'Set of 3 ceramic plant pots in modern design. Includes drainage holes and bamboo saucers.', 'price' => 39.99, 'compare_price' => 49.99, 'stock' => 90],
            ['category_id' => 3, 'name' => 'Memory Foam Pillow', 'sku' => 'SKU-HOME004', 'description' => 'Queen size memory foam pillow with cooling gel infusion. Provides optimal support.', 'price' => 59.99, 'compare_price' => 79.99, 'stock' => 0],

            // Sports & Outdoors (category_id: 4)
            ['category_id' => 4, 'name' => 'Yoga Mat Premium', 'sku' => 'SKU-SPRT001', 'description' => 'Extra thick yoga mat with non-slip surface. Eco-friendly material, 6mm thickness.', 'price' => 45.99, 'compare_price' => 59.99, 'stock' => 100],
            ['category_id' => 4, 'name' => 'Adjustable Dumbbells Set', 'sku' => 'SKU-SPRT002', 'description' => 'Space-saving adjustable dumbbells ranging from 5-52.5 lbs. Quick-change weight system.', 'price' => 299.99, 'compare_price' => 399.99, 'stock' => 3],
            ['category_id' => 4, 'name' => 'Camping Tent 4-Person', 'sku' => 'SKU-SPRT003', 'description' => 'Waterproof camping tent with easy setup. Features mesh windows, rainfly, and spacious interior.', 'price' => 159.99, 'compare_price' => 199.99, 'stock' => 0],
            ['category_id' => 4, 'name' => 'Insulated Water Bottle', 'sku' => 'SKU-SPRT004', 'description' => '32oz stainless steel water bottle keeps drinks cold 24hrs or hot 12hrs.', 'price' => 34.99, 'compare_price' => 44.99, 'stock' => 150],

            // Books & Media (category_id: 5)
            ['category_id' => 5, 'name' => 'The Art of Programming', 'sku' => 'SKU-BOOK001', 'description' => 'Comprehensive guide to modern software development practices, design patterns, and clean code principles.', 'price' => 49.99, 'compare_price' => 59.99, 'stock' => 60],
            ['category_id' => 5, 'name' => 'Wireless Earbuds Pro', 'sku' => 'SKU-BOOK002', 'description' => 'True wireless earbuds with active noise cancellation, transparency mode, and 8-hour battery life.', 'price' => 179.99, 'compare_price' => 229.99, 'stock' => 55],
            ['category_id' => 5, 'name' => 'Bluetooth Speaker Portable', 'sku' => 'SKU-BOOK003', 'description' => 'Waterproof portable speaker with 360-degree sound, 20-hour battery.', 'price' => 69.99, 'compare_price' => 89.99, 'stock' => 85],
            ['category_id' => 5, 'name' => 'Cooking Masterclass Book', 'sku' => 'SKU-BOOK004', 'description' => 'Award-winning cookbook with 200+ recipes, step-by-step photos, and techniques from professional chefs.', 'price' => 35.99, 'compare_price' => 45.99, 'stock' => 75],

            // Health & Beauty (category_id: 6)
            ['category_id' => 6, 'name' => 'Organic Face Moisturizer', 'sku' => 'SKU-BEAU001', 'description' => 'Natural face cream with vitamin E and aloe vera. Hydrates skin and reduces fine lines.', 'price' => 28.99, 'compare_price' => 38.99, 'stock' => 120],
            ['category_id' => 6, 'name' => 'Essential Oil Diffuser', 'sku' => 'SKU-BEAU002', 'description' => 'Ultrasonic aromatherapy diffuser with color-changing LED lights and auto shut-off.', 'price' => 39.99, 'compare_price' => 49.99, 'stock' => 90],
            ['category_id' => 6, 'name' => 'Fitness Tracker Band', 'sku' => 'SKU-BEAU003', 'description' => 'Slim fitness tracker with heart rate monitor, step counter, sleep tracking.', 'price' => 49.99, 'compare_price' => 69.99, 'stock' => 65],
            ['category_id' => 6, 'name' => 'Hair Care Kit Premium', 'sku' => 'SKU-BEAU004', 'description' => 'Complete hair care set with shampoo, conditioner, and serum. Sulfate-free formula.', 'price' => 44.99, 'compare_price' => 59.99, 'stock' => 1],
        ];

        foreach ($products as $data) {
            Product::create($data);
        }

        $this->command->info('Products seeded successfully.');
    }
}
