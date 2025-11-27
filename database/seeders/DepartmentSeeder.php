<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        Branch::all()->each(function (Branch $branch) {
            Department::factory()
                ->count(2)
                ->state(fn () => ['branch_id' => $branch->id])
                ->create();
        });
    }
}
