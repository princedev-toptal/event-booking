<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::all()->keyBy('name');

        User::all()->each(function (User $user) use ($roles) {
            $desiredRole = match ($user->default_role) {
                'super_admin' => 'SUPER_ADMIN',
                'branch_admin' => 'BRANCH_ADMIN',
                'department_admin' => 'DEPARTMENT_ADMIN',
                default => 'USER',
            };

            if ($roles->has(strtoupper($desiredRole))) {
                UserRole::firstOrCreate([
                    'user_id' => $user->id,
                    'role_id' => $roles[$desiredRole]->id,
                ], [
                    'assigned_at' => now(),
                ]);
            }
        });
    }
}
