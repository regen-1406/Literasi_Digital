<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobListing;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    private function authorizeRecruiter()
    {
        if (auth()->user()->role !== 'recruiter') {
            abort(403, 'Akses ditolak.');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeRecruiter();

        $query = Application::with([
            'candidate.user',
            'candidate.skills',
            'jobListing'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('candidate.user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('candidate', function ($q) use ($search) {
                $q->where('headline', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('sort')) {
            match($request->sort) {
                'score_high' => $query->orderBy('match_score', 'desc'),
                'score_low'  => $query->orderBy('match_score', 'asc'),
                'newest'     => $query->latest(),
                'oldest'     => $query->oldest(),
                default      => $query->latest(),
            };
        } else {
            $query->latest();
        }

        $applications = $query->paginate(10)->withQueryString();

        return view('applications.index', compact('applications'));
    }

    public function show(Application $application)
    {
        $this->authorizeRecruiter();

        $application->load([
            'candidate.user',
            'candidate.skills',
            'jobListing.skills',
        ]);

        return view('applications.show', compact('application'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        $this->authorizeRecruiter();

        $request->validate([
            'status' => 'required|in:applied,reviewing,interviewing,accepted,rejected,closed',
        ]);

        $application->update(['status' => $request->status]);

        return back()->with('success', 'Application status updated.');
    }

    public function create() {}
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'candidate') {
            abort(403, 'Akses ditolak.');
        }

        $candidate = auth()->user()->candidate;

        // Tambahkan pengecekan ini
        if (!$candidate) {
            return back()->with('error', 'Profil candidate kamu belum lengkap. Silakan lengkapi profil terlebih dahulu.');
        }

        $request->validate([
            'job_listing_id' => 'required|exists:job_listings,id',
        ]);

        $alreadyApplied = Application::where('candidate_id', $candidate->id)
            ->where('job_listing_id', $request->job_listing_id)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'Kamu sudah melamar pekerjaan ini.');
        }

        Application::create([
            'candidate_id'   => $candidate->id,
            'job_listing_id' => $request->job_listing_id,
            'status'         => 'applied',
        ]);

        JobListing::find($request->job_listing_id)->increment('applicants_count');

        return back()->with('success', 'Lamaran berhasil dikirim!');
    }
    public function edit(Application $application) {}
    public function update(Request $request, Application $application) {}

    public function myApplications()
    {
        $candidate = auth()->user()->candidate;

        if (!$candidate) {
            return redirect()->route('jobs.index')
                ->with('error', 'Please complete your profile first.');
        }

        $applications = $candidate->applications()
            ->with('jobListing')
            ->latest()
            ->paginate(10);

        return view('candidate.my-applications', compact('applications'));
    }

    public function destroy(Application $application)
    {
        $this->authorizeRecruiter();

        $application->delete();
        return back()->with('success', 'Application removed.');
    }
}