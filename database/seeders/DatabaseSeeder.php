<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SkillSeeder::class,
            RecruiterSeeder::class,
            CandidateSeeder::class,
            JobListingSeeder::class,
            ApplicationSeeder::class,
        ]);
    }
}