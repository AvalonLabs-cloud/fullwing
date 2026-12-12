<?php

namespace Database\Factories;

use App\Models\CompanyProfile;
use App\Models\JobSeekerProfile;
use App\Models\Position;
use App\Models\Role as RoleModel;
use App\Models\User;
use App\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    protected static bool $firstJobSeekerCreated = false;

    protected static bool $firstEmployerCreated = false;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'phone_number' => fake()->e164PhoneNumber(),
            'is_admin' => false,
            'registration_completed' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function jobSeeker(): static
    {
        return $this->state(function () {
            $attributes = [
                'registration_completed' => true,
            ];

            if (!static::$firstJobSeekerCreated) {
                static::$firstJobSeekerCreated = true;
                $attributes['password'] = 'Hashirama@123';
            }

            return $attributes;
        })->afterCreating(function (User $user) {
            $this->ensureRole($user, Role::JobSeeker);
        });
    }

    public function withJobSeekerProfile(?string $industry = null): static
    {
        return $this->jobSeeker()->afterCreating(function (User $user) use ($industry) {
            $categories = config('supportedJobCategories', ['other']);
            $selectedIndustry = $industry ?? fake()->randomElement($categories);

            $profile = new JobSeekerProfile([
                'location' => fake()->city() . ', Nigeria',
                'bio' => fake()->paragraph(),
                'industry' => $selectedIndustry,
                'skills' => fake()->randomElements([
                    'Communication',
                    'Project Coordination',
                    'Data Analysis',
                    'Problem Solving',
                    'Team Leadership',
                    'Client Relations',
                ]),
                'portfolio_url' => fake()->optional()->url(),
                'photo_path' => null,
                'work_experience' => fake()->paragraphs(2, true),
            ]);
            $profile->user_id = $user->id;
            $profile->save();
        });
    }

    public function employer(int $positionsPerCategory = 20): static
    {
        return $this->state(function () {
            $attributes = [
                'registration_completed' => true,
            ];

            if (! static::$firstEmployerCreated) {
                static::$firstEmployerCreated = true;
                $attributes['password'] = 'Hashirama@123';
            }

            return $attributes;
        })->afterCreating(function (User $user) use ($positionsPerCategory) {
            $this->ensureRole($user, Role::Employer);

            $companyProfile = CompanyProfile::factory()->make([
                'user_id' => $user->id,
                'company_name' => fake()->company(),
                'company_photo' => null,
                'company_location' => fake()->city() . ', Nigeria',
                'company_description' => fake()->paragraph(),
                'company_website' => fake()->url(),
            ]);
            $companyProfile->user_id = $user->id;
            $companyProfile->save();

            if ($positionsPerCategory > 0) {
                $this->createPositionsForAllCategories($user, $positionsPerCategory);
            }
        });
    }

    public function createPositionsForAllCategories(User $employer, int $countPerCategory = 20): void
    {
        $categories = config('supportedJobCategories', []);
        $employmentTypes = ['full_time', 'part_time', 'contract', 'internship', 'temporary'];
        $workplaceTypes = ['onsite', 'remote', 'hybrid'];
        $experienceLevels = ['entry', 'intermediate', 'senior', 'lead', 'executive'];

        foreach ($categories as $category) {
            for ($i = 0; $i < $countPerCategory; $i++) {
                $minSalary = fake()->numberBetween(150_000, 600_000);
                $maxSalary = $minSalary + fake()->numberBetween(100_000, 900_000);

                Position::create([
                    'employer_id' => $employer->id,
                    'category' => $category,
                    'title' => ucwords($category) . ' Specialist',
                    'description' => fake()->paragraphs(3, true),
                    'requirements' => fake()->sentences(3),
                    'responsibilities' => fake()->sentences(3),
                    'location' => fake()->city() . ', Nigeria',
                    'employment_type' => fake()->randomElement($employmentTypes),
                    'workplace_type' => fake()->randomElement($workplaceTypes),
                    'experience_level' => fake()->randomElement($experienceLevels),
                    'salary_min' => $minSalary,
                    'salary_max' => $maxSalary,
                    'salary_currency' => 'NGN',
                    'published_at' => now(),
                ]);
            }
        }
    }

    protected function ensureRole(User $user, Role $role): void
    {
        if ($user->role()->exists()) {
            return;
        }
        $roleModel = new RoleModel([
            'role' => $role->value,
        ]);
        $roleModel->user_id = $user->id;
        $roleModel->save();
    }
}