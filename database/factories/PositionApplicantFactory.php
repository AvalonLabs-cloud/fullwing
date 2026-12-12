<?php

namespace Database\Factories;

use App\Models\PositionApplicant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PositionApplicant>
 */
class PositionApplicantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
            return [
            'candidate_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'position_id' => 1,
            'user_id' => 1,
            'resume_file' => 'resumes/' . fake()->uuid() . '.pdf',
            'portfolio_link' => fake()->optional(0.7)->url(),
            'cover_letter' => fake()->paragraphs(3, true),
        ];
    }
}
