<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $folders = Folder::all();
        $types = DocumentType::all();
        $users = User::all();

        if ($folders->isEmpty() || $types->isEmpty() || $users->isEmpty()) {
            return;
        }

        Document::factory()
            ->count(20)
            ->state(function () use ($folders, $types, $users) {
                $folder = $folders->random();

                return [
                    'folder_id' => $folder->id,
                    'document_type_id' => $types->random()->id,
                    'uploaded_by' => $users->random()->id,
                ];
            })
            ->create();
    }
}
