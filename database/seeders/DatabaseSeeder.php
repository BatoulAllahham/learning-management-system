<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Profile;
use App\Models\Subscription;
use App\Models\Tag;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Factories\ProfileFactory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         $this->call(StudentSeeder::class);

        $this->call(CategorySeeder::class);

         User::factory(3000)->create();

         $users = User::all();
         foreach ($users as $user) {
             Profile::factory(1)->for($user)
             ->state([
                 'user_id' => $user->id
             ])->create();
         }

        Tag::factory()->count(10)->create();

        $categories = Category::all();

        foreach ($categories as $category) {
            $lessonCount = rand(5, 25);
            Course::factory(20)->for($category)
                ->has(Lesson::factory($lessonCount), 'lessons')->create();
        }

        foreach ($categories as $category) {
            $lessonCount = rand(5, 25);
            Course::factory(10)->for($category)
                ->state([
                    'teacher_id' => 2
                ])
                ->has(Lesson::factory($lessonCount), 'lessons')->create();
        }

        foreach ($categories as $category) {
            $lessonCount = rand(5, 20);
            Course::factory(11)->for($category)
                ->state([
                    'teacher_id' => 3
                ])
                ->has(Lesson::factory($lessonCount), 'lessons')->create();
        }

        $this->call(CommissionSeeder::class);


      //  Subscription::factory()->count(20000)->create();

        $this->call([
            CourseSeeder::class,
            SubscriptionSeeder::class,
            RatingSeeder::class,
            FollowTeacherSeeder::class,
            FollowSeeder::class,
            QuizSeeder::class,
            PostSeeder::class,
            CategoryUser::class ,

        ]);


//        User::factory()->create([
//            'name' => 'Test User',
//            'email' => 'test@example.com',
//        ]);
    }
}
