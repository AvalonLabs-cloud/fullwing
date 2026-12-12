<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $categories = config('supportedJobCategories', []);
        foreach ($categories as $category) {
            User::factory()
                ->count(20)
                ->withJobSeekerProfile($category)
                ->create();
        }

        User::factory()
            ->count(20)
            ->jobSeeker()
            ->create();

        User::factory()
            ->count(20)
            ->employer(positionsPerCategory: 20)
            ->create();
    }
}
