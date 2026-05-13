<?php

namespace Database\Seeders;

use App\Models\Recruiter;
use App\Models\JobListing;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class JobListingSeeder extends Seeder
{
    public function run(): void
    {
        $recruiter = Recruiter::first();

        $jobs = [
            [
                'title' => 'Senior Product Designer',
                'company_name' => 'Acme Corp',
                'location' => 'San Francisco, CA (Hybrid)',
                'type' => 'full-time',
                'salary_min' => '140',
                'salary_max' => '180',
                'description' => 'We are looking for an experienced Senior Product Designer to join our core product team. You will be responsible for leading the design of new features from conceptualization to launch, working closely with engineering and product management.',
                'responsibilities' => 'Lead design for new product features, Collaborate with engineering and PM, Conduct user research, Build and maintain design systems',
                'status' => 'active',
                'applicants_count' => 48,
                'skills' => ['Figma', 'UI/UX', 'Prototyping'],
            ],
            [
                'title' => 'Senior Frontend Engineer',
                'company_name' => 'TechCorp Inc.',
                'location' => 'San Francisco, CA',
                'type' => 'full-time',
                'salary_min' => '140',
                'salary_max' => '180',
                'description' => 'Join our frontend team to build world-class user interfaces for our enterprise platform used by thousands of companies worldwide.',
                'responsibilities' => 'Build scalable React applications, Lead frontend architecture decisions, Mentor junior developers, Code reviews',
                'status' => 'active',
                'applicants_count' => 32,
                'skills' => ['React', 'TypeScript', 'Tailwind CSS', 'Next.js'],
            ],
            [
                'title' => 'Frontend Engineer',
                'company_name' => 'Nexus Technologies',
                'location' => 'New York, NY',
                'type' => 'full-time',
                'salary_min' => '130',
                'salary_max' => '160',
                'description' => 'We need a talented frontend engineer to help us build the next generation of our product suite.',
                'responsibilities' => 'Develop React components, Implement responsive designs, Optimize performance, Write unit tests',
                'status' => 'active',
                'applicants_count' => 21,
                'skills' => ['React', 'TypeScript', 'Vue.js'],
            ],
            [
                'title' => 'Product Design Lead',
                'company_name' => 'Innova Studios',
                'location' => 'Remote',
                'type' => 'full-time',
                'salary_min' => '130',
                'salary_max' => '160',
                'description' => 'Lead the design team at Innova Studios and shape the visual identity of our products.',
                'responsibilities' => 'Lead a team of 5 designers, Define design strategy, Establish design systems, Stakeholder presentations',
                'status' => 'active',
                'applicants_count' => 15,
                'skills' => ['Figma', 'UI/UX', 'Prototyping'],
            ],
            [
                'title' => 'Data Scientist',
                'company_name' => 'GlobalNet Systems',
                'location' => 'New York, NY',
                'type' => 'contract',
                'salary_min' => '150',
                'salary_max' => '190',
                'description' => 'Help us extract insights from large datasets to drive business decisions.',
                'responsibilities' => 'Build ML models, Data analysis and visualization, Collaborate with product teams, Report findings',
                'status' => 'active',
                'applicants_count' => 28,
                'skills' => ['Python', 'PostgreSQL', 'AWS'],
            ],
        ];

        foreach ($jobs as $data) {
            $job = JobListing::create([
                'recruiter_id' => $recruiter->id,
                'title' => $data['title'],
                'company_name' => $data['company_name'],
                'location' => $data['location'],
                'type' => $data['type'],
                'salary_min' => $data['salary_min'],
                'salary_max' => $data['salary_max'],
                'description' => $data['description'],
                'responsibilities' => $data['responsibilities'],
                'status' => $data['status'],
                'applicants_count' => $data['applicants_count'],
            ]);

            $skillIds = Skill::whereIn('name', $data['skills'])->pluck('id');
            $job->skills()->attach($skillIds);
        }
    }
}