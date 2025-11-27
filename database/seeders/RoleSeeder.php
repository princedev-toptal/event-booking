<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public const ROLES = [
        ['name' => 'SUPER_ADMIN', 'level' => 5],
        ['name' => 'BRANCH_ADMIN', 'level' => 4],
        ['name' => 'DEPARTMENT_ADMIN', 'level' => 3],
        ['name' => 'DOCUMENT_CONTROLLER', 'level' => 2],
        ['name' => 'USER', 'level' => 1],
    ];

    public function run(): void
    {
        foreach (self::ROLES as $role) {
            Role::query()->updateOrCreate(
                ['name' => $role['name']],
                [
                    'display_name' => str_replace('_', ' ', $role['name']),
                    'level' => $role['level'],
                    'description' => "{$role['name']} role",
                ]
            );
        }
    }
}
