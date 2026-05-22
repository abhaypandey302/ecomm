<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'user')->get();
        $products = Product::all();

        $reviewTemplates = [
            ['rating' => 5, 'comment' => 'Excellent product! Exceeded my expectations. Highly recommend to everyone.'],
            ['rating' => 4, 'comment' => 'Very good quality for the price. Would buy again.'],
            ['rating' => 5, 'comment' => 'Amazing quality and fast shipping. Very satisfied!'],
            ['rating' => 4, 'comment' => 'Great product, minor issues but overall very happy.'],
            ['rating' => 5, 'comment' => 'Perfect! Exactly what I was looking for.'],
            ['rating' => 4, 'comment' => 'Good product, fast delivery. Would recommend.'],
            ['rating' => 3, 'comment' => 'Decent product, does what it says but nothing special.'],
            ['rating' => 2, 'comment' => 'Not as described. Disappointed with the quality.'],
            ['rating' => 1, 'comment' => 'Arrived damaged. Poor packaging.'],
            ['rating' => 3, 'comment' => 'Average product. Nothing remarkable.'],
            ['rating' => 5, 'comment' => 'Outstanding! Best purchase I have made this year.'],
            ['rating' => 4, 'comment' => 'Really nice product. Shipping was quick too.'],
        ];

        $reviewIndex = 0;
        foreach ($users as $user) {
            $productsForUser = $products->random(min(4, $products->count()));
            foreach ($productsForUser as $product) {
                $template = $reviewTemplates[$reviewIndex % count($reviewTemplates)];

                Review::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'rating' => $template['rating'],
                    'comment' => $template['comment'],
                    'is_approved' => rand(0, 100) > 20,
                    'created_at' => now()->subDays(rand(1, 60)),
                ]);

                $reviewIndex++;
            }
        }

        $this->command->info('Reviews seeded successfully.');
    }
}
