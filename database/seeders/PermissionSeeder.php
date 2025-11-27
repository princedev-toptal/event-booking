<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $documents = Document::all();

        if ($users->isEmpty() || $documents->isEmpty()) {
            return;
        }

        $users->each(function (User $user) use ($documents) {
            Permission::factory()
                ->count(2)
                ->state(fn () => [
                    'assignable_type' => User::class,
                    'assignable_id' => $user->id,
                    'resource_type' => Document::class,
                    'resource_id' => $documents->random()->id,
                ])
                ->create();
        });
    }
}
