<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Folder>
 */
class FolderFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'shelf_id' => \App\Models\Shelf::factory(),
            'parent_id' => null,
            'created_by' => \App\Models\User::factory(),
            'name' => ucfirst($name),
            'slug' => \Illuminate\Support\Str::slug($name . '-' . fake()->randomNumber(3)),
            'description' => fake()->sentence(),
            'is_private' => fake()->boolean(20),
        ];
    }
}
