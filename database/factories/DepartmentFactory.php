<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Department>
 */
class DepartmentFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'branch_id' => \App\Models\Branch::factory(),
            'name' => $name,
            'code' => strtoupper(substr($name, 0, 3)) . fake()->randomNumber(3),
            'description' => fake()->sentence(),
            'is_active' => true,
            'metadata' => ['floor' => fake()->numberBetween(1, 10)],
        ];
    }
}
