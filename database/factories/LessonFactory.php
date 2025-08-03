<?php

namespace Database\Factories;

use App\Models\Course;
use Carbon\Carbon;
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
            'video_url' => 'https://res.cloudinary.com/dqf3h5hcs/video/upload/v1751071040/_14_laravel_9_Create_invoke_Controller_720P_HD_kpi1ja.mp4',
            'video_duration' => $this->faker->numberBetween(60, 7200),
            'image_url' => 'https://res.cloudinary.com/dqf3h5hcs/image/upload/v1751091941/WhatsApp-Image-2024-02-20-at-15.35.50_3ad9c24b_zpuzq4.jpg',
            'is_free' => $this->faker->boolean(),
            'created_at' => $time = Carbon::now()->subDays(rand(1,960)),
            'updated_at' => $time
        ];
    }
}
