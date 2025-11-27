<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserRole>
 */
class UserRoleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'role_id' => \App\Models\Role::factory(),
            'scope_type' => null,
            'scope_id' => null,
            'assigned_by' => null,
            'assigned_at' => now(),
        ];
    }
}
