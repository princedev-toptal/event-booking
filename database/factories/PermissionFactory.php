<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Permission>
 */
class PermissionFactory extends Factory
{
    public function definition(): array
    {
        $resource = fake()->randomElement(['folders', 'documents', 'shelves']);

        return [
            'assignable_type' => \App\Models\User::class,
            'assignable_id' => \App\Models\User::factory(),
            'resource_type' => $resource,
            'resource_id' => \Illuminate\Support\Str::uuid(),
            'ability' => fake()->randomElement(['view', 'upload', 'approve']),
            'constraints' => ['max_size_kb' => fake()->numberBetween(512, 2048)],
            'expires_at' => now()->addMonths(6),
        ];
    }
}
