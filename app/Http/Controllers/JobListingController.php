<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Models\Skill;
use Illuminate\Http\Request;

class JobListingController extends Controller
{
    public function index(Request $request)
    {
        $query = JobListing::with(['skills', 'recruiter.user'])
            ->where('status', 'active');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        $jobs = $query->latest()->paginate(12)->withQueryString();

        $totalJobs = JobListing::where('status', 'active')->count();

        return view('jobs.index', compact('jobs', 'totalJobs'));
    }

    public function show(JobListing $job)
    {
        $job->load(['skills', 'recruiter.user', 'applications']);

        $relatedJobs = JobListing::with('skills')
            ->where('status', 'active')
            ->where('id', '!=', $job->id)
            ->take(3)
            ->get();

        return view('jobs.show', compact('job', 'relatedJobs'));
    }

    public function create()
    {
        $skills = Skill::orderBy('name')->get();
        return view('jobs.create', compact('skills'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'company_name'    => 'required|string|max:255',
            'location'        => 'required|string|max:255',
            'type'            => 'required|in:full-time,part-time,contract,remote',
            'salary_min'      => 'nullable|string',
            'salary_max'      => 'nullable|string',
            'description'     => 'required|string',
            'responsibilities'=> 'nullable|string',
            'skills'          => 'nullable|array',
        ]);

        $recruiter = auth()->user()->recruiter;

        $job = JobListing::create([
            ...$validated,
            'recruiter_id' => $recruiter->id,
            'status'       => 'active',
        ]);

        if ($request->filled('skills')) {
            $job->skills()->attach($request->skills);
        }

        return redirect()->route('jobs.show', $job)
            ->with('success', 'Job posted successfully!');
    }

    public function edit(JobListing $job)
    {
        $skills = Skill::orderBy('name')->get();
        return view('jobs.edit', compact('job', 'skills'));
    }

    public function update(Request $request, JobListing $job)
    {
        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'company_name'    => 'required|string|max:255',
            'location'        => 'required|string|max:255',
            'type'            => 'required|in:full-time,part-time,contract,remote',
            'salary_min'      => 'nullable|string',
            'salary_max'      => 'nullable|string',
            'description'     => 'required|string',
            'responsibilities'=> 'nullable|string',
            'skills'          => 'nullable|array',
        ]);

        $job->update($validated);

        $job->skills()->sync($request->skills ?? []);

        return redirect()->route('jobs.show', $job)
            ->with('success', 'Job updated successfully!');
    }

    public function destroy(JobListing $job)
    {
        $job->delete();
        return redirect()->route('jobs.index')
            ->with('success', 'Job deleted successfully!');
    }
}