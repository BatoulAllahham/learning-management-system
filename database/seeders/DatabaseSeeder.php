<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Subscription;
use App\Models\Tag;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         $this->call(StudentSeeder::class);

         User::factory(3000)->create();

        Tag::factory()->count(10)->create();

        Category::factory(10)->has(Course::factory(20)->has(Lesson::factory(20), 'lessons'))
            ->create();

        $this->call(CommissionSeeder::class);


      //  Subscription::factory()->count(20000)->create();

        $this->call([
            SubscriptionSeeder::class,
            RatingSeeder::class,
            CourseSeeder::class,
        ]);


//        User::factory()->create([
//            'name' => 'Test User',
//            'email' => 'test@example.com',
//        ]);
    }
}
