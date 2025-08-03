<?php

namespace Database\Seeders;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($id = 411; $id <= 421; $id++) {
            $quiz = Quiz::create([
                'course_id' => $id,
            ]);

            for ($i = 1; $i <= 20; $i++) {
                $question = Question::factory()->create([
                    'quiz_id' => $quiz->id,
                ]);

                for ($j = 1; $j <= 4; $j++) {
                    Option::factory()->create([
                        'question_id' => $question->id,
                        'is_correct' => $j === 1 ? 1 : 0,
                    ]);
                }
            }
        }
    }
}
