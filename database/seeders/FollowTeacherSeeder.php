<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FollowTeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $students = User::where('role', 'student')
            ->where('id', '!=', 2)
            ->inRandomOrder()
            ->limit(700)
            ->get();

        foreach ($students as $student) {
            DB::table('follows')->updateOrInsert(
                [
                    'follower_id' => $student->id,
                    'followed_id' => 2,
                ],
                [
                    'created_at' => $time = Carbon::now()->subDays(rand(1, 960)),
                    'updated_at' => $time,
                ]
            );
        }



        $students = User::where('role', 'student')
            ->where('id', '!=', 3)
            ->inRandomOrder()
            ->limit(700)
            ->get();

        foreach ($students as $student) {
            DB::table('follows')->updateOrInsert(
                [
                    'follower_id' => $student->id,
                    'followed_id' => 3,
                ],
                [
                    'created_at' => $time = Carbon::now()->subDays(rand(1, 960)),
                    'updated_at' => $time,
                ]
            );
        }
    }
}
