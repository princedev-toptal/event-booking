<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Password@123');

        $superAdmins = [
            ['name' => 'Super Admin One', 'email' => 'super1@example.com'],
            ['name' => 'Super Admin Two', 'email' => 'super2@example.com'],
        ];

        foreach ($superAdmins as $data) {
            User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => fake()->unique()->e164PhoneNumber(),
                    'default_role' => 'super_admin',
                    'status' => 'active',
                    'password' => $password,
                ]
            );
        }

        User::factory()->count(3)->create([
            'default_role' => 'branch_admin',
            'password' => $password,
        ]);

        User::factory()->count(10)->create([
            'default_role' => 'department_admin',
            'password' => $password,
        ]);

        User::factory()->count(10)->create([
            'default_role' => 'user',
            'password' => $password,
        ]);
    }
}
