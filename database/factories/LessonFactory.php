<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::inRandomOrder()->first()->id ?? 1,
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'video_url' => 'public/storage/lessons/videos/5553.mp4',
            'video_duration' => $this->faker->numberBetween(60, 7200),
            'image_url' => 'public/storage/lessons/images/5552.png',
            'is_free' => $this->faker->boolean(),
            'status' => $this->faker->randomElement(['pending', 'acceptable', 'unacceptable']),
            'lesson_order' => $this->faker->numberBetween(1, 20),
        ];
    }
}
