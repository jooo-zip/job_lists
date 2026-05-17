<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('jobs')->insert([
            ['title' => 'Software Engineer',  'salary' => 90000.00],
            ['title' => 'UI/UX Designer',     'salary' => 75000.00],
            ['title' => 'Project Manager',    'salary' => 85000.00],
            ['title' => 'Data Analyst',       'salary' => 70000.00],
            ['title' => 'DevOps Engineer',    'salary' => 95000.00],
        ]);
    }
}