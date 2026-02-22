<?php

namespace Database\Factories;

use App\Models\Schedule;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleFactory extends Factory
{
    protected $model = Schedule::class;

    public function definition()
    {
        // Generate random image URLs for cover and banner
        $randomCover = rand(1, 100);
        $randomBanner = rand(1, 100);
        
        $image_cover_url = "https://picsum.photos/600/400?random={$randomCover}";
        $image_banner_url = "https://picsum.photos/1600/900?random={$randomBanner}";
        return [
            'title_th' => 'ตารางการจัดการ' . $this->faker->sentence(),
            'title_en' => $this->faker->sentence(),
            'slug' => $this->faker->slug(),
            'description_th' => $this->faker->paragraphs(10, true),
            'description_en' => $this->faker->paragraphs(10, true),
            'schedule_category_id' => rand(1, 2),
            'image_cover_url' => $image_cover_url,
            'image_banner_url' => $image_banner_url,
            'register_url' => rand(true, false) ? $this->faker->url() : null,
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
