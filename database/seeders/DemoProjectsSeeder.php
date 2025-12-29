<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class DemoProjectsSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            ['title'=>'RM Apon Housing Phase I','location'=>'Dhaka, Bangladesh','summary'=>'Affordable housing project with green spaces.','image'=>'/images/project1.jpg'],
            ['title'=>'SB Resort & Housing — Beachfront','location'=>'Cox’s Bazar','summary'=>'Luxury resort & housing development.','image'=>'/images/project2.jpg'],
            ['title'=>'SB Developers — Office Tower','location'=>'Gulshan, Dhaka','summary'=>'Commercial office tower with mixed-use spaces.','image'=>'/images/project3.jpg'],
        ];
        Project::truncate();

        foreach ($projects as $p) {
            Project::create($p);
        }
    }
}

