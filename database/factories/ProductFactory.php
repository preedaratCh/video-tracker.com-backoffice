<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        return [
            'name_th' => $this->faker->words(3, true) . ' (TH)',
            'name_en' => $this->faker->words(3, true) . ' (EN)', 
            'description_th' => $this->faker->words(10, true) . ' (TH)',
            'description_en' => $this->faker->words(10, true) . ' (EN)',
            'owner_name_th' => $this->faker->name() . ' (TH)',
            'owner_name_en' => $this->faker->name() . ' (EN)',
            'phone_number' => $this->faker->phoneNumber(),
            'address_th' => $this->faker->address() . ' (TH)',
            'address_en' => $this->faker->address() . ' (EN)',
            'social_media_url' => $this->faker->url(),
            'sequence' => Product::max('sequence') + 1,
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now')
        ];
    }
}
