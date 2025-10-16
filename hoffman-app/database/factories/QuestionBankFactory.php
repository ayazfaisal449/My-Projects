<?php

namespace Database\Factories;

use App\Models\QuestionBank;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionBankFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'question' => $this->faker->sentence(),
            'answer' => $this->faker->sentence(),
            'option2' => $this->faker->sentence(),
            'option3' => $this->faker->sentence(),
            'option4' => $this->faker->sentence(),
            'reference' => $this->faker->optional()->sentence(),
            'department_id' => 1, // Set department_id to 1
            'status' => 1, // Default to active
            'created_by' => $this->faker->name(),
            'deleted_at' => null, // Ensure soft delete is not set
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
