<?php

namespace Database\Seeders;

use App\Models\Folder;
use App\Models\Shelf;
use App\Models\User;
use Illuminate\Database\Seeder;

class FolderSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        Shelf::all()->each(function (Shelf $shelf) use ($users) {
            Folder::factory()
                ->count(3)
                ->state(fn () => [
                    'shelf_id' => $shelf->id,
                    'created_by' => $users->random()->id,
                ])
                ->create();
        });
    }
}
