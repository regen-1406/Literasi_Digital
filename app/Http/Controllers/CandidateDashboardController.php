<?php

namespace App\Http\Controllers;

use App\Models\JobListing;

class CandidateDashboardController extends Controller
{
    public function index()
    {
        $candidate = auth()->user()->candidate;

        $totalApplied = 0;
        $totalInterviewing = 0;
        $recentApplications = collect();

        if ($candidate) {
            $totalApplied = $candidate->applications()->count();

            $totalInterviewing = $candidate->applications()
                ->where('status', 'interviewing')
                ->count();

            $recentApplications = $candidate->applications()
                ->with('jobListing')
                ->latest()
                ->take(5)
                ->get();
        }

        $recommendedJobs = JobListing::with('skills')
            ->where('status', 'active')
            ->latest()
            ->take(3)
            ->get();

        return view('candidate.dashboard', compact(
            'totalApplied',
            'totalInterviewing',
            'recentApplications',
            'recommendedJobs',
        ));
    }
}