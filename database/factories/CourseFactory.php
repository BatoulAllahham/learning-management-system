<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Course;
use App\Models\Tag;
use App\Models\User;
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
        return [
            'teacher_id' => $teacher->id,
            'category_id' => Category::inRandomOrder()->first()->id ?? 1,
            'title' => $this->faker->sentence(3),
            'requirements_to_start' => $this->faker->paragraph(),
            'description' => $this->faker->paragraph(),
            'is_free' => $isFree = $this->faker->boolean(),
            'price' => $isFree ? null : $this->faker->randomFloat(2, 10, 100),
            'course_duration' => $this->faker->time('H:i:s'),
            'subscribers_count' => $this->faker->numberBetween(0, 1000),
            'student_completed_count' => $this->faker->numberBetween(0, 1000),
            'status' => $this->faker->randomElement(['complete', 'incomplete']),
            'rating' => $this->faker->randomFloat(1, 1, 5),
            'rating_count' => $this->faker->numberBetween(0, 1000),
            'image_url' => $this->faker->imageUrl(),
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
