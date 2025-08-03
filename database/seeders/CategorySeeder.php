<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //1
        Category::create([
            'name' => 'Backend'
        ]);


        //2
        Category::create([
            'name' => 'Frontend'
        ]);


        //3
        Category::create([
            'name' => 'Mobile app development'
        ]);

        //4
        Category::create([
            'name' => 'Marketing'
        ]);

        //5
        Category::create([
            'name' => 'Graphic design'
        ]);

        //6
        Category::create([
            'name' => 'UI/UX Design'
        ]);

        //7
        Category::create([
            'name' => 'Photography'
        ]);

        //8
        Category::create([
            'name' => 'Data science'
        ]);

        //9
        Category::create([
            'name' => 'Machine learning'
        ]);

        //10
        Category::create([
            'name' => 'Video editing'
        ]);


    }
}
