<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subscription>
 */
class SubscriptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $course = Course::inRandomOrder()->first() ;

        $student = User::where('role', 'student')
            ->whereDoesntHave('subscriptions', function ($query) use ($course) {
                $query->where('course_id', $course->id);
            })->inRandomOrder()->first();

        $amount = $course->price ;
        $teacher_earning = $amount * 0.3;
        $platform_earning = $amount * 0.7;

        return [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'amount' => $amount,
            'teacher_earning' => $teacher_earning,
            'platform_earning' => $platform_earning,
            'subscribed_at' => $time = Carbon::now()->subDays(rand(1, 960)),
            'created_at' => $time,
            'updated_at' => $time
        ];
    }
}
