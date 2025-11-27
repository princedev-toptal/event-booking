<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Contract', 'retention_days' => 365],
            ['name' => 'Invoice', 'retention_days' => 730],
            ['name' => 'Policy', 'retention_days' => 1095],
            ['name' => 'Memo', 'retention_days' => 180],
        ];

        foreach ($types as $type) {
            DocumentType::query()->updateOrCreate(
                ['name' => $type['name']],
                [
                    'description' => "{$type['name']} documents",
                    'retention_days' => $type['retention_days'],
                    'is_active' => true,
                ]
            );
        }
    }
}
