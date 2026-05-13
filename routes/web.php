<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\JobListingController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CandidateDashboardController;
use App\Http\Controllers\CandidateSkillController;

// ─── Landing Page ───────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/my-skills', [CandidateSkillController::class, 'index'])->name('candidate.skills.index');
Route::post('/my-skills', [CandidateSkillController::class, 'update'])->name('candidate.skills.update');
Route::delete('/my-skills/{skill}', [CandidateSkillController::class, 'remove'])->name('candidate.skills.remove');

// ─── Authenticated Routes ───────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Candidate Dashboard
    Route::get('/candidate/dashboard', [CandidateDashboardController::class, 'index'])
        ->name('candidate.dashboard');

    // ─── Recruiter Only ─────────────────────────────────────────────────────
    Route::middleware(['role:recruiter'])->group(function () {
        Route::resource('jobs', JobListingController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::resource('applications', ApplicationController::class)->only(['index', 'show', 'destroy']);
        Route::patch('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])
            ->name('applications.status');
    });

    // ─── Shared Routes ──────────────────────────────────────────────────────

    // Jobs (index & show untuk semua user)
    Route::resource('jobs', JobListingController::class)->only(['index', 'show']);

    // Apply job (candidate) — proteksi di dalam controller
    Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');

    // My Applications (candidate)
    Route::get('/my-applications', function () {
        $candidate = auth()->user()->candidate;
        $applications = $candidate
            ? $candidate->applications()->with('jobListing')->latest()->paginate(10)
            : collect();
        return view('candidate.my-applications', compact('applications'));
    })->name('my-applications.index');

    // Messages
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings/profile', [SettingController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/password', [SettingController::class, 'updatePassword'])->name('settings.password');
    Route::patch('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Profile
    Route::get('/profile/{candidate}', [ProfileController::class, 'show'])->name('profile.show');

});

require __DIR__ . '/auth.php';