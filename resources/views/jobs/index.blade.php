<x-app-layout title="Browse Jobs">

    {{-- Header --}}
    <div class="flex items-start justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Browse Jobs</h1>
            <p class="text-gray-500 text-sm mt-1">Showing {{ $totalJobs }} active jobs</p>
        </div>
        <a href="{{ route('jobs.create') }}" class="btn-primary flex items-center gap-2">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Post a New Job
        </a>
    </div>

    <div class="flex gap-6">

        {{-- Filter Sidebar --}}
        <div class="w-56 flex-shrink-0">
            <div class="card p-5">
                <form method="GET" action="{{ route('jobs.index') }}" id="filterForm">

                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-sm font-semibold text-gray-900">Filters</h2>
                        @if(request()->hasAny(['search', 'type', 'location']))
                        <a href="{{ route('jobs.index') }}"
                           class="text-xs text-blue-600 hover:underline">Clear all</a>
                        @endif
                    </div>

                    {{-- Search --}}
                    <div class="mb-5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2 block">
                            Search
                        </label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Job title, company..."
                               class="w-full border border-gray-200 rounded-xl text-xs px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>

                    {{-- Location --}}
                    <div class="mb-5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2 block">
                            Location
                        </label>
                        <div class="space-y-2">
                            @foreach(['San Francisco, CA', 'New York, NY', 'Remote'] as $loc)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="location" value="{{ $loc }}"
                                       {{ request('location') === $loc ? 'checked' : '' }}
                                       class="text-blue-600"
                                       onchange="document.getElementById('filterForm').submit()">
                                <span class="text-sm text-gray-600">{{ $loc }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Job Type --}}
                    <div class="mb-5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2 block">
                            Job Type
                        </label>
                        <div class="space-y-2">
                            @foreach(['full-time' => 'Full-time', 'part-time' => 'Part-time', 'contract' => 'Contract', 'remote' => 'Remote'] as $value => $label)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="type" value="{{ $value }}"
                                       {{ request('type') === $value ? 'checked' : '' }}
                                       class="text-blue-600 rounded"
                                       onchange="document.getElementById('filterForm').submit()">
                                <span class="text-sm text-gray-600">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="btn-primary w-full text-center text-xs">
                        Apply Filters
                    </button>

                </form>
            </div>
        </div>

        {{-- Job Cards Grid --}}
        <div class="flex-1">

            @if(session('success'))
            <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl flex items-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                {{ session('success') }}
            </div>
            @endif

            @if($jobs->isEmpty())
            <div class="card text-center py-16">
                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="briefcase" class="w-5 h-5 text-gray-400"></i>
                </div>
                <p class="text-gray-500 font-medium">No jobs found</p>
                <p class="text-gray-400 text-sm mt-1">Try adjusting your filters</p>
            </div>
            @else

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($jobs as $job)
                <div class="card hover:shadow-md transition-shadow duration-200 relative group">

                    {{-- Bookmark --}}
                    <button class="absolute top-4 right-4 text-gray-300 hover:text-blue-500 transition-colors">
                        <i data-lucide="bookmark" class="w-4 h-4"></i>
                    </button>

                    {{-- Company Logo --}}
                    <div class="flex items-start gap-3 mb-4">
                        <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0 border border-blue-100">
                            <span class="text-blue-600 font-bold text-sm">
                                {{ strtoupper(substr($job->company_name, 0, 1)) }}
                            </span>
                        </div>
                        <div class="flex-1 pr-6">
                            <h3 class="text-sm font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                                {{ $job->title }}
                            </h3>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $job->company_name }}</p>
                        </div>
                    </div>

                    {{-- Tags --}}
                    <div class="flex flex-wrap gap-1.5 mb-4">
                        <span class="skill-tag">{{ ucfirst($job->type) }}</span>
                        @if($job->status === 'active')
                        <span class="bg-green-100 text-green-700 text-xs font-medium px-2.5 py-1 rounded-full">
                            Actively Hiring
                        </span>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="flex items-center gap-3 text-xs text-gray-400 mb-4">
                        <span class="flex items-center gap-1">
                            <i data-lucide="map-pin" class="w-3 h-3"></i>
                            {{ $job->location }}
                        </span>
                        <span class="text-gray-200">•</span>
                        <span class="flex items-center gap-1">
                            <i data-lucide="banknote" class="w-3 h-3"></i>
                            @if($job->salary_min && $job->salary_max)
                                ${{ $job->salary_min }}k – ${{ $job->salary_max }}k
                            @else
                                Negotiable
                            @endif
                        </span>
                    </div>

                    {{-- Skills --}}
                    @if($job->skills->count() > 0)
                    <div class="flex flex-wrap gap-1.5 mb-4">
                        @foreach($job->skills->take(3) as $skill)
                        <span class="skill-tag">{{ $skill->name }}</span>
                        @endforeach
                    </div>
                    @endif

                    {{-- Actions --}}
                    <div class="flex items-center gap-2 pt-3 border-t border-gray-100">
                        <a href="{{ route('jobs.show', $job) }}"
                           class="btn-primary flex-1 text-center text-xs py-2">
                            Apply Now
                        </a>
                        <a href="{{ route('jobs.show', $job) }}"
                           class="btn-ghost flex-1 text-center text-xs py-2">
                            View Details
                        </a>
                    </div>

                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($jobs->hasPages())
            <div class="mt-6 flex items-center justify-between">
                <p class="text-sm text-gray-500">
                    Showing {{ $jobs->firstItem() }} to {{ $jobs->lastItem() }} of {{ $jobs->total() }} jobs
                </p>
                <div class="flex items-center gap-1">
                    @if($jobs->onFirstPage())
                    <span class="px-3 py-1.5 text-sm text-gray-300 border border-gray-100 rounded-lg cursor-not-allowed">Previous</span>
                    @else
                    <a href="{{ $jobs->previousPageUrl() }}" class="px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50">Previous</a>
                    @endif

                    @foreach($jobs->getUrlRange(1, $jobs->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="px-3 py-1.5 text-sm rounded-lg border {{ $page == $jobs->currentPage() ? 'bg-blue-600 text-white border-blue-600' : 'text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                        {{ $page }}
                    </a>
                    @endforeach

                    @if($jobs->hasMorePages())
                    <a href="{{ $jobs->nextPageUrl() }}" class="px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50">Next</a>
                    @else
                    <span class="px-3 py-1.5 text-sm text-gray-300 border border-gray-100 rounded-lg cursor-not-allowed">Next</span>
                    @endif
                </div>
            </div>
            @endif

            @endif
        </div>

    </div>

</x-app-layout>