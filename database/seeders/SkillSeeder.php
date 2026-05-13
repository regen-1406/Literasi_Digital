<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            ['name' => 'React', 'category' => 'Frontend'],
            ['name' => 'Vue.js', 'category' => 'Frontend'],
            ['name' => 'TypeScript', 'category' => 'Frontend'],
            ['name' => 'Tailwind CSS', 'category' => 'Frontend'],
            ['name' => 'Next.js', 'category' => 'Frontend'],
            ['name' => 'Node.js', 'category' => 'Backend'],
            ['name' => 'Laravel', 'category' => 'Backend'],
            ['name' => 'Python', 'category' => 'Backend'],
            ['name' => 'PHP', 'category' => 'Backend'],
            ['name' => 'AWS', 'category' => 'DevOps'],
            ['name' => 'Docker', 'category' => 'DevOps'],
            ['name' => 'MySQL', 'category' => 'Database'],
            ['name' => 'PostgreSQL', 'category' => 'Database'],
            ['name' => 'Figma', 'category' => 'Design'],
            ['name' => 'UI/UX', 'category' => 'Design'],
            ['name' => 'Prototyping', 'category' => 'Design'],
            ['name' => 'GraphQL', 'category' => 'Backend'],
            ['name' => 'Redux', 'category' => 'Frontend'],
            ['name' => 'Jest', 'category' => 'Testing'],
            ['name' => 'Agile', 'category' => 'Management'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}