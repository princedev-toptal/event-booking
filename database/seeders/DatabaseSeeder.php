<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            BranchSeeder::class,
            DepartmentSeeder::class,
            DocumentTypeSeeder::class,
            ShelfSeeder::class,
            FolderSeeder::class,
            DocumentSeeder::class,
            PermissionSeeder::class,
            UserRoleSeeder::class,
        ]);
    }
}
