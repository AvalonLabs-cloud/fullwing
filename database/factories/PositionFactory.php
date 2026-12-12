<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Position;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;


class PositionFactory extends Factory
{
    protected $model = Position::class;

    public function definition(): array
    {
        $title = fake()->randomElement([
            'Frontend Developer',
            'Backend Developer',
            'Full Stack Developer',
            'Product Designer',
            'UI/UX Designer',
            'DevOps Engineer',
            'Data Analyst',
            'Software Engineer',
        ]);

        return [
            'employer_id' => 1,

            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::lower(Str::random(6)),

            'description' => fake()->paragraphs(8, true),

            'requirements' => [
                'Minimum 2 years of experience',
                'Strong communication skills',
                'Experience with relevant technologies',
            ],

            'responsibilities' => [
                'Develop and maintain applications',
                'Collaborate with team members',
                'Write clean and maintainable code',
            ],

            'location' => fake()->randomElement([
                'Lagos',
                'Abuja',
                'Enugu',
                'Port Harcourt',
                'Remote',
            ]),


            'employment_type' => fake()->randomElement([
                'full_time',
                'part_time',
                'contract',
                'internship',
            ]),

            'workplace_type' => fake()->randomElement([
                'onsite',
                'remote',
                'hybrid',
            ]),

            'experience_level' => fake()->randomElement([
                'entry',
                'intermediate',
                'senior',
            ]),

            'salary_min' => 150000,
            'salary_max' => 500000,
            'salary_currency' => 'NGN',

            'published_at' => now(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn () => [
            'status' => 'closed',
        ]);
    }

    public function remote(): static
    {
        return $this->state(fn () => [
            'workplace_type' => 'remote',
            'location' => null,
        ]);
    }
}
