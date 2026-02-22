<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductImageFactory extends Factory
{
    protected $model = ProductImage::class;

    public function definition()
    {
        $random = rand(1, 100);
        $image_url = "https://picsum.photos/600/400?random={$random}";

        return [
            'product_id' => rand(Product::min('id'), Product::max('id')),
            'image_url' => $image_url,
            's3_key' => '',
            'sequence' => ProductImage::max('sequence') + 1,
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now')
        ];
    }
}
