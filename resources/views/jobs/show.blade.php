<x-app-layout title="Job Detail">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="{{ route('jobs.index') }}" class="flex items-center gap-1 hover:text-gray-600">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Search
        </a>
        <span>/</span>
        <span>Jobs</span>
        <span>/</span>
        <span class="text-gray-700 font-medium">{{ $job->title }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Job Detail --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Job Header Card --}}
            <div class="card">
                <div class="flex items-start justify-between mb-5">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center border border-blue-100 flex-shrink-0">
                            <span class="text-blue-600 font-bold">
                                {{ strtoupper(substr($job->company_name, 0, 1)) }}
                            </span>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $job->title }}</h1>
                            <div class="flex items-center gap-1 mt-1">
                                <p class="text-gray-500 text-sm">{{ $job->company_name }}</p>
                                <i data-lucide="badge-check" class="w-4 h-4 text-blue-500"></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <form method="POST" action="{{ route('applications.store') }}">
                            @csrf
                            <input type="hidden" name="job_listing_id" value="{{ $job->id }}">
                            <button type="submit" class="btn-primary px-6">Apply Now</button>
                        </form>
                        <button class="btn-ghost flex items-center justify-center gap-2 text-xs">
                            <i data-lucide="bookmark" class="w-3 h-3"></i>
                            Save Job
                        </button>
                    </div>
                </div>

                {{-- Job Meta --}}
                <div class="flex flex-wrap gap-2 mb-4">
                    <span class="flex items-center gap-1.5 text-sm text-gray-600 bg-gray-100 px-3 py-1.5 rounded-full">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        {{ $job->location }}
                    </span>
                    @if($job->salary_min && $job->salary_max)
                    <span class="flex items-center gap-1.5 text-sm text-gray-600 bg-gray-100 px-3 py-1.5 rounded-full">
                        <i data-lucide="banknote" class="w-3.5 h-3.5"></i>
                        ${{ $job->salary_min }}k – ${{ $job->salary_max }}k
                    </span>
                    @endif
                    <span class="flex items-center gap-1.5 text-sm text-gray-600 bg-gray-100 px-3 py-1.5 rounded-full">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        {{ ucfirst($job->type) }}
                    </span>
                </div>

                <div class="flex items-center gap-4 text-xs text-gray-400 pt-4 border-t border-gray-100">
                    <span class="flex items-center gap-1">
                        <i data-lucide="clock" class="w-3 h-3"></i>
                        Posted {{ $job->created_at->diffForHumans() }}
                    </span>
                    <span class="flex items-center gap-1">
                        <i data-lucide="users" class="w-3 h-3"></i>
                        {{ $job->applicants_count }} applicants
                    </span>
                </div>
            </div>

            {{-- About & Requirements --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- About the Role --}}
                <div class="card">
                    <h2 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                        <i data-lucide="file-text" class="w-4 h-4 text-blue-500"></i>
                        About the Role
                    </h2>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ $job->description }}
                    </p>
                </div>

                {{-- Requirements --}}
                <div class="card">
                    <h2 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4 text-blue-500"></i>
                        Requirements
                    </h2>
                    @if($job->responsibilities)
                    <ul class="space-y-2">
                        @foreach(explode(',', $job->responsibilities) as $item)
                        <li class="flex items-start gap-2 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5"></i>
                            {{ trim($item) }}
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </div>

            </div>

        </div>

        {{-- Right Sidebar --}}
        <div class="space-y-4">

            {{-- Match Score --}}
            <div class="card">
                <h2 class="text-sm font-semibold text-gray-900 mb-1">Your Match Score</h2>
                <p class="text-xs text-gray-400 mb-4">Based on your profile skills</p>

                <div class="flex items-center gap-3 mb-4">
                    <span class="text-4xl font-bold text-gray-900">92%</span>
                    <span class="flex items-center gap-1 text-sm text-green-500 font-medium">
                        <i data-lucide="trending-up" class="w-4 h-4"></i>
                        High Match
                    </span>
                </div>

                <div class="w-full bg-gray-100 rounded-full h-2 mb-4">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: 92%"></div>
                </div>

                <div class="flex flex-wrap gap-1.5">
                    @foreach($job->skills as $skill)
                    <span class="skill-tag">{{ $skill->name }}</span>
                    @endforeach
                </div>
            </div>

            {{-- About the Company --}}
            <div class="card">
                <h2 class="text-sm font-semibold text-gray-900 mb-4">About the Company</h2>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center border border-blue-100">
                        <span class="text-blue-600 font-bold text-sm">
                            {{ strtoupper(substr($job->company_name, 0, 1)) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ $job->company_name }}</p>
                        <a href="#" class="text-xs text-blue-600 hover:underline">View Company Profile</a>
                    </div>
                </div>
                <div class="space-y-2 text-sm text-gray-500">
                    <div class="flex items-center gap-2">
                        <i data-lucide="building-2" class="w-4 h-4 text-gray-400"></i>
                        {{ $job->recruiter->industry ?? 'Technology' }}
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="users" class="w-4 h-4 text-gray-400"></i>
                        {{ $job->recruiter->company_size ?? '500–1,000' }} Employees
                    </div>
                    @if($job->recruiter->company_website)
                    <div class="flex items-center gap-2">
                        <i data-lucide="globe" class="w-4 h-4 text-gray-400"></i>
                        <a href="#" class="text-blue-600 hover:underline text-xs">
                            {{ $job->recruiter->company_website }}
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Related Jobs --}}
            @if($relatedJobs->count() > 0)
            <div class="card">
                <h2 class="text-sm font-semibold text-gray-900 mb-4">Similar Jobs</h2>
                <div class="space-y-3">
                    @foreach($relatedJobs as $related)
                    <a href="{{ route('jobs.show', $related) }}"
                       class="block p-3 rounded-xl border border-gray-100 hover:border-blue-200 hover:bg-blue-50 transition-colors">
                        <p class="text-sm font-medium text-gray-900">{{ $related->title }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $related->company_name }}</p>
                        <p class="text-xs text-gray-400 mt-1">
                            @if($related->salary_min && $related->salary_max)
                                ${{ $related->salary_min }}k – ${{ $related->salary_max }}k
                            @endif
                        </p>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

        </div>

    </div>

</x-app-layout>