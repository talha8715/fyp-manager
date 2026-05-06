<?php

namespace Database\Seeders;

use App\Models\Semester;
use Illuminate\Database\Seeder;

class SemesterSeeder extends Seeder
{
    public function run(): void
    {
        Semester::firstOrCreate(
            ['name' => 'Spring 2026'],
            [
                'start_date' => '2026-02-01',
                'end_date' => '2026-06-30',
                'is_active' => true,
            ]
        );
    }
}
