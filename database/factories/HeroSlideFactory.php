<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

class HeroSlideFactory extends Factory
{
    protected $model = HeroSlide::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'title'            => $this->faker->sentence(3),
            'description'      => $this->faker->paragraph(2),
            'thumbnail_title'  => $this->faker->word(),
            'background_image' => 'slide_bg.jpg',
            'thumbnail_image'  => 'slide_thumb.jpg',
            'cta_text'         => 'Explore More',
            'cta_url'          => '#',
            'sort_order'       => $this->faker->numberBetween(1, 10),
            'is_active'        => true,
        ];
    }
}
