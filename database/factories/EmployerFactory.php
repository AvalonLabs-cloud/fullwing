<?php

namespace Database\Factories;

use App\Models\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
                 return [
            'user_id' => User::factory(),
            'company_name' => fake()->company(),
            'company_photo' => fake()->imageUrl(640, 480, 'business'),
            'company_location' => fake()->city() . ', Nigeria',
            'company_description' => fake()->paragraphs(3, true),
            'company_website' => fake()->url(),
        ];
        
    }
}
