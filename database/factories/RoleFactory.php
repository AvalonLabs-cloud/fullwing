<?php

namespace Database\Factories;

use App\Models\Role;
use App\Role as AppRole;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Role>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => 1,
            'role' => AppRole::Employer,
        ];
    }
}
