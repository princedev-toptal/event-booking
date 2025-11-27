<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Document>
 */
class DocumentFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(3);

        return [
            'folder_id' => \App\Models\Folder::factory(),
            'document_type_id' => \App\Models\DocumentType::factory(),
            'uploaded_by' => \App\Models\User::factory(),
            'approved_by' => null,
            'title' => $title,
            'version' => '1.0',
            'status' => fake()->randomElement(['pending', 'processing', 'available']),
            'size_in_kb' => fake()->numberBetween(100, 2048),
            'checksum' => \Illuminate\Support\Str::random(40),
            'cloudinary_public_id' => null,
            'secure_url' => null,
            'metadata' => ['tags' => fake()->words()],
            'uploaded_at' => now(),
            'processed_at' => null,
        ];
    }
}
