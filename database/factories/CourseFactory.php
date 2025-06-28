<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Course;
use App\Models\Tag;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $teacher = User::where('role', 'teacher')->inRandomOrder()->first();
        $timestamp = Carbon::now()->subDays(rand(1, 30));
        return [
            'teacher_id' => $teacher->id,
            'category_id' => Category::inRandomOrder()->first()->id ?? 1,
            'title' => $this->faker->sentence(3),
            'requirements_to_start' => $this->faker->paragraph(),
            'description' => $this->faker->paragraph(),
            'is_free' => $isFree = $this->faker->boolean(),
            'price' => $isFree ? 0 : $this->faker->randomFloat(2, 10, 100),
            'student_completed_count' => $this->faker->numberBetween(0, 1000),
            'status' => $this->faker->randomElement(['completed', 'incomplete']),
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dqf3h5hcs/image/upload/v1751095856/LARAVEL-11-OFFICIALLY-RELEASED_-_2_rdpcxt.png',
            'created_at' => $timestamp,
            'updated_at' => $timestamp
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Course $course) {
            $tags = Tag::inRandomOrder()->take(rand(1, 3))->get();
            $course->tags()->sync($tags->pluck('id'));
        });
    }
}
