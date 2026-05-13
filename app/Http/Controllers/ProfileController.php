<?php

namespace App\Http\Controllers;

use App\Models\Candidate;

class ProfileController extends Controller
{
    public function show(Candidate $candidate)
    {
        $candidate->load(['user', 'skills', 'applications.jobListing']);

        return view('profile.show', compact('candidate'));
    }
}