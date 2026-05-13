<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class CandidateSkillController extends Controller
{
    public function index()
    {
        $candidate = auth()->user()->candidate;

        if (!$candidate) {
            return redirect()->route('settings.index')
                ->with('error', 'Please complete your profile first.');
        }

        $candidate->load('skills');
        $skills = Skill::orderBy('category')->orderBy('name')->get();

        return view('candidate.skills', compact('candidate', 'skills'));
    }

    public function update(Request $request)
    {
        $candidate = auth()->user()->candidate;

        $candidate->skills()->sync($request->skills ?? []);

        return back()->with('success', 'Skills updated successfully!');
    }

    public function remove(Skill $skill)
    {
        $candidate = auth()->user()->candidate;
        $candidate->skills()->detach($skill->id);

        return back()->with('success', 'Skill removed.');
    }
}