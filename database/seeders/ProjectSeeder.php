<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::query()->firstOrCreate(
            ['title' => 'IT 110 Portfolio'],
            [
                'description' => 'My portfolio of IT 110 activities.',
                'category' => 'Web Development',
                'project_url' => 'https://github.com/hashchaosen24/portfolio-project_ckh',
            ],
        );

        Project::query()->firstOrCreate(
            ['title' => 'BAMMS'],
            [
                'description' => 'A web-based Barangay Attendance and Meeting Management System.',
                'category' => 'Web Application',
                'project_url' => 'https://github.com/cyberxdamian-commits/bamms',
            ],
        );
    }
}