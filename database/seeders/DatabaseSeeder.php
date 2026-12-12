<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use App\Models\Position;
use App\Models\PositionApplicant;
use App\Models\Role;
use App\Models\User;
use App\Role as AppRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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
