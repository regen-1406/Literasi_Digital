<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Recruiter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RecruiterSeeder extends Seeder
{
    public function run(): void
    {
        $recruiters = [
            [
                'name' => 'Sarah Johnson',
                'email' => 'recruiter@talentflow.com',
                'company_name' => 'TechCorp Inc.',
                'industry' => 'Enterprise Software',
                'company_size' => '500-1000',
                'location' => 'San Francisco, CA',
                'company_website' => 'techcorp.com',
            ],
            [
                'name' => 'Marcus Chen',
                'email' => 'marcus@acmecorp.com',
                'company_name' => 'Acme Corp',
                'industry' => 'Enterprise Software',
                'company_size' => '500-1000',
                'location' => 'New York, NY',
                'company_website' => 'acmecorp.com',
            ],
        ];

        foreach ($recruiters as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'recruiter',
            ]);

            Recruiter::create([
                'user_id' => $user->id,
                'company_name' => $data['company_name'],
                'industry' => $data['industry'],
                'company_size' => $data['company_size'],
                'location' => $data['location'],
                'company_website' => $data['company_website'],
            ]);
        }
    }
}