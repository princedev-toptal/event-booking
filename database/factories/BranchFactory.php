<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Branch>
 */
class BranchFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->company();

        return [
            'name' => $name,
            'code' => strtoupper(Str::slug($name) . fake()->randomNumber(2)),
            'address' => fake()->address(),
            'phone' => fake()->unique()->e164PhoneNumber(),
            'is_active' => true,
            'metadata' => ['timezone' => fake()->timezone()],
        ];
    }
}
