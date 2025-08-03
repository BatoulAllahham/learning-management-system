<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'avatar_url' => 'https://res.cloudinary.com/dqf3h5hcs/image/upload/v1754198165/premium_photo-1689977927774-401b12d137d6_uckeje.jpg',
            'birth_date' => $this->faker->date(),
            'bio' => $this->faker->text(),
        ];
    }
}
