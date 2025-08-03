<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FollowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = User::where('role', 'student')->get();
        $users = User::where('role','!=','admin')->get();

        foreach ($students as $student) {
            $usersToFollow = $users->random(rand(0,30));
            foreach ($usersToFollow as $userToFollow) {

                DB::table('follows')->updateOrInsert(
                    [
                        'follower_id' => $student->id,
                        'followed_id' => $userToFollow->id,
                    ],
                    [
                        'created_at' => $time = Carbon::now()->subDays(rand(1, 960)),
                        'updated_at' => $time,
                    ]
                );
            }

        }
    }
}
