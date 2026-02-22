<?php

namespace Database\Factories;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class NewsFactory extends Factory
{
    protected $model = News::class;

    public function definition()
    {
        // Generate random image URLs for cover and banner
        $randomCover = rand(1, 100);
        $randomBanner = rand(1, 100);
        
        $image_cover_url = "https://picsum.photos/600/400?random={$randomCover}";
        $image_banner_url = "https://picsum.photos/1600/900?random={$randomBanner}";
        return [
            'title_th' => 'ข่าว' . $this->faker->sentence(),
            'title_en' => $this->faker->sentence(),
            'slug' => $this->faker->slug(),
            'description_th' => $this->faker->paragraphs(10, true),
            'description_en' => $this->faker->paragraphs(10, true),
            'news_category_id' => rand(1, 3),
            'image_cover_url' => $image_cover_url,
            'image_banner_url' => $image_banner_url,
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
