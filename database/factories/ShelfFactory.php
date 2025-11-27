<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shelf>
 */
class ShelfFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->words(2, true);

        return [
            'department_id' => \App\Models\Department::factory(),
            'name' => ucfirst($name),
            'code' => Str::upper('SHF-' . Str::random(8)),
            'capacity' => fake()->numberBetween(50, 500),
            'is_active' => true,
        ];
    }
}
