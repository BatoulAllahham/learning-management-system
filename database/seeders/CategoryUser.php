<?php

namespace Database\Seeders;


use App\Models\Category;
use App\Models\User;
use App\Models\UserCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoryUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::query()->where('role','!=','admin')->get();
        $categories = Category::query()->get();

        foreach ($users as $user) {
            $categoriesUseer = $categories->random(rand(1,4));

            foreach ($categoriesUseer as $category) {
                UserCategory::updateOrCreate([
                    'user_id' => $user->id,
                    'category_id' => $category->id,
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ]);
            }
        }
    }
}
