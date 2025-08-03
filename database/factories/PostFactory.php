<?php

namespace Database\Factories;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $mediaTypes = ['video', 'image', 'text'];
        $mediaType = $this->faker->randomElement($mediaTypes);

        $mediaUrl = null;
        if ($mediaType !== 'text') {
            $mediaUrl = $mediaType === 'video'
                ? 'https://res.cloudinary.com/dqf3h5hcs/video/upload/v1754228449/video_2025-08-03_16-39-49_mksjd2.mp4'
                : 'https://res.cloudinary.com/dqf3h5hcs/image/upload/v1754228613/1280w-UUhMfD57Y4I_h8fssp.webp';
        }

        return [
            'title' => $this->faker->sentence(),
            'content' => $this->faker->paragraph(3, true),
            'media_url' => $mediaUrl,
            'media_types' => $mediaType,
            'created_at' => $time = Carbon::now()->subDays(rand(1, 960)),
            'updated_at' => $time,
        ];
    }
}
