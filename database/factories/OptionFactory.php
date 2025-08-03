<?php

namespace Database\Factories;

use App\Models\Option;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Option>
 */
class OptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Option::class;

    public function definition()
    {
        return [
            'option_text' => $this->faker->words(3, true),
            'is_correct' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
