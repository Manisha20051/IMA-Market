<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', '!=', User::ROLE_SUPER_ADMIN)->get();
        if ($users->isEmpty()) return;

        $reviews = [
            ['rating' => 5, 'title' => 'Absolutely love it!', 'body' => 'The quality is amazing and it fits perfectly. Will definitely buy again!'],
            ['rating' => 5, 'title' => 'Excellent product', 'body' => 'Exceeded my expectations. Fast delivery and great packaging too.'],
            ['rating' => 4, 'title' => 'Very good quality', 'body' => 'Good product overall. The fabric is soft and comfortable. Slightly different shade than shown in photo.'],
            ['rating' => 4, 'title' => 'Happy with my purchase', 'body' => 'Arrived quickly and looks exactly as described. Good value for money.'],
            ['rating' => 3, 'title' => 'Decent product', 'body' => 'Average quality. Nothing special but does the job.'],
            ['rating' => 5, 'title' => 'Perfect!', 'body' => 'This is exactly what I was looking for. Premium quality at a great price.'],
            ['rating' => 4, 'title' => 'Good buy', 'body' => 'Comfortable and stylish. Size was accurate as per the chart.'],
            ['rating' => 5, 'title' => 'Highly recommend', 'body' => 'Bought this as a gift and the recipient loved it. Will buy more.'],
            ['rating' => 4, 'title' => 'Great value', 'body' => 'For the price, this is really good quality. No complaints.'],
            ['rating' => 3, 'title' => 'Okay product', 'body' => 'Product is okay. Delivery was fast though.'],
        ];

        $products = Product::inRandomOrder()->take(100)->get();

        foreach ($products as $product) {
            $count = rand(2, 5);
            for ($i = 0; $i < $count; $i++) {
                $review = $reviews[array_rand($reviews)];
                $user = $users->random();

                ProductReview::firstOrCreate(
                    ['product_id' => $product->id, 'user_id' => $user->id],
                    [
                        'rating' => $review['rating'],
                        'title' => $review['title'],
                        'body' => $review['body'],
                        'is_approved' => true,
                        'verified_purchase' => (bool) rand(0, 1),
                        'helpful_count' => rand(0, 25),
                    ]
                );
            }
        }
    }
}
