<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Shelf;
use Illuminate\Database\Seeder;

class ShelfSeeder extends Seeder
{
    public function run(): void
    {
        Department::all()->each(function (Department $department) {
            Shelf::factory()
                ->count(2)
                ->state(fn () => ['department_id' => $department->id])
                ->create();
        });
    }
}
