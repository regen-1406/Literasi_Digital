<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobListing;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // ─── Candidate Dashboard ───────────────────────────────────────────
        if ($user->role === 'candidate') {
            $candidate = $user->candidate;

            $totalApplied      = $candidate?->applications()->count() ?? 0;
            $totalInterviewing = $candidate?->applications()->where('status', 'interviewing')->count() ?? 0;
            $totalAccepted     = $candidate?->applications()->where('status', 'accepted')->count() ?? 0;

            $recentApplications = $candidate?->applications()
                ->with('jobListing')
                ->latest()
                ->take(5)
                ->get() ?? collect();

            $recommendedJobs = JobListing::with('skills')
                ->where('status', 'active')
                ->latest()
                ->take(3)
                ->get();

            return view('candidate.dashboard', compact(
                'totalApplied',
                'totalInterviewing',
                'totalAccepted',
                'recentApplications',
                'recommendedJobs'
            ));
        }

        // ─── Recruiter Dashboard ───────────────────────────────────────────
        $activeJobs = JobListing::where('recruiter_id', $user->id)
            ->where('status', 'active')
            ->count();

        $totalApplicants = Application::whereHas('jobListing', function ($q) use ($user) {
            $q->where('recruiter_id', $user->id);
        })->count();

        $pendingInterviews = Application::whereHas('jobListing', function ($q) use ($user) {
            $q->where('recruiter_id', $user->id);
        })->where('status', 'interviewing')->count();

        $recentApplicants = Application::whereHas('jobListing', function ($q) use ($user) {
            $q->where('recruiter_id', $user->id);
        })
            ->with(['candidate.user', 'jobListing'])
            ->latest()
            ->take(5)
            ->get();

        $chartData = $this->getChartData();

        return view('dashboard.index', compact(
            'activeJobs',
            'totalApplicants',
            'pendingInterviews',
            'recentApplicants',
            'chartData'
        ));
    }

    // ─── Chart Data ────────────────────────────────────────────────────────
    private function getChartData(): array
    {
        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

        $currentWeek  = [120, 150, 110, 280, 220, 190, 380];
        $previousWeek = [30, 50, 45, 80, 100, 110, 140];

        return [
            'labels'       => $days,
            'currentWeek'  => $currentWeek,
            'previousWeek' => $previousWeek,
        ];
    }
}