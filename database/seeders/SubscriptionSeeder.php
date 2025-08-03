<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = User::where('role', 'student')->get();
        $courses = Course::all();

        foreach ($students as $student) {

            $coursesToSubscribe = $courses->random(rand(0, 20));

            foreach ($coursesToSubscribe as $course) {

                Subscription::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'course_id' => $course->id,
                    ],
                    [
                        'amount' => $course->price,
                        'teacher_earning' => $course->price * 0.3,
                        'platform_earning' => $course->price * 0.7,
                        'subscribed_at' => Carbon::now()->subDays(rand(1, 960)),
                    ]
                );
            }
        }
    }
}
