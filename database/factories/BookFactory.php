<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition()
    {
        // Generate random image URL
        $randomImage = rand(1, 100);
        $image_url = "https://picsum.photos/400/600?random={$randomImage}";

        $canDownload = $this->faker->boolean(70);
        
        return [
            'title_th' => 'หนังสือ ' . $this->faker->sentence(),
            'title_en' => $this->faker->sentence(),
            'author_th' => "ชื่อผู้เขียน " . $this->faker->name(),
            'author_en' => $this->faker->name(),
            'publisher_th' => 'สำนักพิมพ์ ' . $this->faker->company(),
            'publisher_en' => $this->faker->company() . ' Publishing',
            'year' => null,
            'pdf_url' => $canDownload ? $this->faker->url() : null,
            'pdf_s3_key' => null,
            'can_download' => $canDownload, // 70% chance of being downloadable
            'image_url' => $image_url,
            'image_s3_key' => null,
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
