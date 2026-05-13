<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Candidate;
use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CandidateSeeder extends Seeder
{
    public function run(): void
    {
        $candidates = [
            [
                'name' => 'Sarah Jenkins',
                'email' => 'sarah@example.com',
                'headline' => 'Senior Frontend Engineer',
                'location' => 'San Francisco, CA',
                'bio' => 'Passionate frontend engineer with 6 years of experience building scalable web applications.',
                'availability' => 'open',
                'skills' => ['React', 'TypeScript', 'Tailwind CSS', 'Next.js'],
            ],
            [
                'name' => 'Michael Rodriguez',
                'email' => 'michael@example.com',
                'headline' => 'Product Designer',
                'location' => 'New York, NY',
                'bio' => 'Creative product designer specializing in user-centered design and prototyping.',
                'availability' => 'open',
                'skills' => ['Figma', 'UI/UX', 'Prototyping'],
            ],
            [
                'name' => 'David Chen',
                'email' => 'david@example.com',
                'headline' => 'Backend Engineer',
                'location' => 'Austin, TX',
                'bio' => 'Backend engineer with expertise in Node.js, Python, and cloud infrastructure.',
                'availability' => 'closed',
                'skills' => ['Node.js', 'Python', 'AWS', 'Docker'],
            ],
            [
                'name' => 'Alex Mercer',
                'email' => 'alex@example.com',
                'headline' => 'Senior Product Designer',
                'location' => 'San Francisco, CA',
                'bio' => 'Senior product designer with 8 years of experience in digital product design.',
                'availability' => 'open',
                'skills' => ['Figma', 'UI/UX', 'Prototyping', 'React'],
            ],
            [
                'name' => 'Diana Ross',
                'email' => 'diana@example.com',
                'headline' => 'Frontend Developer',
                'location' => 'Remote',
                'bio' => 'Frontend developer passionate about creating beautiful user interfaces.',
                'availability' => 'open',
                'skills' => ['React', 'Vue.js', 'TypeScript', 'Tailwind CSS'],
            ],
        ];

        foreach ($candidates as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'candidate',
            ]);

            $candidate = Candidate::create([
                'user_id' => $user->id,
                'headline' => $data['headline'],
                'location' => $data['location'],
                'bio' => $data['bio'],
                'availability' => $data['availability'],
            ]);

            $skillIds = Skill::whereIn('name', $data['skills'])->pluck('id');
            $candidate->skills()->attach($skillIds);
        }
    }
}