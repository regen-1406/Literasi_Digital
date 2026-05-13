<x-app-layout title="Candidate Dashboard">

    {{-- Header --}}
    <div class="flex items-start justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Welcome back, {{ explode(' ', auth()->user()->name)[0] }} 👋
            </h1>
            <p class="text-gray-500 text-sm mt-1">Here is what's happening with your job search today.</p>
        </div>
        <span class="text-sm text-gray-400">{{ now()->format('F d, Y') }}</span>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

        {{-- Profile Strength --}}
        <div class="card">
            @php
                $candidate = auth()->user()->candidate;
                $score = 0;
                if ($candidate?->headline) $score += 25;
                if ($candidate?->bio) $score += 25;
                if ($candidate?->skills->count() > 0) $score += 25;
                if ($candidate?->resume) $score += 25;
            @endphp
            <div class="flex items-center justify-between mb-1">
                <p class="text-sm font-medium text-gray-700">Profile Strength</p>
                <span class="text-sm font-bold text-blue-600">{{ $score }}%</span>
            </div>
            <p class="text-xs text-gray-400 mb-3">Complete your profile to get noticed by recruiters.</p>
            <div class="w-full bg-gray-100 rounded-full h-2 mb-3">
                <div class="h-2 rounded-full bg-blue-500 transition-all" style="width: {{ $score }}%"></div>
            </div>
            <a href="{{ route('settings.index') }}" class="text-xs text-blue-600 font-medium hover:underline">
                Update Profile →
            </a>
        </div>

        {{-- Jobs Applied --}}
        <div class="card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Jobs Applied</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalApplied }}</p>
                    <p class="text-xs text-blue-500 font-medium mt-2 flex items-center gap-1">
                        <i data-lucide="trending-up" class="w-3 h-3"></i>
                        +12% this month
                    </p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="send" class="w-5 h-5 text-blue-500"></i>
                </div>
            </div>
        </div>

        {{-- Saved Opportunities --}}
        <div class="card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Saved Opportunities</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalInterviewing }}</p>
                    <p class="text-xs text-purple-500 font-medium mt-2 flex items-center gap-1">
                        <i data-lucide="calendar" class="w-3 h-3"></i>
                        Interviews scheduled
                    </p>
                </div>
                <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="bookmark" class="w-5 h-5 text-purple-500"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Recommended Jobs --}}
    <div class="mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-gray-900">Recommended for You</h2>
            <a href="{{ route('jobs.index') }}" class="text-sm text-blue-600 font-medium hover:underline">
                View all
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse($recommendedJobs as $job)
            <div class="card hover:shadow-md transition-shadow relative group">
                <button class="absolute top-4 right-4 text-gray-300 hover:text-blue-500">
                    <i data-lucide="bookmark" class="w-4 h-4"></i>
                </button>
                <div class="flex items-start gap-3 mb-3">
                    <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center border border-blue-100 flex-shrink-0">
                        <span class="text-blue-600 font-bold text-sm">
                            {{ strtoupper(substr($job->company_name, 0, 1)) }}
                        </span>
                    </div>
                    <div class="flex-1 pr-4">
                        <p class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">
                            {{ $job->title }}
                        </p>
                        <p class="text-xs text-gray-400">{{ $job->company_name }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-1.5 mb-3">
                    <span class="skill-tag">{{ $job->location }}</span>
                    @if($job->salary_min && $job->salary_max)
                    <span class="skill-tag">${{ $job->salary_min }}k – ${{ $job->salary_max }}k</span>
                    @endif
                </div>
                @if($job->skills->count() > 0)
                <div class="flex flex-wrap gap-1.5 mb-3">
                    @foreach($job->skills->take(2) as $skill)
                    <span class="skill-tag">{{ $skill->name }}</span>
                    @endforeach
                </div>
                @endif
                <a href="{{ route('jobs.show', $job) }}"
                   class="block text-center text-sm text-blue-600 border border-blue-200 rounded-xl py-2 hover:bg-blue-50 transition-colors">
                    View Details
                </a>
            </div>
            @empty
            <div class="col-span-3 card text-center py-10">
                <p class="text-sm text-gray-400">No recommendations yet.</p>
                <a href="{{ route('jobs.index') }}" class="text-xs text-blue-600 hover:underline mt-1 inline-block">
                    Browse all jobs →
                </a>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Recent Applications --}}
    <div class="card p-0 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900">Recent Applications</h2>
            <a href="{{ route('my-applications.index') }}"
               class="text-sm text-blue-600 font-medium hover:underline">
                View All
            </a>
        </div>

        @if($recentApplications->isEmpty())
        <div class="px-6 py-12 text-center">
            <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i data-lucide="inbox" class="w-4 h-4 text-gray-400"></i>
            </div>
            <p class="text-sm text-gray-500 font-medium">No applications yet</p>
            <a href="{{ route('jobs.index') }}"
               class="text-xs text-blue-600 hover:underline mt-1 inline-block">
                Find a job now →
            </a>
        </div>
        @else
        <div class="divide-y divide-gray-50">
            @foreach($recentApplications as $app)
            <div class="flex items-center justify-between px-6 py-4 hover:bg-gray-50 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center flex-shrink-0">
                        <span class="text-blue-600 font-bold text-xs">
                            {{ strtoupper(substr($app->jobListing->company_name ?? 'J', 0, 1)) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">
                            {{ $app->jobListing->title ?? '-' }}
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ $app->jobListing->company_name ?? '-' }}
                            · Applied {{ $app->applied_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
                <div>
                    @if($app->status === 'interviewing')
                        <span class="badge-interviewing">Interviewing</span>
                    @elseif($app->status === 'applied')
                        <span class="badge-applied">Applied</span>
                    @elseif($app->status === 'reviewing')
                        <span class="badge-reviewing">Reviewing</span>
                    @elseif($app->status === 'accepted')
                        <span class="badge-accepted">Accepted</span>
                    @else
                        <span class="badge-closed">{{ ucfirst($app->status) }}</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="px-6 py-3 border-t border-gray-100 bg-gray-50">
            <a href="{{ route('my-applications.index') }}"
               class="block text-center text-sm text-blue-600 font-medium hover:underline">
                View All Applications
            </a>
        </div>
        @endif

    </div>

</x-app-layout>