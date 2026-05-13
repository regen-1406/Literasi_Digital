<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\JobListing;
use App\Models\Application;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $applications = [
            [
                'candidate_email' => 'sarah@example.com',
                'job_title' => 'Senior Frontend Engineer',
                'status' => 'interviewing',
                'match_score' => 95,
            ],
            [
                'candidate_email' => 'michael@example.com',
                'job_title' => 'Senior Product Designer',
                'status' => 'applied',
                'match_score' => 82,
            ],
            [
                'candidate_email' => 'david@example.com',
                'job_title' => 'Data Scientist',
                'status' => 'closed',
                'match_score' => 45,
            ],
            [
                'candidate_email' => 'alex@example.com',
                'job_title' => 'Senior Product Designer',
                'status' => 'interviewing',
                'match_score' => 92,
            ],
            [
                'candidate_email' => 'diana@example.com',
                'job_title' => 'Frontend Engineer',
                'status' => 'applied',
                'match_score' => 88,
            ],
        ];

        foreach ($applications as $data) {
            $candidate = Candidate::whereHas('user', function ($q) use ($data) {
                $q->where('email', $data['candidate_email']);
            })->first();

            $job = JobListing::where('title', $data['job_title'])->first();

            if ($candidate && $job) {
                Application::create([
                    'candidate_id' => $candidate->id,
                    'job_listing_id' => $job->id,
                    'status' => $data['status'],
                    'match_score' => $data['match_score'],
                    'applied_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        }
    }
}