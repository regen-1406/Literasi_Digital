<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobListing;
use App\Models\Candidate;
use App\Models\User;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'recruiter') {
            abort(403, 'Akses ditolak.');
        }

        $totalUsers      = User::count();
        $activeJobs      = JobListing::where('status', 'active')->count();
        $totalProcessed  = Application::count();

        $recentUsers = User::with('candidate', 'recruiter')
            ->latest()
            ->take(5)
            ->get();

        $chartData = [
            'labels'      => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            'newUsers'    => [120, 340, 280, 450, 380, 290, 520],
            'activeDaily' => [80, 210, 190, 310, 260, 180, 390],
        ];

        return view('analytics.index', compact(
            'totalUsers',
            'activeJobs',
            'totalProcessed',
            'recentUsers',
            'chartData',
        ));
    }
}