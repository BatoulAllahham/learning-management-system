<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for($i = 1; $i <= 20; $i++){
            User::create([
                'username' => "Maher Alhalaki $i",
                'email' => "maherki$i@gmail.com",
                'password' =>bcrypt("000000"),
                'role' => "student",
                'email_verified_at' => Carbon::now()
            ]);
        }
    }
}
