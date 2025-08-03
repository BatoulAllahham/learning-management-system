<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (range(2, 10) as $userId) {

            $user = User::find($userId);
            if (!$user) continue;

            $count = rand(1, 10);

            Post::factory()->count($count)->create([
                'user_id' => $userId,
            ]);
        }
    }
}
