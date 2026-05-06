<?php

namespace Database\Seeders;

use App\Models\ProjectDomain;
use Illuminate\Database\Seeder;

class ProjectDomainSeeder extends Seeder
{
    public function run(): void
    {
        $domains = [
            ['name' => 'Web Development', 'description' => 'Web-based applications and websites'],
            ['name' => 'Artificial Intelligence', 'description' => 'AI and machine learning projects'],
            ['name' => 'Data Science', 'description' => 'Data analysis, visualization and big data projects'],
            ['name' => 'Networking', 'description' => 'Computer networking and security projects'],
            ['name' => 'Mobile Applications', 'description' => 'Android and iOS mobile app development'],
            ['name' => 'Desktop Applications', 'description' => 'Desktop software development'],
            ['name' => 'IoT', 'description' => 'Internet of Things projects'],
            ['name' => 'Cloud Computing', 'description' => 'Cloud-based services and infrastructure'],
        ];

        foreach ($domains as $domain) {
            ProjectDomain::firstOrCreate(
                ['name' => $domain['name']],
                ['description' => $domain['description']]
            );
        }
    }
}
