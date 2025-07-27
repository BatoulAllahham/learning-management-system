<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $course = Course::create([
            'teacher_id' => 2,
            'category_id' => 1,
            'title' => 'PHP for Beginners',
            'requirements_to_start' => 'Basic knowledge of basic programming ,HTML and Css.',
            'description' => 'A practical course that introduces you to the fundamentals of PHP programming.',
            'is_free' => false,
            'price' => 49.99,
            'student_completed_count' => 0,
            'status' => 'incomplete',
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dqf3h5hcs/image/upload/v1751071735/Screenshot_167_sv4tba.png',
        ]);

        $lessons = [
            [
                'title' => 'Introduction to PHP',
                'description' => 'Learn what PHP is, where it is used, and how to set up your environment.',
                'video_url' => 'https://res.cloudinary.com/dqf3h5hcs/video/upload/v1750876641/Learn_PHP_8_In_Arabic_2022_-__001_-_Introduction_And_Important_Information_720P_HD_x2oz4k.mp4',
                'video_duration' => 448,
                'image_url' => 'https://res.cloudinary.com/dqf3h5hcs/image/upload/v1751071743/Screenshot_166_rztz0w.png',
                'is_free' => true,
            ],
            [
                'title' => 'Whats new and how you study the course',
                'description' => 'Whats new and how you study the course.',
                'video_url' => 'https://res.cloudinary.com/dqf3h5hcs/video/upload/v1750875210/Learn_PHP_8_In_Arabic_2022_-__002_-_What_Is_New_And_How_To_Study_The_Course_720P_HD_gmqoa3.mp4',
                'video_duration' => 384,
                'image_url' => 'https://res.cloudinary.com/dqf3h5hcs/image/upload/v1751094238/Screenshot_168_c8mrop.png',
                'is_free' => false,
            ],
            [
                'title' => 'Install php ',
                'description' => 'Install php & Prepare environment.',
                'video_url' => 'https://res.cloudinary.com/dqf3h5hcs/video/upload/v1750877138/Learn_PHP_8_In_Arabic_2022_-__003_-_Install_PHP_And_Prepare_Environment_To_Work_720P_HD_qgevoh.mp4',
                'video_duration' => 707,
                'image_url' => 'https://res.cloudinary.com/dqf3h5hcs/image/upload/v1751094239/Screenshot_169_kbpm3m.png',
                'is_free' => false,
            ],
            [
                'title' => 'Php Tags.',
                'description' => 'Php Tags & Instruction separation.',
                'video_url' => 'https://res.cloudinary.com/dqf3h5hcs/video/upload/v1750877789/Learn_PHP_8_In_Arabic_2022_-__004_-_PHP_Tags_And_Instructions_Separation_720P_HD_ozubbo.mp4',
                'video_duration' => 551,
                'image_url' => 'https://res.cloudinary.com/dqf3h5hcs/image/upload/v1751094240/Screenshot_170_w9ngot.png',
                'is_free' => false,
            ],
        ];

        foreach ($lessons as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course->id]));
        }
    }

}
