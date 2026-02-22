<?php

namespace Database\Factories;

use App\Models\Entrepreneur;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EntrepreneurFactory extends Factory
{
    protected $model = Entrepreneur::class;

    public function definition()
    {
        $companyNameTh = $this->faker->company() . ' ไทย';
        $companyNameEn = $this->faker->company();

        // fack location (latitude, longitude) area thailand
        // Thailand's approximate bounds
        $latitude = $this->faker->latitude(5.613038, 20.465143); // South to North bounds
        $longitude = $this->faker->longitude(97.343396, 105.636812); // West to East bounds

        return [
            'owner_first_name_th' => $this->faker->firstNameMale() . ' ไทย',
            'owner_first_name_en' => $this->faker->firstNameMale(),
            'owner_last_name_th' => $this->faker->lastName() . ' ไทย',
            'owner_last_name_en' => $this->faker->lastName(),
            'company_name_th' => $companyNameTh,
            'company_name_en' => $companyNameEn,
            'company_address_th' => $this->faker->address() . ' ไทย',
            'company_address_en' => $this->faker->address(),
            'description_th' => $this->faker->words(10, true) . ' ไทย',
            'description_en' => $this->faker->words(10, true),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->safeEmail(),
            'website_url' => $this->faker->url(),
            'latitude' => $latitude,
            'longitude' => $longitude,
            'image_cover_url' => $this->faker->imageUrl(),
            'image_cover_s3_key' => 'entrepreneurs/covers/' . Str::random(40),
            'image_banner_url' => $this->faker->imageUrl(),
            'image_banner_s3_key' => 'entrepreneurs/banners/' . Str::random(40),
            'slug' =>   $this->faker->slug()
        ];
    }
}
